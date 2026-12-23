@props([
    'product',
])

@php
    $image = listingImage($product);
@endphp

<article class="group card card-hover relative flex flex-col overflow-hidden">
    <a href="{{ route('thrift.show', $product->id) }}" class="media block h-48" tabindex="-1" aria-hidden="true">
        <span class="absolute inset-0 grid place-items-center bg-accent-50 text-accent-400">
            <span class="grid size-12 place-items-center rounded-xl bg-white text-accent-600 shadow-soft">
                <x-ui.icon :name="categoryIcon($product->category)" class="size-6" />
            </span>
        </span>

        @if ($image)
            <img
                src="{{ $image }}"
                alt="{{ $product->title }}"
                class="media-img relative"
                loading="lazy"
                decoding="async"
                onerror="this.style.display='none'"
            >
        @endif

        <span class="pointer-events-none absolute inset-x-0 top-0 h-16 bg-linear-to-b from-ink-950/35 to-transparent" aria-hidden="true"></span>

        <span class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if ($product->is_sold)
                <span class="badge bg-ink-900 text-white">Terjual</span>
            @endif
        </span>

        @if ($product->category)
            <span class="absolute right-3 bottom-3 badge-glass">
                <x-ui.icon :name="categoryIcon($product->category)" class="size-3.5" />
                {{ $product->category->name }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-4">
        <h3 class="line-clamp-2 text-[15px] leading-snug font-bold text-ink-900">
            <a href="{{ route('thrift.show', $product->id) }}" class="transition-colors group-hover:text-accent-700">
                {{ $product->title }}
            </a>
        </h3>

        <p class="mt-2 inline-flex w-fit rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 {{ conditionTone($product->condition_status) }}">
            {{ $product->condition_status ?: 'Kondisi tidak dicantumkan' }}
        </p>

        <div class="mt-auto flex items-end justify-between gap-3 pt-4">
            <div>
                <p class="text-base font-extrabold tracking-tight text-accent-700">{{ rupiah($product->price) }}</p>
                @if ($product->seller)
                    <p class="mt-0.5 text-xs text-ink-500">{{ \Illuminate\Support\Str::limit($product->seller->name, 18) }}</p>
                @endif
            </div>

            @php $wa = waLink($product->seller?->phone, 'Halo ' . ($product->seller?->name ?? 'penjual') . ', saya tertarik dengan ' . $product->title . ' di KosKuy.'); @endphp
            <a
                href="{{ $wa ?? route('thrift.show', $product->id) }}"
                @if ($wa) target="_blank" rel="noopener" @endif
                class="grid size-9 place-items-center rounded-full bg-ink-100 text-ink-600 transition-colors hover:bg-brand-700 hover:text-white"
                aria-label="{{ $wa ? 'Tanya penjual tentang ' . $product->title : 'Lihat detail ' . $product->title }}"
            >
                <x-ui.icon name="chat-bubble-oval-left" class="size-4" />
            </a>
        </div>
    </div>
</article>
