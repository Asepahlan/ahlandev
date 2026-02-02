@extends('layouts.admin')

@section('title', 'Refine Work')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.projects.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-electric transition-all mb-4 inline-block">←
                Back to Portfolio</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Refine <span class="text-neutral-600">Work.</span>
            </h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data"
                class="space-y-10">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Project
                            Nomenclature</label>
                        <input type="text" name="title" required value="{{ old('title', $project->title) }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                        @error('title') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Classification</label>
                        <input type="text" name="category" value="{{ old('category', $project->category) }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                        @error('category') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Hero
                        Exhibition (Key Visual)</label>
                    @if($project->image)
                        <div class="mb-8 p-4 bg-white/[0.02] border border-white/5 rounded-3xl inline-block relative group">
                            <img src="{{ Storage::url($project->image) }}"
                                class="w-64 h-40 object-cover rounded-2xl border border-white/10 group-hover:scale-[1.02] transition-transform duration-500">
                            <span
                                class="absolute -top-3 -right-3 px-4 py-1.5 bg-electric text-midnight text-[8px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-electric/20">Active
                                Asset</span>
                        </div>
                    @endif
                    <input type="file" name="image"
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-electric hover:file:text-midnight">
                    <p
                        class="text-[10px] text-neutral-800 mt-2 font-black uppercase tracking-widest italic tracking-wider leading-relaxed">
                        Modify selection to update the core showcase visual. Leave vacant to maintain current asset.</p>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Immersive
                        Gallery (Expanded Context)</label>

                    @if($project->images->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
                            @foreach($project->images as $img)
                                <div
                                    class="relative group aspect-video rounded-2xl overflow-hidden bg-midnight border border-white/5">
                                    <img src="{{ Storage::url($img->image) }}" class="w-full h-full object-cover">
                                    <div
                                        class="absolute inset-0 bg-carbon/80 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center backdrop-blur-sm">
                                        <button type="button"
                                            onclick="if(confirm('Purge this asset?') ) document.getElementById('delete-img-{{ $img->id }}').submit();"
                                            class="p-4 bg-rose-500 text-white rounded-2xl hover:bg-rose-600 transition-all shadow-xl shadow-rose-500/20">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <input type="file" name="gallery[]" multiple
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-electric hover:file:text-midnight">
                    <p
                        class="text-[10px] text-neutral-800 mt-2 font-black uppercase tracking-widest italic tracking-wider leading-relaxed">
                        Expand the narrative with high-fidelity detail visuals.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Partner
                            / Client</label>
                        <input type="text" name="client" value="{{ old('client', $project->client) }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Digital
                            Access (URL)</label>
                        <input type="url" name="url" value="{{ old('url', $project->url) }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Strategic
                        Narrative</label>
                    <textarea name="description" rows="8" required
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium leading-relaxed">{{ old('description', $project->description) }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-2xl border border-white/5">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" id="is_published" {{ $project->is_published ? 'checked' : '' }}
                        class="w-6 h-6 rounded-lg bg-midnight border-white/10 text-electric focus:ring-electric transition-all accent-electric">
                    <label for="is_published" class="text-sm font-black text-white uppercase tracking-widest">Digital
                        Visibility</label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn-electric !w-full !py-6 !text-lg !rounded-2xl">
                        Update Portfolio Alignment
                    </button>
                </div>
            </form>
        </div>
    </div>

    @foreach($project->images as $img)
        <form id="delete-img-{{ $img->id }}" action="{{ route('admin.projects.images.destroy', $img) }}" method="POST"
            class="hidden">
            @csrf @method('DELETE')
        </form>
    @endforeach
@endsection