<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // === 1. Buat User 4 Akun Demo ===
        $admin = User::updateOrCreate(
            ['email' => 'admin@koskuy.web.id'],
            [
                'name' => 'Admin',
                'role' => 'admin',
                'password' => bcrypt('password12'),
                'email_verified_at' => now(),
            ]
        );

        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@koskuy.id'],
            [
                'name' => 'Rangga Pratama',
                'role' => 'mahasiswa',
                'password' => bcrypt('mahasiswa123'),
                'email_verified_at' => now(),
            ]
        );

        $owner = User::updateOrCreate(
            ['email' => 'owner@koskuy.id'],
            [
                'name' => 'Hendra Wijaya',
                'role' => 'owner',
                'password' => bcrypt('owner123'),
                'email_verified_at' => now(),
            ]
        );

        $seller = User::updateOrCreate(
            ['email' => 'seller@koskuy.id'],
            [
                'name' => 'Nadia Puspitasari',
                'role' => 'seller',
                'password' => bcrypt('seller123'),
                'email_verified_at' => now(),
            ]
        );

        // === 2. Buat Category (kalau masih kosong) ===
        $categories = ['Kamar', 'Studio', 'Apartemen', 'Kosan Termurah', 'Kosan Mewah'];
        foreach ($categories as $name) {
            Category::updateOrCreate(['name' => $name, 'slug' => Str::slug($name)]);
        }

        // === 3. Buat Kos Listings (untuk Owner & Mahasiswa) ===
        $ownerUser = User::where('email', 'owner@koskuy.id')->first();
        $mahasiswaUser = User::where('email', 'mahasiswa@koskuy.id')->first();

        if ($ownerUser) {
            for ($i = 1; $i <= 3; $i++) {
                KosListing::updateOrCreate(
                    ['title' => "Kos Premium Magelang $i"],
                    [
                        'owner_id' => $ownerUser->id,
                        'title' => "Kos Premium Magelang $i",
                        'description' => "Kosan nyaman dekat pusat kampus dengan fasilitas lengkap.",
                        'price_per_month' => 500000 + ($i * 100000),
                        'gender_type' => ['putra', 'putri', 'campur'][$i - 1],
                        'is_available' => true,
                        'address' => "Jalan Merdeka No. $i, Magelang",
                        'latitude' => -7.47 + ($i * 0.001),
                        'longitude' => 110.21 + ($i * 0.001),
                    ]
                );
            }
        }

        // === 4. Buat Thrift Products (untuk Seller) ===
        $sellerUser = User::where('email', 'seller@koskuy.id')->first();
        $cat = Category::first();

        if ($sellerUser && $cat) {
            for ($i = 1; $i <= 5; $i++) {
                ThriftProduct::updateOrCreate(
                    ['title' => "Barang Bekas Demo $i"],
                    [
                        'seller_id' => $sellerUser->id,
                        'category_id' => $cat->id,
                        'title' => "Barang Bekas Demo $i",
                        'description' => "Barang bekas masih bagus dan layak pakai.",
                        'price' => 20000 + ($i * 2000),
                        'condition_status' => 'baik',
                        'is_sold' => false,
                    ]
                );
            }
        }

        // === 5. Log buat tau berhasil ===
        \Log::info('Demo accounts seeder finished - 4 accounts + sample data ensured');
    }
}