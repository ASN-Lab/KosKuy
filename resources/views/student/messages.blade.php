@extends('layouts.app')

@section('title', 'Pesan | KosKuy')
@section('meta_description', 'Lihat dan lanjutkan percakapanmu dengan pemilik kos dan penjual thrift di KosKuy.')

@section('content')
    {{-- Header --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page py-9 sm:py-11">
            <span class="eyebrow">Kotak masuk</span>
            <h1 class="heading-lg mt-2">Pesan</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500">
                Lanjutkan percakapan dengan pemilik kos atau penjual barang thrift.
            </p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container-page">
            @if ($conversations->isEmpty())
                @include('partials.empty-state', [
                    'icon' => 'chat-bubble-oval-left',
                    'title' => 'Belum ada percakapan',
                    'description' => 'Mulai chat dari halaman detail kos atau barang thrift yang kamu minati.',
                    'actionLabel' => 'Jelajahi kos',
                    'actionHref' => route('kos.index'),
                ])
            @else
                <div class="card max-w-3xl overflow-hidden">
                    <ul class="divide-y divide-ink-100">
                        @foreach ($conversations as $conversation)
                            @php
                                $other = $conversation->student_id === auth()->id() ? $conversation->owner : $conversation->student;
                                $listing = $conversation->listing;
                            @endphp
                            <li>
                                <a href="{{ route('messages.show', $conversation) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-ink-50/70 sm:px-6">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-extrabold text-brand-700">
                                        {{ $other ? initials($other->name) : '?' }}
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <p class="truncate font-bold text-ink-900">{{ $other?->name ?? 'Pengguna' }}</p>
                                            <span class="badge shrink-0 {{ $conversation->listing_type === 'thrift' ? 'bg-accent-50 text-accent-700 ring-1 ring-accent-100' : 'bg-brand-50 text-brand-700 ring-1 ring-brand-100' }}">
                                                {{ $conversation->listing_type === 'kos' ? 'Kos' : 'Thrift' }}
                                            </span>
                                        </div>
                                        <p class="mt-1 truncate text-sm text-ink-500">
                                            @if ($listing)
                                                {{ $listing->title }}
                                            @else
                                                Listing sudah tidak tersedia
                                            @endif
                                        </p>
                                    </div>

                                    <span class="hidden shrink-0 text-xs whitespace-nowrap text-ink-500 sm:block">
                                        {{ $conversation->last_message_at?->diffForHumans() ?? 'Baru' }}
                                    </span>
                                    <x-ui.icon name="chevron-right" class="size-5 shrink-0 text-ink-500" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
@endsection
