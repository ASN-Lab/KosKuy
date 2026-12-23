@extends('layouts.app')

@section('title', 'Percakapan | KosKuy')

@section('content')
    <div class="border-b border-ink-100 bg-white">
        <div class="container-page py-7 sm:py-8">
            <a href="{{ route('messages.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 transition hover:text-brand-800">
                <x-ui.icon name="chevron-left" class="size-4" />
                Kembali ke pesan
            </a>

            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3.5">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-50 text-sm font-extrabold text-brand-700">
                        {{ initials($otherUser->name) }}
                    </span>
                    <div class="min-w-0">
                        <h1 class="truncate text-xl font-extrabold text-ink-900">{{ $otherUser->name }}</h1>
                        <p class="mt-0.5 text-xs text-ink-500">Balasan biasanya datang lewat chat ini.</p>
                    </div>
                </div>

                @if ($conversation->listing)
                    <a href="{{ $conversation->listing_type === 'kos' ? route('kos.show', $conversation->listing->id) : route('thrift.show', $conversation->listing->id) }}" class="flex max-w-sm items-center gap-3 rounded-xl border border-ink-200 bg-ink-50/60 px-4 py-2.5 transition hover:border-brand-300 hover:bg-brand-50/50">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-white text-brand-700 shadow-soft">
                            <x-ui.icon :name="$conversation->listing_type === 'kos' ? 'building-office-2' : 'tag'" class="size-4" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[10px] font-bold tracking-wider text-ink-500 uppercase">
                                {{ $conversation->listing_type === 'kos' ? 'Kos' : 'Thrift' }}
                            </span>
                            <span class="block truncate text-[13px] font-bold text-ink-900">{{ $conversation->listing->title }}</span>
                        </span>
                        <x-ui.icon name="arrow-up-right" class="ml-auto size-4 shrink-0 text-ink-500" />
                    </a>
                @endif
            </div>
        </div>
    </div>

    <section class="section-tight">
        <div class="container-page max-w-3xl">
            <div
                class="card flex h-[62vh] min-h-96 flex-col overflow-hidden"
                x-data="{
                    conversationId: {{ $conversation->id }},
                    currentUserId: {{ auth()->id() }},
                    messages: {{ Illuminate\Support\Js::from($conversation->messages) }},
                    newMessage: '',
                    _poll: null,
                    init() {
                        this.scrollToBottom();
                        if (window.Echo) {
                            window.Echo.private('conversation.' + this.conversationId)
                                .listen('MessageSent', (e) => {
                                    this.messages.push(e.message);
                                    this.scrollToBottom();
                                });
                        } else {
                            this._poll = setInterval(async () => {
                                const res = await fetch('{{ route('messages.show', $conversation) }}', {
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                                });
                                if (!res.ok) return;
                                const msgs = await res.json();
                                const known = new Set(this.messages.map(m => m.id));
                                let added = false;
                                msgs.forEach(m => {
                                    if (!known.has(m.id)) {
                                        this.messages.push(m);
                                        added = true;
                                    }
                                });
                                if (added) this.scrollToBottom();
                            }, 3000);
                        }
                    },
                    destroy() {
                        if (this._poll) clearInterval(this._poll);
                    },
                    async sendMessage() {
                        if (!this.newMessage.trim()) return;
                        const body = this.newMessage;
                        this.newMessage = '';

                        const res = await fetch('{{ route('messages.send', $conversation) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').content
                            },
                            body: JSON.stringify({ body })
                        });

                        if (res.ok) {
                            const msg = await res.json();
                            this.messages.push(msg);
                            this.scrollToBottom();
                        }
                    },
                    scrollToBottom() {
                        this.$nextTick(() => {
                            const el = this.$refs.chatContainer;
                            if (el) el.scrollTop = el.scrollHeight;
                        });
                    }
                }"
            >
                <div class="flex-1 space-y-3 overflow-y-auto bg-ink-50/50 p-4 sm:p-6" x-ref="chatContainer">
                    <template x-for="msg in messages" :key="msg.id">
                        <div class="flex" :class="msg.sender_id === currentUserId ? 'justify-end' : 'justify-start'">
                            <div
                                class="max-w-[82%] rounded-2xl px-4 py-2.5 text-sm shadow-soft sm:max-w-[70%]"
                                :class="msg.sender_id === currentUserId
                                    ? 'rounded-br-md bg-brand-700 text-white'
                                    : 'rounded-bl-md border border-ink-100 bg-white text-ink-800'"
                            >
                                <p class="leading-relaxed break-words whitespace-pre-line" x-text="msg.body"></p>
                                <span
                                    class="mt-1 block text-right text-[10px]"
                                    :class="msg.sender_id === currentUserId ? 'text-brand-100' : 'text-ink-500'"
                                    x-text="new Date(msg.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'})"
                                ></span>
                            </div>
                        </div>
                    </template>
                </div>

                <form @submit.prevent="sendMessage" class="flex items-end gap-2 border-t border-ink-100 bg-white p-3 sm:p-4">
                    <label for="chat-message" class="sr-only">Tulis pesan</label>
                    <input
                        id="chat-message"
                        type="text"
                        x-model="newMessage"
                        placeholder="Ketik pesan…"
                        autocomplete="off"
                        class="field flex-1"
                        required
                    >
                    <button type="submit" class="btn btn-md btn-primary shrink-0">
                        <x-ui.icon name="arrow-right" class="size-4" />
                        <span class="hidden sm:inline">Kirim</span>
                        <span class="sr-only sm:hidden">Kirim pesan</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
