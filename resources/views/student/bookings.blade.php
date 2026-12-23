@extends('layouts.app')

@section('title', 'Riwayat Booking Kos | KosKuy')
@section('meta_description', 'Lihat status pengajuan booking kos dan pembayaran kamu di KosKuy.')

@section('content')
    @php
        $statusMeta = [
            'pending' => ['label' => 'Menunggu', 'class' => 'badge-sun'],
            'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'badge-brand'],
            'canceled' => ['label' => 'Dibatalkan', 'class' => 'badge-rose'],
        ];
        $paymentMeta = [
            'unpaid' => ['label' => 'Belum dibayar', 'class' => 'badge-ink'],
            'pending_verification' => ['label' => 'Menunggu verifikasi', 'class' => 'badge-sun'],
            'pending_pickup' => ['label' => 'Menunggu diambil', 'class' => 'badge-brand'],
            'paid' => ['label' => 'Lunas', 'class' => 'badge-brand'],
            'rejected' => ['label' => 'Ditolak', 'class' => 'badge-rose'],
        ];
        $methodLabels = [
            'transfer_bank' => 'Transfer bank',
            'cash_on_pickup' => 'Bayar di tempat',
        ];
    @endphp

    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-9 sm:py-11">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="eyebrow">Aktivitas</span>
                    <h1 class="heading-lg mt-2">Riwayat booking kos</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                        Pantau pengajuan sewa kos, status pembayaran, dan lama kamu tinggal di kos yang sedang aktif.
                    </p>
                </div>

                <a href="{{ route('kos.index') }}" class="btn btn-md btn-outline self-start sm:self-auto">
                    <x-ui.icon name="magnifying-glass" class="size-4" />
                    Cari kos lain
                </a>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            @if ($bookings->isEmpty())
                @include('partials.empty-state', [
                    'icon' => 'calendar-days',
                    'title' => 'Belum ada booking kos',
                    'description' => 'Booking kos yang kamu lakukan akan muncul di sini.',
                    'actionLabel' => 'Cari kos',
                    'actionHref' => route('kos.index'),
                ])
            @else
                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-sm">
                            <thead class="border-b border-ink-100 bg-ink-50 text-left text-[11px] font-bold tracking-wider text-ink-500 uppercase">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5">Kos</th>
                                    <th scope="col" class="px-4 py-3.5">Tanggal booking</th>
                                    <th scope="col" class="px-4 py-3.5">Status</th>
                                    <th scope="col" class="px-4 py-3.5">Pembayaran</th>
                                    <th scope="col" class="px-6 py-3.5">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ink-100">
                                @foreach ($bookings as $booking)
                                    @php
                                        $meta = $statusMeta[$booking->status] ?? ['label' => ucfirst($booking->status), 'class' => 'badge-ink'];
                                        $payment = $booking->payment;
                                        $paymentMetaItem = $payment
                                            ? ($paymentMeta[$payment->status] ?? ['label' => ucfirst($payment->status), 'class' => 'badge-ink'])
                                            : null;
                                        $start = $booking->booking_date
                                            ? \Illuminate\Support\Carbon::parse($booking->booking_date)->startOfDay()
                                            : null;
                                        $durationLabel = null;
                                        if ($booking->status === 'confirmed' && $start?->isPast()) {
                                            $months = (int) floor($start->diffInMonths(now()));
                                            $durationLabel = $months >= 1 ? 'Sudah ' . $months . ' bulan tinggal' : 'Baru mulai tinggal';
                                        }
                                    @endphp
                                    <tr class="align-middle transition hover:bg-ink-50/60">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                                                    <x-ui.icon name="building-office-2" class="size-5" />
                                                </span>
                                                <div class="min-w-0">
                                                    @if ($booking->kos)
                                                        <a href="{{ route('kos.show', $booking->kos->id) }}" class="line-clamp-1 font-bold text-ink-900 transition hover:text-brand-700">
                                                            {{ $booking->kos->title }}
                                                        </a>
                                                        <p class="mt-0.5 text-xs text-ink-500">{{ rupiah($booking->kos->price_per_month) }}/bln</p>
                                                    @else
                                                        <span class="font-semibold text-ink-500">Kos tidak tersedia</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-ink-700">
                                            {{ $booking->booking_date ? \Illuminate\Support\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') : 'Belum ditentukan' }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <span class="{{ $meta['class'] }}">{{ $meta['label'] }}</span>
                                            @if ($durationLabel)
                                                <p class="mt-1.5 text-xs font-semibold text-brand-700">{{ $durationLabel }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($payment)
                                                <span class="{{ $paymentMetaItem['class'] }}">{{ $paymentMetaItem['label'] }}</span>
                                                <p class="mt-1 text-xs text-ink-500">
                                                    {{ $methodLabels[$payment->method] ?? ucfirst($payment->method) }},
                                                    {{ rupiah($payment->amount + $payment->unique_code) }}
                                                </p>
                                            @else
                                                <span class="badge-ink">Belum ada pembayaran</span>
                                            @endif
                                        </td>
                                        <td class="max-w-xs px-6 py-4 text-[13px] leading-relaxed text-ink-600">
                                            {{ $booking->notes ?: 'Tidak ada catatan' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
