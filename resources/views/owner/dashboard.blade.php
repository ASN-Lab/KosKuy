@extends('layouts.app')

@section('title', 'Dashboard Pemilik Kos | KosKuy')
@section('meta_description', 'Pantau listing kos, ketersediaan kamar, dan status booking di dashboard pemilik KosKuy.')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'Menunggu',
            'confirmed' => 'Dikonfirmasi',
            'canceled' => 'Dibatalkan',
        ];
        $statusTones = [
            'pending' => 'badge-sun',
            'confirmed' => 'badge-brand',
            'canceled' => 'badge-rose',
        ];
    @endphp

    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-9 sm:py-11">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="badge-brand">
                        <x-ui.icon name="building-office-2" class="size-3.5" />
                        Dashboard pemilik
                    </span>
                    <h1 class="heading-lg mt-3">Kelola kos kamu</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                        Pantau listing, ketersediaan kamar, dan status booking penyewa. Semua dari satu halaman.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('owner.kos.create') }}" class="btn btn-md btn-primary">
                        <x-ui.icon name="plus-circle" class="size-4" />
                        Tambah kos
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

            {{-- Statistik --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="card p-5">
                    <span class="grid size-10 place-items-center rounded-xl bg-brand-50 text-brand-700">
                        <x-ui.icon name="building-office-2" class="size-5" />
                    </span>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $kosListings->count() }}</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Total unit kos</p>
                </div>

                <div class="card p-5">
                    <span class="grid size-10 place-items-center rounded-xl bg-accent-50 text-accent-700">
                        <x-ui.icon name="calendar-days" class="size-5" />
                    </span>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $bookings->count() }}</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Total booking</p>
                </div>

                <div class="card p-5">
                    <span class="grid size-10 place-items-center rounded-xl bg-sun-50 text-sun-700">
                        <x-ui.icon name="clock" class="size-5" />
                    </span>
                    <p class="mt-4 font-display text-3xl font-extrabold text-ink-900">{{ $bookings->where('status', 'pending')->count() }}</p>
                    <p class="mt-0.5 text-[13px] font-semibold text-ink-500">Booking menunggu</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-12 lg:gap-8">

                {{-- Listing kos --}}
                <div class="lg:col-span-5">
                    <div class="card p-6">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-extrabold text-ink-900">Listing kos</h2>
                                <p class="mt-0.5 text-xs text-ink-500">Kelola unit dan pantau kondisinya.</p>
                            </div>
                            <span class="badge-ink">{{ $kosListings->count() }} unit</span>
                        </div>

                        @if ($kosListings->isEmpty())
                            <div class="mt-5 rounded-2xl border border-dashed border-ink-200 bg-ink-50/60 p-6 text-center">
                                <span class="mx-auto grid size-11 place-items-center rounded-xl bg-white text-brand-600 shadow-soft">
                                    <x-ui.icon name="building-office-2" class="size-5" />
                                </span>
                                <p class="mt-3 text-sm font-bold text-ink-900">Belum ada kos</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-500">Tambahkan kos pertamamu supaya bisa ditemukan mahasiswa.</p>
                                <a href="{{ route('owner.kos.create') }}" class="btn btn-sm btn-primary mt-4">Tambah kos</a>
                            </div>
                        @else
                            <ul class="mt-5 space-y-3">
                                @foreach ($kosListings as $kos)
                                    @php $image = listingImage($kos); @endphp
                                    <li class="rounded-2xl border border-ink-100 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/30">
                                        <div class="flex items-start gap-3.5">
                                            <span class="media h-16 w-20 shrink-0 rounded-xl">
                                                @if ($image)
                                                    <img src="{{ $image }}" alt="{{ $kos->title }}" class="media-img" loading="lazy">
                                                @else
                                                    <span class="grid h-full place-items-center bg-brand-50 text-brand-500">
                                                        <x-ui.icon name="building-office-2" class="size-5" />
                                                    </span>
                                                @endif
                                            </span>

                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-start justify-between gap-2">
                                                    <a href="{{ route('kos.show', $kos->id) }}" class="line-clamp-2 text-sm leading-snug font-bold text-ink-900 transition hover:text-brand-700">
                                                        {{ $kos->title }}
                                                    </a>
                                                    <span class="badge shrink-0 {{ $kos->is_available ? 'bg-accent-50 text-accent-700 ring-1 ring-accent-100' : 'bg-ink-100 text-ink-500 ring-1 ring-ink-200' }}">
                                                        {{ $kos->is_available ? 'Tersedia' : 'Penuh' }}
                                                    </span>
                                                </div>
                                                <p class="mt-1 text-[13px] font-bold text-brand-700">
                                                    {{ rupiah($kos->price_per_month) }}<span class="font-semibold text-ink-500">/bln</span>
                                                </p>
                                                <p class="mt-1 text-xs text-ink-500">
                                                    {{ $kos->rooms->count() }} kamar, {{ $kos->facilities->count() }} fasilitas
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <a href="{{ route('owner.kos.monitoring', $kos->id) }}" class="btn btn-sm btn-outline">
                                                <x-ui.icon name="eye" class="size-4" />
                                                Monitoring
                                            </a>
                                            <a href="{{ route('owner.kos.edit', $kos->id) }}" class="btn btn-sm btn-outline">
                                                <x-ui.icon name="wrench-screwdriver" class="size-4" />
                                                Edit
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                {{-- Booking masuk --}}
                <div class="lg:col-span-7">
                    <div class="card overflow-hidden">
                        <div class="flex items-center justify-between gap-4 p-6">
                            <div>
                                <h2 class="text-lg font-extrabold text-ink-900">Booking masuk</h2>
                                <p class="mt-0.5 text-xs text-ink-500">Ubah status untuk memberi kabar ke penyewa.</p>
                            </div>
                            <span class="badge-ink">{{ $bookings->count() }} booking</span>
                        </div>

                        @if ($bookings->isEmpty())
                            <div class="border-t border-ink-100 px-6 py-10 text-center">
                                <span class="mx-auto grid size-11 place-items-center rounded-xl bg-ink-100 text-ink-500">
                                    <x-ui.icon name="calendar-days" class="size-5" />
                                </span>
                                <p class="mt-3 text-sm font-bold text-ink-900">Belum ada booking masuk</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-500">Booking dari mahasiswa akan muncul di sini.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto border-t border-ink-100">
                                <table class="w-full min-w-[560px] text-sm">
                                    <thead class="bg-ink-50 text-left text-[11px] font-bold tracking-wider text-ink-500 uppercase">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">Penyewa</th>
                                            <th scope="col" class="px-4 py-3">Kos</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                            <th scope="col" class="px-6 py-3 text-right">Ubah status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-ink-100">
                                        @foreach ($bookings as $booking)
                                            <tr class="align-middle transition hover:bg-ink-50/60">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-bold text-brand-700">
                                                            {{ initials($booking->user->name ?? '?') }}
                                                        </span>
                                                        <div class="min-w-0">
                                                            <p class="truncate font-bold text-ink-900">{{ $booking->user->name ?? 'Pengguna' }}</p>
                                                            <p class="mt-0.5 text-xs text-ink-500">{{ $booking->booking_date ?? 'Belum ditentukan' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-4">
                                                    <p class="line-clamp-1 text-[13px] font-semibold text-ink-700">{{ $booking->kos->title ?? 'Kos dihapus' }}</p>
                                                    @if ($booking->notes)
                                                        <p class="mt-0.5 line-clamp-1 text-xs text-ink-500">{{ $booking->notes }}</p>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-4">
                                                    <span class="{{ $statusTones[$booking->status] ?? 'badge-ink' }}">
                                                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    <form action="{{ route('owner.bookings.status', $booking->id) }}" method="POST" class="inline-block">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label for="booking-status-{{ $booking->id }}" class="sr-only">Status booking {{ $booking->user->name ?? '' }}</label>
                                                        <select
                                                            id="booking-status-{{ $booking->id }}"
                                                            name="status"
                                                            onchange="this.form.submit()"
                                                            class="field h-9 w-auto py-0 pr-8 text-[13px] font-semibold"
                                                        >
                                                            @foreach ($statusLabels as $value => $label)
                                                                <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
