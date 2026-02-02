@extends('layouts.admin')

@section('title', 'Add Testimonial')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.testimonials.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-cyber transition-all mb-4 inline-block">←
                Back to Testimonials</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Record <span
                    class="text-neutral-600">Feedback.</span></h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Partner
                            Name</label>
                        <input type="text" name="client_name" required value="{{ old('client_name') }}"
                            placeholder="Full Name"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-cyber/50 outline-none transition-all text-white font-bold">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Professional
                            Classification / Entity</label>
                        <input type="text" name="client_role" required placeholder="e.g. Creative Director at Prime"
                            value="{{ old('client_role') }}"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-cyber/50 outline-none transition-all text-white font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Identity
                            Exhibition (Photo)</label>
                        <input type="file" name="image"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-cyber/50 outline-none transition-all text-white font-medium file:bg-white/5 file:border-0 file:text-white file:font-black file:text-xs file:uppercase file:px-4 file:py-2 file:rounded-xl file:mr-4 hover:file:bg-cyber hover:file:text-midnight">
                        @error('image') <p class="text-rose-500 text-[10px] font-black mt-2 uppercase tracking-widest">
                        {{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Sentiment
                            Magnitude (Rating)</label>
                        <select name="rating"
                            class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-cyber/50 outline-none transition-all text-white font-black uppercase tracking-widest">
                            @foreach([5, 4, 3, 2, 1] as $r)
                                <option value="{{ $r }}">{{ $r }} Stars</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label
                        class="block text-[10px] font-black uppercase tracking-[0.2em] text-neutral-600 mb-4">Transcription
                        of Feedback</label>
                    <textarea name="content" rows="6" required placeholder="Paste the client's words here..."
                        class="w-full px-6 py-5 bg-midnight border border-white/5 rounded-2xl focus:ring-2 focus:ring-cyber/50 outline-none transition-all text-white font-medium leading-relaxed italic">{{ old('content') }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-6 bg-white/[0.02] rounded-2xl border border-white/5">
                    <input type="hidden" name="is_published" value="0">
                    <input type="checkbox" name="is_published" value="1" id="is_published" checked
                        class="w-6 h-6 rounded-lg bg-midnight border-white/10 text-cyber focus:ring-cyber transition-all accent-cyber">
                    <label for="is_published" class="text-sm font-black text-white uppercase tracking-widest">Public
                        Exhibition</label>
                </div>

                <div class="pt-6">
                    <button type="submit"
                        class="btn-electric !w-full !py-6 !text-lg !rounded-2xl !bg-cyber !text-midnight hover:shadow-[0_0_40px_rgba(0,240,255,0.2)]">
                        Archive and Publish Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection