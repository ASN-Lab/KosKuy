@extends('layouts.app')

@section('title', 'Dashboard Penjual | KosKuy')
@section('meta_description', 'Kelola barang thrift, pantau penjualan, dan tambah produk baru di dashboard penjual KosKuy.')

@section('content')
    <div x-data="{ openAdd: {{ $errors->any() ? 'true' : 'false' }} }" @keydown.escape.window="openAdd = false">

        {{-- Header --}}
        <section class="border-b border-ink-100 bg-white">
            <div class="container-page py-9 sm:py-11">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="badge-accent">
                            <x-ui.icon name="shopping-bag" class="size-3.5" />
                            Dashboard penjual
                        </span>
                        <h1 class="heading-lg mt-3">Barang thrift kamu</h1>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                            Kelola barang bekas, tandai yang sudah terjual, dan tambah produk baru.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="openAdd = true" class="btn btn-md btn-primary">
                            <x-ui.icon name="plus-circle" class="size-4" />
                            Tambah barang
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-md btn-ghost">
                                <x-ui.icon name="arrow-path" class="size-4" />
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-tight">
            <div class="container-page space-y-8">

                {{-- Statistik --}}
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="card p-5">
                        <span class="grid size-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                            <x-ui.icon name="tag" class="size-5" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $stats['total_products'] }}</p>
                        <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Total barang</p>
                    </div>

                    <div class="card p-5">
                        <span class="grid size-10 place-items-center rounded-xl bg-brand-50 text-brand-700">
                            <x-ui.icon name="check-badge" class="size-5" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $stats['total_sold'] }}</p>
                        <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Terjual</p>
                    </div>

                    <div class="card p-5">
                        <span class="grid size-10 place-items-center rounded-xl bg-sun-50 text-sun-700">
                            <x-ui.icon name="banknotes" class="size-5" />
                        </span>
                        <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ rupiah($stats['total_revenue']) }}</p>
                        <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Total pendapatan</p>
                    </div>
                </div>

                {{-- Produk --}}
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-4 p-6">
                        <div>
                            <h2 class="text-lg font-extrabold text-ink-900">Produk saya</h2>
                            <p class="mt-0.5 text-xs text-ink-500">Barang tampil di katalog thrift setelah ditambahkan.</p>
                        </div>
                        <span class="badge-ink">{{ $products->count() }} barang</span>
                    </div>

                    @if ($products->isEmpty())
                        <div class="border-t border-ink-100 p-6">
                            @include('partials.empty-state', [
                                'icon' => 'tag',
                                'title' => 'Belum ada barang thrift',
                                'description' => 'Upload barang bekasmu dan jangkau pembeli terdekat.',
                                'actionLabel' => 'Lihat katalog thrift',
                                'actionHref' => route('thrift.index'),
                            ])
                        </div>
                    @else
                        <div class="overflow-x-auto border-t border-ink-100">
                            <table class="w-full min-w-[680px] text-sm">
                                <thead class="bg-ink-50 text-left text-[11px] font-bold tracking-wider text-ink-500 uppercase">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Produk</th>
                                        <th scope="col" class="px-4 py-3">Harga</th>
                                        <th scope="col" class="px-4 py-3">Status</th>
                                        <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-ink-100">
                                    @foreach ($products as $product)
                                        @php $image = listingImage($product); @endphp
                                        <tr class="transition hover:bg-ink-50/60">
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-3.5">
                                                    <span class="media size-12 shrink-0 rounded-xl">
                                                        @if ($image)
                                                            <img src="{{ $image }}" alt="{{ $product->title }}" class="media-img" loading="lazy">
                                                        @else
                                                            <span class="grid size-full place-items-center bg-accent-50 text-accent-500">
                                                                <x-ui.icon :name="categoryIcon($product->category)" class="size-5" />
                                                            </span>
                                                        @endif
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="line-clamp-1 font-bold text-ink-900">{{ $product->title }}</p>
                                                        <p class="mt-0.5 text-xs text-ink-500">{{ $product->category?->name ?? 'Tanpa kategori' }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 font-semibold whitespace-nowrap text-ink-800">{{ rupiah($product->price) }}</td>
                                            <td class="px-4 py-4">
                                                <span class="badge {{ $product->is_sold ? 'bg-ink-100 text-ink-500 ring-1 ring-ink-200' : 'bg-accent-50 text-accent-700 ring-1 ring-accent-100' }}">
                                                    {{ $product->is_sold ? 'Terjual' : 'Aktif' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <form action="{{ route('seller.products.toggle', $product->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-ghost">
                                                            {{ $product->is_sold ? 'Aktifkan' : 'Tandai terjual' }}
                                                        </button>
                                                    </form>
                                                    <a href="{{ route('seller.products.edit', $product->id) }}" class="btn btn-sm btn-ghost">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini? Tindakan ini tidak bisa dibatalkan.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Modal tambah barang --}}
        <div
            x-show="openAdd"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink-950/50 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="add-product-title"
            @click.self="openAdd = false"
        >
            <div class="card max-h-[90vh] w-full max-w-lg overflow-y-auto p-6" @click.stop>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="add-product-title" class="text-lg font-extrabold text-ink-900">Tambah barang thrift</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Isi data barang dengan jujur agar pembeli percaya.</p>
                    </div>
                    <button type="button" @click="openAdd = false" class="grid size-9 shrink-0 place-items-center rounded-xl text-ink-500 transition hover:bg-ink-100 hover:text-ink-800" aria-label="Tutup form tambah barang">
                        <x-ui.icon name="x-mark" class="size-4.5" />
                    </button>
                </div>

                <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="add-title" class="field-label">Nama barang</label>
                        <input id="add-title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Kipas angin meja" class="field w-full @error('title') !border-rose-400 @enderror" required>
                        @error('title')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="add-description" class="field-label">Deskripsi</label>
                        <textarea id="add-description" name="description" rows="3" placeholder="Kondisi, kelengkapan, alasan dijual…" class="field h-auto py-3 @error('description') !border-rose-400 @enderror" required>{{ old('description') }}</textarea>
                        @error('description')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="add-price" class="field-label">Harga</label>
                            <input id="add-price" type="number" name="price" value="{{ old('price') }}" min="0" placeholder="150000" class="field w-full @error('price') !border-rose-400 @enderror" required>
                            @error('price')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="add-category" class="field-label">Kategori</label>
                            <select id="add-category" name="category_id" class="field w-full @error('category_id') !border-rose-400 @enderror" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected((int) old('category_id') === $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="add-condition" class="field-label">Kondisi</label>
                        <input id="add-condition" type="text" name="condition_status" value="{{ old('condition_status') }}" placeholder="Contoh: Bekas layak pakai" class="field w-full @error('condition_status') !border-rose-400 @enderror" required>
                        @error('condition_status')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="add-images" class="field-label">Foto barang</label>
                        <input id="add-images" type="file" name="images[]" multiple accept="image/*" class="field h-auto py-2.5 text-[13px] @error('images.*') !border-rose-400 @enderror">
                        <p class="mt-1.5 text-xs text-ink-500">JPG, PNG, atau WEBP. Maksimal 2 MB per foto.</p>
                        @error('images.*')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openAdd = false" class="btn btn-md btn-outline">Batal</button>
                        <button type="submit" class="btn btn-md btn-primary">Simpan barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
