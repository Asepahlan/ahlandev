<footer class="bg-carbon border-t border-white/5 pt-20 pb-10">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
            <div class="col-span-1 md:col-span-1">
                <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-white mb-6 block">
                    AHLAN<span class="text-electric">DEV</span>
                </a>
                <p class="text-neutral-400 text-sm leading-relaxed max-w-xs">
                    {{ __('Modern Digital Brand Agency') }}. {{ __('Elevating brands through') }}
                    {{ __('digital excellence.') }}
                </p>
            </div>

            <div>
                <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-6">{{ __('Company') }}</h4>
                <ul class="space-y-4">
                    <li><a href="{{ route('about') }}"
                            class="text-neutral-400 hover:text-electric text-sm transition-colors">{{ __('About') }}</a>
                    </li>
                    <li><a href="{{ route('portfolio') }}"
                            class="text-neutral-400 hover:text-electric text-sm transition-colors">{{ __('Our Showcase') }}</a>
                    </li>
                    <li><a href="{{ route('services') }}"
                            class="text-neutral-400 hover:text-electric text-sm transition-colors">{{ __('Services') }}</a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-6">{{ __('Resources') }}</h4>
                <ul class="space-y-4">
                    <li><a href="{{ route('contact') }}"
                            class="text-neutral-400 hover:text-electric text-sm transition-colors">{{ __('Contact') }}</a>
                    </li>
                    <li><a href="#"
                            class="text-neutral-400 hover:text-electric text-sm transition-colors">{{ __('Privacy Policy') }}</a>
                    </li>
                    <li><a href="{{ route('admin.login') }}"
                            class="text-neutral-600 hover:text-white text-xs transition-colors">{{ __('Secure Access') }}</a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-white text-sm uppercase tracking-wider mb-6">{{ __('Let\'s Connect') }}</h4>
                <p class="text-neutral-400 text-sm mb-6">{{ __('Stay') }} {{ __('Informed.') }}</p>
                <div class="flex space-x-4">
                    <!-- Instagram -->
                    <a href="{{ \App\Models\Setting::get('social_instagram', '#') }}" target="_blank"
                        class="w-10 h-10 rounded-full bg-midnight border border-white/10 flex items-center justify-center text-neutral-400 hover:text-electric hover:border-electric transition-all shadow-lg hover:shadow-electric/20">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>

                    <!-- LinkedIn -->
                    <a href="{{ \App\Models\Setting::get('social_linkedin', '#') }}" target="_blank"
                        class="w-10 h-10 rounded-full bg-midnight border border-white/10 flex items-center justify-center text-neutral-400 hover:text-electric hover:border-electric transition-all shadow-lg hover:shadow-electric/20">
                        <span class="sr-only">LinkedIn</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-10 border-t border-white/5 flex flex-col md:flex-row justify-between items-center">
            <p class="text-neutral-500 text-xs mb-4 md:mb-0">
                &copy; {{ date('Y') }} Ahlan Dev Agency. {{ __('All rights reserved.') }}
            </p>
            <div class="flex space-x-6">
                <span
                    class="text-[10px] text-neutral-600 uppercase tracking-widest font-bold">{{ __('Premium Digital Partner') }}</span>
            </div>
        </div>
    </div>
</footer>