@php
    $year = now()->year;

    $explore = [
        ['label' => 'Semua kos', 'href' => route('kos.index')],
        ['label' => 'Kos putra', 'href' => route('kos.index', ['gender_type' => 'putra'])],
        ['label' => 'Kos putri', 'href' => route('kos.index', ['gender_type' => 'putri'])],
        ['label' => 'Kos campur', 'href' => route('kos.index', ['gender_type' => 'campur'])],
        ['label' => 'Katalog thrift', 'href' => route('thrift.index')],
    ];

    $company = [
        ['label' => 'Tentang kami', 'href' => route('home') . '#tentang'],
        ['label' => 'Cara kerja', 'href' => route('home') . '#cara-kerja'],
        ['label' => 'FAQ', 'href' => route('home') . '#faq'],
        ['label' => 'Kebijakan privasi', 'href' => route('home') . '#legal'],
        ['label' => 'Syarat & ketentuan', 'href' => route('home') . '#legal'],
    ];

    // WhatsApp is configured as a bare phone number so it can also
    // build wa.me deep links; every other network is a full URL.
    $social = collect(config('koskuy.social'))
        ->filter()
        ->map(fn ($value, $network) => $network === 'whatsapp' ? waLink($value) : $value)
        ->filter();

    $stores = array_filter(config('koskuy.stores'));
@endphp

<footer class="mt-auto bg-brand-950 text-ink-300">
    <div class="container-page">
        {{-- Links --}}
        <div class="grid grid-cols-2 gap-x-6 gap-y-8 py-10 lg:grid-cols-12 lg:gap-8">
            <div class="col-span-2 lg:col-span-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <x-ui.logo variant="light" class="size-10" />
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-2xl font-extrabold text-white">KosKuy</span>
                        <span class="mt-1 text-[10px] font-semibold tracking-[0.18em] text-ink-300 uppercase">Kos &amp; thrift</span>
                    </span>
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink-300">
                    Platform kos dan barang bekas untuk mahasiswa. Dibuat oleh mahasiswa Magelang.
                </p>

                @if ($social->isNotEmpty())
                    <div class="mt-5 flex items-center gap-2">
                        @foreach ($social as $network => $url)
                            <a
                                href="{{ $url }}"
                                target="_blank"
                                rel="noopener"
                                class="grid size-9 place-items-center rounded-xl border border-white/10 bg-white/5 text-xs font-bold text-ink-300 transition-colors hover:border-brand-300/50 hover:bg-white/10 hover:text-white"
                                aria-label="KosKuy di {{ ucfirst($network) }}"
                            >
                                {{ initials($network) }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white">Jelajahi</h3>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($explore as $item)
                        <li>
                            <a href="{{ $item['href'] }}" class="text-sm text-ink-300 transition-colors hover:text-white">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white">KosKuy</h3>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($company as $item)
                        <li>
                            <a href="{{ $item['href'] }}" class="text-sm text-ink-300 transition-colors hover:text-white">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-span-2 lg:col-span-3">
                <h3 class="text-sm font-bold text-white">Aplikasi</h3>

                @if (count($stores))
                    <p class="mt-4 text-sm text-ink-300">Unduh aplikasi KosKuy.</p>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        @foreach ($stores as $store => $url)
                            <a
                                href="{{ $url }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-2.5 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 transition-colors hover:border-brand-300/40 hover:bg-white/10"
                            >
                                <x-ui.icon name="device-phone-mobile" class="size-5 text-ink-300" />
                                <span class="flex flex-col leading-tight">
                                    <span class="text-[10px] tracking-wide text-ink-300 uppercase">
                                        {{ $store === 'play' ? 'Unduh di' : 'Tersedia di' }}
                                    </span>
                                    <span class="text-sm font-semibold text-white">
                                        {{ $store === 'play' ? 'Google Play' : 'App Store' }}
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 text-sm leading-relaxed text-ink-300">
                        Aplikasi Android KosKuy tersedia untuk diunduh.
                    </p>
                    <a href="{{ asset('downloads/KosKuy-v1.0.1.apk') }}" download class="btn btn-sm mt-4 border border-white/15 bg-white/10 text-white hover:bg-white/15">
                        <x-ui.icon name="arrow-down-tray" class="size-4" />
                        Unduh APK (v1.0.1)
                    </a>
                @endif
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="flex flex-col gap-1.5 border-t border-white/10 py-5 text-xs text-ink-300 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ $year }} <span class="font-semibold text-white">KosKuy</span>. Dibuat oleh mahasiswa Magelang.</p>
        </div>
    </div>
</footer>
