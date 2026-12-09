<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\KosResource;
use App\Models\KosImage;
use App\Models\KosListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class KosResourceController extends Controller
{
    public function store(Request $request)
    {
        if (!in_array($request->user()->role, ['owner', 'admin'], true)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_month' => 'required|numeric|min:0',
            'gender_type' => 'required|in:putra,putri,campur',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'total_rooms' => 'nullable|integer|min:0|max:200',
            'is_available' => 'nullable',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $isAvailable = $request->has('is_available')
            ? filter_var($request->input('is_available'), FILTER_VALIDATE_BOOLEAN)
            : true;

        $kos = DB::transaction(function () use ($request, $isAvailable) {
            $kos = KosListing::create([
                'owner_id' => $request->user()->id,
                'title' => $request->title,
                'description' => $request->description,
                'price_per_month' => $request->price_per_month,
                'gender_type' => $request->gender_type,
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_available' => $isAvailable,
            ]);

            $totalRooms = (int) $request->input('total_rooms', 0);
            if ($totalRooms > 0) {
                for ($i = 1; $i <= $totalRooms; $i++) {
                    $kos->rooms()->create([
                        'room_name' => "Kamar {$i}",
                        'tenant_name' => null,
                        'is_occupied' => false,
                    ]);
                }
            }

            $this->syncFacilitiesFromDescription($kos, $request->description);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('kos', 'public');
                    KosImage::create([
                        'kos_id' => $kos->id,
                        'image_path' => $path,
                    ]);
                }
            }

            return $kos;
        });

        return response()->json([
            'success' => true,
            'message' => 'Listing kos berhasil dibuat',
            'data' => new KosResource($kos->load(['images', 'facilities', 'owner', 'rooms'])),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $kos = KosListing::find($id);

        if (!$kos) {
            return response()->json(['success' => false, 'message' => 'Kos tidak ditemukan'], 404);
        }

        if ((int) $request->user()->id !== (int) $kos->owner_id && $request->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price_per_month' => 'required|numeric|min:0',
            'gender_type' => 'required|in:putra,putri,campur',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'is_available' => 'nullable',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        DB::transaction(function () use ($request, $kos) {
            $data = $request->only([
                'title',
                'description',
                'price_per_month',
                'gender_type',
                'address',
                'latitude',
                'longitude',
            ]);

            if ($request->has('is_available')) {
                $data['is_available'] = filter_var(
                    $request->input('is_available'),
                    FILTER_VALIDATE_BOOLEAN
                );
            }

            $kos->update($data);

            $this->syncFacilitiesFromDescription($kos, $request->description);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('kos', 'public');
                    KosImage::create([
                        'kos_id' => $kos->id,
                        'image_path' => $path,
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Listing kos berhasil diupdate',
            'data' => new KosResource($kos->fresh()->load(['images', 'facilities', 'owner'])),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $kos = KosListing::find($id);

        if (!$kos) {
            return response()->json(['success' => false, 'message' => 'Kos tidak ditemukan'], 404);
        }

        if ((int) $request->user()->id !== (int) $kos->owner_id && $request->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        foreach ($kos->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $kos->delete();

        return response()->json([
            'success' => true,
            'message' => 'Listing kos berhasil dihapus',
        ]);
    }

    private function syncFacilitiesFromDescription(KosListing $kos, string $description): void
    {
        if (!preg_match('/(?:^|\R)Fasilitas:\s*(.+)$/mi', trim($description), $matches)) {
            return;
        }

        $names = collect(explode(',', $matches[1]))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        if ($names->isEmpty()) {
            return;
        }

        // Hapus fasilitas lama yang tidak lagi dipilih, tambahkan yang baru
        $kos->facilities()->whereNotIn('facility_name', $names)->delete();

        $existing = $kos->facilities()->pluck('facility_name')->all();
        foreach ($names as $name) {
            if (!in_array($name, $existing, true)) {
                $kos->facilities()->create([
                    'facility_name' => $name,
                ]);
            }
        }
    }
}