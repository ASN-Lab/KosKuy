@props([
    'title',
    'eyebrow' => null,
    'description' => null,
    'align' => 'center', // center | left
    'level' => 'h2',
])

{{--
    Section heading used across the landing page.

    `$title` and `$description` are echoed unescaped so marketing copy can carry
    inline highlights. Only ever pass developer authored strings here - never
    user input.
--}}

@php
    $alignClass = $align === 'center'
        ? 'mx-auto max-w-2xl items-center text-center'
        : 'max-w-2xl items-start text-left';
@endphp

<div class="flex flex-col {{ $alignClass }}">
    @if ($eyebrow)
        <span class="eyebrow mb-2.5">
            {{ $eyebrow }}
        </span>
    @endif

    <{{ $level }} class="heading-lg text-ink-900">{!! $title !!}</{{ $level }}>

    @if ($description)
        <p class="lede mt-4 max-w-xl">{!! $description !!}</p>
    @endif
</div>
