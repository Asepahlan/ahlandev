@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', Str::limit(strip_tags($post->excerpt ?? $post->content), 160))

@section('content')
    <article class="pt-40 pb-32">
        <div class="container mx-auto px-6">
            <!-- Header -->
            <div class="max-w-4xl mx-auto mb-16 text-center">
                <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-8 block gsap-reveal">
                    {{ $post->category }}
                </span>
                <h1
                    class="text-3xl sm:text-5xl md:text-6xl lg:text-8xl font-black mb-10 leading-tight tracking-tighter gsap-reveal break-words">
                    {{ $post->title }}
                </h1>
                <div
                    class="flex items-center justify-center gap-8 text-neutral-500 font-bold uppercase text-[10px] tracking-widest gsap-reveal">
                    <span>{{ __('Published on') }}
                        {{ $post->published_at ? $post->published_at->format('F d, Y') : $post->created_at->format('F d, Y') }}</span>
                    <span class="w-1.5 h-1.5 bg-neutral-800 rounded-full"></span>
                    <span>{{ __('5 Min Read') }}</span>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="max-w-6xl mx-auto mb-24 gsap-reveal">
                <div class="aspect-video rounded-[3rem] overflow-hidden bg-carbon border border-white/5 shadow-2xl">
                    @if($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-neutral-800 font-black text-9xl">
                            IN
                        </div>
                    @endif
                </div>
            </div>

            <!-- Content -->
            <div class="max-w-3xl mx-auto">
                <div class="prose prose-invert prose-lg prose-electric max-w-none">
                    <p class="text-2xl text-white font-medium mb-12 italic border-l-4 border-electric pl-8 leading-relaxed">
                        {{ $post->excerpt }}
                    </p>

                    <div class="text-neutral-400 text-lg leading-relaxed space-y-8">
                        {!! $post->content !!}
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-24 pt-12 border-t border-white/5 text-center">
                    <a href="{{ route('blog') }}"
                        class="text-sm font-bold text-electric hover:glow-lime transition-all">{{ __('Back to all Insights') }}</a>
                </div>
            </div>
        </div>
    </article>
@endsection