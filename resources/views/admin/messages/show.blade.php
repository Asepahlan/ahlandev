@extends('layouts.admin')

@section('title', 'Examine Inquiry')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-12">
            <a href="{{ route('admin.messages.index') }}"
                class="text-xs font-black text-neutral-600 uppercase tracking-[0.3em] hover:text-electric transition-all mb-4 inline-block">←
                Back to Inbox</a>
            <h1 class="text-5xl font-black text-white tracking-tighter">Examine <span
                    class="text-neutral-600">Inquiry.</span></h1>
        </div>

        <div class="glass-card p-12 border-white/5 bg-carbon/40 shadow-2xl">
            <div class="mb-12 pb-12 border-b border-white/5">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 mb-6">Origin Context</p>
                <div class="flex items-center gap-6">
                    <div
                        class="w-20 h-20 bg-midnight border border-white/5 text-electric rounded-2xl flex items-center justify-center text-3xl font-black">
                        {{ substr($message->name, 0, 1) }}
                    </div>
                    <div>
                        <h4 class="text-3xl font-black text-white tracking-tight">{{ $message->name }}</h4>
                        <p class="text-neutral-500 font-medium mt-1">{{ $message->email }}</p>
                    </div>
                </div>
            </div>

            <div class="mb-12">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 mb-6">Subject Alignment</p>
                <p class="text-2xl font-bold text-white tracking-tight">{{ $message->subject ?? 'General Communication' }}
                </p>
            </div>

            <div class="mb-12">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 mb-6">Transcription</p>
                <div
                    class="text-neutral-400 leading-relaxed text-xl bg-midnight/30 p-10 rounded-3xl border border-white/5 font-medium italic">
                    {!! nl2br(e($message->message)) !!}
                </div>
            </div>

            <div class="pt-10 border-t border-white/5 flex flex-wrap justify-between items-center gap-8">
                <div class="flex flex-col">
                    <span class="text-[10px] font-black uppercase tracking-widest text-neutral-800">Temporal Stamp</span>
                    <span
                        class="text-neutral-500 font-medium">{{ $message->created_at->format('l, F j, Y \a\t H:i') }}</span>
                </div>

                <div class="flex gap-4">
                    <a href="mailto:{{ $message->email }}"
                        class="px-8 py-4 bg-white/5 border border-white/10 text-white font-black rounded-2xl hover:bg-electric hover:text-midnight transition-all uppercase text-xs tracking-widest">
                        Draft Response
                    </a>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="px-8 py-4 bg-rose-500/10 border border-rose-500/20 text-rose-500 font-black rounded-2xl hover:bg-rose-500 hover:text-white transition-all uppercase text-xs tracking-widest"
                            onclick="return confirm('Securely archive this communication?')">Purge Inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection