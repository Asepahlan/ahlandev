@extends('layouts.admin')

@section('title', __('Newsletter'))

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-8">
        <div>
            <span class="text-electric font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">{{ __('Audience Management') }}</span>
            <h1 class="text-5xl font-black text-white tracking-tighter">{{ __('Newsletter') }} <span class="text-neutral-700">{{ __('Subscribers.') }}</span></h1>
            <p class="text-neutral-500 mt-5 text-lg leading-relaxed max-w-2xl">
                {{ __('Manage your growing community of engaged subscribers.') }}</p>
        </div>

        <div class="flex items-center gap-3">
            <div class="p-1 bg-white/[0.02] border border-white/[0.05] rounded-2xl flex items-center gap-2">
                <span class="px-6 py-3 bg-white/5 text-white text-xs font-black uppercase tracking-widest rounded-xl">
                    {{ $subscribers->total() }} {{ __('Subscribers') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="glass-panel rounded-[3rem] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/[0.02] border-b border-white/[0.03]">
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Email Address') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Subscribed Date') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Status') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 text-right">
                            {{ __('Operations') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @forelse($subscribers as $subscriber)
                        <tr class="hover:bg-white/[0.01] transition-colors group">
                            <td class="px-10 py-10">
                                <div class="flex items-center gap-6">
                                    <div class="w-12 h-12 rounded-xl bg-electric/10 border border-electric/20 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-electric" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="font-bold text-white block text-lg group-hover:text-electric transition-colors duration-500">{{ $subscriber->email }}</span>
                                        <span class="text-sm text-neutral-600 mt-1 uppercase tracking-widest text-[10px] font-black">{{ __('Active Subscriber') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-10">
                                <div class="flex flex-col">
                                    <span class="text-white font-bold text-sm">{{ $subscriber->created_at->format('M d, Y') }}</span>
                                    <span class="text-neutral-600 text-xs mt-1 uppercase tracking-widest">{{ $subscriber->created_at->format('H:i') }}</span>
                                    <span class="text-neutral-700 text-[10px] mt-1 font-black uppercase tracking-widest">{{ $subscriber->created_at->diffForHumans() }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-10">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] bg-electric/10 text-electric border border-electric/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-electric animate-pulse"></span>
                                    {{ __('Active') }}
                                </span>
                            </td>
                            <td class="px-10 py-10 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="mailto:{{ $subscriber->email }}"
                                        class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-electric/10 hover:text-electric transition-all border border-transparent hover:border-electric/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </a>

                                    <button type="button"
                                        @click="openDeleteModal('{{ route('admin.subscribers.destroy', $subscriber) }}', '{{ $subscriber->email }}')"
                                        class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-rose-500/10 hover:text-rose-500 transition-all border border-transparent hover:border-rose-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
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
                                <span class="text-neutral-800 text-sm italic font-medium tracking-tight">{{ __('No subscribers yet.') }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscribers->hasPages())
            <div class="px-10 py-8 border-t border-white/[0.03]">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>
@endsection
