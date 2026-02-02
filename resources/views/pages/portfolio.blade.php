@extends('layouts.app')

@section('title', __('Project Portfolio'))

@section('content')
    <section class="py-40 relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24">
                <div class="max-w-4xl">
                    <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-6 block gsap-reveal">{{ __('Our Showcase') }}</span>
                    <h1 class="text-4xl md:text-6xl lg:text-8xl font-black mb-10 gsap-reveal leading-[0.95] tracking-tighter break-words">
                        {{ __('World-class') }} <br>
                        <span class="text-gradient-electric">{{ __('digital work.') }}</span>
                    </h1>
                    <p class="text-xl text-neutral-400 max-w-2xl gsap-reveal">
                        {{ __('A curated selection of projects where strategic thinking meets technical excellence and creative mastery.') }}
                    </p>
                </div>
            </div>

            <!-- Portfolio Filter -->
            @php
                $categories = $projects->pluck('category')->unique()->sort();
            @endphp
            
            <div class="flex flex-wrap gap-4 mb-20 gsap-reveal">
                <button class="filter-btn active px-8 py-3 rounded-full border border-white/5 bg-carbon text-white font-bold text-sm hover:border-electric transition-all tracking-widest" data-filter="all">
                    {{ __('ALL PROJECTS') }}
                </button>
                @foreach($categories as $category)
                    <button class="filter-btn px-8 py-3 rounded-full border border-white/5 bg-transparent text-neutral-400 font-bold text-sm hover:border-electric hover:text-white transition-all tracking-widest" data-filter="{{ Str::slug($category) }}">
                        {{ strtoupper($category) }}
                    </button>
                @endforeach
            </div>

            <!-- Projects Grid -->
            <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 gap-16">
                @forelse($projects as $project)
                    <div class="project-card gsap-reveal" data-category="{{ Str::slug($project->category) }}">
                        <a href="{{ route('projects.show', $project->slug) }}" class="group block">
                            <div class="aspect-[16/10] bg-carbon rounded-[3rem] overflow-hidden mb-10 relative border border-white/5">
                                @if($project->image)
                                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center text-neutral-800 font-black text-9xl">
                                        {{ substr($project->title, 0, 2) }}
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-midnight/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-12">
                                    <span class="btn-electric !py-3 !px-6 !text-xs opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 delay-100 uppercase tracking-widest">{{ __('View Details') }}</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-start px-4">
                                <div>
                                    <p class="text-[10px] font-black text-electric uppercase tracking-[0.3em] mb-3">{{ __($project->category) }}</p>
                                    <h3 class="text-3xl font-bold mb-2 group-hover:text-electric transition-colors leading-tight">
                                        {{ __($project->title) }}
                                    </h3>
                                </div>
                                <span class="text-xs font-bold text-neutral-600 uppercase tracking-widest pt-2">{{ $project->client }}</span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full py-40 text-center glass-card border-dashed">
                        <p class="text-neutral-600 italic text-2xl font-medium">{{ __('New case studies are coming soon.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Custom Interaction Script for Filtering -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const items = document.querySelectorAll('.project-card');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Update buttons
                    filterBtns.forEach(b => {
                        b.classList.remove('active', 'bg-carbon', 'text-white', 'border-electric');
                        b.classList.add('bg-transparent', 'text-neutral-400', 'border-white/5');
                    });
                    btn.classList.add('active', 'bg-carbon', 'text-white', 'border-electric');
                    btn.classList.remove('bg-transparent', 'text-neutral-400', 'border-white/5');

                    const filter = btn.getAttribute('data-filter');

                    // Animation with GSAP (if available)
                    if (window.gsap) {
                        const itemsToHide = Array.from(items).filter(item => filter !== 'all' && item.getAttribute('data-category') !== filter);
                        const itemsToShow = Array.from(items).filter(item => filter === 'all' || item.getAttribute('data-category') === filter);

                        gsap.to(itemsToHide, {
                            opacity: 0,
                            scale: 0.8,
                            duration: 0.4,
                            display: 'none',
                            ease: 'power2.inOut'
                        });

                        gsap.to(itemsToShow, {
                            opacity: 1,
                            scale: 1,
                            duration: 0.4,
                            display: 'block',
                            ease: 'power2.inOut'
                        });
                    } else {
                        // Fallback
                        items.forEach(item => {
                            if (filter === 'all' || item.getAttribute('data-category') === filter) {
                                item.style.display = 'block';
                            } else {
                                item.style.display = 'none';
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection