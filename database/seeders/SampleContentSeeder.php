<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\KosListing;
use App\Models\ThriftProduct;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        if (KosListing::count() > 0 || ThriftProduct::count() > 0) return;
        $user = User::first();
        if (!$user) return;

        // 1. Create Categories
        $categories = ['Buku', 'Elektronik', 'Pakaian', 'Furnitur', 'Alat Tulis'];
        foreach ($categories as $name) {
            Category::updateOrCreate(['name' => $name, 'slug' => \Illuminate\Support\Str::slug($name)]);
        }

        // 2. Create Kos Listings
        for ($i = 1; $i <= 3; $i++) {
            KosListing::create([
                'owner_id' => $user->id,
                'title' => "Kos Contoh $i - Dekat Kampus",
                'description' => "Kos nyaman dengan fasilitas lengkap dekat dengan area kampus.",
                'price_per_month' => 500000 + ($i * 100000),
                'gender_type' => ['putra', 'putri', 'campur'][array_rand(['putra', 'putri', 'campur'])],
                'is_available' => true,
                'address' => "Jalan Contoh No. $i, Magelang",
                'latitude' => -7.47,
                'longitude' => 110.21,
            ]);
        }

        // 3. Create Thrift Products
        $cat = Category::first();
        for ($i = 1; $i <= 4; $i++) {
            ThriftProduct::create([
                'seller_id' => $user->id,
                'category_id' => $cat->id,
                'title' => "Barang Bekas Contoh $i",
                'description' => "Kondisi masih bagus dan layak pakai.",
                'price' => 25000 + ($i * 5000),
                'condition_status' => 'baik',
                'is_sold' => false,
            ]);
        }
    }
}
