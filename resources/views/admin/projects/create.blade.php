@extends('layouts.admin')

@section('title', 'Publish Work')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.projects.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-electric transition-all mb-4 inline-block">←
                Back to Portfolio</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Publish <span class="text-neutral-600">Work.</span>
            </h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Project
                            Nomenclature</label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="Execution Name"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                        @error('title') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Classification</label>
                        <input type="text" name="category" placeholder="e.g. Digital Ecosystem"
                            value="{{ old('category') }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                        @error('category') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Hero
                            Exhibition (Key Visual)</label>
                        <div class="relative group">
                            <input type="file" name="image"
                                class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-electric hover:file:text-midnight">
                        </div>
                        <p class="text-[10px] text-neutral-800 mt-2 font-black uppercase tracking-widest italic">Primary
                            visual identity for the work.</p>
                        @error('image') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Immersive
                            Gallery (Add Details)</label>
                        <input type="file" name="gallery[]" multiple
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-electric hover:file:text-midnight">
                        <p class="text-[10px] text-neutral-800 mt-2 font-black uppercase tracking-widest italic">Multiple
                            perspectives of excellence.</p>
                        @error('gallery.*') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Partner
                            / Client</label>
                        <input type="text" name="client" value="{{ old('client') }}" placeholder="Collaboration Entity"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Digital
                            Access (URL)</label>
                        <input type="url" name="url" placeholder="https://..." value="{{ old('url') }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Strategic
                        Narrative</label>
                    <textarea name="description" rows="8" required placeholder="Outline the challenge and the solution..."
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium leading-relaxed">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-2xl border border-white/5">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" id="is_published" checked
                        class="w-6 h-6 rounded-lg bg-midnight border-white/10 text-electric focus:ring-electric transition-all accent-electric">
                    <label for="is_published" class="text-sm font-black text-white uppercase tracking-widest">Public
                        Deployment</label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn-electric !w-full !py-6 !text-lg !rounded-2xl">
                        Inaugurate Portfolio Exhibit
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection