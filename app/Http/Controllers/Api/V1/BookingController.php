<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KosListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kos_id' => 'required|exists:kos_listings,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Silakan login untuk melakukan booking.'], 401);
        }

        $kos = KosListing::with(['owner', 'rooms'])->find($request->kos_id);
        if (!$kos) {
            return response()->json(['success' => false, 'message' => 'Kos tidak ditemukan'], 404);
        }

        if ((int) $kos->owner_id === (int) $user->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak dapat memesan kos milik sendiri.'], 422);
        }

        $totalRooms = $kos->rooms->count();
        $hasVacantRoom = $totalRooms === 0 || $kos->rooms->where('is_occupied', false)->isNotEmpty();

        if (!$kos->is_available || !$hasVacantRoom) {
            return response()->json(['success' => false, 'message' => 'Kos tidak tersedia atau semua kamar sudah penuh.'], 400);
        }

        // Cek apakah user sudah punya booking active/pending untuk kos yang sama
        $existing = Booking::where('user_id', $user->id)
            ->where('kos_id', $request->kos_id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki booking aktif atau pending untuk kos ini.',
            ], 409);
        }

        $booking = Booking::create([
            'user_id' => $user->id,
            'kos_id' => $request->kos_id,
            'booking_date' => $request->booking_date,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        try {
            if ($kos->owner && method_exists($kos->owner, 'notify')) {
                $kos->owner->notify(
                    'booking',
                    'Booking Baru',
                    "Mahasiswa {$user->name} memesan {$kos->title} untuk tanggal {$request->booking_date}."
                );
            }
        } catch (\Throwable $e) {
            // Abaikan error notifikasi agar transaksi booking tetap berhasil
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat. Tunggu konfirmasi dari pemilik kos.',
            'data' => $booking->load(['user', 'kos.images']),
        ], 201);
    }

    public function myBookings(Request $request)
    {
        $bookings = Booking::with(['user', 'kos.images', 'kos.owner'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    public function cancel(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking tidak ditemukan'], 404);
        }

        if ((int) $booking->user_id !== (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya booking berstatus pending yang dapat dibatalkan.',
            ], 422);
        }

        $booking->update(['status' => 'canceled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking dibatalkan',
        ]);
    }

    public function ownerBookings(Request $request)
    {
        $bookings = Booking::with(['user', 'kos.images', 'kos.owner'])
            ->whereHas('kos', function ($query) use ($request) {
                $query->where('owner_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bookings,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::with(['user', 'kos'])->find($id);

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking tidak ditemukan'], 404);
        }

        $kos = $booking->kos;
        if (!$kos || ((int) $kos->owner_id !== (int) $request->user()->id && $request->user()->role !== 'admin')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:confirmed,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $previousStatus = $booking->status;
        $newStatus = $request->status;

        if ($previousStatus === $newStatus) {
            return response()->json([
                'success' => true,
                'message' => 'Status booking sudah sesuai',
                'data' => $booking->load(['user', 'kos.images']),
            ]);
        }

        $tenantName = trim((string) ($booking->user->name ?? 'Penyewa'));

        try {
            DB::transaction(function () use ($booking, $kos, $previousStatus, $newStatus, $tenantName) {
                $totalRooms = $kos->rooms()->count();

                if ($newStatus === 'confirmed' && $totalRooms > 0) {
                    $vacantRoom = $kos->rooms()
                        ->where('is_occupied', false)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->first();

                    if (!$vacantRoom) {
                        throw new \RuntimeException('Semua kamar pada kos ini sudah terisi.');
                    }

                    $vacantRoom->update([
                        'is_occupied' => true,
                        'tenant_name' => $tenantName,
                    ]);
                } elseif ($newStatus === 'canceled' && $previousStatus === 'confirmed' && $totalRooms > 0) {
                    $occupiedRoom = $kos->rooms()
                        ->where('is_occupied', true)
                        ->where('tenant_name', $tenantName)
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    if ($occupiedRoom) {
                        $occupiedRoom->update([
                            'is_occupied' => false,
                            'tenant_name' => null,
                        ]);
                    }
                }

                $booking->update(['status' => $newStatus]);

                if ($totalRooms > 0) {
                    $hasVacantRoom = $kos->rooms()->where('is_occupied', false)->exists();
                    $kos->update(['is_available' => $hasVacantRoom]);
                }
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        try {
            if ($booking->user && method_exists($booking->user, 'notify')) {
                $booking->user->notify(
                    'booking_status',
                    'Status Booking Diperbarui',
                    "Booking Anda untuk {$kos->title} kini berstatus {$newStatus}."
                );
            }
        } catch (\Throwable $e) {
            // Abaikan error notifikasi
        }

        return response()->json([
            'success' => true,
            'message' => 'Status booking diupdate',
            'data' => $booking->fresh()->load(['user', 'kos.images']),
        ]);
    }
}