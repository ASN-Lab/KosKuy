<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\KosListing;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\ThriftProduct;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data arsip dari marketplace production yang ikut ditampilkan sebagai
 * tambahan demo:
 * - Kost Putra WISMA 369 milik asnii, dengan booking confirmed dari Aldiyan
 *   dan pembayaran transfer yang masih unpaid.
 * - Kos Bogeng milik KKN, dengan booking pending dari musa.
 * - Enchanted Talisman milik Kopi di kategori Buku.
 *
 * Data teks, harga, pemilik, dan tanggal mengikuti data production; akun
 * memakai email demo @koskuy.id agar tidak memakai kredensial asli.
 */
class MarketplaceArchiveSeeder extends Seeder
{
    public function run(): void
    {
        $asnii = User::where('email', 'asnii@koskuy.id')->first();
        $kkn = User::where('email', 'kkn@koskuy.id')->first();
        $kopi = User::where('email', 'kopi@koskuy.id')->first();
        $musa = User::where('email', 'musa@koskuy.id')->first();
        $aldiyan = User::where('email', 'asn.labs1210@gmail.com')->first();

        if (! $asnii || ! $kkn || ! $kopi || ! $musa || ! $aldiyan) {
            return;
        }

        $wisma = KosListing::updateOrCreate(
            ['title' => 'Kost Putra WISMA 369'],
            [
                'owner_id' => $asnii->id,
                'description' => 'Kos-kosan dekat Universitas Tidar Tuguran.',
                'price_per_month' => 600000,
                'gender_type' => 'putra',
                'latitude' => null,
                'longitude' => null,
                'address' => 'Jl. Kapten Suparman, Potrobangsan, Kec. Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'is_available' => true,
            ]
        );
        $this->stamp($wisma, Carbon::parse('2026-12-10 06:19:13'));

        $bogeng = KosListing::updateOrCreate(
            ['title' => 'Kos Bogeng'],
            [
                'owner_id' => $kkn->id,
                'description' => 'Kos hebat',
                'price_per_month' => 50000,
                'gender_type' => 'putra',
                'latitude' => null,
                'longitude' => null,
                'address' => 'Magelang',
                'is_available' => true,
            ]
        );
        $this->stamp($bogeng, Carbon::parse('2026-12-09 04:26:05'));

        $buku = Category::where('slug', 'buku')->firstOrFail();
        $talisman = ThriftProduct::updateOrCreate(
            ['title' => 'Enchanted Talisman'],
            [
                'seller_id' => $kopi->id,
                'buyer_id' => null,
                'category_id' => $buku->id,
                'description' => 'Buku sakti',
                'price' => 30000,
                'condition_status' => 'Lecet sedikit',
                'is_sold' => false,
            ]
        );
        $this->stamp($talisman, Carbon::parse('2026-12-09 04:28:31'));

        $aldiBooking = Booking::updateOrCreate(
            [
                'user_id' => $aldiyan->id,
                'kos_id' => $wisma->id,
                'status' => 'confirmed',
            ],
            [
                'booking_date' => '2026-12-11',
                'notes' => null,
            ]
        );
        $this->stamp($aldiBooking, Carbon::parse('2026-12-10 10:00:00'));

        $aldiPayment = $aldiBooking->payment()->updateOrCreate([], [
            'method' => Payment::METHOD_TRANSFER,
            'amount' => $wisma->price_per_month,
            'unique_code' => 0,
            'status' => Payment::STATUS_UNPAID,
            'notes' => null,
        ]);
        $this->stamp($aldiPayment, Carbon::parse('2026-12-10 15:54:00'));

        $musaBooking = Booking::updateOrCreate(
            [
                'user_id' => $musa->id,
                'kos_id' => $bogeng->id,
                'status' => 'pending',
            ],
            [
                'booking_date' => '2026-12-11',
                'notes' => null,
            ]
        );
        $this->stamp($musaBooking, Carbon::parse('2026-12-10 10:00:00'));

        $notifications = [
            [
                'user' => $asnii,
                'type' => 'booking',
                'title' => 'Booking Baru',
                'body' => 'Aldiyan Setyo Nugroho mengajukan booking Kost Putra WISMA 369 untuk tanggal 2026-12-11.',
                'data' => ['booking_id' => $aldiBooking->id],
                'at' => Carbon::parse('2026-12-10 10:05:00'),
                'read_at' => null,
            ],
            [
                'user' => $kkn,
                'type' => 'booking',
                'title' => 'Booking Baru',
                'body' => 'musa mengajukan booking Kos Bogeng untuk tanggal 2026-12-11.',
                'data' => ['booking_id' => $musaBooking->id],
                'at' => Carbon::parse('2026-12-10 10:05:00'),
                'read_at' => null,
            ],
            [
                'user' => $aldiyan,
                'type' => 'booking_status',
                'title' => 'Booking Dikonfirmasi',
                'body' => 'Booking kamu untuk Kost Putra WISMA 369 sudah dikonfirmasi pemilik.',
                'data' => ['booking_id' => $aldiBooking->id],
                'at' => Carbon::parse('2026-12-10 11:00:00'),
                'read_at' => null,
            ],
        ];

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
