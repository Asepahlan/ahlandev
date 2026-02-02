@extends('layouts.app')

@section('title', $project->title)
@section('meta_description', Str::limit(strip_tags($project->description), 160))

@section('content')
    <section class="pt-40 pb-20 relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <!-- Header Info -->
            <div class="max-w-4xl mx-auto text-center mb-16">
                <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-8 block gsap-reveal">
                    {{ $project->category ?? 'Project Case' }}
                </span>
                <h1
                    class="text-3xl sm:text-5xl md:text-7xl lg:text-8xl font-black mb-10 leading-[0.9] tracking-tighter gsap-reveal break-words">
                    {{ $project->title }}
                </h1>

                <div class="flex flex-wrap justify-center gap-8 md:gap-16 text-left gsap-reveal">
                    @if($project->client)
                        <div>
                            <span
                                class="block text-xs text-neutral-500 font-bold uppercase tracking-widest mb-1">{{ __('Client') }}</span>
                            <span class="text-xl font-bold">{{ $project->client }}</span>
                        </div>
                    @endif

                    @if($project->created_at)
                        <div>
                            <span
                                class="block text-xs text-neutral-500 font-bold uppercase tracking-widest mb-1">{{ __('Year') }}</span>
                            <span class="text-xl font-bold">{{ $project->created_at->format('Y') }}</span>
                        </div>
                    @endif

                    @if($project->url)
                        <div class="flex items-center">
                            <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer"
                                class="btn-electric !py-3 !px-8 text-sm group">
                                {{ __('Visit Live Site') }}
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Main Image -->
            <div class="max-w-6xl mx-auto mb-24 gsap-reveal">
                <div
                    class="aspect-[16/9] rounded-[2rem] md:rounded-[3rem] overflow-hidden bg-carbon border border-white/5 shadow-2xl relative group">
                    @if($project->image)
                        <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center text-neutral-800 font-black text-9xl">
                            {{ substr($project->title, 0, 2) }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Content / Case Study -->
            <div class="max-w-3xl mx-auto">
                <div class="prose prose-invert prose-lg prose-electric max-w-none gsap-reveal">
                    <h2 class="text-3xl font-bold mb-8">{{ __('The Challenge') }}</h2>
                    <div class="text-neutral-400 leading-relaxed mb-12">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>

                <!-- Back Navigation -->
                <div class="mt-20 pt-10 border-t border-white/5 text-center gsap-reveal">
                    <a href="{{ route('portfolio') }}"
                        class="inline-flex items-center text-neutral-400 hover:text-electric transition-colors font-bold tracking-widest uppercase text-xs group">
                        <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                        </svg>
                        {{ __('Back to Portfolio') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Next Project (Optional: simple logic to get next project) -->
    @php
        $nextProject = App\Models\Project::where('is_published', true)->where('id', '>', $project->id)->first();
        if (!$nextProject) {
            $nextProject = App\Models\Project::where('is_published', true)->first();
        }
    @endphp

    @if($nextProject && $nextProject->id !== $project->id)
        <section class="py-24 bg-carbon border-t border-white/5">
            <div class="container mx-auto px-6 text-center">
                <p class="text-neutral-500 font-bold uppercase tracking-widest text-xs mb-6">{{ __('Next Project') }}</p>
                <a href="{{ route('projects.show', $nextProject->slug) }}" class="group inline-block">
                    <h2 class="text-4xl md:text-6xl font-black group-hover:text-electric transition-colors duration-300">
                        {{ $nextProject->title }}
                    </h2>
                </a>
            </div>
        </section>
    @endif

@endsection