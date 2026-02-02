@extends('layouts.admin')

@section('title', __('Inquiries'))

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-8">
        <div>
            <span
                class="text-electric font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">{{ __('Communication Center') }}</span>
            <h1 class="text-5xl font-black text-white tracking-tighter">{{ __('Global') }} <span
                    class="text-neutral-700">{{ __('Inquiries.') }}</span></h1>
            <p class="text-neutral-500 mt-5 text-lg leading-relaxed max-w-2xl">
                {{ __('Review and respond to messages from potential clients and partners.') }}
            </p>
        </div>

        <div class="flex items-center gap-3 p-1 bg-white/[0.02] border border-white/[0.05] rounded-2xl">
            <span class="px-6 py-3 bg-white/5 text-white text-xs font-black uppercase tracking-widest rounded-xl">
                {{ $messages->total() }} {{ __('Total') }}
            </span>
        </div>
    </div>

    <!-- Table Section -->
    <div class="glass-panel rounded-[3rem] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/[0.02] border-b border-white/[0.03]">
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Sender') }}
                        </th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Subject') }}
                        </th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Received') }}
                        </th>
                        <th
                            class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 text-right">
                            {{ __('Operations') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @forelse($messages as $message)
                                    <tr id="row-{{ $message->id }}"
                                        class="hover:bg-white/[0.01] transition-colors group {{ !$message->is_read ? 'bg-white/[0.02] border-l-2 border-electric' : '' }}">
                                        <td class="px-10 py-10">
                                            <div class="flex items-center gap-6">
                                                <div
                                                    class="w-14 h-14 rounded-xl bg-electric/10 border border-electric/20 flex items-center justify-center shrink-0">
                                                    <span class="text-electric font-black text-lg">{{ substr($message->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <span
                                                        class="font-bold text-white block text-lg group-hover:text-electric transition-colors duration-500">{{ $message->name }}</span>
                                                    <span class="text-sm text-neutral-600 mt-1">{{ $message->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-10 py-10">
                                            <div>
                                                <span
                                                    class="font-bold text-white block text-base">{{ $message->subject ?? __('General Inquiry') }}</span>
                                                <p class="text-neutral-500 text-sm mt-2 line-clamp-2 max-w-md">
                                                    {{ Str::limit($message->message, 100) }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="px-10 py-10">
                                            <div class="flex flex-col">
                                                <span
                                                    class="text-white font-bold text-sm">{{ $message->created_at->format('M d, Y') }}</span>
                                                <span
                                                    class="text-neutral-600 text-xs mt-1 uppercase tracking-widest">{{ $message->created_at->format('H:i') }}</span>
                                                <span
                                                    class="text-neutral-700 text-[10px] mt-1 font-black uppercase tracking-widest">{{ $message->created_at->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                        <td class="px-10 py-10 text-right">
                                            <div class="flex justify-end gap-3">
                                                <button @click="openModal('Show', 'Message Details', {{ json_encode([
                            'name' => $message->name,
                            'email' => $message->email,
                            'subject' => $message->subject ?? 'General Inquiry',
                            'message' => $message->message,
                            'date' => $message->created_at->format('F d, Y \a\t H:i'),
                            'ago' => $message->created_at->diffForHumans()
                        ]) }}); markRead({{ $message->id }}) "
                                                    class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-electric/10 hover:text-electric transition-all border border-transparent hover:border-electric/20">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>

                                                <button type="button"
                                                    @click="openDeleteModal('{{ route('admin.messages.destroy', $message) }}', '{{ __('Message from') }} {{ $message->name }}')"
                                                    class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-rose-500/10 hover:text-rose-500 transition-all border border-transparent hover:border-rose-500/20">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-10 py-32 text-center">
                                <span
                                    class="text-neutral-800 text-sm italic font-medium tracking-tight">{{ __('No messages received yet.') }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="px-10 py-8 border-t border-white/[0.03]">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection

<script>
    function markRead(id) {
        // Visually update row immediately
        const row = document.getElementById(`row-${id}`);
        if (row) {
            row.classList.remove('bg-white/[0.02]', 'border-l-2', 'border-electric');
        }

        // Send request
        fetch(`/admin/messages/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                // Optional: Decrement unread counter in navbar if we wanted to manipulate DOM directly
                // const badge = document.querySelector('.unread-badge');
                // logic to decrement...
            }
        });
    }
</script>

@push('modals')
    <div x-show="modalType === 'Show'" class="space-y-8">
        <!-- Header Profile -->
        <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-[2rem] border border-white/5">
            <div
                class="w-16 h-16 rounded-2xl bg-electric/10 border border-electric/20 flex items-center justify-center shrink-0">
                <span class="text-electric font-black text-2xl"
                    x-text="modalData.name ? modalData.name.charAt(0) : ''"></span>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-white tracking-tight" x-text="modalData.name"></h3>
                <p class="text-electric text-sm font-medium mt-1" x-text="modalData.email"></p>
            </div>
        </div>

        <!-- Meta Info -->
        <div class="grid grid-cols-2 gap-4">
            <div class="p-5 bg-white/[0.02] rounded-2xl border border-white/5">
                <span
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 block mb-2">{{ __('Received Date') }}</span>
                <span class="text-white font-bold" x-text="modalData.date"></span>
            </div>
            <div class="p-5 bg-white/[0.02] rounded-2xl border border-white/5">
                <span
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 block mb-2">{{ __('Timeline') }}</span>
                <span class="text-white font-bold" x-text="modalData.ago"></span>
            </div>
        </div>

        <!-- Message Content -->
        <div class="space-y-4">
            <div>
                <span
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-3 block ml-1">{{ __('Subject Line') }}</span>
                <div class="px-6 py-4 bg-white/5 rounded-2xl text-white font-bold border border-white/10">
                    <span x-text="modalData.subject"></span>
                </div>
            </div>

            <div>
                <span
                    class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-3 block ml-1">{{ __('Message Body') }}</span>
                <div
                    class="px-8 py-8 bg-white/[0.02] rounded-[2rem] border border-white/5 text-neutral-300 leading-relaxed whitespace-pre-wrap font-light text-lg">
                    <span x-text="modalData.message"></span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-4">
            <a :href="'mailto:' + modalData.email"
                class="flex-1 py-5 bg-electric text-midnight font-black rounded-2xl uppercase tracking-[0.2em] text-xs hover:shadow-[0_0_30px_rgba(204,255,0,0.3)] transition-all flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
                {{ __('Reply via Email') }}
            </a>
            <button @click="closeModal()"
                class="px-8 py-5 bg-white/[0.05] text-white font-bold rounded-2xl uppercase tracking-[0.2em] text-xs hover:bg-white/10 transition-all">
                {{ __('Close') }}
            </button>
        </div>
    </div>
@endpush