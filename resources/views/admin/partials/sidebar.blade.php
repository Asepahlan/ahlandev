<aside class="admin-sidebar min-h-screen flex flex-col z-40 transition-all duration-500 ease-in-out"
    :class="sidebarOpen ? 'w-80 p-8' : 'w-24 p-4 items-center'">
    <!-- Branding -->
    <div class="mb-14 overflow-hidden" :class="sidebarOpen ? 'px-4' : 'px-2'">
        <a href="{{ route('home') }}" class="flex items-center transition-all duration-500"
            :class="sidebarOpen ? 'gap-4' : 'justify-center'">
            <div
                class="w-10 h-10 rounded-xl bg-electric flex items-center justify-center shrink-0 shadow-[0_0_20px_rgba(204,255,0,0.3)]">
                <span class="text-midnight font-black text-xl">A</span>
            </div>
            <div class="transition-opacity duration-300" x-show="sidebarOpen">
                <span class="text-xl font-black tracking-tighter text-white">AHLAN<span
                        class="text-electric">DEV</span></span>
                <span
                    class="block text-[8px] uppercase tracking-[0.3em] text-neutral-700 font-bold mt-1">{{ __('Management Hub') }}</span>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-2">
        @php
            $navItems = [
                ['route' => 'admin.dashboard', 'label' => 'Overview', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'admin.services.index', 'label' => 'Agency Services', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['route' => 'admin.projects.index', 'label' => 'Portfolio Works', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['route' => 'admin.testimonials.index', 'label' => 'Client Feedback', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                ['route' => 'admin.posts.index', 'label' => 'Insights & Blog', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4m-4 4h4m-4 4h4m-9-4h.01M9 16h.01'],
                ['route' => 'admin.subscribers.index', 'label' => 'Newsletter', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['route' => 'admin.messages.index', 'label' => 'Inquiries', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
                ['route' => 'admin.settings.index', 'label' => 'Global Settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ];
        @endphp

        @foreach($navItems as $item)
            @php $active = request()->routeIs($item['route'] . '*'); @endphp
            <a href="{{ route($item['route']) }}"
                class="flex items-center gap-4 px-4 py-3.5 rounded-2xl transition-all group relative overflow-hidden {{ $active ? 'text-white' : 'text-neutral-600 hover:text-white' }}">

                @if($active)
                    <div class="absolute inset-0 bg-white/[0.03] border-l-2 border-electric"></div>
                @endif

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 transition-all duration-300 {{ $active ? 'text-electric' : 'text-neutral-700 group-hover:text-electric' }}"
                    :class="!sidebarOpen ? 'mx-auto' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                </svg>

                <span class="text-sm font-bold tracking-tight transition-opacity duration-300 whitespace-nowrap"
                    x-show="sidebarOpen">
                    {{ __($item['label']) }}
                </span>

                @if($active)
                    <div x-show="sidebarOpen" class="w-1 h-1 rounded-full bg-electric ml-auto"></div>
                @endif
            </a>
        @endforeach
    </nav>

    <!-- Footer Utilities -->
    <div class="pt-8 border-t border-white/[0.02] space-y-6">
        <!-- Language Switcher -->
        <div x-show="sidebarOpen" class="px-4">
            <span
                class="text-[8px] uppercase tracking-[0.3em] text-neutral-700 font-black mb-4 block">{{ __('Language') }}</span>
            <div class="flex gap-2 p-1 bg-white/[0.02] rounded-xl border border-white/[0.03]">
                <a href="{{ route('locale', 'id') }}"
                    class="flex-1 flex items-center justify-center py-2 rounded-lg text-[10px] font-black transition-all {{ app()->getLocale() == 'id' ? 'bg-white/5 text-electric' : 'text-neutral-700 hover:text-neutral-500 hover:bg-white/[0.01]' }}">
                    ID
                </a>
                <a href="{{ route('locale', 'en') }}"
                    class="flex-1 flex items-center justify-center py-2 rounded-lg text-[10px] font-black transition-all {{ app()->getLocale() == 'en' ? 'bg-white/5 text-electric' : 'text-neutral-700 hover:text-neutral-500 hover:bg-white/[0.01]' }}">
                    EN
                </a>
            </div>
        </div>

        <!-- Logout -->
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-4 px-4 py-4 rounded-2xl text-[13px] font-bold text-rose-500/50 hover:text-rose-500 hover:bg-rose-500/[0.05] transition-all group overflow-hidden">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 transition-transform duration-300 group-hover:scale-110"
                    :class="!sidebarOpen ? 'mx-auto' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="whitespace-nowrap" x-show="sidebarOpen">{{ __('Sign Out') }}</span>
            </button>
        </form>
    </div>
</aside>