@extends('layouts.app')

@section('title', 'Tambah Listing Kos | KosKuy')
@section('meta_description', 'Pasang listing kos baru di KosKuy: foto, harga, jenis kamar, dan fasilitas.')

@section('content')
    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-8 sm:py-10">
            <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-600 transition hover:text-brand-700">
                <x-ui.icon name="chevron-left" class="size-4" />
                Kembali ke dashboard
            </a>
            <div class="mt-4">
                <span class="eyebrow">Listing kos</span>
                <h1 class="heading-lg mt-2">Tambah listing kos</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                    Isi informasi kos selengkap mungkin agar mahasiswa mudah menemukan dan menghubungimu.
                </p>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            <form action="{{ route('owner.kos.store') }}" method="POST" enctype="multipart/form-data" class="mx-auto max-w-3xl space-y-6">
                @csrf

                <div class="card space-y-5 p-6 sm:p-8">
                    <div>
                        <h2 class="text-base font-extrabold text-ink-900">Informasi utama</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Nama, deskripsi, dan lokasi kos.</p>
                    </div>

                    <div>
                        <label for="title" class="field-label">Nama kos</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Kos Putri Melati" class="field w-full @error('title') !border-rose-400 !ring-rose-500/15 @enderror" required>
                        @error('title')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="field-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" placeholder="Ceritakan suasana kos, aturan, dan fasilitas yang didapat." class="field h-auto py-3 @error('description') !border-rose-400 !ring-rose-500/15 @enderror" required>{{ old('description') }}</textarea>
                        @error('description')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="address" class="field-label">Alamat</label>
                        <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Nama jalan, kelurahan, kecamatan, kota" class="field w-full @error('address') !border-rose-400 !ring-rose-500/15 @enderror" required>
                        @error('address')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="card space-y-5 p-6 sm:p-8">
                    <div>
                        <h2 class="text-base font-extrabold text-ink-900">Harga &amp; fasilitas</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Tentukan harga bulanan, jenis kos, dan fasilitas.</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="price_per_month" class="field-label">Harga per bulan</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-sm font-semibold text-ink-500">Rp</span>
                                <input id="price_per_month" type="number" name="price_per_month" value="{{ old('price_per_month') }}" min="0" step="50000" placeholder="800000" class="field w-full pl-11 @error('price_per_month') !border-rose-400 !ring-rose-500/15 @enderror" required>
                            </div>
                            @error('price_per_month')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="gender_type" class="field-label">Jenis kos</label>
                            <select id="gender_type" name="gender_type" class="field w-full @error('gender_type') !border-rose-400 !ring-rose-500/15 @enderror">
                                @foreach (['putra' => 'Putra', 'putri' => 'Putri', 'campur' => 'Campur'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('gender_type', 'putra') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('gender_type')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="facilities" class="field-label">Fasilitas</label>
                        <input id="facilities" type="text" name="facilities" value="{{ old('facilities') }}" placeholder="AC, Kamar Mandi Dalam, WiFi, Parkir Motor" class="field w-full @error('facilities') !border-rose-400 !ring-rose-500/15 @enderror">
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-500">Pisahkan dengan koma. Contoh: AC, Kamar Mandi Dalam, WiFi, Parkir Motor.</p>
                        @error('facilities')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="card space-y-5 p-6 sm:p-8">
                    <div>
                        <h2 class="text-base font-extrabold text-ink-900">Foto &amp; ketersediaan</h2>
                        <p class="mt-0.5 text-xs text-ink-500">Listing dengan foto asli lebih cepat dipercaya.</p>
                    </div>

                    <div>
                        <label for="images" class="field-label">Foto kos</label>
                        <input id="images" type="file" name="images[]" multiple accept="image/*" class="field h-auto py-2.5 text-[13px] @error('images.*') !border-rose-400 !ring-rose-500/15 @enderror">
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-500">Format JPG, PNG, atau WEBP. Maksimal 2 MB per foto. Bisa pilih beberapa foto sekaligus.</p>
                        @error('images.*')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-ink-100 bg-ink-50/60 p-4 transition hover:border-brand-200">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', true)) class="checkbox mt-0.5">
                        <span>
                            <span class="block text-sm font-bold text-ink-800">Tersedia untuk disewa</span>
                            <span class="mt-0.5 block text-xs leading-relaxed text-ink-500">Hilangkan centang jika semua kamar sedang penuh.</span>
                        </span>
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('owner.dashboard') }}" class="btn btn-md btn-outline">Batal</a>
                    <button type="submit" class="btn btn-md btn-primary">
                        <x-ui.icon name="check" class="size-4" />
                        Simpan listing
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
