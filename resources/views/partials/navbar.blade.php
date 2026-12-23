@php
    $authUser = auth()->user();

    $guestLinks = [
        ['label' => 'Beranda', 'href' => route('home'), 'icon' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Cari Kos', 'href' => route('kos.index'), 'icon' => 'magnifying-glass', 'active' => request()->routeIs('kos.*')],
        ['label' => 'Thrift', 'href' => route('thrift.index'), 'icon' => 'tag', 'active' => request()->routeIs('thrift.*')],
    ];

    $roleLabel = null;
    $dashboardUrl = route('home');
    $authLinks = [];
    $isSeller = false;

    if ($authUser) {
        $role = $authUser->role;
        $isSeller = $role === 'seller';

        $roleLabel = match ($role) {
            'owner' => 'Pemilik kos',
            'seller' => 'Penjual thrift',
            default => 'Mahasiswa',
        };

        $dashboardUrl = dashboardUrl();

        $authLinks = match ($role) {
            'owner' => [
                ['label' => 'Dashboard', 'href' => route('owner.dashboard'), 'icon' => 'view-columns', 'active' => request()->routeIs('owner.dashboard', 'owner.kos.edit', 'owner.kos.monitoring')],
                ['label' => 'Tambah kos', 'href' => route('owner.kos.create'), 'icon' => 'plus-circle', 'active' => request()->routeIs('owner.kos.create')],
                ['label' => 'Pesan', 'href' => route('messages.index'), 'icon' => 'chat-bubble-oval-left', 'active' => request()->routeIs('messages.*')],
            ],
            'seller' => [
                ['label' => 'Dashboard', 'href' => route('seller.dashboard'), 'icon' => 'view-columns', 'active' => request()->routeIs('seller.dashboard', 'seller.products.edit')],
                ['label' => 'Pesan', 'href' => route('messages.index'), 'icon' => 'chat-bubble-oval-left', 'active' => request()->routeIs('messages.*')],
            ],
            default => [
                ['label' => 'Dashboard', 'href' => route('dashboard'), 'icon' => 'view-columns', 'active' => request()->routeIs('dashboard')],
                ['label' => 'Booking kos', 'href' => route('my-bookings'), 'icon' => 'calendar-days', 'active' => request()->routeIs('my-bookings')],
                ['label' => 'Belanja thrift', 'href' => route('my-purchases'), 'icon' => 'shopping-bag', 'active' => request()->routeIs('my-purchases')],
                ['label' => 'Pesan', 'href' => route('messages.index'), 'icon' => 'chat-bubble-oval-left', 'active' => request()->routeIs('messages.*')],
            ],
        };
    }

    $links = $authUser ? $authLinks : $guestLinks;
    $brandUrl = $authUser ? $dashboardUrl : route('home');
    $brandLabel = $authUser ? 'KosKuy, Dashboard' : 'KosKuy, Beranda';
    $activeLinkClass = $isSeller ? 'bg-accent-50 text-accent-800' : 'bg-brand-50 text-brand-800';
    $activeIconClass = $isSeller ? 'bg-accent-100 text-accent-800' : 'bg-brand-100 text-brand-800';
@endphp

<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 8; window.addEventListener('scroll', () => scrolled = window.scrollY > 8, { passive: true })"
    @keydown.escape.window="open = false"
    class="fixed inset-x-0 top-0 z-50 border-b border-ink-200/70 bg-paper/85 backdrop-blur-md transition-shadow duration-200"
    :class="scrolled || open ? 'shadow-[0_8px_28px_-24px_rgb(26_27_24/0.45)]' : ''"
>
    <div class="container-page">
        <div class="flex h-16 items-center justify-between gap-4">
            {{-- Brand --}}
            <div class="flex min-w-0 items-center gap-3">
                <a href="{{ $brandUrl }}" class="group flex shrink-0 items-center gap-2.5" aria-label="{{ $brandLabel }}">
                    <x-ui.logo class="size-9 transition-transform duration-200 group-hover:-translate-y-0.5" />
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-lg font-extrabold tracking-tight text-ink-900">KosKuy</span>
                        <span class="mt-1 hidden text-[9px] font-bold tracking-[0.18em] text-ink-500 uppercase sm:block">Kos &amp; Thrift</span>
                    </span>
                </a>

                @if ($authUser)
                    <span class="badge hidden lg:inline-flex {{ $isSeller ? 'bg-accent-50 text-accent-700 ring-1 ring-accent-100' : 'bg-brand-50 text-brand-700 ring-1 ring-brand-100' }}">
                        {{ $roleLabel }}
                    </span>
                @endif
            </div>

            {{-- Desktop navigation --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ $authUser ? 'Navigasi ' . strtolower($roleLabel) : 'Navigasi utama' }}">
                @foreach ($links as $link)
                    @php
                        $isActive = $link['active'] ?? false;
                        $linkClass = $isActive ? $activeLinkClass : 'text-ink-600 hover:bg-ink-100 hover:text-ink-900';
                    @endphp
                    <a
                        href="{{ $link['href'] }}"
                        @if ($isActive) aria-current="page" @endif
                        class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors {{ $linkClass }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                @if ($authUser)
                    <div class="relative" x-data="{ userMenu: false }">
                        <button
                            type="button"
                            @click="userMenu = !userMenu"
                            class="flex items-center gap-2 rounded-xl border border-ink-200 bg-white py-1.5 pr-3 pl-1.5 text-sm font-semibold text-ink-700 transition hover:border-brand-300 hover:text-brand-800"
                            :aria-expanded="userMenu ? 'true' : 'false'"
                            aria-haspopup="menu"
                            aria-label="Menu akun {{ $authUser->name }}"
                        >
                            <span class="grid size-8 place-items-center rounded-lg {{ $isSeller ? 'bg-accent-50 text-accent-800' : 'bg-brand-50 text-brand-800' }} text-xs font-bold">
                                {{ initials($authUser->name) }}
                            </span>
                            <span class="hidden max-w-24 truncate sm:inline">{{ $authUser->name }}</span>
                            <x-ui.icon name="chevron-down" class="size-4 text-ink-500" />
                        </button>

                        <div x-show="userMenu" x-cloak @click.outside="userMenu = false" @keydown.escape.window="userMenu = false" role="menu" class="absolute right-0 mt-2 w-52 rounded-xl border border-ink-200 bg-white p-1.5 shadow-card">
                            <div class="px-3 py-2" role="presentation">
                                <p class="truncate text-sm font-bold text-ink-900">{{ $authUser->name }}</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-ink-500">{{ $roleLabel }}</p>
                            </div>
                            <hr class="my-1.5 border-ink-100">
                            <a href="{{ route('profile') }}" role="menuitem" class="block rounded-lg px-3 py-2 text-sm font-medium text-ink-700 hover:bg-ink-50">Profil saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" role="menuitem" class="w-full rounded-lg px-3 py-2 text-left text-sm font-bold text-rose-600 hover:bg-rose-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-md btn-ghost hidden sm:inline-flex">
                        <x-ui.icon name="lock-closed" class="size-4" />
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-md btn-primary hidden sm:inline-flex">
                        <x-ui.icon name="user-plus" class="size-4" />
                        Daftar
                    </a>
                @endif

                {{-- Mobile toggle --}}
                <button
                    type="button"
                    @click="open = !open"
                    class="grid size-10 place-items-center rounded-lg text-ink-700 transition hover:bg-ink-100 lg:hidden"
                    :aria-expanded="open ? 'true' : 'false'"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi"
                >
                    <x-ui.icon name="bars-3" class="size-6" x-show="!open" />
                    <x-ui.icon name="x-mark" class="size-6" x-cloak x-show="open" />
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile panel --}}
    <div
        id="mobile-nav"
        x-show="open"
        x-cloak
        x-collapse.duration.200ms
        class="border-t border-ink-200/70 bg-paper lg:hidden"
    >
        <nav class="container-page space-y-1 py-4" aria-label="Navigasi seluler">
            @if ($authUser)
                <p class="px-3 pb-1 text-[11px] font-bold tracking-wider text-ink-500 uppercase">
                    Menu {{ strtolower($roleLabel) }}
                </p>
            @endif

            @foreach ($links as $link)
                @php
                    $isActive = $link['active'] ?? false;
                    $mobileClass = $isActive ? $activeLinkClass : 'text-ink-700 hover:bg-ink-100';
                    $mobileIconClass = $isActive ? $activeIconClass : 'bg-ink-100 text-ink-500';
                @endphp
                <a
                    href="{{ $link['href'] }}"
                    @if ($isActive) aria-current="page" @endif
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-base font-semibold transition {{ $mobileClass }}"
                >
                    <span class="grid size-9 place-items-center rounded-lg {{ $mobileIconClass }}">
                        <x-ui.icon :name="$link['icon']" class="size-5" />
                    </span>
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="!mt-4 grid grid-cols-2 gap-3 border-t border-ink-200/70 pt-4">
                @if ($authUser)
                    <a href="{{ route('profile') }}" class="btn btn-md btn-outline">Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-md btn-outline w-full">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-md btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-md btn-primary">Daftar</a>
                @endif
            </div>
        </nav>
    </div>
</header>

{{-- Spacer so the fixed header never overlaps page content --}}
<div class="h-16" aria-hidden="true"></div>
