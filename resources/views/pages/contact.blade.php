@extends('layouts.app')

@section('title', __('Get In Touch'))

@section('content')
    <section class="py-40 relative min-h-screen overflow-hidden">
        <!-- Background Blobs -->
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div
                class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-electric/5 rounded-full blur-[120px] animate-blob">
            </div>
            <div
                class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-cyber/5 rounded-full blur-[120px] animate-blob animation-delay-2000">
            </div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-start">
                <div class="gsap-reveal">
                    <span
                        class="inline-block px-4 py-1.5 bg-electric/10 text-electric text-xs font-bold uppercase tracking-[0.2em] rounded-full mb-8">
                        {{ __('Contact') }}
                    </span>
                    <h1 class="text-4xl md:text-8xl font-extrabold mb-10 tracking-tighter leading-[0.95]">
                        {{ __('Let\'s start') }} <br><span
                            class="text-neutral-500 text-gradient-cyber">{{ __('conversation.') }}</span>
                    </h1>
                    <p class="text-xl text-neutral-400 mb-16 leading-relaxed max-w-lg">
                        {{ __('Have a project that needs a touch of digital excellence? Or just want to talk about the future? Our doors are always open for ambitious brands.') }}
                    </p>

                    <div class="space-y-12">
                        <div class="flex items-start gap-6 group">
                            <div
                                class="w-12 h-12 bg-carbon border border-white/10 rounded-2xl flex items-center justify-center text-electric group-hover:bg-electric group-hover:text-midnight transition-all duration-500 shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black text-neutral-500 uppercase tracking-[0.3em] mb-2">
                                    {{ __('Our Office') }}
                                </h4>
                                <p class="text-xl font-bold text-white leading-tight">
                                    {{ \App\Models\Setting::get('contact_address', 'Digital Hub, Suite 404') }}
                                    <br> <span
                                        class="text-neutral-500 text-lg font-medium">{{ __('Jakarta, Indonesia') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-6 group">
                            <div
                                class="w-12 h-12 bg-carbon border border-white/10 rounded-2xl flex items-center justify-center text-cyber group-hover:bg-cyber group-hover:text-midnight transition-all duration-500 shadow-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-[10px] font-black text-neutral-500 uppercase tracking-[0.3em] mb-2">
                                    {{ __('Contact Details') }}
                                </h4>
                                <p class="text-xl font-bold text-white leading-tight">
                                    {{ \App\Models\Setting::get('contact_email', 'hello@ahlandev.com') }} <br>
                                    <span
                                        class="text-neutral-500 text-lg font-medium">{{ \App\Models\Setting::get('contact_phone', '+62 821 1234 5678') }}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative gsap-reveal" data-delay="0.3">
                    <div class="glass-card p-10 md:p-14 relative overflow-hidden group">
                        <!-- Decorative accent -->
                        <div class="absolute top-0 left-0 w-1 h-full bg-gradient-to-b from-electric to-cyber"></div>

                        @if(session('success'))
                            <div
                                class="mb-10 p-6 bg-electric/10 text-electric rounded-3xl border border-electric/20 font-bold flex items-center gap-4 animate-pulse">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-10">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div>
                                    <label
                                        class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-3 ml-1">{{ __('Identity') }}</label>
                                    <input type="text" name="name" required placeholder="{{ __('Your Name') }}"
                                        value="{{ old('name') }}"
                                        class="w-full px-6 py-5 bg-carbon border border-white/5 rounded-2xl text-white focus:ring-2 focus:ring-electric focus:border-transparent transition-all outline-none placeholder:text-neutral-700">
                                    @error('name') <p
                                        class="text-rose-500 text-[10px] mt-2 font-bold uppercase tracking-wider">
                                        {{ $message }}
                                    </p> @enderror
                                </div>
                                <div>
                                    <label
                                        class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-3 ml-1">{{ __('Digital Mail') }}</label>
                                    <input type="email" name="email" required placeholder="{{ __('your@email.com') }}"
                                        value="{{ old('email') }}"
                                        class="w-full px-6 py-5 bg-carbon border border-white/5 rounded-2xl text-white focus:ring-2 focus:ring-electric focus:border-transparent transition-all outline-none placeholder:text-neutral-700">
                                    @error('email') <p
                                        class="text-rose-500 text-[10px] mt-2 font-bold uppercase tracking-wider">
                                        {{ $message }}
                                    </p> @enderror
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-3 ml-1">{{ __('Subject') }}</label>
                                <input type="text" name="subject" placeholder="{{ __('What are we building?') }}"
                                    value="{{ old('subject') }}"
                                    class="w-full px-6 py-5 bg-carbon border border-white/5 rounded-2xl text-white focus:ring-2 focus:ring-electric focus:border-transparent transition-all outline-none placeholder:text-neutral-700">
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-3 ml-1">{{ __('The Message') }}</label>
                                <textarea name="message" rows="5" required
                                    placeholder="{{ __('Tell us more about your vision...') }}"
                                    class="w-full px-6 py-5 bg-carbon border border-white/5 rounded-2xl text-white focus:ring-2 focus:ring-electric focus:border-transparent transition-all outline-none placeholder:text-neutral-700 resize-none">{{ old('message') }}</textarea>
                                @error('message') <p
                                    class="text-rose-500 text-[10px] mt-2 font-bold uppercase tracking-wider">{{ $message }}
                                </p> @enderror
                            </div>

                            <button type="submit"
                                class="w-full py-6 bg-electric text-midnight font-black rounded-2xl hover:scale-[1.02] active:scale-[0.98] transition-all shadow-[0_0_40px_rgba(204,255,0,0.2)] uppercase tracking-widest text-sm">
                                {{ __('Dispatch Message') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection