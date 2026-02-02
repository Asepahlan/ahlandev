@extends('layouts.app')

@section('title', __('Modern Digital Brand Agency'))

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden bg-mesh">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl">
                <span
                    class="inline-block px-4 py-1.5 bg-electric/10 text-electric text-xs font-bold uppercase tracking-[0.2em] rounded-full mb-8 gsap-reveal glow-lime">
                    Ahlan Dev Agency
                </span>
                <h1 class="text-4xl md:text-7xl lg:text-9xl font-extrabold tracking-tighter leading-[0.95] mb-10 gsap-reveal">
                    {{ __('Elevating brands through') }} <br>
                    <span class="text-gradient-electric">{{ __('digital excellence.') }}</span>
                </h1>
                <p class="text-xl text-neutral-400 mb-12 leading-relaxed max-w-2xl gsap-reveal">
                    {{ __('We craft premium digital experiences that resonate, inspire, and drive growth for forward-thinking companies in the modern era.') }}
                </p>
                <div class="flex flex-col sm:flex-row gap-6 gsap-reveal">
                    <a href="{{ route('portfolio') }}" class="btn-electric">
                        {{ __('View Our Work') }}
                    </a>
                    <a href="{{ route('services') }}" class="btn-outline">
                        {{ __('Explore Services') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Animated BG Element -->
        <div class="absolute top-1/2 right-[-10%] w-[600px] h-[600px] bg-electric/5 rounded-full blur-[150px] -z-10 animate-blob"></div>
    </section>

    <!-- Expertise Stats -->
    <section class="py-12 border-y border-white/5 bg-carbon/30">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach([
                    ['label' => __('Projects Completed'), 'value' => $stats['projects_count']],
                    ['label' => __('Happy Clients'), 'value' => $stats['clients_count']],
                    ['label' => __('Years Experience'), 'value' => $stats['years_count']],
                    ['label' => __('Awards Won'), 'value' => '12']
                ] as $stat)
                    <div class="text-center md:text-left gsap-reveal">
                        <div class="text-4xl md:text-5xl font-black text-white mb-2">{{ $stat['value'] }}</div>
                        <div class="text-xs uppercase tracking-widest text-neutral-500 font-bold">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="py-32 relative">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-6">{{ __('Our specialized') }} <br><span class="text-neutral-500">{{ __('services.') }}</span></h2>
                    <p class="text-neutral-400 text-lg">{{ __('Tailored solutions for modern digital challenges, built with precision and passion.') }}</p>
                </div>
                <a href="{{ route('services') }}"
                    class="mt-8 md:mt-0 text-sm font-bold uppercase tracking-widest text-electric border-b-2 border-electric/20 hover:border-electric transition-all pb-2">
                    {{ __('Explore All Services') }}
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div
                        class="glass-card p-10 hover:border-electric/30 hover:shadow-2xl hover:shadow-electric/10 transition-all group gsap-reveal">
                        <div
                            class="w-16 h-16 bg-midnight border border-white/5 rounded-2xl flex items-center justify-center mb-10 group-hover:bg-electric group-hover:text-midnight transition-all duration-500 shadow-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 group-hover:text-electric transition-colors">{{ __($service->title) }}</h3>
                        <p class="text-neutral-400 leading-relaxed mb-6 italic">
                            {{ Str::limit($service->description, 120) }}
                        </p>
                    </div>
                @empty
                    @foreach([__('Digital Branding'), __('Web Engineering'), __('UX Strategy')] as $default)
                        <div class="glass-card p-10 gsap-reveal">
                            <div class="w-16 h-16 bg-midnight border border-white/5 rounded-2xl mb-10"></div>
                            <h3 class="text-2xl font-bold mb-4">{{ $default }}</h3>
                            <p class="text-neutral-500">{{ __('Premium digital solutions tailored for your business needs.') }}</p>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- The Process Section -->
    <section class="py-32 bg-carbon">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-24">
                <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-4 block">{{ __('Our Workflow') }}</span>
                <h2 class="text-3xl md:text-5xl font-extrabold mb-6">{{ __('How we bring') }} <br>{{ __('your') }} <span class="text-electric">{{ __('vision to life.') }}</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-px bg-white/5 -z-0"></div>
                
                @foreach([
                    ['step' => '01', 'title' => __('Discovery'), 'desc' => __('We dive deep into your brand, goals, and audience.')],
                    ['step' => '02', 'title' => __('Design'), 'desc' => __('Crafting high-end visuals and intuitive experiences.')],
                    ['step' => '03', 'title' => __('Develop'), 'desc' => __('Building lightning-fast, scalable digital solutions.')],
                    ['step' => '04', 'title' => __('Launch'), 'desc' => __('Refining and deploying for maximal market impact.')]
                ] as $item)
                    <div class="relative z-10 p-8 glass-card border-none bg-midnight/50 text-center gsap-reveal">
                        <div class="w-12 h-12 bg-electric text-midnight rounded-full flex items-center justify-center font-black mx-auto mb-6 shadow-[0_0_20px_rgba(204,255,0,0.5)]">
                            {{ $item['step'] }}
                        </div>
                        <h4 class="text-xl font-bold mb-4">{{ $item['title'] }}</h4>
                        <p class="text-neutral-500 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest Work -->
    <section class="py-32">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20">
                <div class="max-w-xl">
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-6">{{ __('Selected') }} <span class="text-neutral-500">{{ __('work.') }}</span></h2>
                    <p class="text-neutral-400 text-lg">{{ __('A glimpse into our recent digital success stories and brand evolutions.') }}</p>
                </div>
                <a href="{{ route('portfolio') }}"
                    class="mt-8 md:mt-0 text-sm font-bold uppercase tracking-widest text-electric border-b-2 border-electric/20 hover:border-electric transition-all pb-2">
                    {{ __('View Full Portfolio') }}
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
                @forelse($projects as $project)
                    <a href="{{ route('projects.show', $project->slug) }}" class="group gsap-reveal block">
                        <div class="aspect-[16/10] bg-carbon rounded-[2.5rem] overflow-hidden mb-10 relative border border-white/5">
                            @if($project->image)
                                <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center text-neutral-800 font-black text-9xl">
                                    {{ substr($project->title, 0, 2) }}
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-midnight/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-12">
                                <span class="btn-electric !py-3 !px-6 !text-xs opacity-0 group-hover:opacity-100 transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 delay-100 uppercase tracking-widest">{{ __('View Case Study') }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-start px-4">
                            <div>
                                <p class="text-[10px] font-black text-electric uppercase tracking-[0.3em] mb-3">{{ $project->category }}
                                </p>
                                <h3 class="text-3xl font-bold mb-2 group-hover:text-electric transition-colors">
                                    {{ $project->title }}
                                </h3>
                            </div>
                            <span class="text-xs font-bold text-neutral-600 uppercase tracking-widest pt-2">{{ $project->client }}</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-32 text-center glass-card border-dashed">
                        <p class="text-neutral-600 italic text-xl">{{ __('New case studies are currently being cooked. Stay tuned.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    @if($testimonials->count() > 0)
        <section class="py-32 bg-midnight border-y border-white/5 relative overflow-hidden">
             <!-- Background Blobs -->
            <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-cyber/5 rounded-full blur-[120px] -z-0"></div>

            <div class="container mx-auto px-6 relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-end mb-24">
                    <div class="max-w-xl">
                        <span class="text-cyber font-bold uppercase tracking-[0.2em] text-xs mb-4 block">{{ __('Kind Words') }}</span>
                        <h2 class="text-3xl md:text-5xl font-extrabold mb-6 text-white">{{ __('What our') }} <br><span class="text-neutral-500">{{ __('partners say.') }}</span></h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($testimonials as $testimonial)
                        <div class="glass-card p-10 border-white/10 hover:border-cyber/30 transition-all gsap-reveal bg-carbon/20">
                            <div class="flex items-center gap-5 mb-10">
                                @if($testimonial->image)
                                    <img src="{{ Storage::url($testimonial->image) }}" alt="{{ $testimonial->client_name }}"
                                        class="w-16 h-16 rounded-2xl object-cover border border-white/10 shadow-xl">
                                @else
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-cyber/20 text-cyber border border-cyber/30 flex items-center justify-center font-black text-xl">
                                        {{ substr($testimonial->client_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-lg text-white">{{ $testimonial->client_name }}</h4>
                                    <p class="text-[10px] text-neutral-500 uppercase tracking-widest font-black">
                                        {{ $testimonial->client_role }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex gap-1 mb-8">
                                @for($i = 0; $i < 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ $i < $testimonial->rating ? 'text-cyber glow-cyan' : 'text-neutral-800' }}" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-neutral-400 leading-relaxed text-lg italic">
                                "{{ $testimonial->content }}"
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Recent Insights -->
    @if($recent_posts->count() > 0)
        <section class="py-32 bg-carbon/20">
            <div class="container mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between items-end mb-20">
                    <div class="max-w-xl">
                        <span class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-4 block">{{ __('Our Thinking') }}</span>
                        <h2 class="text-3xl md:text-5xl font-black mb-6">{{ __('Latest') }} <span class="text-neutral-500">{{ __('Insights.') }}</span></h2>
                    </div>
                    <a href="{{ route('blog') }}" class="text-sm font-black uppercase tracking-widest text-electric border-b-2 border-electric/20 hover:border-electric transition-all pb-2">{{ __('Read All Insights') }}</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    @foreach($recent_posts as $post)
                        <article class="glass-card p-8 border-white/5 hover:border-electric/30 transition-all group gsap-reveal">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block mb-8 relative rounded-2xl overflow-hidden aspect-video bg-midnight">
                                @if($post->image)
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                                @endif
                            </a>
                            <p class="text-[10px] text-neutral-600 font-black uppercase tracking-widest mb-4">{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}</p>
                            <h3 class="text-2xl font-bold mb-4 group-hover:text-electric transition-colors leading-tight">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-neutral-500 text-sm leading-relaxed mb-6 line-clamp-2 italic">
                                {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-32 overflow-hidden">
        <div class="container mx-auto px-6">
            <div
                class="glass-card bg-electric p-12 md:p-24 text-center text-midnight relative overflow-hidden gsap-reveal border-none shadow-[0_0_80px_rgba(204,255,0,0.2)]">
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-8xl font-black mb-10 tracking-tighter">{{ __('Ready to start') }} <br>{{ __('your project?') }}</h2>
                    <p class="text-midnight/70 text-xl md:text-2xl mb-14 max-w-2xl mx-auto font-medium">
                        {{ __('Let\'s collaborate to build something exceptional. Our team is ready to bring your vision to life today.') }}
                    </p>
                    
                    <div class="max-w-xl mx-auto mb-16">
                        <form id="home-newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
                            @csrf
                            <input type="email" name="email" placeholder="{{ __('Enter your email for updates') }}" class="flex-1 px-8 py-5 bg-white/20 rounded-full border border-midnight/10 text-midnight placeholder:text-midnight/50 focus:outline-none focus:border-midnight transition-all" required>
                            <button type="submit" class="px-8 py-5 bg-midnight text-electric font-black rounded-full hover:scale-105 transition-all shadow-xl">{{ __('Join Us') }}</button>
                        </form>
                        <div id="home-newsletter-message" class="mt-6 text-sm font-bold hidden"></div>
                    </div>

                    <a href="{{ route('contact') }}"
                        class="inline-block px-12 py-6 bg-midnight text-electric font-black rounded-full hover:scale-105 transition-all text-xl shadow-2xl border-2 border-midnight/10">
                        {{ __('Get In Touch Now') }}
                    </a>

                    <script>
                        document.getElementById('home-newsletter-form').addEventListener('submit', async (e) => {
                            e.preventDefault();
                            const form = e.target;
                            const messageDiv = document.getElementById('home-newsletter-message');
                            const button = form.querySelector('button');
                            const originalText = button.innerText;

                            button.disabled = true;
                            button.innerText = '...';
                            messageDiv.classList.add('hidden');

                            try {
                                const response = await fetch(form.action, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json',
                                    },
                                    body: new FormData(form)
                                });

                                const result = await response.json();

                                messageDiv.classList.remove('hidden');
                                
                                if (response.ok && result.success) {
                                    messageDiv.className = 'mt-6 text-sm text-midnight font-bold bg-electric/20 p-3 rounded-lg inline-block';
                                    messageDiv.innerText = result.message;
                                    form.reset();
                                } else {
                                    messageDiv.className = 'mt-6 text-sm text-rose-300 font-bold bg-rose-900/50 p-3 rounded-lg inline-block';
                                    // Handle Laravel Validation Errors
                                    let errorMsg = result.message || '{{ __("Something went wrong. Please try again.") }}';
                                    if (result.errors && result.errors.email) {
                                        errorMsg = result.errors.email[0];
                                    }
                                    messageDiv.innerText = errorMsg;
                                }
                            } catch (error) {
                                console.error('Newsletter Error:', error);
                                messageDiv.classList.remove('hidden');
                                messageDiv.className = 'mt-6 text-sm text-rose-300 font-bold bg-rose-900/50 p-3 rounded-lg inline-block';
                                messageDiv.innerText = '{{ __("Network error. Please check your connection.") }}';
                            } finally {
                                button.disabled = false;
                                button.innerText = originalText;
                            }
                        });
                    </script>
                </div>
                <!-- Abstract blobs -->
                <div class="absolute -top-1/2 -right-1/4 w-[600px] h-[600px] bg-white/20 rounded-full blur-[100px] animate-blob"></div>
                <div class="absolute -bottom-1/2 -left-1/4 w-[600px] h-[600px] bg-cyber/20 rounded-full blur-[100px] animate-blob animation-delay-4000"></div>
            </div>
        </div>
    </section>
@endsection