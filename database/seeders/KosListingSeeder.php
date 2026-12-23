<?php

namespace Database\Seeders;

use App\Models\KosConditionUpdate;
use App\Models\KosFacility;
use App\Models\KosListing;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Listing kos nyata di wilayah Kota Magelang.
 *
 * Nama, alamat, dan titik peta mengacu pada direktori publik (Google Maps,
 * Mamikos, SewaKost, dan daftar kos sekitar Universitas Tidar). Harga dan
 * deskripsi di sini adalah data demo untuk kebutuhan presentasi, sedangkan
 * kontak listing diarahkan ke akun pemilik demo, bukan nomor pengelola asli.
 */
class KosListingSeeder extends Seeder
{
    /**
     * Judul lama dari seeder sebelumnya yang diganti dengan listing nyata.
     * Dipetakan agar baris lama mempertahankan ID-nya saat seeder dijalankan ulang.
     *
     * @var array<string, string>
     */
    private array $legacyTitles = [
        'Kos Maju Jaya Putra' => 'Kost Primer DuKoTu',
        'Kos Melati Putri' => 'Kos Putri Tidar',
        'Kos Sejahtera Campur' => 'Kost Homayoon Magelang',
    ];

    public function run(): void
    {
        $owner = User::where('email', 'owner@koskuy.id')->first();

        if (! $owner) {
            return;
        }

        $listings = [
            [
                'title' => 'Kost Primer DuKoTu',
                'description' => "Kos putra di Potrobangsan, sekitar 5 menit jalan kaki ke kampus Universitas Tidar. Kamar rapi dengan kamar mandi dalam, Wi-Fi, dapur bersama, dan area parkir motor yang luas.\n\nLingkungan tenang dan dekat dengan warung makan, minimarket, serta laundry.",
                'price_per_month' => 750000,
                'gender_type' => 'putra',
                'latitude' => -7.457736,
                'longitude' => 110.218519,
                'address' => 'Jl. Perintis Kemerdekaan No.207, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'Dapur', 'Parkir'],
            ],
            [
                'title' => 'Kos Putri Tidar',
                'description' => "Kos putri tepat di belakang kampus Universitas Tidar dengan pemandangan gunung dari lantai atas. Tersedia kamar mandi dalam, dapur umum, parkir luas, dan Wi-Fi.\n\nAkses ke kampus cukup ditempuh dengan berjalan kaki beberapa menit.",
                'price_per_month' => 1000000,
                'gender_type' => 'putri',
                'latitude' => -7.460997,
                'longitude' => 110.216464,
                'address' => 'Jl. Menur I L No.255, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'Dapur', 'Parkir', 'CCTV'],
            ],
            [
                'title' => 'Kost Homayoon Magelang',
                'description' => "Kos di kawasan Tuguran, Potrobangsan, dengan kamar cukup luas dan kamar mandi dalam. Fasilitas meliputi Wi-Fi, perlengkapan kamar, area parkir luas, dan layanan laundry.\n\nLokasi strategis dekat kampus Universitas Tidar serta jalan protokol Magelang.",
                'price_per_month' => 850000,
                'gender_type' => 'campur',
                'latitude' => -7.456906,
                'longitude' => 110.216499,
                'address' => 'Tuguran RT.04/RW.06, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'Parkir', 'Laundry', 'Meja & Kursi'],
            ],
            [
                'title' => 'Qonitah 1 Kost Putri Magelang',
                'description' => "Kos putri di Jl. Pahlawan, Tuguran, dengan lingkungan bersih dan penjagaan kos yang ramah. Kamar dilengkapi kamar mandi dalam, Wi-Fi, dan pendingin ruangan.\n\nDekat dengan kampus, tempat makan, dan pusat perbelanjaan Kota Magelang.",
                'price_per_month' => 900000,
                'gender_type' => 'putri',
                'latitude' => -7.458067,
                'longitude' => 110.222193,
                'address' => 'Jl. Pahlawan No.134, Tuguran, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'AC', 'Parkir', 'Laundry'],
            ],
            [
                'title' => 'Kos Putra Joglo',
                'description' => "Kos putra di kawasan Dumpoh Raya, Potrobangsan, tidak jauh dari kampus Universitas Tidar. Suasana kekeluargaan dengan dapur bersama, Wi-Fi, dan area parkir.\n\nCocok untuk mahasiswa yang mencari kos sederhana dengan akses mudah ke kampus.",
                'price_per_month' => 650000,
                'gender_type' => 'putra',
                'latitude' => -7.459555,
                'longitude' => 110.213638,
                'address' => 'Gg. Nanas, Jl. Dumpoh Raya No.2, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Dapur', 'Parkir', 'Meja & Kursi'],
            ],
            [
                'title' => 'Kos Putri Tidar Seberang RSU',
                'description' => "Kos putri di Magersari, Magelang Selatan, berseberangan dengan RSUD Tidar. Pilihan kamar nyaman dengan Wi-Fi, dapur bersama, parkir, dan layanan laundry.\n\nAkses mudah ke rumah sakit, kampus, dan pusat kota.",
                'price_per_month' => 700000,
                'gender_type' => 'putri',
                'latitude' => -7.486426,
                'longitude' => 110.219003,
                'address' => 'Gg. Penyarikan, Jl. Tidar No.9, Baru, Magersari, Magelang Selatan, Kota Magelang, Jawa Tengah',
                'facilities' => ['Wi-Fi', 'Dapur', 'Parkir', 'Laundry'],
            ],
            [
                'title' => 'Kos Putri Sindoro 2',
                'description' => "Kos putri di Jl. Kapten Suparman, Potrobangsan, dekat sekali dengan kampus Universitas Tidar. Kamar dilengkapi kamar mandi dalam, kasur, lemari, meja kecil, Wi-Fi, dan mesin cuci bersama.\n\nDekat minimarket, apotek, laundry, dan warung makan.",
                'price_per_month' => 700000,
                'gender_type' => 'putri',
                'latitude' => -7.459396,
                'longitude' => 110.217915,
                'address' => 'Jl. Kapten Suparman No.107, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'Parkir', 'Laundry', 'Meja & Kursi'],
            ],
            [
                'title' => 'Kost Sekartaji',
                'description' => "Kos putri di Gang Ciliwung Baru, dekat Jl. Pahlawan dan SMK 45 Magelang. Kamar dengan kamar mandi dalam, Wi-Fi, dapur bersama, dan area parkir.\n\nSuasana kos tenang dan cocok untuk mahasiswa maupun pekerja muda.",
                'price_per_month' => 700000,
                'gender_type' => 'putri',
                'latitude' => -7.458500,
                'longitude' => 110.222500,
                'address' => 'Jl. Pahlawan Gg. Ciliwung Baru No.2, Potrobangsan, Magelang Utara, Kota Magelang, Jawa Tengah 56116',
                'facilities' => ['Wi-Fi', 'Kamar Mandi Dalam', 'Dapur', 'Parkir'],
            ],
        ];

        $renames = array_flip($this->legacyTitles);

        foreach ($listings as $data) {
            $facilities = $data['facilities'];
            unset($data['facilities']);

            $attributes = array_merge($data, [
                'owner_id' => $owner->id,
                'is_available' => true,
            ]);

            $kos = KosListing::where('title', $data['title'])->first();

            if (! $kos && isset($renames[$data['title']])) {
                $kos = KosListing::where('owner_id', $owner->id)
                    ->where('title', $renames[$data['title']])
                    ->first();
            }

            if ($kos) {
                $kos->update($attributes);
            } else {
                $kos = KosListing::create($attributes);
            }

            foreach ($facilities as $facilityName) {
                KosFacility::firstOrCreate(
                    ['kos_id' => $kos->id, 'facility_name' => $facilityName],
                    ['condition_status' => 'normal']
                );
            }

            // Buang fasilitas lama yang tidak lagi menjadi bagian dari listing demo,
            // misalnya sisa seeder sebelum listing diganti dengan data kos nyata.
            KosFacility::where('kos_id', $kos->id)
                ->whereNotIn('facility_name', $facilities)
                ->get()
                ->each(function (KosFacility $facility) {
                    KosConditionUpdate::where('kos_id', $facility->kos_id)
                        ->where('subject_type', $facility->getMorphClass())
                        ->where('subject_id', $facility->id)
                        ->delete();

                    $facility->delete();
                });
        }
    }
}
