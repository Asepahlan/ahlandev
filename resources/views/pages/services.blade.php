@extends('layouts.app')

@section('title', __('Expert Services & Solutions'))

@section('content')
    <section class="py-40 relative">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl">
                <span
                    class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-6 block gsap-reveal">{{ __('Our Expertise') }}</span>
                <h1 class="text-4xl md:text-6xl lg:text-8xl font-black mb-16 gsap-reveal leading-[0.95] tracking-tighter break-words">
                    {{ __('Solutions that') }} <br>
                    <span class="text-gradient-electric">{{ __('scale brands.') }}</span>
                </h1>
                <p class="text-xl text-neutral-400 max-w-2xl gsap-reveal">
                    {{ __('We combine technical mastery with creative brilliance to deliver digital products that stand out in a crowded market.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Services Grid Detailed -->
    <section class="py-32 bg-carbon/30">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                @forelse($services as $index => $service)
                    <div
                        class="glass-card p-12 border-white/5 hover:border-{{ $index % 2 == 0 ? 'electric' : 'cyber' }}/30 transition-all gsap-reveal group">
                        <div class="flex flex-col md:flex-row gap-8 items-start">
                            <div
                                class="w-16 h-16 bg-midnight border border-white/5 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-midnight transition-all shadow-xl text-{{ $index % 2 == 0 ? 'electric' : 'cyber' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold mb-6 group-hover:text-white transition-colors">
                                    {{ __($service->title) }}
                                </h3>
                                <p class="text-neutral-400 text-lg leading-relaxed mb-8 italic">
                                    {{ $service->description }}
                                </p>
                                <div class="space-y-4">
                                    <h4 class="text-xs font-black uppercase tracking-widest text-neutral-600 mb-4">
                                        {{ __('Core Deliverables') }}</h4>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach(['Strategy', 'Execution', 'Optimization'] as $tag)
                                            <span
                                                class="px-4 py-2 bg-midnight/50 border border-white/5 rounded-full text-xs font-bold text-neutral-500 uppercase tracking-widest">{{ __($tag) }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach(['Digital Branding', 'Web Engineering', 'UX/UI Strategy', 'Brand Growth'] as $default_title)
                        <div class="glass-card p-12 gsap-reveal">
                            <h3 class="text-2xl font-bold mb-4">{{ __($default_title) }}</h3>
                            <p class="text-neutral-500 italic">
                                {{ __('Full-cycle service delivery designed for modern market leadership.') }}</p>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- Methodology / CTA -->
    <section class="py-32">
        <div class="container mx-auto px-6 text-center">
            <span
                class="text-cyber font-bold uppercase tracking-[0.2em] text-xs mb-8 block">{{ __('Our Philosophy') }}</span>
            <h2 class="text-5xl md:text-7xl font-black mb-16 tracking-tighter">{{ __('Why settle for') }} <span
                    class="text-neutral-500 italic">{{ __('average?') }}</span></h2>
            <p class="text-neutral-400 text-xl max-w-3xl mx-auto mb-16 leading-relaxed">
                {{ __('We don\'t just build websites; we build assets that grow with your business. Our methodology is rooted in data, fueled by creativity, and executed with engineering precision.') }}
            </p>
            <div class="flex justify-center gap-6">
                <a href="{{ route('contact') }}" class="btn-electric">{{ __('Ready to Start') }}</a>
            </div>
        </div>
    </section>
@endsection