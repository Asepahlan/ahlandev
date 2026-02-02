<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', \App\Models\Setting::get('site_name', 'Ahlan Dev')) | Modern Digital Brand Agency</title>

    @if($favicon = \App\Models\Setting::get('site_favicon'))
        <link rel="icon" type="image/png" href="{{ Storage::url($favicon) }}">
    @endif

    <meta name="description"
        content="@yield('meta_description', \App\Models\Setting::get('site_description', 'Ahlan Dev is a premium digital brand agency crafting high-end web experiences, identity, and strategy for forward-thinking companies.'))">
    <meta name="keywords"
        content="@yield('meta_keywords', 'digital agency, brand identity, web development, ux strategy, ahlan dev')">

    <!-- Social Media Meta (OG & Twitter) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Ahlan Dev') | Ahlan Dev Agency">
    <meta property="og:description"
        content="@yield('meta_description', 'Ahlan Dev is a premium digital brand agency.')">
    <meta property="og:image" content="{{ asset('og-image.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Ahlan Dev') | Ahlan Dev Agency">
    <meta name="twitter:description"
        content="@yield('meta_description', 'Ahlan Dev is a premium digital brand agency.')">
    <meta name="twitter:image" content="{{ asset('og-image.jpg') }}">

    <!-- SEO Meta Tags -->
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        midnight: '#050505',
                        carbon: '#111111',
                        electric: '#CCFF00',
                        cyber: '#00F0FF',
                        accent: {
                            light: '#CCFF00',
                            DEFAULT: '#CCFF00',
                            dark: '#99CC00',
                        }
                    },
                    fontFamily: {
                        sans: ['Outfit', 'Inter', 'sans-serif'],
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-[#050505] text-[#a3a3a3] font-sans;
            }
            h1, h2, h3, h4, h5, h6 {
                @apply text-white font-bold tracking-tight;
            }
        }

        @layer components {
            .glass-card {
                @apply bg-carbon/50 backdrop-blur-3xl border border-white/5 rounded-[2.5rem];
            }
            .glow-lime {
                text-shadow: 0 0 20px rgba(204, 255, 0, 0.3);
            }
            .glow-cyan {
                text-shadow: 0 0 20px rgba(0, 240, 255, 0.3);
            }
            .btn-electric {
                @apply inline-block px-8 py-4 bg-electric text-midnight font-bold rounded-full transition-all duration-300 hover:scale-105 shadow-[0_0_30px_rgba(204,255,0,0.3)];
            }
            .btn-outline {
                @apply inline-block px-8 py-4 bg-transparent border border-white/10 text-white font-bold rounded-full transition-all duration-300 hover:bg-white/5;
            }
        }

        @layer utilities {
            .bg-mesh {
                background: radial-gradient(circle at 100% 0%, rgba(204, 255, 0, 0.08) 0%, transparent 40%),
                            radial-gradient(circle at 0% 100%, rgba(0, 240, 255, 0.08) 0%, transparent 40%);
            }
            .text-gradient-electric {
                @apply bg-clip-text text-transparent bg-gradient-to-r from-electric to-cyber;
            }
            .animation-delay-2000 { animation-delay: 2s; }
            .animation-delay-4000 { animation-delay: 4s; }
        }

        .mouse-follower {
            @apply fixed top-0 left-0 w-[300px] h-[300px] rounded-full pointer-events-none -z-10 -translate-x-1/2 -translate-y-1/2 transition-[width,height] duration-300;
            background: radial-gradient(circle, rgba(204, 255, 0, 0.05) 0%, transparent 70%);
        }

        [x-cloak] { display: none !important; }
        .gsap-reveal { opacity: 0; transform: translateY(30px); }
    </style>

    @stack('head')
</head>

<body class="bg-midnight text-neutral-400 font-sans selection:bg-electric selection:text-midnight overflow-x-hidden">

    <!-- Background Blobs -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div
            class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-electric/10 rounded-full blur-[120px] animate-blob">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-cyber/10 rounded-full blur-[120px] animate-blob animation-delay-2000">
        </div>
    </div>

    <div id="page-content" class="transition-all duration-500">
        @include('partials.navbar')

        <main>
            @yield('content')
        </main>

        @include('partials.footer')
    </div>
    @stack('modals')
    <script>
        window.axios = axios;
        window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        gsap.registerPlugin(ScrollTrigger);

        document.addEventListener('DOMContentLoaded', () => {
            // Reveal animations on scroll
            const reveals = document.querySelectorAll('.gsap-reveal');
            reveals.forEach((el) => {
                gsap.to(el, {
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 90%',
                        toggleActions: 'play none none none',
                    },
                    opacity: 1,
                    y: 0,
                    duration: 1.5,
                    ease: 'power4.out',
                    delay: el.dataset.delay || 0
                });
            });

            // Custom Interactive Mouse Follower
            const follower = document.createElement('div');
            follower.className = 'mouse-follower md:block hidden';
            document.body.appendChild(follower);

            window.addEventListener('mousemove', (e) => {
                gsap.to(follower, {
                    x: e.clientX,
                    y: e.clientY,
                    duration: 0.8,
                    ease: 'power2.out'
                });
            });

            // Hover scales for interactive elements
            document.querySelectorAll('a, button, .glass-card').forEach(el => {
                el.addEventListener('mouseenter', () => {
                    gsap.to(follower, {
                        scale: 1.5,
                        backgroundColor: 'rgba(204, 255, 0, 0.1)',
                        duration: 0.5
                    });
                });
                el.addEventListener('mouseleave', () => {
                    gsap.to(follower, {
                        scale: 1,
                        backgroundColor: 'rgba(204, 255, 0, 0.05)',
                        duration: 0.5
                    });
                });
            });

            // Smooth scroll reveal for project cards specifically
            gsap.utils.toArray('.group').forEach(card => {
                const img = card.querySelector('img');
                if (img) {
                    gsap.from(img, {
                        scrollTrigger: {
                            trigger: card,
                            start: 'top bottom',
                            scrub: true
                        },
                        scale: 1.1,
                        ease: 'none'
                    });
                }
            });
        });
    </script>
</body>

</html>