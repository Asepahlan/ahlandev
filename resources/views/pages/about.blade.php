@extends('layouts.app')

@section('title', 'Our Vision & Philosophy')

@section('content')
    <section class="py-40 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-electric/10 rounded-full blur-[120px] -z-10 animate-blob">
        </div>

        <div class="container mx-auto px-6">
            <div class="max-w-4xl">
                <span
                    class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-6 block gsap-reveal">{{ __('About the agency') }}</span>
                <h1 class="text-4xl md:text-6xl lg:text-8xl font-black mb-16 gsap-reveal leading-[0.95] tracking-tighter break-words">
                    {{ __('We build the') }} <span class="text-neutral-500">{{ __('future') }}</span><br>
                    {{ __('of digital') }} <span class="text-gradient-electric">{{ __('branding.') }}</span>
                </h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
                    <div class="gsap-reveal">
                        <h3 class="text-2xl font-bold mb-6 text-white border-l-4 border-electric pl-6">{{ __('Our Story') }}
                        </h3>
                        <p class="text-neutral-400 text-lg leading-relaxed">
                            {{ __('Ahlan Dev was founded on the principle that premium design should be accessible to ambitious brands. We\'ve evolved from a small design studio into a full-service digital agency that defines market leaders.') }}
                        </p>
                    </div>
                    <div class="gsap-reveal">
                        <h3 class="text-2xl font-bold mb-6 text-white border-l-4 border-cyber pl-6">{{ __('Our Vision') }}
                        </h3>
                        <p class="text-neutral-400 text-lg leading-relaxed">
                            {{ __('To bridge the gap between complex technology and human-centric design, creating digital ecosystems that empower businesses to thrive in the modern age of connectivity.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Philosophy -->
    <section class="py-32 bg-carbon/50 relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-24">
                <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Core') }} <span
                        class="text-electric">{{ __('Foundations.') }}</span></h2>
                <p class="text-neutral-500 max-w-xl mx-auto">{{ __('The principles that guide every pixel we place and every line of code we write.') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach (['Precision' => 'cyber', 'Innovation' => 'electric', 'Integrity' => 'white'] as $value => $color)
                    <div class="glass-card p-12 text-center gsap-reveal group hover:scale-105 transition-all duration-500">
                        <div
                            class="w-20 h-20 bg-midnight border border-white/5 rounded-[2rem] flex items-center justify-center mx-auto mb-10 text-3xl font-black text-{{ $color }} group-hover:bg-{{ $color }} group-hover:text-midnight transition-colors shadow-2xl">
                            {{ substr($value, 0, 1) }}
                        </div>
                        <h4 class="text-2xl font-bold mb-6 text-white">{{ __($value) }}</h4>
                        <p class="text-neutral-500 leading-relaxed text-sm">{{ __('Every project we undertake is guided by our unwavering commitment to :value and excellence.', ['value' => strtolower(__($value))]) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Tech Stack EXHIBITION -->
    <section class="py-32 overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center mb-24 text-center md:text-left">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Tech we') }} <span
                            class="text-neutral-500">{{ __('Master.') }}</span></h2>
                    <p class="text-neutral-400 text-lg italic">{{ __('We use the absolute latest technologies to ensure your brand is fast, secure, and future-proof.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                @foreach (['Laravel', 'Tailwind', 'GSAP', 'Vite', 'React', 'Node.js', 'Figma', 'MySQL', 'Three.js', 'Adobe CC'] as $tech)
                    <div
                        class="glass-card p-6 flex flex-col items-center justify-center border-white/5 hover:border-electric/30 transition-all opacity-60 hover:opacity-100 grayscale hover:grayscale-0 group gsap-reveal">
                        <div class="text-white font-black text-xl tracking-tighter mb-2 group-hover:text-electric">{{ $tech }}
                        </div>
                        <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden mt-2">
                            <div class="h-full bg-electric w-0 group-hover:w-full transition-all duration-700"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection