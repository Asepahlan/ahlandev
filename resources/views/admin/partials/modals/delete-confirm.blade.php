{{-- Delete Confirmation Modal --}}
<div x-show="deleteModal" x-cloak x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[60] flex items-center justify-center p-6 bg-black/90 backdrop-blur-md">

    <div @click.away="deleteModal = false" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class="w-full max-w-md glass-panel bg-[#0c0c0c] rounded-[2rem] overflow-hidden shadow-2xl">

        {{-- Header --}}
        <div class="p-8 text-center">
            {{-- Warning Icon --}}
            <div
                class="w-20 h-20 mx-auto mb-6 rounded-full bg-rose-500/10 border-2 border-rose-500/30 flex items-center justify-center animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-rose-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            {{-- Title --}}
            <h3 class="text-2xl font-black text-white mb-3 tracking-tight">{{ __('Confirm Deletion') }}</h3>

            {{-- Message --}}
            <p class="text-neutral-400 mb-2 leading-relaxed">{{ __('Are you sure you want to delete') }}</p>
            <p class="text-electric font-bold text-lg mb-4" x-text="deleteTitle"></p>
            <p class="text-rose-400 text-sm font-bold uppercase tracking-widest">
                {{ __('This action cannot be undone') }}</p>
        </div>

        {{-- Actions --}}
        <div class="p-6 bg-white/[0.02] border-t border-white/[0.05] flex gap-4">
            <button @click="deleteModal = false" type="button"
                class="flex-1 px-6 py-4 bg-white/5 text-neutral-400 font-bold rounded-2xl hover:bg-white/10 transition-all uppercase tracking-widest text-sm">
                {{ __('Cancel') }}
            </button>

            <button @click="executeDelete()" type="button"
                class="flex-1 px-6 py-4 bg-rose-500 text-white font-bold rounded-2xl hover:bg-rose-600 hover:shadow-[0_0_30px_rgba(239,68,68,0.3)] transition-all uppercase tracking-widest text-sm">
                {{ __('Delete') }}
            </button>
        </div>
    </div>
</div>

{{-- Hidden Form for Delete --}}
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>