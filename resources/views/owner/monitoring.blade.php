@extends('layouts.app')

@section('title', 'Monitoring Kos ' . $kos->title . ' | KosKuy')

@section('content')
    <section class="border-b border-ink-200/70 bg-paper">
        <div class="container-page py-8 sm:py-10">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-ink-500">
                <a href="{{ route('owner.dashboard') }}" class="font-semibold transition hover:text-brand-700">Dashboard</a>
                <x-ui.icon name="chevron-right" class="size-3.5 text-ink-500" />
                <span class="truncate font-semibold text-ink-900">Monitoring</span>
            </nav>

            <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="heading-lg">{{ $kos->title }}</h1>
                    <p class="mt-2 flex items-start gap-1.5 text-sm text-ink-600">
                        <x-ui.icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-ink-500" />
                        {{ $kos->address }}
                    </p>
                </div>

                <span class="badge w-fit {{ $kos->is_available ? 'badge-brand' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-100' }}">
                    {{ $kos->is_available ? 'Tersedia' : 'Tidak tersedia' }}
                </span>
            </div>
        </div>
    </section>

    <section class="bg-paper pb-16">
        <div class="container-page">
            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Kamar --}}
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-extrabold text-ink-900">Kamar ({{ $kos->rooms->count() }})</h2>

                    <form method="POST" action="{{ route('owner.rooms.store') }}" class="mt-5 grid gap-3 rounded-2xl border border-ink-200 bg-paper p-4 sm:grid-cols-[1fr_1fr_auto]">
                        @csrf
                        <input type="hidden" name="kos_id" value="{{ $kos->id }}">
                        <div>
                            <label for="room_name" class="field-label">Nama kamar</label>
                            <input id="room_name" type="text" name="room_name" placeholder="Contoh: Kamar 3" required class="field">
                        </div>
                        <div>
                            <label for="tenant_name" class="field-label">Penghuni (opsional)</label>
                            <input id="tenant_name" type="text" name="tenant_name" placeholder="Nama penghuni" class="field">
                        </div>
                        <button type="submit" class="btn btn-md btn-primary self-end">
                            <x-ui.icon name="plus-circle" class="size-4" />
                            Tambah
                        </button>
                    </form>

                    <div class="mt-5 space-y-3">
                        @forelse ($kos->rooms as $room)
                            <form method="POST" action="{{ route('owner.rooms.update', $room) }}" class="rounded-2xl border border-ink-200 p-4">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-2 sm:grid-cols-[1fr_1fr_auto]">
                                    <div>
                                        <label for="room-name-{{ $room->id }}" class="sr-only">Nama kamar</label>
                                        <input id="room-name-{{ $room->id }}" type="text" name="room_name" value="{{ $room->room_name }}" required class="field">
                                    </div>
                                    <div>
                                        <label for="tenant-name-{{ $room->id }}" class="sr-only">Nama penghuni</label>
                                        <input id="tenant-name-{{ $room->id }}" type="text" name="tenant_name" value="{{ $room->tenant_name ?? '' }}" placeholder="Penghuni" class="field">
                                    </div>
                                    <span class="badge w-fit self-center {{ $room->is_occupied ? 'bg-sun-50 text-sun-700 ring-1 ring-sun-200' : 'badge-brand' }}">
                                        {{ $room->is_occupied ? 'Terisi' : 'Kosong' }}
                                    </span>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <label class="flex cursor-pointer items-center gap-2 text-sm text-ink-600">
                                        <input type="checkbox" name="is_occupied" value="1" @checked($room->is_occupied) class="checkbox">
                                        Tandai terisi manual
                                    </label>
                                    <div class="flex items-center gap-2">
                                        <button type="submit" class="btn btn-sm btn-outline">
                                            <x-ui.icon name="check" class="size-4" />
                                            Simpan
                                        </button>
                                        <button type="button" class="btn btn-sm text-rose-700 hover:bg-rose-50"
                                            onclick="document.getElementById('delete-room-{{ $room->id }}').submit()">
                                            <x-ui.icon name="minus-circle" class="size-4" />
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <form id="delete-room-{{ $room->id }}" method="POST" action="{{ route('owner.rooms.delete', $room) }}" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        @empty
                            <p class="rounded-2xl border border-dashed border-ink-200 bg-paper px-4 py-5 text-sm text-ink-600">
                                Belum ada kamar. Tambahkan kamar pertama di form atas.
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- Fasilitas --}}
                <div class="card p-5 sm:p-6">
                    <h2 class="text-lg font-extrabold text-ink-900">Kondisi fasilitas</h2>

                    <div class="mt-5 space-y-3">
                        @forelse ($kos->facilities as $facility)
                            <form method="POST" action="{{ route('owner.facilities.update', $facility) }}" class="rounded-2xl border border-ink-200 p-4">
                                @csrf
                                @method('PATCH')
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-ink-800">{{ $facility->facility_name }}</span>
                                    <span class="badge {{ $facility->condition_status === 'normal' ? 'badge-brand' : 'bg-sun-50 text-sun-700 ring-1 ring-sun-200' }}">
                                        {{ $facility->condition_status === 'normal' ? 'Normal' : 'Dalam perbaikan' }}
                                    </span>
                                </div>

                                <div class="mt-3 grid gap-2 sm:grid-cols-[auto_1fr_auto]">
                                    <div>
                                        <label for="condition-{{ $facility->id }}" class="sr-only">Kondisi</label>
                                        <select id="condition-{{ $facility->id }}" name="condition_status" class="field h-10">
                                            <option value="normal" @selected($facility->condition_status === 'normal')>Normal</option>
                                            <option value="under_repair" @selected($facility->condition_status === 'under_repair')>Dalam perbaikan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="notes-{{ $facility->id }}" class="sr-only">Catatan</label>
                                        <input id="notes-{{ $facility->id }}" type="text" name="notes" placeholder="Catatan (opsional)" class="field h-10">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline h-10">
                                        <x-ui.icon name="arrow-path" class="size-4" />
                                        Update
                                    </button>
                                </div>

                                @if ($facility->lastUpdater)
                                    <p class="mt-2.5 text-xs text-ink-500">Terakhir diperbarui oleh {{ $facility->lastUpdater->name }}</p>
                                @endif
                            </form>
                        @empty
                            <p class="rounded-2xl border border-dashed border-ink-200 bg-paper px-4 py-5 text-sm text-ink-600">
                                Belum ada fasilitas terdaftar untuk kos ini.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Riwayat --}}
            <div class="mt-8">
                <h2 class="heading-md">Riwayat pemantauan</h2>

                <div class="card mt-5 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[720px] text-left text-sm">
                            <thead class="border-b border-ink-200 bg-ink-50 text-xs font-bold tracking-wide text-ink-600 uppercase">
                                <tr>
                                    <th class="px-5 py-3.5">Waktu</th>
                                    <th class="px-5 py-3.5">Subjek</th>
                                    <th class="px-5 py-3.5">Status</th>
                                    <th class="px-5 py-3.5">Catatan</th>
                                    <th class="px-5 py-3.5">Diperbarui oleh</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-ink-100">
                                @forelse ($kos->conditionUpdates as $update)
                                    <tr>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-ink-600">{{ $update->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-5 py-3.5 font-semibold text-ink-800">{{ $update->subject instanceof \App\Models\KosFacility ? $update->subject->facility_name : $update->subject_type }}</td>
                                        <td class="px-5 py-3.5">
                                            <span class="badge {{ $update->status === 'normal' ? 'badge-brand' : 'bg-sun-50 text-sun-700 ring-1 ring-sun-200' }}">
                                                {{ $update->status === 'normal' ? 'Normal' : 'Dalam perbaikan' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-ink-600">{{ $update->notes ?? 'Tanpa catatan' }}</td>
                                        <td class="px-5 py-3.5 text-ink-600">{{ $update->updater->name ?? 'Sistem' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-10 text-center text-sm text-ink-500">Belum ada riwayat pemantauan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
