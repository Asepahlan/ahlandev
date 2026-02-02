@extends('layouts.app')

@section('title', __('Page Not Found'))

@section('content')
    <section class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background Blobs -->
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-electric/5 rounded-full blur-[120px] animate-pulse">
            </div>
        </div>

        <div class="container mx-auto px-6 text-center relative z-10">
            <h1
                class="text-[150px] md:text-[250px] font-black leading-none text-transparent bg-clip-text bg-gradient-to-b from-white/10 to-transparent select-none relative">
                404
                <span
                    class="absolute top-0 left-0 w-full h-full flex items-center justify-center text-electric/10 blur-xl">404</span>
            </h1>

            <div class="gsap-reveal -mt-10 md:-mt-20 relative z-20">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 uppercase tracking-tight">
                    {{ __('System Glitch Detected') }}
                </h2>
                <p class="text-neutral-500 max-w-md mx-auto mb-10 text-lg">
                    {{ __('The coordinates you are looking for seem to be lost in the digital void.') }}
                </p>

                <a href="{{ route('home') }}" class="btn-electric group relative overflow-hidden">
                    <span class="relative z-10">{{ __('RETURN TO BASE') }}</span>
                    <div
                        class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                    </div>
                </a>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-20"
            style="background-image: linear-gradient(rgba(204, 255, 0, 0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(204, 255, 0, 0.05) 1px, transparent 1px); background-size: 50px 50px;">
        </div>
    </section>
@endsection