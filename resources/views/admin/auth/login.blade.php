<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Master Control') }} | Ahlan Dev</title>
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style type="text/css">
        .noise-bg {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.02;
        }
    </style>

    <style type="text/tailwindcss">
        @layer components {
            .glass-minimalist {
                @apply bg-[#050505]/40 backdrop-blur-2xl border border-white/5;
            }
        }
    </style>
</head>

<body
    class="bg-[#030303] text-neutral-500 font-sans selection:bg-electric selection:text-midnight min-h-screen flex items-center justify-center px-6">

    <!-- Subtle Background -->
    <div class="fixed inset-0 z-[-1]">
        <div class="absolute inset-0 noise-bg"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-electric/[0.03] rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-sm w-full">
        <div class="glass-minimalist p-12 rounded-[2.5rem]">
            <div class="mb-10 text-center relative">
                <!-- Language Switcher -->
                <div
                    class="absolute -top-6 right-0 flex items-center gap-2 opacity-40 hover:opacity-100 transition-opacity">
                    <a href="{{ route('locale', 'id') }}"
                        class="text-[9px] font-black {{ App::getLocale() == 'id' ? 'text-electric' : 'text-neutral-500' }}">ID</a>
                    <span class="text-[8px] text-neutral-800">/</span>
                    <a href="{{ route('locale', 'en') }}"
                        class="text-[9px] font-black {{ App::getLocale() == 'en' ? 'text-electric' : 'text-neutral-500' }}">EN</a>
                </div>

                <a href="/" class="text-2xl font-black tracking-tighter text-white mb-6 block">
                    AHLAN<span class="text-electric">DEV</span>
                </a>

                <div
                    class="inline-flex items-center gap-2 px-3 py-1 bg-white/[0.03] border border-white/[0.05] rounded-full mb-6">
                    <span
                        class="text-[8px] font-bold uppercase tracking-[0.2em] text-neutral-500">{{ __('Secure Protocol v2.5') }}</span>
                </div>

                <h1 class="text-xl font-bold text-white tracking-tight mb-2">{{ __('Administrator Entry') }}</h1>
                <p class="text-neutral-600 text-xs leading-relaxed">
                    {{ __('System authorization required to access the central hub.') }}
                </p>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label
                        class="block text-[9px] font-black uppercase tracking-[0.3em] text-neutral-700 ml-1">{{ __('Identity') }}</label>
                    <input type="email" name="email" required placeholder="{{ __('Enter your email') }}"
                        class="w-full px-5 py-3.5 bg-white/[0.02] border border-white/[0.05] rounded-xl text-white text-sm outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all placeholder:text-neutral-800">
                    @error('email')
                        <p class="text-electric text-[9px] mt-1 font-bold uppercase tracking-wider">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label
                        class="block text-[9px] font-black uppercase tracking-[0.3em] text-neutral-700 ml-1">{{ __('Secret Key') }}</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-5 py-3.5 bg-white/[0.02] border border-white/[0.05] rounded-xl text-white text-sm outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all placeholder:text-neutral-800">
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="group relative w-full py-4 bg-electric text-midnight font-black rounded-xl overflow-hidden transition-all hover:shadow-[0_0_20px_rgba(204,255,0,0.15)] active:scale-[0.98]">
                        <span
                            class="relative z-10 flex items-center justify-center gap-2 uppercase tracking-[0.2em] text-[10px]">
                            {{ __('Initialize Core') }}
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-6 border-t border-white/[0.03] flex justify-between items-center opacity-30">
                <span class="text-[8px] font-black uppercase tracking-widest">{{ __('Encrypted Session') }}</span>
                <span class="text-[8px] font-black uppercase tracking-widest">© {{ date('Y') }}</span>
            </div>
        </div>

        <div class="mt-8 flex justify-center gap-5">
            <a href="/"
                class="text-[9px] font-bold uppercase tracking-widest text-neutral-700 hover:text-electric transition-colors">{{ __('Return to Civil Web') }}</a>
            <span class="text-neutral-900">/</span>
            <a href="#"
                class="text-[9px] font-bold uppercase tracking-widest text-neutral-700 hover:text-white transition-colors">{{ __('System Support') }}</a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            gsap.from(".max-w-sm", {
                duration: 1.5,
                opacity: 0,
                y: 20,
                ease: "power4.out"
            });
        });
    </script>
</body>

</html>