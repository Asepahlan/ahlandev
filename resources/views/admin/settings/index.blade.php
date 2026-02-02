@extends('layouts.admin')

@section('title', __('Global Settings'))

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <h1 class="text-4xl font-black text-white tracking-tighter mb-2">{{ __('Platform Settings') }}</h1>
                <p class="text-neutral-500">{{ __('Manage global configuration, contact details, and system parameters.') }}
                </p>
            </div>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
            @csrf

            <!-- General Information -->
            <section class="glass-panel p-8 rounded-[2.5rem] bg-[#0c0c0c]">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-electric/10 text-electric flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('General Information') }}</h3>
                        <p class="text-xs text-neutral-500 uppercase tracking-widest">{{ __('Basic site identity') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Site Name') }}</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Ahlan Dev' }}"
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Favicon') }}</label>
                        <div class="flex items-center gap-6">
                            @if(isset($settings['site_favicon']))
                                <div
                                    class="w-12 h-12 bg-white/5 rounded-lg border border-white/10 flex items-center justify-center p-2">
                                    <img src="{{ Storage::url($settings['site_favicon']) }}" alt="Favicon"
                                        class="w-full h-full object-contain">
                                </div>
                            @endif
                            <div class="flex-1 relative">
                                <input type="file" name="site_favicon"
                                    accept="image/png, image/jpeg, image/x-icon, image/svg+xml"
                                    class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-electric file:text-midnight hover:file:bg-white transition-all outline-none">
                            </div>
                        </div>
                        <p class="text-[10px] text-neutral-600 mt-2">{{ __('Recommended: 32x32px or 64x64px (PNG, ICO)') }}
                        </p>
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Site Description (Default SEO)') }}</label>
                        <textarea name="site_description" rows="3"
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none resize-none">{{ $settings['site_description'] ?? '' }}</textarea>
                    </div>
                </div>
            </section>

            <!-- Contact Details -->
            <section class="glass-panel p-8 rounded-[2.5rem] bg-[#0c0c0c]">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-electric/10 text-electric flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('Contact Details') }}</h3>
                        <p class="text-xs text-neutral-500 uppercase tracking-widest">{{ __('Public facing contact info') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Contact Email') }}</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}"
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Phone Number') }}</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}"
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Physical Address') }}</label>
                        <textarea name="contact_address" rows="2"
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none resize-none">{{ $settings['contact_address'] ?? '' }}</textarea>
                    </div>
                </div>
            </section>

            <!-- Social Media -->
            <section class="glass-panel p-8 rounded-[2.5rem] bg-[#0c0c0c]">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-electric/10 text-electric flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('Social Media') }}</h3>
                        <p class="text-xs text-neutral-500 uppercase tracking-widest">{{ __('Connect your platforms') }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="relative">
                        <span
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-neutral-500 font-bold text-xs uppercase tracking-widest w-24">Instagram</span>
                        <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}"
                            placeholder="https://instagram.com/..."
                            class="w-full pl-32 pr-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>
                    <div class="relative">
                        <span
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-neutral-500 font-bold text-xs uppercase tracking-widest w-24">LinkedIn</span>
                        <input type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}"
                            placeholder="https://linkedin.com/in/..."
                            class="w-full pl-32 pr-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>
                    <div class="relative">
                        <span
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-neutral-500 font-bold text-xs uppercase tracking-widest w-24">Dribbble</span>
                        <input type="url" name="social_dribbble" value="{{ $settings['social_dribbble'] ?? '' }}"
                            placeholder="https://dribbble.com/..."
                            class="w-full pl-32 pr-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>
                </div>
            </section>

            <!-- Save Values -->
            <div class="flex justify-end pt-10 pb-20">
                <button type="submit"
                    class="px-10 py-4 rounded-xl bg-electric text-midnight font-black shadow-[0_0_20px_rgba(204,255,0,0.3)] hover:shadow-[0_0_30px_rgba(204,255,0,0.5)] hover:scale-105 transition-all text-sm uppercase tracking-widest">
                    {{ __('Save Configurations') }}
                </button>
            </div>
        </form>
    </div>
@endsection