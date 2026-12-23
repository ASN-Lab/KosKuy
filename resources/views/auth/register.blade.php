@extends('layouts.guest')

@section('title', 'Daftar | KosKuy')
@section('meta_description', 'Buat akun KosKuy untuk mengelola listing kos dan barang thrift kamu.')

@section('form')

    <div>
        <span class="eyebrow">Mulai gratis, tanpa ribet</span>
        <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-ink-900 sm:text-[34px]">Buat akun KosKuy</h1>
        <p class="mt-2.5 text-sm leading-relaxed text-ink-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">Masuk di sini</a>
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5" x-data="{ role: '{{ old('role', 'student') }}' }">
        @csrf

        <fieldset>
            <legend class="field-label">Saya daftar sebagai</legend>

            @php
                $roles = [
                    'student' => [
                        'label' => 'Mahasiswa',
                        'description' => 'Cari kos & thrift',
                        'icon' => 'academic-cap',
                    ],
                    'owner' => [
                        'label' => 'Pemilik kos',
                        'description' => 'Pasang listing kos',
                        'icon' => 'building-office-2',
                    ],
                    'seller' => [
                        'label' => 'Penjual thrift',
                        'description' => 'Jual barang bekas',
                        'icon' => 'shopping-bag',
                    ],
                ];
            @endphp

            <div class="grid gap-2.5 sm:grid-cols-3">
                @foreach ($roles as $value => $role)
                    <label class="group relative cursor-pointer">
                        <input
                            type="radio"
                            name="role"
                            value="{{ $value }}"
                            x-model="role"
                            @checked(old('role', 'student') === $value)
                            class="peer sr-only"
                        >
                        <span class="flex h-full flex-col gap-2 rounded-2xl border border-ink-200 bg-white p-3.5 transition hover:border-brand-300 hover:bg-brand-50/40 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:ring-4 peer-checked:ring-brand-500/12">
                            <span class="grid size-9 place-items-center rounded-xl bg-ink-100 text-ink-600 transition group-has-[:checked]:bg-brand-600 group-has-[:checked]:text-white">
                                <x-ui.icon :name="$role['icon']" class="size-4.5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-ink-900">{{ $role['label'] }}</span>
                                <span class="mt-0.5 block text-[11px] leading-snug text-ink-500">{{ $role['description'] }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('role')
                <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </fieldset>

        <div>
            <label for="name" class="field-label">Nama lengkap</label>
            <div class="relative">
                <x-ui.icon name="users" class="field-icon" />
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    placeholder="Nama sesuai identitas"
                    class="field field-with-icon @error('name') !border-rose-400 !ring-rose-500/15 @enderror"
                >
            </div>
            @error('name')
                <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="register-email" class="field-label">Email</label>
            <div class="relative">
                <x-ui.icon name="envelope" class="field-icon" />
                <input
                    id="register-email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="nama@kampus.ac.id"
                    class="field field-with-icon @error('email') !border-rose-400 !ring-rose-500/15 @enderror"
                >
            </div>
            @error('email')
                <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="field-label">Nomor WhatsApp</label>
            <div class="relative">
                <x-ui.icon name="chat-bubble-oval-left" class="field-icon" />
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    inputmode="tel"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                    class="field field-with-icon @error('phone') !border-rose-400 !ring-rose-500/15 @enderror"
                >
            </div>
            @error('phone')
                <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
            @enderror
            <p class="mt-1.5 text-xs leading-relaxed text-ink-500">Nomor ini hanya dilihat pengguna yang tertarik dengan listingmu.</p>
        </div>

        <div x-show="role !== 'student'" x-cloak class="space-y-4 rounded-2xl border border-ink-200 bg-ink-50/70 p-4">
            <div>
                <p class="text-sm font-bold text-ink-800">Info pembayaran</p>
                <p class="mt-0.5 text-xs leading-relaxed text-ink-500">Dipakai untuk menerima transfer dari pembeli atau penyewa.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="bank_name" class="field-label">Nama Bank / E-Wallet</label>
                    <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="BCA / BRI / DANA / OVO"
                        class="field @error('bank_name') !border-rose-400 @enderror">
                    @error('bank_name')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="bank_number" class="field-label">Nomor Rekening / Akun</label>
                    <input id="bank_number" type="text" name="bank_number" value="{{ old('bank_number') }}" placeholder="1234567890"
                        class="field @error('bank_number') !border-rose-400 @enderror">
                    @error('bank_number')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="bank_holder" class="field-label">Atas Nama</label>
                <input id="bank_holder" type="text" name="bank_holder" value="{{ old('bank_holder') }}" placeholder="Nama pemilik rekening"
                    class="field @error('bank_holder') !border-rose-400 @enderror">
                @error('bank_holder')<p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div x-data="{ show: false }">
                <label for="register-password" class="field-label">Password</label>
                <div class="relative">
                    <x-ui.icon name="key" class="field-icon" />
                    <input
                        id="register-password"
                        :type="show ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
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
                @error('password')
                    <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="field-label">Ulangi password</label>
                <div class="relative">
                    <x-ui.icon name="shield-check" class="field-icon" />
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ketik ulang password"
                        class="field field-with-icon"
                    >
                </div>
            </div>
        </div>

        <label class="flex cursor-pointer items-start gap-2.5">
            <input
                type="checkbox"
                name="terms"
                value="1"
                @checked(old('terms'))
                required
                class="checkbox mt-0.5"
            >
            <span class="text-sm leading-relaxed text-ink-600">
                Saya menyetujui
                <a href="{{ route('home') }}#legal" class="font-semibold text-brand-700 hover:underline">Syarat &amp; Ketentuan</a>
                serta
                <a href="{{ route('home') }}#legal" class="font-semibold text-brand-700 hover:underline">Kebijakan Privasi</a>
                KosKuy.
            </span>
        </label>
        @error('terms')
            <p class="-mt-3 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-lg btn-primary w-full">
            Daftar sekarang
            <x-ui.icon name="rocket-launch" class="size-4.5" />
        </button>

        <p class="text-center text-xs leading-relaxed text-ink-500">
            Kamu bisa langsung mengelola listing setelah mendaftar.
        </p>
    </form>

@endsection
