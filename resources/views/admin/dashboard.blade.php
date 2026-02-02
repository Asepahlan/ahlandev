@extends('layouts.admin')

@section('title', __('Dashboard'))

@section('content')
    <!-- Dashboard Header -->
    <div class="mb-14 flex flex-col md:flex-row md:items-end justify-between gap-6" 
         x-data="{ show: false }" 
         x-init="setTimeout(() => show = true, 100)">
        
        <div x-show="show" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
            <span class="text-electric font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">{{ __('Central Command') }}</span>
            <h1 class="text-5xl font-black text-white tracking-tighter leading-none">
                {{ __('Welcome Back') }}, <span class="text-neutral-700">Admin.</span>
            </h1>
            <p class="text-neutral-500 mt-5 text-lg leading-relaxed max-w-2xl">
                {{ __("Your agency's digital ecosystem is performing optimally.") }} {{ __('All systems are currently operational.') }}
            </p>
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             class="flex items-center gap-3 p-1 bg-white/[0.02] border border-white/[0.05] rounded-2xl">
            <button class="px-6 py-3 bg-white/5 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-white/10 transition-all border border-white/5">
                {{ __('Daily Report') }}
            </button>
            <button class="px-6 py-3 text-neutral-600 text-xs font-black uppercase tracking-widest rounded-xl hover:text-white transition-all">
                {{ __('Export Data') }}
            </button>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-14"
         x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        
        @foreach([
            ['label' => __('Active Services'), 'value' => $servicesCount, 'color' => 'electric', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['label' => __('Total Works'), 'value' => $projectsCount, 'color' => 'cyan-500', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['label' => __('Insights Shared'), 'value' => $postsCount, 'color' => 'white', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2zM14 4v4h4m-4 4h4m-4 4h4m-9-4h.01M9 16h.01'],
            ['label' => __('Global Inquiries'), 'value' => $messagesCount, 'color' => 'neutral-500', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
        ] as $index => $stat)
            <div x-show="show" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" style="transition-delay: {{ $index * 100 }}ms"
                 class="group relative p-8 glass-panel rounded-[2rem] hover:bg-white/[0.03] transition-all duration-500 overflow-hidden cursor-default">
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <span class="text-[9px] font-black uppercase tracking-[0.3em] text-neutral-700 group-hover:text-{{ $stat['color'] }} transition-colors duration-500">{{ $stat['label'] }}</span>
                        <div class="w-10 h-10 rounded-xl bg-white/[0.02] border border-white/5 flex items-center justify-center text-neutral-700 group-hover:text-{{ $stat['color'] }} group-hover:bg-white/5 transition-all duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-end justify-between">
                        <p class="text-6xl font-black text-white tracking-tighter leading-none">{{ $stat['value'] }}</p>
                        <span class="text-[10px] font-bold text-electric bg-electric/10 px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity duration-700 tracking-widest">+12%</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Analytics & Activity Panels -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-14">
        <!-- Performance Analytics Placeholder -->
        <div class="lg:col-span-2 glass-panel p-10 rounded-[3rem] relative overflow-hidden group">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h3 class="text-2xl font-bold text-white tracking-tight">{{ __('Performance Overview') }}</h3>
                    <p class="text-sm text-neutral-600 mt-2">{{ __('Real-time engagement and growth metrics.') }}</p>
                </div>
                <select class="bg-white/5 border-none text-[10px] font-black uppercase tracking-widest text-neutral-400 p-2 rounded-xl focus:ring-0 cursor-pointer">
                    <option>{{ __('Last 30 Days') }}</option>
                    <option>{{ __('Last 7 Days') }}</option>
                </select>
            </div>
            
            <!-- Mock Graph -->
            <div class="h-64 flex items-end gap-3 pb-4">
                @foreach([30, 45, 25, 60, 40, 75, 50, 90, 65, 80, 55, 100] as $h)
                    <div class="flex-1 bg-white/[0.03] group-hover:bg-white/[0.05] rounded-t-xl transition-all duration-1000 relative group/bar" 
                         style="height: 0%;" x-init="setTimeout(() => $el.style.height = '{{ $h }}%', 500)">
                        <div class="absolute inset-0 bg-gradient-to-t from-electric/20 to-transparent opacity-0 group-hover/bar:opacity-100 transition-opacity rounded-t-xl"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between px-2 pt-6 border-t border-white/[0.03]">
                @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $m)
                    <span class="text-[9px] font-bold text-neutral-800 uppercase tracking-widest">{{ $m }}</span>
                @endforeach
            </div>
        </div>

        <!-- Recent Activity List -->
        <div class="glass-panel p-10 rounded-[3rem] relative overflow-hidden">
            <h3 class="text-2xl font-bold text-white tracking-tight mb-10">{{ __('Recent Activity') }}</h3>
            <div class="space-y-8">
                @foreach([
                    ['title' => 'New Inquery Received', 'user' => 'John Doe', 'time' => '2 mins ago', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z', 'color' => 'electric'],
                    ['title' => 'Project Updated', 'user' => 'Creative Hub', 'time' => '40 mins ago', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'color' => 'cyan-500'],
                    ['title' => 'New Newsletter Signup', 'user' => 'sarah@example.com', 'time' => '2 hours ago', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'color' => 'white'],
                    ['title' => 'Insight Drafted', 'user' => 'Admin', 'time' => '5 hours ago', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z', 'color' => 'neutral-600'],
                ] as $activity)
                    <div class="group flex items-start gap-4 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white/[0.02] border border-white/5 flex items-center justify-center text-neutral-600 group-hover:text-{{ $activity['color'] }} transition-all shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $activity['icon'] }}" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white group-hover:text-electric transition-colors truncate">{{ __($activity['title']) }}</p>
                            <p class="text-[10px] text-neutral-600 mt-1 uppercase tracking-widest font-black">{{ $activity['user'] }} • {{ $activity['time'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <button class="w-full mt-10 py-5 border border-white/[0.03] text-neutral-800 text-[10px] font-black uppercase tracking-[0.3em] rounded-2xl hover:text-white hover:bg-white/[0.02] transition-all">
                {{ __('View Audit Log') }}
            </button>
        </div>
    </div>

    <!-- Rapid Operations Section -->
    <div class="rounded-[3rem] border border-white/[0.03] bg-white/[0.01] p-12 overflow-hidden relative group">
        <div class="absolute top-0 right-0 w-96 h-96 bg-electric/5 blur-[120px] pointer-events-none group-hover:bg-electric/10 transition-all duration-1000"></div>
        
        <h3 class="text-2xl font-bold text-white mb-10 tracking-tight flex items-center gap-4">
            <span class="w-8 h-[2px] bg-electric/50"></span>
            {{ __('Rapid Operations') }}
        </h3>
        
        <div class="flex flex-wrap gap-6 relative z-10">
            <a href="{{ route('admin.services.create') }}"
                class="group px-8 py-5 bg-electric text-midnight font-black rounded-[1.5rem] hover:shadow-[0_0_40px_rgba(204,255,0,0.3)] transition-all flex items-center gap-3 uppercase tracking-widest text-[10px]">
                {{ __('Initialize Service') }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </a>
            <a href="{{ route('admin.projects.create') }}"
                class="px-8 py-5 bg-white/[0.03] border border-white/10 text-white font-black rounded-[1.5rem] hover:bg-white/10 hover:border-white/20 transition-all uppercase tracking-widest text-[10px]">
                {{ __('Publish Work') }}
            </a>
            <a href="{{ route('admin.posts.create') }}"
                class="px-8 py-5 bg-transparent border border-white/5 text-neutral-700 font-black rounded-[1.5rem] hover:text-white hover:border-white/10 transition-all uppercase tracking-widest text-[10px]">
                {{ __('Draft Insight') }}
            </a>
        </div>
    </div>
@endsection
