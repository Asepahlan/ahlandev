<nav id="navbar" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 py-6">
    <div class="container mx-auto px-6 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tight text-white group relative z-[100]">
            AHLAN<span class="text-electric group-hover:glow-lime transition-all">DEV</span>
        </a>

        <div class="hidden lg:flex space-x-8 items-center">
            <a href="{{ route('home') }}"
                class="text-sm font-bold text-neutral-400 hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-electric !text-white' : '' }}">{{ __('Home') }}</a>
            <a href="{{ route('about') }}"
                class="text-sm font-bold text-neutral-400 hover:text-white transition-colors {{ request()->routeIs('about') ? 'text-electric !text-white' : '' }}">{{ __('About') }}</a>
            <a href="{{ route('services') }}"
                class="text-sm font-bold text-neutral-400 hover:text-white transition-colors {{ request()->routeIs('services') ? 'text-electric !text-white' : '' }}">{{ __('Services') }}</a>
            <a href="{{ route('portfolio') }}"
                class="text-sm font-bold text-neutral-400 hover:text-white transition-colors {{ request()->routeIs('portfolio') || request()->routeIs('projects.*') ? 'text-electric !text-white' : '' }}">{{ __('Portfolio') }}</a>
            <a href="{{ route('blog') }}"
                class="text-sm font-bold text-neutral-400 hover:text-white transition-colors {{ request()->routeIs('blog') || request()->routeIs('blog.*') ? 'text-electric !text-white' : '' }}">{{ __('Insights') }}</a>

            <!-- Language Switcher -->
            <div class="flex items-center space-x-2 border-l border-white/10 pl-6 h-6">
                <a href="{{ route('locale', 'id') }}"
                    class="text-xs font-bold transition-all {{ App::getLocale() == 'id' ? 'text-electric' : 'text-neutral-500 hover:text-white' }}">ID</a>
                <span class="text-neutral-700">/</span>
                <a href="{{ route('locale', 'en') }}"
                    class="text-xs font-bold transition-all {{ App::getLocale() == 'en' ? 'text-electric' : 'text-neutral-500 hover:text-white' }}">EN</a>
            </div>

            <form action="{{ route('search') }}" method="GET" class="relative group ml-4">
                <input type="text" name="q" placeholder="{{ __('Search') }}..."
                    class="w-40 px-4 py-2 bg-white/5 rounded-full border border-white/5 text-xs text-white focus:outline-none focus:border-electric transition-all focus:w-60">
                <button type="submit"
                    class="absolute right-3 top-2.5 text-neutral-500 group-hover:text-electric transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>

            <a href="{{ route('contact') }}" class="btn-electric !px-6 !py-2.5 !text-sm">
                {{ __('Get In Touch Now') }}
            </a>
        </div>

        <!-- Mobile Menu Toggle & Search -->
        <div class="lg:hidden flex items-center space-x-4 z-[100] relative">
            <button id="search-mobile-trigger" class="text-white p-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
            <button id="menu-btn" class="text-white focus:outline-none p-2">
                <svg id="icon-open" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 transition-transform duration-300"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
                <svg id="icon-close" xmlns="http://www.w3.org/2000/svg"
                    class="hidden h-8 w-8 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay (Moved Outside Nav via Stack) -->
@push('modals')
    <!-- Search Overlay -->
    <!-- Search Overlay -->
    <div id="search-mobile-overlay" style="z-index: 9999; background-color: rgba(5, 5, 5, 0.98);"
        class="fixed inset-0 bg-midnight/95 backdrop-blur-3xl flex flex-col items-center justify-start transition-all duration-500 opacity-0 pointer-events-none lg:hidden">

        <!-- Header area for close button -->
        <div class="w-full flex justify-end p-6">
            <button id="search-close" class="text-white p-2 hover:bg-white/10 rounded-full transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="w-full max-w-lg px-8 mt-20">
            <form action="{{ route('search') }}" method="GET" class="w-full">
                <div class="relative group">
                    <input type="text" name="q" placeholder="{{ __('Search') }}..." id="mobile-search-input"
                        class="w-full bg-transparent border-b-2 border-white/10 py-6 text-3xl font-light text-white focus:outline-none focus:border-electric transition-all placeholder:text-white/20">

                    <button type="submit"
                        class="absolute right-0 top-1/2 -translate-y-1/2 text-white/30 group-focus-within:text-electric transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
            <p class="text-neutral-500 mt-8 text-sm tracking-widest uppercase opacity-60">{{ __('Type and press enter') }}
            </p>
        </div>
    </div>

    <div id="mobile-menu" style="z-index: 40; background-color: rgba(5, 5, 5, 0.98);"
        class="fixed inset-0 bg-midnight/95 backdrop-blur-2xl flex flex-col justify-start items-center pt-32 pb-10 space-y-8 transition-all duration-500 opacity-0 pointer-events-none lg:hidden overflow-y-auto">

        <div class="flex flex-col items-center gap-8 text-center w-full max-w-lg px-6">
            <a class="text-3xl font-black hover:text-electric transition-colors tracking-tighter mobile-link menu-item translate-y-6 opacity-0 {{ request()->routeIs('home') ? 'text-electric' : 'text-white' }}"
                href="{{ route('home') }}">{{ __('Home') }}</a>
            <a class="text-3xl font-black hover:text-electric transition-colors tracking-tighter mobile-link menu-item translate-y-6 opacity-0 {{ request()->routeIs('about') ? 'text-electric' : 'text-white' }}"
                href="{{ route('about') }}">{{ __('About') }}</a>
            <a class="text-3xl font-black hover:text-electric transition-colors tracking-tighter mobile-link menu-item translate-y-6 opacity-0 {{ request()->routeIs('services') ? 'text-electric' : 'text-white' }}"
                href="{{ route('services') }}">{{ __('Services') }}</a>
            <a class="text-3xl font-black hover:text-electric transition-colors tracking-tighter mobile-link menu-item translate-y-6 opacity-0 {{ request()->routeIs('portfolio') || request()->routeIs('projects.*') ? 'text-electric' : 'text-white' }}"
                href="{{ route('portfolio') }}">{{ __('Portfolio') }}</a>
            <a class="text-3xl font-black hover:text-electric transition-colors tracking-tighter mobile-link menu-item translate-y-6 opacity-0 {{ request()->routeIs('blog') || request()->routeIs('blog.*') ? 'text-electric' : 'text-white' }}"
                href="{{ route('blog') }}">{{ __('Insights') }}</a>

            <div class="w-20 h-px bg-white/10 my-4 menu-item translate-y-6 opacity-0"></div>

            <!-- Mobile Language Switcher -->
            <div class="flex items-center space-x-6 menu-item translate-y-6 opacity-0">
                <a href="{{ route('locale', 'id') }}"
                    class="text-2xl font-bold {{ App::getLocale() == 'id' ? 'text-electric' : 'text-neutral-500' }}">ID</a>
                <span class="text-neutral-700 text-xl">/</span>
                <a href="{{ route('locale', 'en') }}"
                    class="text-2xl font-bold {{ App::getLocale() == 'en' ? 'text-electric' : 'text-neutral-500' }}">EN</a>
            </div>

            <a href="{{ route('contact') }}"
                class="btn-electric !px-12 !py-5 !text-xl mt-8 w-full max-w-xs menu-item translate-y-6 opacity-0">
                {{ __('Get In Touch Now') }}
            </a>
        </div>
    </div>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('menu-btn');
        const searchTrigger = document.getElementById('search-mobile-trigger');
        const searchOverlay = document.getElementById('search-mobile-overlay'); // Dedicated search overlay
        const searchClose = document.getElementById('search-close'); // Search close button
        const menu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('icon-open');
        const closeIcon = document.getElementById('icon-close');
        const items = document.querySelectorAll('.menu-item');
        const searchInput = document.getElementById('mobile-search-input');
        const content = document.querySelectorAll('main, footer, .mouse-follower');
        const body = document.body;

        let open = false;
        let searchOpen = false;

        // Scroll Effect
        const nav = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (open || searchOpen) return;

            if (window.scrollY > 50) {
                nav.classList.add('bg-midnight/80', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'py-4');
                nav.classList.remove('py-6');
            } else {
                nav.classList.remove('bg-midnight/80', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'py-4');
                nav.classList.add('py-6');
            }
        });

        function applyEffect(isActive) {
            content.forEach(el => {
                if (el) {
                    if (isActive) {
                        el.classList.add('transition-all', 'duration-500', 'blur-xl', 'brightness-50', 'scale-[0.97]');
                    } else {
                        el.classList.remove('blur-xl', 'brightness-50', 'scale-[0.97]');
                    }
                }
            });
            body.classList.toggle('overflow-hidden', isActive);
        }

        function openMenu() {
            open = true;
            menu.classList.remove('opacity-0', 'pointer-events-none');
            openIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
            applyEffect(true);

            items.forEach((item, i) => {
                setTimeout(() => {
                    item.classList.remove('translate-y-6', 'opacity-0');
                }, i * 80);
            });
        }

        function closeMenu() {
            open = false;
            menu.classList.add('opacity-0', 'pointer-events-none');
            openIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            applyEffect(false);

            items.forEach(item => {
                item.classList.add('translate-y-6', 'opacity-0');
            });

            if (window.scrollY > 50) {
                nav.classList.add('bg-midnight/80', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'py-4');
                nav.classList.remove('py-6');
            }
        }

        function openSearch() {
            searchOpen = true;
            searchOverlay.classList.remove('opacity-0', 'pointer-events-none');
            applyEffect(true);
            setTimeout(() => searchInput.focus(), 300);
        }

        function closeSearch() {
            searchOpen = false;
            searchOverlay.classList.add('opacity-0', 'pointer-events-none');
            if (!open) applyEffect(false);

            if (window.scrollY > 50 && !open) {
                nav.classList.add('bg-midnight/80', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'py-4');
                nav.classList.remove('py-6');
            }
        }

        if (btn) {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (searchOpen) closeSearch();
                open ? closeMenu() : openMenu();
            });
        }

        if (searchTrigger) {
            searchTrigger.addEventListener('click', (e) => {
                e.stopPropagation();
                if (open) closeMenu();
                searchOpen ? closeSearch() : openSearch();
            });
        }

        if (searchClose) {
            searchClose.addEventListener('click', closeSearch);
        }

        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('click', (e) => {
            if (open && !menu.contains(e.target) && !btn.contains(e.target) && !searchTrigger.contains(e.target)) {
                closeMenu();
            }
            if (searchOpen && !searchOverlay.querySelector('form').contains(e.target) && !searchTrigger.contains(e.target) && !searchClose.contains(e.target)) {
                closeSearch();
            }
        });

        // Close on ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (open) closeMenu();
                if (searchOpen) closeSearch();
            }
        });
    });
</script>