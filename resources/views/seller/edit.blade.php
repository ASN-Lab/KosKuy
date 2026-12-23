@extends('layouts.app')

@section('title', 'Edit Barang Thrift | KosKuy')
@section('meta_description', 'Perbarui informasi barang thrift yang kamu jual di KosKuy.')

@section('content')
    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-8 sm:py-10">
            <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-600 transition hover:text-accent-700">
                <x-ui.icon name="chevron-left" class="size-4" />
                Kembali ke dashboard
            </a>
            <div class="mt-4">
                <span class="eyebrow text-accent-700">Barang thrift</span>
                <h1 class="heading-lg mt-2">Edit barang thrift</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                    Perbarui detail barang agar pembeli mendapat informasi yang akurat.
                </p>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-6">
                @csrf
                @method('PUT')

                <div class="card space-y-5 p-6 sm:p-8">
                    <div>
                        <h2 class="text-base font-extrabold text-ink-900">Detail barang</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Nama, deskripsi, dan kondisi barang.</p>
                    </div>

                    <div>
                        <label for="title" class="field-label">Nama barang</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $product->title) }}" class="field w-full @error('title') !border-rose-400 !ring-rose-500/15 @enderror" required>
                        @error('title')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="field h-auto py-3 @error('description') !border-rose-400 !ring-rose-500/15 @enderror" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="price" class="field-label">Harga</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-sm font-semibold text-ink-500">Rp</span>
                                <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" class="field w-full pl-11 @error('price') !border-rose-400 !ring-rose-500/15 @enderror" required>
                            </div>
                            @error('price')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="category_id" class="field-label">Kategori</label>
                            <select id="category_id" name="category_id" class="field w-full @error('category_id') !border-rose-400 !ring-rose-500/15 @enderror" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected((int) old('category_id', $product->category_id) === $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="condition_status" class="field-label">Kondisi</label>
                        <input id="condition_status" type="text" name="condition_status" value="{{ old('condition_status', $product->condition_status) }}" placeholder="Contoh: Bekas layak pakai" class="field w-full @error('condition_status') !border-rose-400 !ring-rose-500/15 @enderror" required>
                        @error('condition_status')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="card space-y-5 p-6 sm:p-8">
                    <div>
                        <h2 class="text-base font-extrabold text-ink-900">Foto barang</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Tambahkan foto baru jika perlu.</p>
                    </div>

                    <div>
                        <label for="images" class="field-label">Tambah foto <span class="font-normal text-ink-500">(opsional)</span></label>
                        <input id="images" type="file" name="images[]" multiple accept="image/*" class="field h-auto py-2.5 text-[13px] @error('images.*') !border-rose-400 !ring-rose-500/15 @enderror">
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-500">Foto lama tetap tersimpan. Format JPG, PNG, atau WEBP, maksimal 2 MB per foto.</p>
                        @error('images.*')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('seller.dashboard') }}" class="btn btn-md btn-outline">Batal</a>
                    <button type="submit" class="btn btn-md btn-primary">
                        <x-ui.icon name="check" class="size-4" />
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
