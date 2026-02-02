@extends('layouts.app')

@section('title', __('Search Results'))

@section('content')
    <section class="py-32 md:py-48 relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl">
                <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-6 block gsap-reveal">{{ __('Search Experience') }}</span>
                <h1 class="text-5xl md:text-8xl font-black mb-12 gsap-reveal leading-[0.9] tracking-tighter">
                    @if(empty($query))
                        {{ __('Discover') }} <br>
                        <span class="text-gradient-electric uppercase">{{ __('Everything') }}</span>
                    @else
                        {{ __('Results for') }} <br>
                        <span class="text-gradient-electric">"{{ $query }}"</span>
                    @endif
                </h1>

                <form action="{{ route('search') }}" method="GET" class="relative max-w-2xl gsap-reveal group">
                    <input type="text" name="q" value="{{ $query }}" placeholder="{{ __('What are you looking for?') }}..."
                        class="w-full px-8 py-6 bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 text-white focus:outline-none focus:border-electric transition-all pr-24 text-lg">
                    <button type="submit"
                        class="absolute right-3 top-3 bottom-3 px-8 bg-electric text-midnight rounded-xl font-black hover:scale-105 active:scale-95 transition-all shadow-[0_0_20px_rgba(204,255,0,0.3)]">{{ __('Search') }}</button>
                </form>
            </div>
        </div>
        
        <!-- Background Decoration -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-electric/5 to-transparent pointer-events-none"></div>
    </section>

    <!-- Search Results Content -->
    <section class="py-24 bg-midnight/50">
        <div class="container mx-auto px-6">
            @php $totalResults = $services->count() + $projects->count() + $posts->count(); @endphp

            @if($totalResults == 0)
                <div class="py-24 px-8 text-center glass-card border-white/5 relative overflow-hidden">
                    <div class="relative z-10 max-w-2xl mx-auto">
                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-8 border border-white/10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-white mb-4">
                            @if(empty($query)) 
                                {{ __('Start your journey') }}
                            @else
                                {{ __('No matches found') }}
                            @endif
                        </h2>
                        <p class="text-neutral-500 text-lg mb-12">
                            {{ empty($query) ? __('Enter a keyword above to find projects, services, or insights.') : __('We couldn\'t find anything matching your search. Try these popular topics instead:') }}
                        </p>
                        
                        <div class="flex flex-wrap justify-center gap-4">
                            @php $suggestions = ['Web Design', 'Branding', 'Development', 'Creative', 'Mobile App']; @endphp
                            @foreach($suggestions as $suggestion)
                                <a href="{{ route('search', ['q' => $suggestion]) }}" 
                                   class="px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/5 rounded-full text-sm font-bold text-neutral-400 hover:text-electric transition-all">
                                    #{{ $suggestion }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="space-y-32">

                    @if($projects->count() > 0)
                        <div>
                            <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-neutral-600 mb-10 flex items-center gap-4">
                                <span class="w-12 h-px bg-electric/30"></span>
                                {{ __('Matched Projects') }}
                                <span class="flex-1 h-px bg-white/5"></span>
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                @foreach($projects as $project)
                                    <a href="{{ route('projects.show', $project->slug) }}"
                                        class="group block glass-card p-8 border-white/5 hover:border-electric/30 transition-all hover:shadow-[0_0_40px_rgba(204,255,0,0.1)]">
                                        <div class="flex gap-8 items-center">
                                            <div
                                                class="w-24 h-24 rounded-2xl overflow-hidden bg-midnight shrink-0 border border-white/10 group-hover:border-electric/30 transition-colors">
                                                @if($project->image)
                                                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                                                        class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-electric uppercase tracking-widest mb-2">{{ $project->category }}</p>
                                                <h3 class="text-2xl font-bold group-hover:text-white transition-colors leading-tight mb-2">
                                                    {{ $project->title }}</h3>
                                                <p class="text-neutral-500 text-xs font-bold uppercase tracking-widest">{{ $project->client }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($posts->count() > 0)
                        <div>
                            <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-neutral-600 mb-10 flex items-center gap-4">
                                <span class="w-12 h-px bg-cyber/30"></span>
                                {{ __('Strategic Insights') }}
                                <span class="flex-1 h-px bg-white/5"></span>
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                @foreach($posts as $post)
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                        class="group block glass-card p-8 border-white/5 hover:border-cyber/30 transition-all hover:shadow-[0_0_40px_rgba(0,240,255,0.1)]">
                                        <div class="flex gap-8 items-center">
                                            <div
                                                class="w-24 h-24 rounded-2xl overflow-hidden bg-midnight shrink-0 border border-white/10 group-hover:border-cyber/30 transition-colors flex items-center justify-center font-black">
                                                @if($post->image)
                                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                                @else
                                                    <span class="text-cyber/20 text-3xl">IN</span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-cyber uppercase tracking-widest mb-2">{{ $post->category }}</p>
                                                <h3 class="text-2xl font-bold group-hover:text-white transition-colors leading-tight mb-2">
                                                    {{ $post->title }}</h3>
                                                <p class="text-neutral-500 text-xs line-clamp-1 italic">{{ $post->excerpt }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($services->count() > 0)
                        <div>
                            <h2 class="text-[10px] font-black uppercase tracking-[0.4em] text-neutral-600 mb-10 flex items-center gap-4">
                                <span class="w-12 h-px bg-white/10"></span>
                                {{ __('Our Capabilities') }}
                                <span class="flex-1 h-px bg-white/5"></span>
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                @foreach($services as $service)
                                    <a href="{{ route('services') }}"
                                        class="block glass-card p-10 border-white/5 hover:border-white/20 transition-all hover:scale-[1.02] duration-500">
                                        <div class="w-12 h-12 bg-midnight border border-white/5 rounded-xl flex items-center justify-center text-white mb-8 group-hover:bg-electric transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-2xl font-bold mb-4 text-white">{{ $service->title }}</h3>
                                        <p class="text-neutral-500 text-sm leading-relaxed">{{ Str::limit($service->description, 100) }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            @endif
        </div>
    </section>
@endsection