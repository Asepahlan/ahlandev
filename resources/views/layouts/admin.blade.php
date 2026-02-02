<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ 
    sidebarOpen: true,
    
    // Global Delete Modal System
    deleteModalOpen: false,
    deleteActionUrl: '',
    deleteItemTitle: '',
    deleteLoading: false,

    openDeleteModal(url, title = 'Item') {
        this.deleteActionUrl = url;
        this.deleteItemTitle = title;
        this.deleteModalOpen = true;
    },

    // Global Slide-over / Modal System (Generic)
    modalOpen: false,
    modalType: '', // 'Create', 'Edit', 'Show'
    modalTitle: '',
    modalData: {}, // Generic object to hold form data
    
    openModal(type, title, data = {}) {
        this.modalOpen = true;
        this.modalType = type;
        this.modalTitle = title;
        this.modalData = data;
    },

    closeModal() {
        this.modalOpen = false;
        // Optional: Reset data after delay to prevent flickering
        setTimeout(() => {
            this.modalData = {};
        }, 300);
    }
}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if($favicon = \App\Models\Setting::get('site_favicon'))
        <link rel="icon" type="image/png" href="{{ Storage::url($favicon) }}">
    @endif
    <title>@yield('title', 'Admin Hub') | AHLAN DEV</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        midnight: '#050505',
                        carbon: '#111111',
                        electric: '#CCFF00',
                        cyber: '#00F0FF',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style type="text/tailwindcss">
        @layer components {
            .admin-sidebar {
                @apply bg-[#030303] border-r border-white font-sans transition-all duration-500;
                border-color: rgba(255, 255, 255, 0.03);
            }
            .admin-main {
                @apply bg-[#080808] transition-all duration-500;
            }
            .glass-panel {
                @apply bg-white/[0.01] backdrop-blur-2xl border border-white/[0.03];
            }
            .modal-reveal {
                animation: modalReveal 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
        }

        @keyframes modalReveal {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.1); }
    </style>
</head>

<body class="bg-[#050505] text-neutral-400 font-sans selection:bg-electric selection:text-midnight overflow-hidden">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 admin-main overflow-hidden relative">
            <!-- Top Navigation / Header -->
            <header
                class="h-20 flex items-center justify-between px-10 border-b border-white/[0.02] bg-[#080808]/80 backdrop-blur-md z-30">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen"
                        class="p-2 hover:bg-white/5 rounded-lg transition-colors text-neutral-600 hover:text-white">
                        <svg x-show="sidebarOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h12M4 18h16" />
                        </svg>
                        <svg x-show="!sidebarOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h2 class="text-sm font-bold text-white tracking-tight uppercase tracking-widest">
                        @yield('title', 'Admin Hub')</h2>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Notifications Placeholder -->
                    <!-- Notifications -->
                    <a href="{{ route('admin.messages.index') }}"
                        class="relative p-2 text-neutral-600 hover:text-white transition-colors group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:animate-pulse" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(isset($unreadMessagesCount) && $unreadMessagesCount > 0)
                            <span
                                class="absolute top-0 right-0 min-w-[20px] h-5 px-1.5 bg-electric text-midnight text-[10px] font-black rounded-full shadow-[0_0_10px_rgba(204,255,0,0.5)] flex items-center justify-center border border-midnight">
                                {{ $unreadMessagesCount > 99 ? '99+' : $unreadMessagesCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Profile -->
                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                            class="flex items-center gap-3 pl-6 border-l border-white/5 group transition-colors">
                            <div class="text-right hidden md:block">
                                <p class="text-xs font-bold text-white group-hover:text-electric transition-colors">
                                    {{ Auth::guard('admin')->user()->name ?? 'Admin Portal' }}
                                </p>
                                <p class="text-[10px] text-neutral-600 uppercase tracking-widest">Principal</p>
                            </div>
                            <div
                                class="w-9 h-9 rounded-xl bg-electric/10 border border-electric/20 flex items-center justify-center text-electric group-hover:bg-electric group-hover:text-midnight transition-all">
                                <span
                                    class="text-xs font-black">{{ substr(Auth::guard('admin')->user()->name ?? 'A', 0, 2) }}</span>
                            </div>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2" style="display: none;"
                            class="absolute right-0 top-full mt-4 w-48 glass-panel bg-[#0c0c0c] rounded-2xl overflow-hidden shadow-2xl border border-white/10 z-50">

                            <div class="p-2 space-y-1">
                                <a href="{{ route('admin.profile.edit') }}"
                                    class="block px-4 py-3 rounded-xl hover:bg-white/5 text-xs font-bold text-neutral-400 hover:text-white transition-colors flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Edit Profile
                                </a>
                                {{-- Logout - Reuse existing route --}}
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-3 rounded-xl hover:bg-rose-500/10 text-xs font-bold text-neutral-400 hover:text-rose-500 transition-colors flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Page Area -->
            <div class="flex-1 overflow-y-auto p-10 custom-scrollbar relative">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                        class="fixed bottom-10 right-10 z-50 p-5 glass-panel bg-electric/5 border-electric/20 text-electric rounded-2xl flex items-center gap-4 animate-reveal shadow-2xl">
                        <div class="w-8 h-8 rounded-lg bg-electric text-midnight flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold">{{ session('success') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div x-data="{ show: true }" x-show="show"
                        class="fixed bottom-10 right-10 z-50 p-5 glass-panel bg-rose-500/10 border-rose-500/20 text-rose-500 rounded-2xl flex items-center gap-4 animate-reveal shadow-2xl">
                        <div class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-sm">Something went wrong</span>
                            <span class="text-xs opacity-80">{{ $errors->first() }}</span>
                        </div>
                        <button @click="show = false" class="ml-auto text-rose-500 hover:text-white"><svg class="w-4 h-4"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg></button>
                    </div>
                @endif

                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </div>

            <!-- Global Generic Modal Wrapper -->
            <!-- Views can push modal content to this stack or use the dedicated slot below -->
            <div x-show="modalOpen" x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-black/80 backdrop-blur-sm transition-all duration-300">

                <div @click.away="closeModal()"
                    class="w-full max-w-3xl glass-panel bg-[#0c0c0c] rounded-[2.5rem] overflow-hidden shadow-2xl modal-reveal relative">

                    <!-- Modal Header -->
                    <div class="p-8 border-b border-white/[0.03] flex justify-between items-center bg-white/[0.01]">
                        <div>
                            <span class="text-[10px] uppercase tracking-[0.3em] text-electric font-black mb-2 block"
                                x-text="modalType === 'Create' ? 'NEW ENTRY' : (modalType === 'Edit' ? 'MODIFY ENTRY' : 'DETAILS')"></span>
                            <h3 class="text-2xl font-bold text-white tracking-tight" x-text="modalTitle"></h3>
                        </div>
                        <button @click="closeModal()"
                            class="p-3 text-neutral-600 hover:text-white transition-colors bg-white/5 rounded-2xl hover:bg-neutral-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Content Container -->
                    <div class="max-h-[75vh] overflow-y-auto custom-scrollbar bg-[#0a0a0a]" id="global-modal-content">
                        @stack('modals')
                    </div>
                </div>
            </div>

            <!-- Custom Delete Confirmation Modal -->
            <div x-show="deleteModalOpen" x-cloak
                class="fixed inset-0 z-[60] flex items-center justify-center p-6 bg-black/90 backdrop-blur-md transition-all duration-300">
                <div @click.away="deleteModalOpen = false"
                    class="w-full max-w-md glass-panel bg-[#0f0f0f] rounded-[2rem] overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.5)] modal-reveal border border-rose-500/10">

                    <div class="p-8 text-center">
                        <div
                            class="w-20 h-20 rounded-full bg-rose-500/10 flex items-center justify-center mx-auto mb-6 border border-rose-500/20 shadow-[0_0_30px_rgba(244,63,94,0.2)]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-rose-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>

                        <h3 class="text-2xl font-bold text-white mb-2">Confirm Deletion</h3>
                        <p class="text-neutral-500 text-sm leading-relaxed mb-1">Are you sure you want to remove this
                            item?</p>
                        <p class="text-white font-medium text-lg" x-text="'&ldquo;' + deleteItemTitle + '&rdquo;'">...
                        </p>
                        <p class="text-rose-500 text-xs font-bold uppercase tracking-widest mt-4">This action cannot be
                            undone</p>
                    </div>

                    <div class="p-4 grid grid-cols-2 gap-4 bg-white/[0.02] border-t border-white/[0.03]">
                        <button @click="deleteModalOpen = false"
                            class="py-4 rounded-xl text-neutral-400 font-bold hover:bg-white/5 hover:text-white transition-all text-sm uppercase tracking-wider">
                            Cancel
                        </button>

                        <form :action="deleteActionUrl" method="POST" class="contents">
                            @csrf
                            @method('DELETE')
                            <button type="submit" @click="deleteLoading = true"
                                class="py-4 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-500 shadow-lg shadow-rose-900/20 transition-all text-sm uppercase tracking-wider flex items-center justify-center gap-2">
                                <span x-show="!deleteLoading">Delete Everything</span>
                                <span x-show="deleteLoading" class="animate-pulse">Processing...</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Loading Overlay --}}
            @include('admin.partials.modals.loading')
        </main>
    </div>
</body>

</html>