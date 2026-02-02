@extends('layouts.admin')

@section('title', __('Client Feedback'))

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-8">
        <div>
            <span class="text-electric font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">{{ __('Social Proof') }}</span>
            <h1 class="text-5xl font-black text-white tracking-tighter">{{ __('Client') }} <span class="text-neutral-700">{{ __('Feedback.') }}</span></h1>
            <p class="text-neutral-500 mt-5 text-lg leading-relaxed max-w-2xl">
                {{ __('Showcase testimonials from satisfied partners and clients.') }}</p>
        </div>

        <button 
            @click="openModal('Create', 'Record Feedback', { id: null, client_name: '', client_role: '', content: '', rating: 5, is_published: true })"
            class="group px-10 py-5 bg-electric text-midnight font-black rounded-2xl hover:shadow-[0_0_40px_rgba(204,255,0,0.3)] transition-all flex items-center gap-3 uppercase tracking-widest text-xs">
            {{ __('Record Feedback') }}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
        </button>
    </div>

    <!-- Table Section -->
    <div class="glass-panel rounded-[3rem] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/[0.02] border-b border-white/[0.03]">
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Client') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Rating') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Status') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 text-right">
                            {{ __('Operations') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @forelse($testimonials as $testimonial)
                        <tr class="hover:bg-white/[0.01] transition-colors group">
                            <td class="px-10 py-10">
                                <div class="flex items-center gap-6">
                                    @if($testimonial->image)
                                        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white/10 shrink-0">
                                            <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                                alt="{{ $testimonial->client_name }}"
                                                class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-electric/10 border-2 border-electric/20 flex items-center justify-center shrink-0">
                                            <span class="text-electric font-black text-xl">{{ substr($testimonial->client_name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-bold text-white block text-lg group-hover:text-electric transition-colors duration-500">{{ $testimonial->client_name }}</span>
                                        <span class="text-sm text-neutral-600 mt-1">{{ $testimonial->client_role }}</span>
                                        <p class="text-neutral-500 text-xs mt-2 line-clamp-2 max-w-md italic">"{{ Str::limit($testimonial->content, 80) }}"</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-10">
                                <div class="flex items-center gap-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                            class="h-5 w-5 {{ $i <= $testimonial->rating ? 'text-electric fill-electric' : 'text-neutral-800' }}" 
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                        </svg>
                                    @endfor
                                    <span class="text-white font-black text-sm ml-2">{{ $testimonial->rating }}/5</span>
                                </div>
                            </td>
                            <td class="px-10 py-10">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] {{ $testimonial->is_published ? 'bg-electric/10 text-electric border border-electric/20' : 'bg-white/5 text-neutral-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $testimonial->is_published ? 'bg-electric animate-pulse' : 'bg-neutral-800' }}"></span>
                                    {{ $testimonial->is_published ? __('Visible') : __('Hidden') }}
                                </span>
                            </td>
                            <td class="px-10 py-10 text-right">
                                <div class="flex justify-end gap-3">
                                    <button 
                                        @click="openModal('Edit', 'Update Evaluation', {{ json_encode([
                                            'id' => $testimonial->id,
                                            'client_name' => $testimonial->client_name,
                                            'client_role' => $testimonial->client_role,
                                            'content' => $testimonial->content,
                                            'rating' => $testimonial->rating,
                                            'is_published' => (bool) $testimonial->is_published,
                                            'image_url' => $testimonial->image ? asset('storage/' . $testimonial->image) : null
                                        ]) }})"
                                        class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-electric/10 hover:text-electric transition-all border border-transparent hover:border-electric/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <button type="button"
                                        @click="openDeleteModal('{{ route('admin.testimonials.destroy', $testimonial) }}', '{{ $testimonial->client_name }}')"
                                        class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-rose-500/10 hover:text-rose-500 transition-all border border-transparent hover:border-rose-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-10 py-32 text-center">
                                <span class="text-neutral-800 text-sm italic font-medium tracking-tight">{{ __('No testimonials recorded yet.') }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('modals')
    <form x-show="modalType === 'Create' || modalType === 'Edit'"
        :action="modalType === 'Create' ? '{{ route('admin.testimonials.store') }}' : '{{ url('admin/testimonials') }}/' + modalData.id"
        method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <template x-if="modalType === 'Edit'">
            <input type="hidden" name="_method" value="PUT">
        </template>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Client Name') }}</label>
                <input type="text" name="client_name" required x-model="modalData.client_name"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Role / Company') }}</label>
                <input type="text" name="client_role" required x-model="modalData.client_role"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>
        </div>

        <div class="space-y-3">
            <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Testimonial Content') }}</label>
            <textarea name="content" rows="4" required x-model="modalData.content"
                class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Rating (1-5)') }}</label>
                <input type="number" name="rating" min="1" max="5" required x-model="modalData.rating"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Client Photo') }}</label>
                <div class="relative">
                    <input type="file" name="image" accept="image/*"
                        class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-electric/10 file:text-electric hover:file:bg-electric/20 cursor-pointer">
                    
                    <template x-if="modalType === 'Edit' && modalData.image_url">
                        <div class="mt-4 p-4 bg-white/5 rounded-2xl flex items-center gap-4">
                            <img :src="modalData.image_url" class="w-16 h-16 rounded-full object-cover bg-black" alt="Current Image">
                            <span class="text-xs text-neutral-500">Current Photo</span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-4 p-6 bg-white/[0.01] rounded-[1.5rem] border border-white/[0.03]">
            <input type="hidden" name="is_published" :value="modalData.is_published ? 1 : 0">
            <div class="flex items-center h-5">
                <input type="checkbox" x-model="modalData.is_published"
                    class="w-5 h-5 bg-midnight border-white/10 rounded text-electric focus:ring-electric/20 focus:ring-offset-midnight cursor-pointer">
            </div>
            <div class="ml-3 text-sm">
                <label class="font-bold text-white">{{ __('Publicly Visible') }}</label>
                <p class="text-neutral-600 text-[10px] uppercase tracking-widest mt-1">
                    {{ __('Show this testimonial on the main site.') }}
                </p>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit"
                class="w-full py-6 bg-electric text-midnight font-black rounded-2xl uppercase tracking-[0.3em] text-xs hover:shadow-[0_0_30px_rgba(204,255,0,0.3)] transition-all"
                :class="modalType === 'Edit' ? 'bg-cyan-500 hover:shadow-[0_0_30px_rgba(0,240,255,0.3)]' : 'bg-electric hover:shadow-[0_0_30px_rgba(204,255,0,0.3)]'">
                <span x-text="modalType === 'Create' ? '{{ __('Save Feedback') }}' : '{{ __('Update Feedback') }}'"></span>
            </button>
        </div>
    </form>
@endpush
