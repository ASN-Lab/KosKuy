<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Conversation;
use App\Models\KosConditionUpdate;
use App\Models\KosFacility;
use App\Models\KosListing;
use App\Models\KosRoom;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\ThriftProduct;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Riwayat aktivitas lintas akun demo:
 * - Rangga (mahasiswa) sudah 4 bulan tinggal di Kost Primer DuKoTu, punya
 *   booking aktif, booking menunggu, pembayaran, chat dengan pemilik, dan
 *   riwayat belanja thrift.
 * - Hendra (pemilik) memiliki kos yang dibooking Rangga beserta data kamar,
 *   fasilitas, monitoring, dan booking masuk.
 * - Nadia (penjual) adalah mahasiswa yang pindah kos, dengan produk aktif,
 *   produk terjual, pembayaran, dan percakapan dengan pembeli.
 *
 * Seeder ini idempoten: kunci baris memakai kombinasi data yang stabil, lalu
 * tanggal aktivitas dihitung relatif terhadap waktu saat seeder dijalankan.
 */
class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('email', 'owner@koskuy.id')->first();
        $seller = User::where('email', 'seller@koskuy.id')->first();
        $student = User::where('email', 'mahasiswa@koskuy.id')->first();
        $admin = User::where('email', 'admin@koskuy.web.id')->first()
            ?? User::where('role', 'admin')->first();

        if (! $owner || ! $seller || ! $student) {
            return;
        }

        $now = now();
        $startDate = $now->copy()->subMonthsNoOverflow(4)->startOfDay();

        $primer = KosListing::where('title', 'Kost Primer DuKoTu')->first();
        $putriTidar = KosListing::where('title', 'Kos Putri Tidar')->first();
        $homayoon = KosListing::where('title', 'Kost Homayoon Magelang')->first();
        $joglo = KosListing::where('title', 'Kos Putra Joglo')->first();

        if (! $primer || ! $homayoon || ! $joglo) {
            return;
        }

        // --- Booking dan pembayaran mahasiswa ---------------------------------

        $activeBooking = Booking::updateOrCreate(
            [
                'user_id' => $student->id,
                'kos_id' => $primer->id,
                'status' => 'confirmed',
            ],
            [
                'booking_date' => $startDate->toDateString(),
                'notes' => 'Sewa mulai akhir Agustus, kamar nomor 2. Sudah survei dan sepakat dengan harga bulanan.',
            ]
        );
        $this->stamp($activeBooking, $startDate->copy()->subDays(2));

        $activePayment = $activeBooking->payment()->updateOrCreate([], [
            'method' => Payment::METHOD_TRANSFER,
            'amount' => $primer->price_per_month,
            'unique_code' => 147,
            'status' => Payment::STATUS_PAID,
            'verified_by' => $admin?->id,
            'verified_at' => $startDate->copy()->addHour(),
            'notes' => 'Transfer bank sudah diverifikasi admin.',
        ]);
        $this->stamp($activePayment, $startDate->copy());

        $pendingBooking = Booking::updateOrCreate(
            [
                'user_id' => $student->id,
                'kos_id' => $joglo->id,
                'status' => 'pending',
            ],
            [
                'booking_date' => $now->copy()->addDays(7)->toDateString(),
                'notes' => 'Minta dijadwalkan survei kamar sore hari setelah jam kuliah.',
            ]
        );
        $this->stamp($pendingBooking, $now->copy()->subDays(2));

        $pendingPayment = $pendingBooking->payment()->updateOrCreate([], [
            'method' => Payment::METHOD_TRANSFER,
            'amount' => $joglo->price_per_month,
            'unique_code' => 275,
            'status' => Payment::STATUS_UNPAID,
            'notes' => 'Menunggu konfirmasi booking dari pemilik sebelum transfer.',
        ]);
        $this->stamp($pendingPayment, $now->copy()->subDays(2)->addHour());

        $canceledBooking = Booking::updateOrCreate(
            [
                'user_id' => $student->id,
                'kos_id' => $homayoon->id,
                'status' => 'canceled',
            ],
            [
                'booking_date' => $now->copy()->subMonthsNoOverflow(6)->toDateString(),
                'notes' => 'Batal karena jadwal praktik lapangan berubah.',
            ]
        );
        $this->stamp($canceledBooking, $now->copy()->subMonthsNoOverflow(6)->subDays(3));

        $rejectedPayment = $canceledBooking->payment()->updateOrCreate([], [
            'method' => Payment::METHOD_TRANSFER,
            'amount' => $homayoon->price_per_month,
            'unique_code' => 311,
            'status' => Payment::STATUS_REJECTED,
            'verified_by' => $admin?->id,
            'verified_at' => $now->copy()->subMonthsNoOverflow(6)->subDays(1),
            'notes' => 'Pembayaran ditolak karena booking dibatalkan penyewa.',
        ]);
        $this->stamp($rejectedPayment, $now->copy()->subMonthsNoOverflow(6)->subDay());

        // --- Barang thrift terjual dan pembayarannya -------------------------

        $fan = ThriftProduct::where('title', 'Kipas Angin Meja Mini')->first();

        if ($fan) {
            $fan->update([
                'seller_id' => $seller->id,
                'buyer_id' => $student->id,
                'is_sold' => true,
            ]);

            $fanPayment = $fan->payment()->updateOrCreate([], [
                'method' => Payment::METHOD_TRANSFER,
                'amount' => $fan->price,
                'unique_code' => 158,
                'status' => Payment::STATUS_PAID,
                'verified_by' => $admin?->id,
                'verified_at' => $now->copy()->subDays(3),
                'notes' => 'Transfer bank sudah diverifikasi admin.',
            ]);
            $this->stamp($fanPayment, $now->copy()->subDays(3));
        }

        $iron = ThriftProduct::where('title', 'Setrika Listrik')->first();

        if ($iron) {
            $iron->update([
                'seller_id' => $seller->id,
                'buyer_id' => $student->id,
                'is_sold' => true,
            ]);

            $ironPayment = $iron->payment()->updateOrCreate([], [
                'method' => Payment::METHOD_CASH,
                'amount' => $iron->price,
                'unique_code' => 0,
                'status' => Payment::STATUS_PENDING_PICKUP,
                'notes' => 'Bayar tunai saat ambil barang di kos penjual.',
            ]);
            $this->stamp($ironPayment, $now->copy()->subDay());
        }

        // --- Kamar kos dan monitoring pemilik -------------------------------

        $this->seedRooms();
        $this->seedFacilityMonitoring($owner, $primer, $putriTidar, $now);

        // --- Percakapan ------------------------------------------------------

        $kosConversation = Conversation::updateOrCreate(
            [
                'student_id' => $student->id,
                'owner_id' => $owner->id,
                'listing_type' => 'kos',
                'listing_id' => $primer->id,
            ],
            [
                'last_message_at' => $now->copy()->subHours(5),
            ]
        );

        $this->seedMessages($kosConversation, [
            [
                'sender_id' => $student->id,
                'body' => 'Halo Pak Hendra, apakah Kost Primer DuKoTu masih ada kamar kosong untuk mahasiswa putra?',
                'at' => $startDate->copy()->subDays(9)->setTime(10, 12),
                'read' => true,
            ],
            [
                'sender_id' => $owner->id,
                'body' => 'Halo Rangga, masih ada satu kamar kosong di lantai satu. Silakan datang survei sore ini kalau sempat.',
                'at' => $startDate->copy()->subDays(9)->setTime(10, 30),
                'read' => true,
            ],
            [
                'sender_id' => $student->id,
                'body' => 'Baik Pak, nanti saya ke lokasi sekitar jam empat sore. Apakah bisa langsung bertemu penjaga kos?',
                'at' => $startDate->copy()->subDays(9)->setTime(15, 5),
                'read' => true,
            ],
            [
                'sender_id' => $owner->id,
                'body' => 'Bisa, saya kabari penjaga kosnya. Nanti tanya saja kamar nomor dua.',
                'at' => $startDate->copy()->subDays(9)->setTime(15, 18),
                'read' => true,
            ],
            [
                'sender_id' => $student->id,
                'body' => 'Terima kasih Pak, kamar nomor dua sudah saya tempati. Pembayaran bulan pertama sudah saya transfer.',
                'at' => $startDate->copy()->addDay()->setTime(8, 5),
                'read' => true,
            ],
            [
                'sender_id' => $owner->id,
                'body' => 'Sudah saya cek, terima kasih Rangga. Semoga betah tinggal di sini.',
                'at' => $startDate->copy()->addDay()->setTime(9, 20),
                'read' => true,
            ],
            [
                'sender_id' => $owner->id,
                'body' => 'Rangga, besok pagi ada pengecekan keran di kamar mandi. Mohon izin masuk sebentar ya.',
                'at' => $now->copy()->subHours(5),
                'read' => false,
            ],
        ]);

        if ($fan) {
            $thriftConversation = Conversation::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'owner_id' => $seller->id,
                    'listing_type' => 'thrift',
                    'listing_id' => $fan->id,
                ],
                [
                    'last_message_at' => $now->copy()->subDays(2)->setTime(11, 20),
                ]
            );

            $this->seedMessages($thriftConversation, [
                [
                    'sender_id' => $student->id,
                    'body' => 'Halo Kak Nadia, kipas angin meja mini ini masih berfungsi normal? Saya lihat barangnya masih aktif.',
                    'at' => $now->copy()->subDays(12)->setTime(19, 2),
                    'read' => true,
                ],
                [
                    'sender_id' => $seller->id,
                    'body' => 'Halo Rangga, masih normal dan dingin. Aku jual karena mau pindah kos bulan depan, barang bawaan jadi perlu dikurangi.',
                    'at' => $now->copy()->subDays(12)->setTime(19, 15),
                    'read' => true,
                ],
                [
                    'sender_id' => $student->id,
                    'body' => 'Oh iya, saya minat. Bisa transfer bank? Nanti saya kirim buktinya.',
                    'at' => $now->copy()->subDays(12)->setTime(19, 20),
                    'read' => true,
                ],
                [
                    'sender_id' => $seller->id,
                    'body' => 'Bisa. Nanti aku kirim nomor rekening lewat aplikasi ya, atau COD di kos juga boleh.',
                    'at' => $now->copy()->subDays(12)->setTime(19, 25),
                    'read' => true,
                ],
                [
                    'sender_id' => $seller->id,
                    'body' => 'Rangga, bukti transfernya sudah aku terima. Kipasnya bisa diambil kapan saja, aku sudah kemas.',
                    'at' => $now->copy()->subDays(2)->setTime(11, 0),
                    'read' => true,
                ],
                [
                    'sender_id' => $student->id,
                    'body' => 'Siap Kak, besok siang aku ambil di kos. Terima kasih.',
                    'at' => $now->copy()->subDays(2)->setTime(11, 20),
                    'read' => false,
                ],
            ]);
        }

        // --- Notifikasi ------------------------------------------------------

        $this->seedNotifications($owner, $seller, $student, $activeBooking, $pendingBooking, $activePayment, $fan, $now, $startDate);
    }

    private function seedRooms(): void
    {
        $plan = [
            'Kost Primer DuKoTu' => [
                ['Kamar 1', true, 'Dimas Saputra'],
                ['Kamar 2', true, 'Rangga Pratama'],
                ['Kamar 3', false, null],
            ],
            'Kos Putri Tidar' => [
                ['Kamar 1', true, 'Salsabila Putri'],
                ['Kamar 2', false, null],
            ],
            'Kost Homayoon Magelang' => [
                ['Kamar A', true, 'Fajar Nugroho'],
                ['Kamar B', false, null],
            ],
            'Qonitah 1 Kost Putri Magelang' => [
                ['Kamar 1', true, 'Aulia Rahma'],
                ['Kamar 2', true, 'Intan Permata'],
                ['Kamar 3', false, null],
            ],
            'Kos Putra Joglo' => [
                ['Kamar 1', false, null],
                ['Kamar 2', false, null],
            ],
            'Kos Putri Tidar Seberang RSU' => [
                ['Kamar 1', true, 'Bella Anjani'],
                ['Kamar 2', false, null],
            ],
            'Kos Putri Sindoro 2' => [
                ['Kamar 1', true, 'Citra Lestari'],
                ['Kamar 2', true, 'Dewi Anggraini'],
                ['Kamar 3', false, null],
            ],
            'Kost Sekartaji' => [
                ['Kamar 1', true, 'Eka Safitri'],
                ['Kamar 2', false, null],
            ],
        ];

        $listings = KosListing::whereIn('title', array_keys($plan))->get()->keyBy('title');

        foreach ($plan as $title => $rooms) {
            $kos = $listings->get($title);

            if (! $kos) {
                continue;
            }

            foreach ($rooms as [$roomName, $occupied, $tenant]) {
                KosRoom::updateOrCreate(
                    ['kos_id' => $kos->id, 'room_name' => $roomName],
                    ['is_occupied' => $occupied, 'tenant_name' => $tenant]
                );
            }
        }
    }

    private function seedFacilityMonitoring(User $owner, KosListing $primer, ?KosListing $putriTidar, Carbon $now): void
    {
        $updates = [
            [$primer, 'Wi-Fi', 'normal', 'Pengecekan rutin, sinyal lancar di semua kamar.', $now->copy()->subWeeks(3)],
            [$primer, 'Kamar Mandi Dalam', 'under_repair', 'Keran air bocor di kamar 3, teknisi dijadwalkan datang minggu ini.', $now->copy()->subDays(5)],
            [$primer, 'Dapur', 'normal', 'Kompor dan rak piring sudah dibersihkan penghuni.', $now->copy()->subDays(10)],
            [$primer, 'Parkir', 'normal', 'Lampu area parkir sudah diganti.', $now->copy()->subWeeks(2)],
        ];

        if ($putriTidar) {
            $updates[] = [$putriTidar, 'Wi-Fi', 'normal', 'Router sudah dicek ulang, koneksi stabil.', $now->copy()->subWeek()];
            $updates[] = [$putriTidar, 'Dapur', 'normal', 'Gas dan peralatan masak dalam kondisi baik.', $now->copy()->subDays(4)];
        }

        foreach ($updates as [$kos, $facilityName, $status, $notes, $at]) {
            $facility = KosFacility::where('kos_id', $kos->id)
                ->where('facility_name', $facilityName)
                ->first();

            if (! $facility) {
                continue;
            }

            $facility->update([
                'condition_status' => $status,
                'last_updated_by' => $owner->id,
            ]);

            $update = KosConditionUpdate::updateOrCreate(
                [
                    'kos_id' => $kos->id,
                    'subject_type' => $facility->getMorphClass(),
                    'subject_id' => $facility->id,
                    'status' => $status,
                ],
                [
                    'notes' => $notes,
                    'updated_by' => $owner->id,
                ]
            );

            $this->stamp($update, $at);
        }
    }

    /**
     * @param  array<int, array{sender_id: int, body: string, at: Carbon, read: bool}>  $messages
     */
    private function seedMessages(Conversation $conversation, array $messages): void
    {
        foreach ($messages as $data) {
            $message = Message::updateOrCreate(
                [
                    'conversation_id' => $conversation->id,
                    'sender_id' => $data['sender_id'],
                    'body' => $data['body'],
                ],
                [
                    'read_at' => $data['read'] ? $data['at'] : null,
                ]
            );

            $this->stamp($message, $data['at']);
        }
    }

    private function seedNotifications(
        User $owner,
        User $seller,
        User $student,
        Booking $activeBooking,
        Booking $pendingBooking,
        Payment $activePayment,
        ?ThriftProduct $fan,
        Carbon $now,
        Carbon $startDate
    ): void {
        $notifications = [
            [
                'user' => $owner,
                'type' => 'booking',
                'title' => 'Booking Baru',
                'body' => 'Rangga Pratama mengajukan booking Kos Putra Joglo untuk tanggal ' . $pendingBooking->booking_date . '.',
                'data' => ['booking_id' => $pendingBooking->id],
                'at' => $now->copy()->subDays(2),
                'read_at' => null,
            ],
            [
                'user' => $student,
                'type' => 'booking_status',
                'title' => 'Booking Dikonfirmasi',
                'body' => 'Booking kamu untuk Kost Primer DuKoTu sudah dikonfirmasi pemilik.',
                'data' => ['booking_id' => $activeBooking->id],
                'at' => $startDate->copy()->subDays(2)->addHours(2),
                'read_at' => $startDate->copy()->subDays(2)->addHours(3),
            ],
            [
                'user' => $student,
                'type' => 'payment_verified',
                'title' => 'Pembayaran Terverifikasi',
                'body' => 'Pembayaran bulan pertama Kost Primer DuKoTu sudah diverifikasi admin.',
                'data' => ['payment_id' => $activePayment->id],
                'at' => $startDate->copy()->addHours(2),
                'read_at' => $startDate->copy()->addHours(3),
            ],
        ];

        if ($fan) {
            $notifications[] = [
                'user' => $seller,
                'type' => 'purchase',
                'title' => 'Pesanan Baru',
                'body' => 'Barang Kipas Angin Meja Mini dipesan. Menunggu pembayaran dari pembeli.',
                'data' => ['product_id' => $fan->id],
                'at' => $now->copy()->subDays(8),
                'read_at' => $now->copy()->subDays(7),
            ];
            $notifications[] = [
                'user' => $seller,
                'type' => 'payment_verified',
                'title' => 'Pembayaran Terverifikasi',
                'body' => 'Pembayaran Kipas Angin Meja Mini sudah diverifikasi admin.',
                'data' => ['product_id' => $fan->id],
                'at' => $now->copy()->subDays(3),
                'read_at' => $now->copy()->subDays(3)->addHour(),
            ];
        }

        foreach ($notifications as $data) {
            $notification = Notification::updateOrCreate(
                [
                    'user_id' => $data['user']->id,
                    'type' => $data['type'],
                    'title' => $data['title'],
                ],
                [
                    'body' => $data['body'],
                    'data' => $data['data'],
                    'read_at' => $data['read_at'],
                ]
            );

            $this->stamp($notification, $data['at']);
        }
    }

    private function stamp(Model $model, Carbon $at): void
    {
        $model->timestamps = false;
        $model->forceFill([
            'created_at' => $at,
            'updated_at' => $at,
        ])->save();
        $model->timestamps = true;
    }
}
