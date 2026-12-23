@props([
    'kos',
    'compact' => false,
])

@php
    $image = listingImage($kos);
    $facilities = $kos->facilities->take(2);
@endphp

<article class="group card card-hover relative flex flex-col overflow-hidden">
    {{-- Media --}}
    <a href="{{ route('kos.show', $kos->id) }}" class="media block {{ $compact ? 'h-44' : 'h-52' }}" tabindex="-1" aria-hidden="true">
        <span class="absolute inset-0 grid place-items-center bg-brand-50 text-brand-400">
            <span class="grid size-12 place-items-center rounded-xl bg-white text-brand-500 shadow-soft">
                <x-ui.icon name="building-office-2" class="size-6" />
            </span>
        </span>

        @if ($image)
            <img
                src="{{ $image }}"
                alt="{{ $kos->title }}"
                class="media-img relative"
                loading="lazy"
                decoding="async"
                onerror="this.style.display='none'"
            >
        @endif

        {{-- Subtle scrim keeps the badges legible on any photo --}}
        <span class="pointer-events-none absolute inset-x-0 top-0 h-20 bg-linear-to-b from-ink-950/45 to-transparent" aria-hidden="true"></span>

        <span class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="badge-glass">
                <x-ui.icon :name="genderIcon($kos->gender_type)" class="size-3.5" />
                {{ genderLabel($kos->gender_type) }}
            </span>
            @if (! $kos->is_available)
                <span class="badge bg-rose-600 text-white">Penuh</span>
            @endif
        </span>
    </a>

    {{-- Body --}}
    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="line-clamp-2 text-base leading-snug font-bold text-ink-900">
                <a href="{{ route('kos.show', $kos->id) }}" class="transition-colors group-hover:text-brand-800">
                    {{ $kos->title }}
                </a>
            </h3>
            <x-ui.icon name="arrow-up-right" class="mt-0.5 size-5 shrink-0 text-ink-300 transition-colors duration-200 group-hover:text-brand-600" />
        </div>

        <p class="mt-2 flex items-start gap-1.5 text-[13px] leading-relaxed text-ink-500">
            <x-ui.icon name="map-pin" class="mt-0.5 size-3.5 shrink-0 text-ink-500" />
            <span class="line-clamp-1">{{ \Illuminate\Support\Str::limit($kos->address, 46) }}</span>
        </p>

        @if ($facilities->isNotEmpty())
            <ul class="mt-3 flex flex-wrap gap-1.5">
                @foreach ($facilities as $facility)
                    <li class="badge-ink">
                        <x-ui.icon :name="facilityIcon($facility->facility_name)" class="size-3" />
                        {{ $facility->facility_name }}
                    </li>
                @endforeach
                @if ($kos->facilities->count() > 2)
                    <li class="badge-ink">+{{ $kos->facilities->count() - 2 }}</li>
                @endif
            </ul>
        @endif

        <div class="mt-auto flex items-end justify-between gap-3 pt-4">
            <div>
                <p class="text-lg font-extrabold tracking-tight text-brand-800">
                    {{ rupiah($kos->price_per_month) }}
                    <span class="ml-0.5 text-xs font-semibold text-ink-500">/bln</span>
                </p>
                @if ($kos->owner)
                    <p class="mt-0.5 text-xs text-ink-500">oleh {{ \Illuminate\Support\Str::limit($kos->owner->name, 22) }}</p>
                @endif
            </div>

            @php $wa = waLink($kos->owner?->phone, 'Halo ' . ($kos->owner?->name ?? 'pemilik') . ', saya tertarik dengan ' . $kos->title . ' di KosKuy.'); @endphp
            <a
                href="{{ $wa ?? route('kos.show', $kos->id) }}"
                @if ($wa) target="_blank" rel="noopener" @endif
                class="btn btn-sm {{ $wa ? 'btn-primary' : 'btn-outline' }}"
                aria-label="{{ $wa ? 'Hubungi pemilik ' . $kos->title . ' lewat WhatsApp' : 'Lihat detail ' . $kos->title }}"
            >
                <x-ui.icon name="chat-bubble-oval-left" class="size-4" />
                <span class="hidden sm:inline">{{ $wa ? 'Chat' : 'Detail' }}</span>
            </a>
        </div>
    </div>
</article>
