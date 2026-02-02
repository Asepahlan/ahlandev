@extends('layouts.admin')

@section('title', 'Admin Profile')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="mb-10">
            <h1 class="text-4xl font-black text-white tracking-tighter mb-2">{{ __('My Information') }}</h1>
            <p class="text-neutral-500">{{ __('Update your account details and security settings.') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Profile Form -->
            <section class="glass-panel p-8 rounded-[2.5rem] bg-[#0c0c0c] h-fit">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-electric/10 text-electric flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('Profile Details') }}</h3>
                        <p class="text-xs text-neutral-500 uppercase tracking-widest">{{ __('Public identity') }}</p>
                    </div>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Full Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                        @error('name') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Email Address') }}</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                        @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="px-8 py-3 rounded-xl bg-white/5 hover:bg-white/10 text-white font-bold border border-white/10 transition-all text-xs uppercase tracking-widest w-full">
                            {{ __('Update Information') }}
                        </button>
                    </div>
                </form>
            </section>

            <!-- Password Form -->
            <!-- Password Form -->
            <section class="glass-panel p-8 rounded-[2.5rem] bg-[#0c0c0c] h-fit">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-electric/10 text-electric flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">{{ __('Security') }}</h3>
                        <p class="text-xs text-neutral-500 uppercase tracking-widest">{{ __('Change password') }}</p>
                    </div>
                </div>

                <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Current Password') }}</label>
                        <input type="password" name="current_password" required
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                        @error('current_password') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('New Password') }}</label>
                        <input type="password" name="password" required
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                        @error('password') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-500 mb-2">{{ __('Confirm Password') }}</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-5 py-4 bg-black/50 border border-white/10 rounded-xl text-white focus:border-electric focus:ring-1 focus:ring-electric transition-colors outline-none">
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="px-8 py-3 rounded-xl bg-electric text-midnight font-bold shadow-[0_0_20px_rgba(204,255,0,0.2)] hover:shadow-[0_0_30px_rgba(204,255,0,0.4)] hover:scale-[1.02] transition-all text-xs uppercase tracking-widest w-full">
                            {{ __('Change Password') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection