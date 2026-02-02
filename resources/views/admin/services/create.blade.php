@extends('layouts.admin')

@section('title', 'Launch Service')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.services.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-electric transition-all mb-4 inline-block">←
                Back to Services</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Initialize <span
                    class="text-neutral-600">Service.</span></h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-10">
                @csrf
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Service
                        Offering Title</label>
                    <input type="text" name="title" required value="{{ old('title') }}"
                        placeholder="e.g. Strategic Engineering"
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold placeholder:text-neutral-800">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Conceptual
                        Description</label>
                    <textarea name="description" rows="8" required placeholder="Describe the value proposition..."
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium placeholder:text-neutral-800 leading-relaxed">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-2xl border border-white/5">
                    <div class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" id="is_published" checked
                            class="w-6 h-6 rounded-lg bg-midnight border-white/10 text-electric focus:ring-electric transition-all accent-electric">
                    </div>
                    <label for="is_published" class="text-sm font-black text-white uppercase tracking-widest">Public
                        Deployment</label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn-electric !w-full !py-6 !text-lg !rounded-2xl">
                        Inaugurate Service Offering
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection