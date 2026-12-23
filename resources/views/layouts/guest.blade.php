<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk ke KosKuy')</title>
    <meta name="description" content="@yield('meta_description', 'Masuk atau daftar akun KosKuy untuk mengelola listing kos dan barang thrift kamu.')">
    <meta name="robots" content="noindex">

    <meta name="theme-color" content="#215342">
    <link rel="icon" href="{{ asset('favicon.svg') }}?v=2" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/app-icon-192.png') }}?v=2">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-clip bg-paper text-ink-700 antialiased">

    @include('partials.flash')

    <main id="main" class="grid min-h-screen lg:grid-cols-[1fr_1.05fr]">
        {{-- Form column --}}
        <div class="flex flex-col bg-white">
            <div class="flex items-center justify-between px-5 py-5 sm:px-10 lg:px-14">
                <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5">
                    <x-ui.logo class="size-9 transition-transform duration-300 group-hover:scale-105" />
                    <span class="font-display text-lg font-extrabold tracking-tight text-ink-900">KosKuy</span>
                </a>

                <a href="{{ route('home') }}" class="btn btn-sm btn-ghost">
                    <x-ui.icon name="chevron-left" class="size-4" />
                    Kembali
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center px-5 py-6 sm:px-10 lg:px-14">
                <div class="w-full max-w-md">
                    @yield('form')
                </div>
            </div>

            <p class="px-5 pb-6 text-center text-xs text-ink-500 sm:px-10 lg:px-14 lg:text-left">
                &copy; {{ now()->year }} KosKuy.
            </p>
        </div>

        {{-- Brand panel --}}
        <aside class="relative hidden overflow-hidden bg-brand-950 p-10 lg:flex lg:flex-col xl:p-14">
            <div class="pointer-events-none absolute -top-40 -right-32 size-[32rem] rounded-full bg-brand-700/45 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-44 -left-28 size-[30rem] rounded-full bg-accent-700/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute top-1/2 -right-52 size-[36rem] -translate-y-1/2 rounded-full border border-white/5" aria-hidden="true"></div>
            <div class="pointer-events-none absolute top-1/2 -right-32 size-[24rem] -translate-y-1/2 rounded-full border border-white/5" aria-hidden="true"></div>

            <div class="relative flex items-center gap-2.5">
                <x-ui.logo variant="light" class="size-9" />
                <span class="font-display text-lg font-extrabold text-white">KosKuy</span>
            </div>

            <div class="relative my-auto max-w-lg">
                <span class="eyebrow text-accent-300">
                    Kos &amp; thrift mahasiswa
                </span>

                <blockquote class="mt-5 font-display text-3xl leading-[1.15] font-extrabold text-white xl:text-4xl">
                    &ldquo;{{ $panelQuote ?? 'Cari kos dan barang bekas jadi lebih mudah. Bandingkan pilihan, lalu chat pemiliknya langsung.' }}&rdquo;
                </blockquote>

                <div class="mt-6 flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-full bg-white/10 text-sm font-bold text-white ring-1 ring-white/15">
                        {{ initials($panelAuthor ?? 'Tim KosKuy') }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-bold text-white">{{ $panelAuthor ?? 'Tim KosKuy' }}</p>
                        <p class="mt-0.5 text-xs text-brand-100/80">{{ $panelRole ?? 'Pengelola KosKuy Magelang' }}</p>
                    </div>
                </div>

                <ul class="mt-10 space-y-5">
                    @foreach ([
                        ['icon' => 'banknotes', 'title' => 'Layanan dasar gratis', 'desc' => 'Pasang listing standar kos atau barang bekas.'],
                        ['icon' => 'shield-check', 'title' => 'Kontak tetap aman', 'desc' => 'Nomor pemilik tidak dipamerkan di halaman.'],
                        ['icon' => 'chat-bubble-oval-left', 'title' => 'Chat lewat WhatsApp', 'desc' => 'Pesan otomatis siap kirim ke pemilik atau penjual.'],
                    ] as $point)
                        <li class="flex items-start gap-3.5">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-white/5 text-accent-300 ring-1 ring-white/10">
                                <x-ui.icon :name="$point['icon']" class="size-4.5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-white">{{ $point['title'] }}</span>
                                <span class="mt-0.5 block text-[13px] leading-relaxed text-brand-100/75">{{ $point['desc'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </main>

    @stack('scripts')
</body>
</html>
