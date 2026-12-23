<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ThriftProduct;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Barang thrift dari akun penjual demo (Nadia, mahasiswa yang sedang bersiap
 * pindah kos). Produk berstatus terjual dipakai untuk riwayat pembelian akun
 * mahasiswa demo (Rangga).
 */
class ThriftProductSeeder extends Seeder
{
    /**
     * Perbaikan judul produk lama yang salah ketik di seeder sebelumnya.
     *
     * @var array<string, string>
     */
    private array $legacyTitles = [
        'Kipas Angi Mini Meja' => 'Kipas Angin Meja Mini',
    ];

    public function run(): void
    {
        $seller = User::where('email', 'seller@koskuy.id')->first();
        $buyer = User::where('email', 'mahasiswa@koskuy.id')->first();

        if (! $seller) {
            return;
        }

        $products = [
            [
                'title' => 'Buku Pemrograman Python',
                'description' => 'Buku bekas pakai kuliah, halaman lengkap dan tidak ada yang sobek. Cocok untuk mahasiswa yang baru belajar Python.',
                'price' => 75000,
                'condition_status' => '90% layak pakai',
                'category' => 'Buku',
                'is_sold' => false,
            ],
            [
                'title' => 'Kipas Angin Meja Mini',
                'description' => 'Kipas angin meja kecil, masih dingin dan normal. Dijual karena pindah kos dan barang bawaan sudah terlalu banyak.',
                'price' => 120000,
                'condition_status' => '85% layak pakai',
                'category' => 'Elektronik',
                'is_sold' => true,
            ],
            [
                'title' => 'Kursi Lipat Mahasiswa',
                'description' => 'Kursi lipat kuat, sedikit cat terkelupas di bagian kaki. Praktis untuk kamar kos yang sempit.',
                'price' => 95000,
                'condition_status' => '80% layak pakai',
                'category' => 'Furnitur',
                'is_sold' => false,
            ],
            [
                'title' => 'Lemari Plastik 3 Pintu',
                'description' => 'Lemari plastik tiga pintu, kuat, hanya ada sedikit bekas goresan. Dijual karena pindah kos.',
                'price' => 175000,
                'condition_status' => '80% layak pakai',
                'category' => 'Furnitur',
                'is_sold' => false,
            ],
            [
                'title' => 'Rak Buku Kayu',
                'description' => 'Rak buku kayu dua tingkat, kokoh dan mudah dibongkar pasang. Muat banyak buku kuliah.',
                'price' => 85000,
                'condition_status' => '85% layak pakai',
                'category' => 'Furnitur',
                'is_sold' => false,
            ],
            [
                'title' => 'Setrika Listrik',
                'description' => 'Setrika listrik normal dan panasnya stabil. Dijual karena sudah beli setrika baru.',
                'price' => 60000,
                'condition_status' => '85% layak pakai',
                'category' => 'Elektronik',
                'is_sold' => true,
            ],
        ];

        $renames = array_flip($this->legacyTitles);

        foreach ($products as $data) {
            $category = Category::where('name', $data['category'])->first();

            if (! $category) {
                continue;
            }

            $product = ThriftProduct::where('title', $data['title'])->first();

            if (! $product && isset($renames[$data['title']])) {
                $product = ThriftProduct::where('title', $renames[$data['title']])->first();
            }

            $attributes = [
                'seller_id' => $seller->id,
                'buyer_id' => $data['is_sold'] ? $buyer?->id : null,
                'category_id' => $category->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'price' => $data['price'],
                'condition_status' => $data['condition_status'],
                'is_sold' => $data['is_sold'],
            ];

            if ($product) {
                $product->update($attributes);
            } else {
                ThriftProduct::create($attributes);
            }
        }
    }
}
