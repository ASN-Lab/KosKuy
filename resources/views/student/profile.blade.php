@extends('layouts.app')

@section('title', 'Profil Saya | KosKuy')
@section('meta_description', 'Perbarui nama, nomor WhatsApp, dan password akun KosKuy kamu.')

@section('content')
    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-9 sm:py-11">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="eyebrow">Akun</span>
                    <h1 class="heading-lg mt-2">Profil saya</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                        Data ini dipakai untuk komunikasi seputar listing dan transaksi kamu.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}" class="btn btn-md btn-outline self-start sm:self-auto">
                    <x-ui.icon name="chevron-left" class="size-4" />
                    Kembali ke dashboard
                </a>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-8">

                <form method="POST" action="{{ route('profile.update') }}" class="card space-y-5 p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="field-label">Nama lengkap</label>
                        <div class="relative">
                            <x-ui.icon name="users" class="field-icon" />
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                autocomplete="name"
                                required
                                @error('name') aria-invalid="true" @enderror
                                class="field field-with-icon @error('name') !border-rose-400 !ring-rose-500/15 @enderror"
                            >
                        </div>
                        @error('name')
                            <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profile-email" class="field-label">Email</label>
                        <div class="relative">
                            <x-ui.icon name="envelope" class="field-icon" />
                            <input id="profile-email" type="email" value="{{ $user->email }}" class="field field-with-icon" disabled>
                        </div>
                        <p class="mt-1.5 text-xs text-ink-500">Email tidak bisa diubah dari halaman ini.</p>
                    </div>

                    <div>
                        <label for="phone" class="field-label">Nomor WhatsApp</label>
                        <div class="relative">
                            <x-ui.icon name="chat-bubble-oval-left" class="field-icon" />
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="08xxxxxxxxxx"
                                @error('phone') aria-invalid="true" @enderror
                                class="field field-with-icon @error('phone') !border-rose-400 !ring-rose-500/15 @enderror"
                            >
                        </div>
                        @error('phone')
                            <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <label for="profile-password" class="field-label">Password baru</label>
                        <div class="relative">
                            <x-ui.icon name="key" class="field-icon" />
                            <input
                                id="profile-password"
                                :type="show ? 'text' : 'password'"
                                name="password"
                                autocomplete="new-password"
                                placeholder="Kosongkan jika tidak diubah"
                                @error('password') aria-invalid="true" @enderror
                                class="field field-with-icon pr-12 @error('password') !border-rose-400 !ring-rose-500/15 @enderror"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute top-1/2 right-3 -translate-y-1/2 rounded-lg p-1.5 text-ink-500 transition hover:bg-ink-100 hover:text-ink-700"
                                :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                            >
                                <x-ui.icon name="eye" class="size-4.5" x-show="!show" />
                                <x-ui.icon name="eye-slash" class="size-4.5" x-cloak x-show="show" />
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-ink-500">Minimal 6 karakter. Isi hanya jika ingin mengganti password.</p>
                        @error('password')
                            <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-2 border-t border-ink-100 pt-5">
                        <button type="submit" class="btn btn-md btn-primary">
                            <x-ui.icon name="check" class="size-4" />
                            Simpan perubahan
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-md btn-ghost">Batal</a>
                    </div>
                </form>

                <aside class="space-y-4">
                    <div class="card p-5">
                        <div class="flex items-center gap-3">
                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-extrabold text-brand-700">
                                {{ initials($user->name) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-ink-900">{{ $user->name }}</p>
                                <p class="mt-0.5 truncate text-xs text-ink-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-ink-50 p-5">
                        <p class="flex items-start gap-2.5 text-[13px] leading-relaxed text-ink-600">
                            <x-ui.icon name="shield-check" class="mt-0.5 size-4 shrink-0 text-brand-700" />
                            <span>Nomor WhatsApp hanya ditampilkan ke pengguna yang tertarik dengan listingmu.</span>
                        </p>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
