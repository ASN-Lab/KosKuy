@extends('layouts.app')

@section('title', 'Riwayat Belanja Thrift | KosKuy')
@section('meta_description', 'Lihat riwayat pembelian dan status pembayaran barang thrift kamu di KosKuy.')

@section('content')
    @php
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
                    <h1 class="heading-lg mt-2">Riwayat belanja thrift</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                        Semua barang bekas yang sudah kamu pesan dari penjual di KosKuy, lengkap dengan status pembayarannya.
                    </p>
                </div>

                <a href="{{ route('thrift.index') }}" class="btn btn-md btn-outline self-start sm:self-auto">
                    <x-ui.icon name="tag" class="size-4" />
                    Jelajahi thrift
                </a>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            @if ($purchases->isEmpty())
                @include('partials.empty-state', [
                    'icon' => 'tag',
                    'title' => 'Belum ada pembelian',
                    'description' => 'Barang thrift yang kamu beli akan tersimpan di riwayat ini.',
                    'actionLabel' => 'Jelajahi thrift',
                    'actionHref' => route('thrift.index'),
                ])
            @else
                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[920px] text-sm">
                            <thead class="border-b border-ink-100 bg-ink-50 text-left text-[11px] font-bold tracking-wider text-ink-500 uppercase">
                                <tr>
                                    <th scope="col" class="px-6 py-3.5">Produk</th>
                                    <th scope="col" class="px-4 py-3.5">Harga</th>
                                    <th scope="col" class="px-4 py-3.5">Kondisi</th>
                                    <th scope="col" class="px-4 py-3.5">Penjual</th>
                                    <th scope="col" class="px-4 py-3.5">Pembayaran</th>
                                    <th scope="col" class="px-6 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ink-100">
                                @foreach ($purchases as $product)
                                    @php
                                        $image = listingImage($product);
                                        $payment = $product->payment;
                                        $paymentMetaItem = $payment
                                            ? ($paymentMeta[$payment->status] ?? ['label' => ucfirst($payment->status), 'class' => 'badge-ink'])
                                            : ['label' => 'Belum ada pembayaran', 'class' => 'badge-ink'];
                                    @endphp
                                    <tr class="align-middle transition hover:bg-ink-50/60">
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
                                                    <a href="{{ route('thrift.show', $product->id) }}" class="line-clamp-1 font-bold text-ink-900 transition hover:text-accent-700">
                                                        {{ $product->title }}
                                                    </a>
                                                    <p class="mt-0.5 text-xs text-ink-500">{{ $product->category?->name ?? 'Tanpa kategori' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 font-bold whitespace-nowrap text-accent-700">{{ rupiah($product->price) }}</td>
                                        <td class="px-4 py-4">
                                            <span class="badge-ink capitalize">{{ $product->condition_status ?: 'Belum ditandai' }}</span>
                                        </td>
                                        <td class="px-4 py-4 text-ink-700">{{ $product->seller->name ?? 'Penjual' }}</td>
                                        <td class="px-4 py-4">
                                            <span class="{{ $paymentMetaItem['class'] }}">{{ $paymentMetaItem['label'] }}</span>
                                            @if ($payment)
                                                <p class="mt-1 text-xs text-ink-500">
                                                    {{ $methodLabels[$payment->method] ?? ucfirst($payment->method) }},
                                                    {{ rupiah($payment->amount + $payment->unique_code) }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="badge-brand">
                                                <x-ui.icon name="check-badge" class="size-3.5" />
                                                Terjual
                                            </span>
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
