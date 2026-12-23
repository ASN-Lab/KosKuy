@extends('layouts.app')

@section('title', 'KosKuy: Kos & Barang Bekas Mahasiswa')
@section('meta_description', 'Cari kos dan barang bekas berkualitas di sekitar kampus. Mulai gratis dan langsung terhubung ke pemilik lewat WhatsApp.')

@section('content')

    {{-- ========================= HERO ========================= --}}
    <section class="relative overflow-hidden border-b border-ink-200/70 bg-paper" id="hero">
        <div class="pointer-events-none absolute inset-0 bg-brand-soft opacity-70" aria-hidden="true"></div>
        <div class="dot-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>

        <div class="container-page relative py-12 sm:py-16 lg:py-20">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
                {{-- Copy + search --}}
                <div class="lg:col-span-7">
                    <span class="eyebrow">
                        Kos &amp; thrift mahasiswa di Magelang
                    </span>

                    <h1 class="mt-4 max-w-2xl text-fluid-h1 font-extrabold tracking-tight text-ink-900">
                        Kos yang pas,<br>
                        thrift yang <span class="text-accent-700">hemat</span>.
                    </h1>

                    <p class="lede mt-5 max-w-lg text-fluid-p">
                        Temukan kos dan barang bekas di sekitar kampus, lalu chat pemiliknya langsung lewat WhatsApp.
                    </p>

                    {{-- Search card with Kos / Thrift tabs --}}
                    <div
                        x-data="{ tab: 'kos' }"
                        class="mt-8 max-w-2xl rounded-2xl border border-ink-200 bg-white p-2 shadow-soft"
                    >
                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-ink-100 p-1" role="group" aria-label="Jenis pencarian">
                            <button
                                type="button"
                                :aria-pressed="tab === 'kos' ? 'true' : 'false'"
                                @click="tab = 'kos'"
                                class="flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-bold transition-colors"
                                :class="tab === 'kos' ? 'bg-white text-brand-800 shadow-soft' : 'text-ink-600 hover:text-ink-900'"
                            >
                                <x-ui.icon name="building-office-2" class="size-4" />
                                Cari kos
                            </button>
                            <button
                                type="button"
                                :aria-pressed="tab === 'thrift' ? 'true' : 'false'"
                                @click="tab = 'thrift'"
                                class="flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-bold transition-colors"
                                :class="tab === 'thrift' ? 'bg-white text-accent-700 shadow-soft' : 'text-ink-600 hover:text-ink-900'"
                            >
                                <x-ui.icon name="tag" class="size-4" />
                                Cari thrift
                            </button>
                        </div>

                        {{-- Kos search --}}
                        <form x-show="tab === 'kos'" method="GET" action="{{ route('kos.index') }}" class="space-y-3 p-3 sm:p-4">
                            <div class="grid gap-3 sm:grid-cols-[1.6fr_1fr]">
                                <div class="relative">
                                    <x-ui.icon name="magnifying-glass" class="field-icon" />
                                    <input
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Nama kos, daerah, atau alamat"
                                        class="field field-with-icon"
                                        aria-label="Kata kunci pencarian kos"
                                    >
                                </div>
                                <select name="gender_type" class="field" aria-label="Jenis kos">
                                    <option value="">Semua jenis</option>
                                    <option value="putra" @selected(request('gender_type') === 'putra')>Putra</option>
                                    <option value="putri" @selected(request('gender_type') === 'putri')>Putri</option>
                                    <option value="campur" @selected(request('gender_type') === 'campur')>Campur</option>
                                </select>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                                <div class="relative">
                                    <x-ui.icon name="banknotes" class="field-icon" />
                                    <input
                                        type="number"
                                        name="max_price"
                                        min="0"
                                        step="50000"
                                        value="{{ request('max_price') }}"
                                        placeholder="Budget maksimal (Rp)"
                                        class="field field-with-icon"
                                        aria-label="Budget maksimal"
                                    >
                                </div>
                                <button type="submit" class="btn btn-md btn-primary sm:px-7">
                                    Cari kos
                                    <x-ui.icon name="arrow-right" class="size-4" />
                                </button>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5 pt-0.5 text-xs">
                                <span class="font-semibold text-ink-600">Populer:</span>
                                @foreach (['Kos putra', 'Kos putri', 'Di bawah Rp 1 juta'] as $i => $term)
                                    @php
                                        $preset = match ($i) {
                                            0 => ['gender_type' => 'putra'],
                                            1 => ['gender_type' => 'putri'],
                                            default => ['max_price' => 1000000],
                                        };
                                    @endphp
                                    <a href="{{ route('kos.index', $preset) }}" class="rounded-full bg-ink-100 px-2.5 py-1 font-semibold text-ink-700 transition hover:bg-brand-100 hover:text-brand-800">
                                        {{ $term }}
                                    </a>
                                @endforeach
                            </div>
                        </form>

                        {{-- Thrift search --}}
                        <form x-show="tab === 'thrift'" x-cloak method="GET" action="{{ route('thrift.index') }}" class="space-y-3 p-3 sm:p-4">
                            <div class="grid gap-3 sm:grid-cols-[1.6fr_1fr]">
                                <div class="relative">
                                    <x-ui.icon name="magnifying-glass" class="field-icon" />
                                    <input
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Buku, kipas, kursi, elektronik"
                                        class="field field-with-icon"
                                        aria-label="Kata kunci pencarian barang"
                                    >
                                </div>
                                <select name="category_id" class="field" aria-label="Kategori barang">
                                    <option value="">Semua kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected((int) request('category_id') === $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                                <div class="flex flex-wrap items-center gap-1.5 rounded-xl bg-accent-50 px-3 py-2">
                                    @foreach ($categories->take(4) as $category)
                                        <a href="{{ route('thrift.index', ['category_id' => $category->id]) }}" class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-accent-700 ring-1 ring-accent-100 transition hover:bg-accent-100">
                                            <x-ui.icon :name="categoryIcon($category)" class="size-3" />
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-md btn-accent sm:px-7">
                                    Cari barang
                                    <x-ui.icon name="arrow-right" class="size-4" />
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Trust row --}}
                    <ul class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-2.5">
                        @foreach ([
                            ['icon' => 'banknotes', 'label' => 'Layanan dasar gratis'],
                            ['icon' => 'plus-circle', 'label' => 'Fitur tambahan opsional'],
                            ['icon' => 'chat-bubble-oval-left', 'label' => 'Chat langsung ke pemilik'],
                        ] as $point)
                            <li class="inline-flex items-center gap-2 text-[13px] font-semibold text-ink-600">
                                <x-ui.icon :name="$point['icon']" class="size-4 text-brand-600" />
                                {{ $point['label'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Phone preview (decorative) --}}
                <div class="hidden lg:col-span-5 lg:block" aria-hidden="true">
                    <div class="relative mx-auto w-[290px]">
                        <div class="absolute -inset-6 -z-10 rounded-[3rem] bg-brand-100/50" aria-hidden="true"></div>

                        <div class="rounded-[2.5rem] bg-brand-950 p-2.5 shadow-card">
                            <div class="overflow-hidden rounded-[2rem] bg-white">
                                {{-- App bar --}}
                                <div class="flex items-center justify-between bg-brand-900 px-5 pt-7 pb-4 text-white">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ asset('images/logo.svg') }}" alt="" class="size-7 rounded-lg">
                                        <span class="text-sm font-extrabold">KosKuy</span>
                                    </div>
                                    <span class="rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-bold">Magelang</span>
                                </div>

                                {{-- Content --}}
                                <div class="space-y-3 bg-paper p-4 pb-6">
                                    <div class="flex items-center gap-2 rounded-xl border border-ink-200 bg-white px-3 py-2">
                                        <x-ui.icon name="magnifying-glass" class="size-4 text-ink-500" />
                                        <span class="text-xs text-ink-500">Cari kos di sekitar kampus</span>
                                    </div>

                                    @forelse ($kosListings->take(2) as $item)
                                        @php $img = listingImage($item); @endphp
                                        <div class="overflow-hidden rounded-2xl border border-ink-200 bg-white">
                                            <div class="media h-24 bg-brand-50">
                                                <span class="absolute inset-0 grid place-items-center text-brand-400">
                                                    <x-ui.icon name="building-office-2" class="size-6" />
                                                </span>
                                                @if ($img)
                                                    <img src="{{ $img }}" alt="" class="media-img relative" loading="lazy" onerror="this.style.display='none'">
                                                @endif
                                            </div>
                                            <div class="space-y-1.5 p-3">
                                                <p class="line-clamp-1 text-[13px] font-bold text-ink-900">{{ $item->title }}</p>
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="text-[13px] font-extrabold text-brand-800">{{ rupiah($item->price_per_month) }}</p>
                                                    <span class="rounded-full bg-accent-50 px-2 py-0.5 text-[10px] font-bold text-accent-700">{{ genderLabel($item->gender_type) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="rounded-2xl border border-dashed border-ink-200 bg-white p-5 text-center">
                                            <x-ui.icon name="building-office-2" class="mx-auto size-6 text-ink-500" />
                                            <p class="mt-2 text-xs font-semibold text-ink-600">Listing kos segera hadir</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================= STATS ========================= --}}
    <section class="border-b border-ink-200/70 bg-white">
        <div class="container-page">
            <dl class="grid grid-cols-2 divide-ink-100 sm:grid-cols-4 sm:divide-x">
                @foreach ([
                    ['value' => number_format((int) $stats['kos'], 0, ',', '.'), 'label' => 'Kos tersedia', 'icon' => 'building-office-2'],
                    ['value' => number_format((int) $stats['thrift'], 0, ',', '.'), 'label' => 'Barang thrift aktif', 'icon' => 'tag'],
                    ['value' => number_format((int) $stats['categories'], 0, ',', '.'), 'label' => 'Kategori barang', 'icon' => 'view-columns'],
                    ['value' => 'Gratis', 'label' => 'Layanan dasar', 'icon' => 'shield-check'],
                ] as $stat)
                    <div class="flex items-center gap-3 py-6 sm:justify-center sm:py-7">
                        <x-ui.icon :name="$stat['icon']" class="size-5 shrink-0 text-brand-600" />
                        <div>
                            <dt class="text-xs font-semibold text-ink-600">{{ $stat['label'] }}</dt>
                            <dd class="font-display text-xl font-extrabold text-ink-900">{{ $stat['value'] }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- ========================= TWO PILLARS ========================= --}}
    <section class="section bg-paper" id="tentang">
        <div class="container-page">
            <x-ui.section-heading
                title="Satu tempat untuk kos dan barang bekas"
                description="Cari tempat tinggal dan barang layak pakai dari satu halaman."
            />

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ([
                    [
                        'icon' => 'home',
                        'title' => 'Cari kos',
                        'desc' => 'Saring kos berdasarkan jenis, harga, dan lokasi. Lihat foto serta fasilitasnya sebelum menghubungi pemilik.',
                        'href' => route('kos.index'),
                        'cta' => 'Lihat daftar kos',
                        'points' => ['Filter jenis dan harga', 'Foto dan fasilitas lengkap', 'Lokasi tampil di peta'],
                        'tone' => 'bg-brand-50 text-brand-700',
                    ],
                    [
                        'icon' => 'tag',
                        'title' => 'Belanja thrift',
                        'desc' => 'Temukan buku, elektronik, furnitur, dan barang layak pakai lain dari penjual di sekitarmu. Kondisi ditulis jujur.',
                        'href' => route('thrift.index'),
                        'cta' => 'Lihat katalog thrift',
                        'points' => ['Kategori rapi dan mudah dicari', 'Kondisi barang dicantumkan', 'Chat langsung ke penjual'],
                        'tone' => 'bg-accent-50 text-accent-700',
                    ],
                ] as $pillar)
                    <article class="card card-hover flex flex-col p-6 sm:p-8">
                        <span class="grid size-12 place-items-center rounded-2xl {{ $pillar['tone'] }}">
                            <x-ui.icon :name="$pillar['icon']" class="size-6" />
                        </span>

                        <h3 class="mt-5 text-2xl font-extrabold text-ink-900">{{ $pillar['title'] }}</h3>
                        <p class="mt-2.5 text-[15px] leading-relaxed text-ink-600">{{ $pillar['desc'] }}</p>

                        <ul class="mt-5 space-y-2.5">
                            @foreach ($pillar['points'] as $point)
                                <li class="flex items-center gap-2.5 text-sm font-semibold text-ink-700">
                                    <x-ui.icon name="check" class="size-4 shrink-0 text-brand-600" />
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ $pillar['href'] }}" class="btn btn-md btn-outline mt-7 self-start">
                            {{ $pillar['cta'] }}
                            <x-ui.icon name="arrow-right" class="size-4" />
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ========================= FEATURED KOS ========================= --}}
    @if ($kosListings->isNotEmpty())
        @php
            $kosCount = $kosListings->count();
            $kosGrid = match (true) {
                $kosCount === 1 => 'grid-cols-1 max-w-md mx-auto',
                $kosCount === 2 => 'grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto',
                default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
            };
        @endphp

        <section class="section bg-white" id="kos-terbaru">
            <div class="container-page">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <x-ui.section-heading
                        align="left"
                        title="Kos terbaru"
                        description="Listing yang baru ditambahkan pemilik kos."
                    />

                    <a href="{{ route('kos.index') }}" class="btn btn-md btn-outline shrink-0 self-start sm:self-auto">
                        Lihat semua kos
                        <x-ui.icon name="arrow-right" class="size-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 {{ $kosGrid }}">
                    @foreach ($kosListings as $kos)
                        @include('partials.kos-card', ['kos' => $kos])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================= FEATURED THRIFT ========================= --}}
    @if ($thriftProducts->isNotEmpty())
        @php
            $thriftCount = $thriftProducts->count();
            $thriftGrid = match (true) {
                $thriftCount === 1 => 'grid-cols-1 max-w-sm mx-auto',
                $thriftCount === 2 => 'grid-cols-2 max-w-2xl mx-auto',
                $thriftCount === 3 => 'grid-cols-2 sm:grid-cols-3 max-w-4xl mx-auto',
                $thriftCount === 5 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
                default => 'grid-cols-2 lg:grid-cols-4',
            };
        @endphp

        <section class="section bg-paper" id="thrift-terbaru">
            <div class="container-page">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <x-ui.section-heading
                        align="left"
                        title="Barang thrift terbaru"
                        description="Barang layak pakai dari mahasiswa dan penjual di sekitarmu."
                    />

                    <a href="{{ route('thrift.index') }}" class="btn btn-md btn-outline shrink-0 self-start sm:self-auto">
                        Lihat katalog
                        <x-ui.icon name="arrow-right" class="size-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 {{ $thriftGrid }}">
                    @foreach ($thriftProducts as $product)
                        @include('partials.thrift-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================= HOW IT WORKS ========================= --}}
    <section class="section bg-brand-950" id="cara-kerja">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="heading-lg text-white">Tiga langkah, tanpa ribet</h2>
                <p class="lede mt-3 text-ink-300">
                    Tanpa formulir panjang, cukup pilih lalu hubungi.
                </p>
            </div>

            <ol class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['n' => '1', 'icon' => 'magnifying-glass', 'title' => 'Cari dan saring', 'desc' => 'Gunakan filter jenis, harga, atau kata kunci untuk menemukan pilihan yang sesuai.'],
                    ['n' => '2', 'icon' => 'chat-bubble-oval-left', 'title' => 'Chat pemilik', 'desc' => 'Klik tombol chat. WhatsApp terbuka dengan pesan otomatis yang siap dikirim.'],
                    ['n' => '3', 'icon' => 'check-badge', 'title' => 'Temui dan sepakati', 'desc' => 'Cek langsung, sepakati harga, lalu selesaikan transaksi.'],
                ] as $step)
                    <li class="rounded-2xl border border-white/10 bg-white/[0.04] p-7">
                        <div class="flex items-center justify-between">
                            <span class="grid size-11 place-items-center rounded-xl bg-white/10 text-brand-200">
                                <x-ui.icon :name="$step['icon']" class="size-5" />
                            </span>
                            <span class="font-display text-sm font-bold text-brand-300">Langkah {{ $step['n'] }}</span>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">{{ $step['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ========================= FAQ & LEGAL ========================= --}}
    <section class="section bg-paper" id="faq">
        <div class="container-page">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <x-ui.section-heading
                        align="left"
                        title="Yang sering ditanyakan"
                        description="Jawaban singkat soal biaya, cara menghubungi pemilik, dan transaksi di KosKuy."
                    />

                    @php
                        $contactEmail = config('koskuy.contact.email');
                        $contactWa = config('koskuy.contact.whatsapp');
                    @endphp

                    @if ($contactEmail || $contactWa)
                        <div class="mt-5 flex flex-wrap gap-2">
                            @if ($contactEmail)
                                <a href="mailto:{{ $contactEmail }}" class="btn btn-sm btn-outline">
                                    <x-ui.icon name="envelope" class="size-4" />
                                    {{ $contactEmail }}
                                </a>
                            @endif
                            @if ($contactWa)
                                <a href="{{ waLink($contactWa) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline">
                                    <x-ui.icon name="chat-bubble-oval-left" class="size-4" />
                                    WhatsApp
                                </a>
                            @endif
                        </div>
                    @endif

                    <div id="legal" class="mt-8 rounded-2xl border border-ink-200 bg-white p-5 shadow-soft sm:p-6">
                        <div class="flex items-center gap-2.5">
                            <span class="grid size-9 place-items-center rounded-xl bg-brand-50 text-brand-700">
                                <x-ui.icon name="shield-check" class="size-4.5" />
                            </span>
                            <div>
                                <h3 class="text-sm font-extrabold text-ink-900">Privasi &amp; ketentuan</h3>
                                <p class="text-xs text-ink-600">Ringkasan aturan layanan KosKuy.</p>
                            </div>
                        </div>

                        <div class="mt-4 divide-y divide-ink-100 border-t border-ink-100">
                            @foreach ([
                                [
                                    'id' => 'privasi',
                                    'title' => 'Kebijakan privasi',
                                    'points' => [
                                        'Kami hanya menyimpan data yang kamu isi saat mendaftar: nama, email, dan nomor WhatsApp.',
                                        'Nomormu hanya dipakai untuk komunikasi listing dan tidak dibagikan ke pihak ketiga.',
                                        'Kamu bisa meminta data dihapus kapan saja dengan menghubungi tim KosKuy.',
                                    ],
                                ],
                                [
                                    'id' => 'syarat',
                                    'title' => 'Syarat & ketentuan',
                                    'points' => [
                                        'KosKuy adalah platform informasi, bukan agen atau makelar.',
                                        'Harga, ketersediaan, dan kondisi listing menjadi tanggung jawab pemilik listing.',
                                        'Transaksi dan komunikasi dilakukan langsung antar pengguna.',
                                        'Listing yang menipu, fiktif, atau melanggar aturan akan dihapus.',
                                    ],
                                ],
                            ] as $doc)
                                @php $docPanel = 'legal-' . $doc['id']; @endphp
                                <details class="group">
                                    <summary
                                        class="flex cursor-pointer list-none items-center justify-between gap-3 py-3 text-sm font-bold text-ink-800 transition hover:text-brand-800 [&::-webkit-details-marker]:hidden"
                                        aria-controls="{{ $docPanel }}"
                                    >
                                        {{ $doc['title'] }}
                                        <x-ui.icon name="chevron-down" class="size-4 shrink-0 text-ink-500 transition-transform duration-200 group-open:rotate-180" />
                                    </summary>
                                    <ul id="{{ $docPanel }}" class="space-y-2 pb-3">
                                        @foreach ($doc['points'] as $point)
                                            <li class="flex gap-2.5 text-[13px] leading-relaxed text-ink-600">
                                                <span class="mt-2 size-1.5 shrink-0 rounded-full bg-brand-500"></span>
                                                <span>{{ $point }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    @php
                        $faqItems = [
                            ['q' => 'Apakah KosKuy gratis?', 'a' => 'Layanan dasar KosKuy bisa dipakai gratis: mendaftar, mencari kos atau barang bekas, memasang listing standar, dan menghubungi pemilik atau penjual tidak dikenakan biaya. Fitur tambahan seperti promosi listing bersifat opsional bila kamu ingin menjangkau lebih banyak orang.'],
                            ['q' => 'Saya pemilik kos, bagaimana cara mendaftarkannya?', 'a' => 'Buat akun melalui halaman Daftar, buka dashboard, lalu tambahkan unit kos beserta foto, harga, jenis kamar, dan fasilitasnya.'],
                            ['q' => 'Bagaimana cara menghubungi pemilik?', 'a' => 'Klik tombol chat pada listing. WhatsApp akan terbuka dengan pesan otomatis yang tinggal kamu kirim.'],
                            ['q' => 'Apakah lokasi kos bisa dilihat di peta?', 'a' => 'Bisa. Listing yang memiliki koordinat menampilkan peta interaktif di halaman detail, lengkap dengan tautan rute ke Google Maps.'],
                            ['q' => 'Apakah barang thrift bergaransi?', 'a' => 'Tidak ada garansi resmi karena transaksi dilakukan langsung antara pembeli dan penjual. Kondisi barang dituliskan oleh penjual, dan kamu bisa bertanya lebih dulu lewat WhatsApp.'],
                        ];
                    @endphp

                    <div class="divide-y divide-ink-100 overflow-hidden rounded-2xl border border-ink-200 bg-white shadow-soft">
                        @foreach ($faqItems as $faq)
                            @php $faqPanel = 'faq-panel-' . $loop->index; @endphp
                            <div x-data="{ open: false }">
                                <button
                                    type="button"
                                    id="faq-button-{{ $loop->index }}"
                                    @click="open = !open"
                                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left transition-colors hover:bg-ink-50 sm:px-6 sm:py-5"
                                    :aria-expanded="open ? 'true' : 'false'"
                                    aria-expanded="false"
                                    aria-controls="{{ $faqPanel }}"
                                >
                                    <span class="text-[15px] font-bold text-ink-800">{{ $faq['q'] }}</span>
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-ink-100 text-ink-600 transition-colors">
                                        <span class="transition-transform duration-200" :class="open ? 'rotate-180' : ''">
                                            <x-ui.icon name="chevron-down" class="size-4" />
                                        </span>
                                    </span>
                                </button>

                                <div id="{{ $faqPanel }}" role="region" aria-labelledby="faq-button-{{ $loop->index }}" x-show="open" x-collapse.duration.250ms>
                                    <p class="px-5 pb-5 text-sm leading-relaxed text-ink-600 sm:px-6">{{ $faq['a'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
