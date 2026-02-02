@extends('layouts.app')

@section('title', __('Insights & Strategic Thinking'))

@section('content')
    <section class="py-40 relative">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl">
                <span
                    class="text-electric font-bold uppercase tracking-[0.2em] text-xs mb-6 block gsap-reveal">{{ __('Agency Insights') }}</span>
                <h1
                    class="text-4xl md:text-6xl lg:text-8xl font-black mb-16 gsap-reveal leading-[0.95] tracking-tighter break-words">
                    {{ __('Thinking that') }} <br>
                    <span class="text-gradient-electric">{{ __('shapes brands.') }}</span>
                </h1>
                <p class="text-xl text-neutral-400 max-w-2xl gsap-reveal">
                    {{ __('Sharing our perspective on design, technology, and the future of digital branding.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="py-32 bg-carbon/30">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                @forelse($posts as $post)
                    <article class="group gsap-reveal">
                        <a href="{{ route('blog.show', $post->slug) }}"
                            class="block mb-8 relative rounded-[2.5rem] overflow-hidden aspect-[16/10] bg-carbon border border-white/5">
                            @if($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-[1.5s]">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center text-neutral-800 font-black text-6xl">
                                    IN
                                </div>
                            @endif
                            <div class="absolute top-6 left-6">
                                <span
                                    class="px-4 py-1.5 bg-midnight/80 backdrop-blur-md border border-white/5 text-[10px] font-black uppercase tracking-widest text-electric rounded-full">
                                    {{ __($post->category) }}
                                </span>
                            </div>
                        </a>
                        <div class="px-2">
                            <p class="text-[10px] text-neutral-600 font-black uppercase tracking-widest mb-4">
                                {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                            </p>
                            <h3 class="text-3xl font-bold mb-4 group-hover:text-electric transition-colors leading-tight">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ __($post->title) }}</a>
                            </h3>
                            <p class="text-neutral-500 leading-relaxed line-clamp-2">
                                {{ __($post->excerpt) ?? Str::limit(strip_tags($post->content), 120) }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-32 text-center glass-card border-dashed">
                        <p class="text-neutral-600 italic text-xl">
                            {{ __('We are currently drafting new insights. Stay tuned.') }}
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-20">
                {{ $posts->links() }}
            </div>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="py-32">
        <div class="container mx-auto px-6">
            <div class="glass-card p-12 md:p-24 text-center border-none bg-electric/5 relative overflow-hidden">
                <!-- Decorative element -->
                <div class="absolute -top-1/4 -right-1/4 w-96 h-96 bg-electric/10 rounded-full blur-[100px]"></div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="text-5xl font-black mb-8">{{ __('Stay') }} <span
                            class="text-electric">{{ __('Informed.') }}</span></h2>
                    <p class="text-neutral-400 text-lg mb-12 italic">
                        {{ __('Join our exclusive circle of forward-thinkers. Get our latest insights delivered straight to your inbox.') }}
                    </p>

                    <form id="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST"
                        class="flex flex-col sm:flex-row gap-4">
                        @csrf
                        <input type="email" name="email" placeholder="{{ __('Your email address') }}"
                            class="flex-1 px-8 py-5 bg-midnight rounded-full border border-white/5 text-white focus:outline-none focus:border-electric transition-all"
                            required>
                        <button type="submit" class="btn-electric">{{ __('Subscribe Now') }}</button>
                    </form>
                    <div id="newsletter-message" class="mt-6 text-sm hidden"></div>
                </div>

                <script>
                    document.getElementById('newsletter-form').addEventListener('submit', async (e) => {
                        e.preventDefault();
                        const form = e.target;
                        const messageDiv = document.getElementById('newsletter-message');
                        const button = form.querySelector('button');
                        const originalText = button.innerText;

                        button.disabled = true;
                        button.innerText = '{{ __('Subscribing...') }}';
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
                            if (result.success) {
                                messageDiv.className = 'mt-6 text-sm text-electric font-bold';
                                messageDiv.innerText = result.message;
                                form.reset();
                            } else {
                                messageDiv.className = 'mt-6 text-sm text-rose-500 font-bold';
                                if (response.status === 422) {
                                    messageDiv.innerText = result.message || '{{ __('Invalid email or already subscribed.') }}';
                                } else {
                                    messageDiv.innerText = '{{ __('Error occurred. Please try again.') }}';
                                }
                            }
                        } catch (error) {
                            messageDiv.classList.remove('hidden');
                            messageDiv.className = 'mt-6 text-sm text-rose-500 font-bold';
                            messageDiv.innerText = '{{ __('Network error. Please try again.') }}';
                        } finally {
                            button.disabled = false;
                            button.innerText = originalText;
                        }
                    });
                </script>
            </div>
        </div>
    </section>
@endsection