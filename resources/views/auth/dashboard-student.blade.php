@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa | KosKuy')
@section('meta_description', 'Kelola booking kos dan riwayat pembelian barang thrift kamu di KosKuy.')

@section('content')
    @php
        $user = auth()->user();
        $bookingCount = $user->bookings()->count();
        $purchaseCount = $user->purchases()->count();
        $activeBooking = $user->bookings()
            ->with(['kos', 'payment'])
            ->where('status', 'confirmed')
            ->whereDate('booking_date', '<=', now()->toDateString())
            ->orderByDesc('booking_date')
            ->first();
        $activeMonths = null;
        if ($activeBooking && $activeBooking->booking_date) {
            $activeStart = \Illuminate\Support\Carbon::parse($activeBooking->booking_date)->startOfDay();
            $activeMonths = $activeStart->isPast() ? (int) floor($activeStart->diffInMonths(now())) : null;
        }
        $activePaymentMeta = [
            'unpaid' => ['label' => 'Belum dibayar', 'class' => 'badge-ink'],
            'pending_verification' => ['label' => 'Menunggu verifikasi', 'class' => 'badge-sun'],
            'pending_pickup' => ['label' => 'Menunggu diambil', 'class' => 'badge-brand'],
            'paid' => ['label' => 'Lunas', 'class' => 'badge-brand'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'badge-rose'],
        ];
    @endphp

    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-9 sm:py-11">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-brand-50 font-display text-lg font-extrabold text-brand-700">
                        {{ initials($user->name) }}
                    </span>
                    <div>
                        <span class="badge-brand">Mahasiswa / Pencari Kos</span>
                        <h1 class="heading-md mt-2.5">Halo, {{ \Illuminate\Support\Str::before($user->name, ' ') }}</h1>
                        <p class="mt-1 text-sm text-ink-500">Pantau booking kos dan belanja thrift kamu dari satu tempat.</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('kos.index') }}" class="btn btn-md btn-outline">
                        <x-ui.icon name="magnifying-glass" class="size-4" />
                        Cari kos
                    </a>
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

            {{-- Ringkasan --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <a href="{{ route('my-bookings') }}" class="card card-hover block p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-brand-50 text-brand-700">
                            <x-ui.icon name="building-office-2" class="size-5" />
                        </span>
                        <x-ui.icon name="arrow-up-right" class="size-4 text-ink-500" />
                    </div>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $bookingCount }}</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Booking kos</p>
                </a>

                <a href="{{ route('my-purchases') }}" class="card card-hover block p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                            <x-ui.icon name="tag" class="size-5" />
                        </span>
                        <x-ui.icon name="arrow-up-right" class="size-4 text-ink-500" />
                    </div>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $purchaseCount }}</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Barang thrift dibeli</p>
                </a>

                <a href="{{ route('messages.index') }}" class="card card-hover block p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-sun-50 text-sun-700">
                            <x-ui.icon name="chat-bubble-oval-left" class="size-5" />
                        </span>
                        <x-ui.icon name="arrow-up-right" class="size-4 text-ink-500" />
                    </div>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">Chat</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Pesan dengan pemilik & penjual</p>
                </a>
            </div>

            {{-- Kos aktif --}}
            @if ($activeBooking && $activeBooking->kos)
                @php
                    $activePayment = $activeBooking->payment;
                    $activePaymentItem = $activePayment
                        ? ($activePaymentMeta[$activePayment->status] ?? ['label' => ucfirst($activePayment->status), 'class' => 'badge-ink'])
                        : null;
                @endphp
                <article class="card p-6">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                                <x-ui.icon name="building-office-2" class="size-5.5" />
                            </span>
                            <div>
                                <span class="eyebrow">Kos aktif</span>
                                <h2 class="mt-1 text-lg font-extrabold text-ink-900">{{ $activeBooking->kos->title }}</h2>
                                <p class="mt-1 text-sm text-ink-500">{{ $activeBooking->kos->address }}</p>
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    <span class="badge-brand">
                                        <x-ui.icon name="calendar-days" class="size-3.5" />
                                        {{ $activeMonths !== null && $activeMonths >= 1 ? 'Sudah ' . $activeMonths . ' bulan tinggal' : 'Baru mulai tinggal' }}
                                    </span>
                                    @if ($activePaymentItem)
                                        <span class="{{ $activePaymentItem['class'] }}">Pembayaran: {{ $activePaymentItem['label'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('my-bookings') }}" class="btn btn-md btn-outline self-start sm:self-auto">
                            Lihat riwayat booking
                        </a>
                    </div>
                </article>
            @endif

            {{-- Menu utama --}}
            <div class="grid gap-6 md:grid-cols-2">
                <article class="card flex flex-col p-6 sm:p-7">
                    <span class="grid size-11 place-items-center rounded-xl bg-brand-50 text-brand-700">
                        <x-ui.icon name="building-office-2" class="size-5.5" />
                    </span>
                    <h2 class="mt-4 text-lg font-extrabold text-ink-900">Booking kos</h2>
                    <p class="mt-1.5 flex-1 text-sm leading-relaxed text-ink-600">
                        Cek status pengajuan sewa kamar kosmu: sedang diproses, dikonfirmasi, atau dibatalkan oleh pemilik.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="{{ route('my-bookings') }}" class="btn btn-md btn-primary">
                            Lihat riwayat booking
                        </a>
                        <a href="{{ route('kos.index') }}" class="btn btn-md btn-outline">
                            Jelajahi kos
                        </a>
                    </div>
                </article>

                <article class="card flex flex-col p-6 sm:p-7">
                    <span class="grid size-11 place-items-center rounded-xl bg-accent-50 text-accent-700">
                        <x-ui.icon name="tag" class="size-5.5" />
                    </span>
                    <h2 class="mt-4 text-lg font-extrabold text-ink-900">Belanja thrift</h2>
                    <p class="mt-1.5 flex-1 text-sm leading-relaxed text-ink-600">
                        Lihat barang bekas berkualitas yang sudah kamu pesan dari penjual, lengkap dengan status pesanannya.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        <a href="{{ route('my-purchases') }}" class="btn btn-md btn-primary">
                            Lihat riwayat belanja
                        </a>
                        <a href="{{ route('thrift.index') }}" class="btn btn-md btn-outline">
                            Katalog thrift
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection
