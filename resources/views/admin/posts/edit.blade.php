@extends('layouts.admin')

@section('title', 'Refine Insight')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.posts.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-electric transition-all mb-4 inline-block">←
                Back to Insights</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Refine <span class="text-neutral-600">Wisdom.</span>
            </h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data"
                class="space-y-10">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Article
                        Nomenclature (Title)</label>
                    <input type="text" name="title" required value="{{ old('title', $post->title) }}"
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-bold">
                    @error('title') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                    {{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Strategic
                            Classification</label>
                        <select name="category"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-black uppercase tracking-widest">
                            @foreach(['Insights', 'Strategy', 'Design', 'Technology', 'Agency Life'] as $cat)
                                <option value="{{ $cat }}" {{ $post->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Feature
                            Exhibition (Asset)</label>
                        @if($post->image)
                            <div class="mb-6 p-4 bg-white/[0.02] border border-white/5 rounded-2xl inline-block relative group">
                                <img src="{{ Storage::url($post->image) }}"
                                    class="w-40 h-24 object-cover rounded-xl border border-white/10 group-hover:scale-[1.05] transition-transform duration-500">
                                <span
                                    class="absolute -top-3 -right-3 px-4 py-1.5 bg-electric text-midnight text-[8px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-electric/20">Active
                                    Asset</span>
                            </div>
                        @endif
                        <input type="file" name="image"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-electric hover:file:text-midnight">
                        @error('image') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Condensed
                        Abstract (Excerpt)</label>
                    <textarea name="excerpt" rows="3"
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium leading-relaxed italic">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                    {{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Complete
                        Narrative (Full Content)</label>
                    <textarea name="content" rows="12" required
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-electric/50 outline-none transition-all text-white font-medium leading-relaxed">{{ old('content', $post->content) }}</textarea>
                    @error('content') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                    {{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-2xl border border-white/5">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" id="is_published" {{ $post->is_published ? 'checked' : '' }}
                        class="w-6 h-6 rounded-lg bg-midnight border-white/10 text-electric focus:ring-electric transition-all accent-electric">
                    <label for="is_published" class="text-sm font-black text-white uppercase tracking-widest">Public
                        Alignment Status</label>
                </div>

                <div class="pt-6">
                    <button type="submit" class="btn-electric !w-full !py-6 !text-lg !rounded-2xl">
                        Update Wisdom Repository
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection