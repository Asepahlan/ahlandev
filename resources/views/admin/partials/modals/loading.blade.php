{{-- Loading Overlay --}}
<div x-show="loading" x-cloak
    class="fixed inset-0 z-[70] flex items-center justify-center bg-black/80 backdrop-blur-sm">

    <div class="text-center">
        {{-- Spinner --}}
        <div class="relative w-24 h-24 mx-auto mb-6">
            <div class="absolute inset-0 border-4 border-white/10 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-transparent border-t-electric rounded-full animate-spin"></div>
        </div>

        {{-- Text --}}
        <p class="text-white font-bold text-lg mb-2" x-text="loadingText || '{{ __('Processing...') }}'"></p>
        <p class="text-neutral-500 text-sm uppercase tracking-widest">{{ __('Please wait') }}</p>
    </div>
</div>