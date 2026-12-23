@extends('layouts.app')

@section('title', 'Checkout ' . $product->title . ' | KosKuy')
@section('meta_description', 'Selesaikan pembelian barang thrift pilihanmu di KosKuy.')

@section('content')
    @php
        $image = listingImage($product);
        $statusLabels = [
            'unpaid' => 'Belum dibayar',
            'pending_verification' => 'Menunggu verifikasi',
            'pending_pickup' => 'Menunggu diambil',
            'paid' => 'Lunas',
            'rejected' => 'Ditolak',
        ];
        $statusTones = [
            'unpaid' => 'badge-ink',
            'pending_verification' => 'badge-sun',
            'pending_pickup' => 'badge-brand',
            'paid' => 'badge-brand',
            'rejected' => 'badge-rose',
        ];
    @endphp

    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-8 sm:py-10">
            <a href="{{ route('thrift.show', $product->id) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-600 transition hover:text-accent-700">
                <x-ui.icon name="chevron-left" class="size-4" />
                Kembali ke barang
            </a>
            <div class="mt-4">
                <span class="eyebrow text-accent-700">Checkout thrift</span>
                <h1 class="heading-lg mt-2">{{ $payment ? 'Selesaikan pembayaran' : 'Konfirmasi pesanan' }}</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                    {{ $payment
                        ? 'Ikuti langkah di bawah agar pesananmu segera diproses penjual.'
                        : 'Pilih cara pembayaran yang paling nyaman untukmu. Transaksi langsung dengan penjual.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            <div class="mx-auto grid max-w-4xl gap-6 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-8">

                {{-- Panel utama --}}
                <div class="card p-6 sm:p-8 lg:order-1">
                    @if (! $payment)
                        {{-- Step 1: pilih metode --}}
                        <form method="POST" action="{{ route('thrift.checkout.store', $product->id) }}" class="space-y-5">
                            @csrf

                            <fieldset>
                                <legend class="text-base font-extrabold text-ink-900">Pilih metode pembayaran</legend>
                                <p class="mt-1 text-xs leading-relaxed text-ink-500">Kamu bisa memilih transfer bank atau bayar tunai saat pengambilan.</p>

                                <div class="mt-4 space-y-3">
                                    <label class="flex cursor-pointer items-start gap-3.5 rounded-2xl border border-ink-200 bg-white p-4 transition hover:border-accent-300 hover:bg-accent-50/40 has-[:checked]:border-accent-500 has-[:checked]:bg-accent-50 has-[:checked]:ring-4 has-[:checked]:ring-accent-500/12">
                                        <input type="radio" name="method" value="transfer_bank" @checked(old('method', 'transfer_bank') === 'transfer_bank') class="mt-0.5 size-4 border-ink-300 text-accent-600 focus:ring-2 focus:ring-accent-500/30">
                                        <span class="min-w-0">
                                            <span class="flex items-center gap-2 text-sm font-bold text-ink-900">
                                                <x-ui.icon name="banknotes" class="size-4.5 text-accent-700" />
                                                Transfer bank
                                            </span>
                                            <span class="mt-1 block text-xs leading-relaxed text-ink-500">Transfer ke rekening penjual, lalu unggah bukti transfer di langkah berikutnya.</span>
                                        </span>
                                    </label>

                                    <label class="flex cursor-pointer items-start gap-3.5 rounded-2xl border border-ink-200 bg-white p-4 transition hover:border-accent-300 hover:bg-accent-50/40 has-[:checked]:border-accent-500 has-[:checked]:bg-accent-50 has-[:checked]:ring-4 has-[:checked]:ring-accent-500/12">
                                        <input type="radio" name="method" value="cash_on_pickup" @checked(old('method') === 'cash_on_pickup') class="mt-0.5 size-4 border-ink-300 text-accent-600 focus:ring-2 focus:ring-accent-500/30">
                                        <span class="min-w-0">
                                            <span class="flex items-center gap-2 text-sm font-bold text-ink-900">
                                                <x-ui.icon name="hand-raised" class="size-4.5 text-accent-700" />
                                                COD (bayar di tempat)
                                            </span>
                                            <span class="mt-1 block text-xs leading-relaxed text-ink-500">Bayar tunai saat mengambil barang. Waktu dan tempat disepakati dengan penjual.</span>
                                        </span>
                                    </label>
                                </div>

                                @error('method')
                                    <p class="mt-2 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <button type="submit" class="btn btn-md btn-primary w-full">
                                <x-ui.icon name="check-badge" class="size-4" />
                                Konfirmasi pesanan
                            </button>
                        </form>
                    @else
                        {{-- Step 2: instruksi pembayaran --}}
                        <div class="space-y-6">
                            <div class="rounded-2xl border border-ink-200 bg-ink-50/70 p-4">
                                <dl class="space-y-2.5 text-sm">
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-ink-500">Metode</dt>
                                        <dd class="font-bold text-ink-900">{{ $payment->method === 'transfer_bank' ? 'Transfer bank' : 'COD (bayar di tempat)' }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-ink-500">Status pembayaran</dt>
                                        <dd>
                                            <span class="{{ $statusTones[$payment->status] ?? 'badge-ink' }}">
                                                {{ $statusLabels[$payment->status] ?? ucfirst($payment->status) }}
                                            </span>
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            @if ($payment->method === 'transfer_bank')
                                @php $bank = $product->seller; @endphp
                                <div>
                                    <h2 class="text-base font-extrabold text-ink-900">Transfer ke rekening penjual</h2>
                                    <div class="mt-3 rounded-2xl border border-ink-200 p-4 text-sm">
                                        <p class="text-[11px] font-bold tracking-wider text-ink-500 uppercase">Bank / e-wallet</p>
                                        <p class="mt-1 text-base font-extrabold text-ink-900">{{ $bank->bank_name ?: 'Belum diatur penjual' }}</p>
                                        <p class="mt-1 font-mono text-lg font-bold tracking-wide text-ink-900">{{ $bank->bank_number ?: 'Belum tersedia' }}</p>
                                        <p class="mt-0.5 text-ink-500">a.n. {{ $bank->bank_holder ?: $bank->name }}</p>

                                        <hr class="my-4 border-ink-100">

                                        <p class="flex items-center justify-between gap-4">
                                            <span class="text-ink-500">Nominal transfer</span>
                                            <span class="font-display text-xl font-extrabold text-accent-700">{{ rupiah($payment->amount + $payment->unique_code) }}</span>
                                        </p>
                                        <p class="mt-1.5 text-xs leading-relaxed text-ink-500">
                                            Sudah termasuk kode unik {{ $payment->unique_code }} agar pembayaranmu mudah diverifikasi.
                                        </p>
                                    </div>
                                </div>

                                @if ($payment->proof_path)
                                    <div class="flex items-start gap-2.5 rounded-2xl bg-accent-50 p-4 text-sm text-accent-800 ring-1 ring-accent-100">
                                        <x-ui.icon name="check-badge" class="mt-0.5 size-4.5 shrink-0" />
                                        <span>Bukti transfer sudah terkirim dan sedang menunggu verifikasi admin.</span>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('thrift.checkout.proof', $product->id) }}" enctype="multipart/form-data" class="space-y-4">
                                        @csrf
                                        <div>
                                            <label for="proof" class="field-label">Unggah bukti transfer</label>
                                            <input id="proof" type="file" name="proof" accept="image/*" required class="field h-auto py-2.5 text-[13px] @error('proof') !border-rose-400 !ring-rose-500/15 @enderror">
                                            <p class="mt-1.5 text-xs leading-relaxed text-ink-500">Gunakan foto atau tangkapan layar struk transfer yang jelas.</p>
                                            @error('proof')
                                                <p class="mt-1.5 text-[13px] font-semibold text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-md btn-primary w-full">
                                            <x-ui.icon name="arrow-down-tray" class="size-4" />
                                            Kirim bukti transfer
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div class="flex items-start gap-2.5 rounded-2xl bg-accent-50 p-4 text-sm leading-relaxed text-accent-900 ring-1 ring-accent-100">
                                    <x-ui.icon name="hand-raised" class="mt-0.5 size-4.5 shrink-0 text-accent-700" />
                                    <span>Bayar tunai saat pengambilan barang. Hubungi penjual untuk menyepakati waktu dan tempat.</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Ringkasan pesanan --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="card overflow-hidden">
                        <div class="media aspect-[4/3]">
                            @if ($image)
                                <img src="{{ $image }}" alt="{{ $product->title }}" class="media-img" loading="lazy">
                            @else
                                <span class="absolute inset-0 grid place-items-center bg-accent-50 text-accent-500">
                                    <x-ui.icon :name="categoryIcon($product->category)" class="size-10" />
                                </span>
                            @endif
                        </div>

                        <div class="p-5">
                            <p class="text-[11px] font-bold tracking-wider text-ink-500 uppercase">Ringkasan pesanan</p>
                            <h2 class="mt-2 line-clamp-2 text-base leading-snug font-extrabold text-ink-900">{{ $product->title }}</h2>

                            <dl class="mt-4 space-y-2.5 border-t border-ink-100 pt-4 text-sm">
                                <div class="flex items-center justify-between gap-4">
                                    <dt class="text-ink-500">Harga barang</dt>
                                    <dd class="font-bold text-ink-900">{{ rupiah($product->price) }}</dd>
                                </div>
                                @if ($payment)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-ink-500">Kode unik</dt>
                                        <dd class="font-semibold text-ink-800">{{ $payment->unique_code }}</dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 border-t border-ink-100 pt-3">
                                        <dt class="font-semibold text-ink-700">Total bayar</dt>
                                        <dd class="font-display text-lg font-extrabold text-accent-700">{{ rupiah($payment->amount + $payment->unique_code) }}</dd>
                                    </div>
                                @else
                                    <div class="flex items-center justify-between gap-4 border-t border-ink-100 pt-3">
                                        <dt class="font-semibold text-ink-700">Total</dt>
                                        <dd class="font-display text-lg font-extrabold text-accent-700">{{ rupiah($product->price) }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <div class="mt-4 flex items-center gap-2.5 border-t border-ink-100 pt-4">
                                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-50 text-[11px] font-bold text-brand-700">
                                    {{ initials($product->seller->name ?? 'P') }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] text-ink-500">Penjual</p>
                                    <p class="truncate text-[13px] font-bold text-ink-900">{{ $product->seller->name ?? 'Penjual KosKuy' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
