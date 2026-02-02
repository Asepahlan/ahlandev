@extends('layouts.admin')

@section('title', __('Portfolio Works'))

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 gap-8">
        <div>
            <span class="text-electric font-black uppercase tracking-[0.4em] text-[10px] mb-4 block">{{ __('Portfolio Management') }}</span>
            <h1 class="text-5xl font-black text-white tracking-tighter">{{ __('Portfolio') }} <span class="text-neutral-700">{{ __('Works.') }}</span></h1>
            <p class="text-neutral-500 mt-5 text-lg leading-relaxed max-w-2xl">
                {{ __('Curate and manage the projects that define Ahlan Dev\'s excellence.') }}</p>
        </div>

        <button @click="openModal('Create', 'New Project', { id: null, title: '', slug: '', client: '', category: '', url: '', description: '', is_published: true })"
            class="group px-10 py-5 bg-electric text-midnight font-black rounded-2xl hover:shadow-[0_0_40px_rgba(204,255,0,0.3)] transition-all flex items-center gap-3 uppercase tracking-widest text-xs">
            {{ __('Add New Project') }}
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
                            {{ __('Exhibit') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Category') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600">
                            {{ __('Visibility') }}</th>
                        <th class="px-10 py-8 text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 text-right">
                            {{ __('Operations') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @forelse($projects as $project)
                        <tr class="hover:bg-white/[0.01] transition-colors group">
                            <td class="px-10 py-10">
                                <div class="flex items-center gap-6">
                                    @if($project->image)
                                        <div class="w-24 h-24 rounded-2xl overflow-hidden border border-white/5 shrink-0">
                                            <img src="{{ asset('storage/' . $project->image) }}" 
                                                alt="{{ $project->title }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-bold text-white block text-xl group-hover:text-electric transition-colors duration-500">{{ $project->title }}</span>
                                        <span class="text-sm text-neutral-600 line-clamp-1 mt-2 max-w-md">{{ Str::limit($project->description, 80) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-10 py-10">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] bg-white/5 text-neutral-400 border border-white/5">
                                    {{ $project->category ?? __('Uncategorized') }}
                                </span>
                            </td>
                            <td class="px-10 py-10">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] {{ $project->is_published ? 'bg-electric/10 text-electric border border-electric/20' : 'bg-white/5 text-neutral-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $project->is_published ? 'bg-electric animate-pulse' : 'bg-neutral-800' }}"></span>
                                    {{ $project->is_published ? __('Public') : __('Draft') }}
                                </span>
                            </td>
                            <td class="px-10 py-10 text-right">
                                <div class="flex justify-end gap-3">
                                    <button @click="openModal('Edit', 'Edit Masterpiece', {{ json_encode([
                                        'id' => $project->id,
                                        'title' => $project->title,
                                        'slug' => $project->slug,
                                        'client' => $project->client,
                                        'category' => $project->category,
                                        'url' => $project->url,
                                        'description' => $project->description,
                                        'is_published' => (bool)$project->is_published,
                                        'image_url' => $project->image ? asset('storage/' . $project->image) : null
                                    ]) }})"
                                        class="p-4 bg-white/[0.02] text-neutral-600 rounded-2xl hover:bg-electric/10 hover:text-electric transition-all border border-transparent hover:border-electric/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <button type="button"
                                        @click="openDeleteModal('{{ route('admin.projects.destroy', $project) }}', '{{ $project->title }}')"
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
                                <span class="text-neutral-800 text-sm italic font-medium tracking-tight">{{ __('No masterpieces registered yet.') }}</span>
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
        :action="modalType === 'Create' ? '{{ route('admin.projects.store') }}' : '{{ url('admin/projects') }}/' + modalData.id"
        method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        <template x-if="modalType === 'Edit'">
            <input type="hidden" name="_method" value="PUT">
        </template>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Project Title') }}</label>
                <input type="text" name="title" required x-model="modalData.title"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Page Slug (URL)') }}</label>
                <input type="text" name="slug" x-model="modalData.slug" placeholder="Auto-generated if empty"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all text-sm font-mono text-neutral-400">
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Client Name') }}</label>
                <input type="text" name="client" x-model="modalData.client"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Category') }}</label>
                <input type="text" name="category" x-model="modalData.category" placeholder="e.g. Fintech, E-Commerce"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Live URL') }}</label>
                <input type="url" name="url" x-model="modalData.url"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all">
            </div>
        </div>

        <div class="space-y-3">
            <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Description') }}</label>
            <textarea name="description" rows="4" required x-model="modalData.description"
                class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white outline-none focus:border-electric/30 focus:bg-white/[0.04] transition-all"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Main Cover Image') }}</label>
                <div class="relative">
                    <input type="file" name="image" accept="image/*"
                        class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-electric/10 file:text-electric hover:file:bg-electric/20 cursor-pointer">
                    
                    <template x-if="modalType === 'Edit' && modalData.image_url">
                        <div class="mt-4 p-4 bg-white/5 rounded-2xl flex items-center gap-4">
                            <img :src="modalData.image_url" class="w-16 h-16 rounded-lg object-cover bg-black" alt="Current Image">
                            <span class="text-xs text-neutral-500">Current Cover Image</span>
                        </div>
                    </template>
                </div>
            </div>

             <div class="space-y-3">
                <label class="block text-[10px] font-black uppercase tracking-[0.3em] text-neutral-600 ml-1">{{ __('Gallery') }}</label>
                <input type="file" name="gallery[]" multiple accept="image/*"
                    class="w-full px-8 py-5 bg-white/[0.02] border border-white/[0.05] rounded-[1.5rem] text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-electric/10 file:text-electric hover:file:bg-electric/20 cursor-pointer">
                 <p class="text-xs text-neutral-600 pt-2">For gallery editing, please go to the project details or re-upload to append/replace.</p>
            </div>
        </div>

        <div class="flex items-center gap-4 p-6 bg-white/[0.01] rounded-[1.5rem] border border-white/[0.03]">
            <input type="hidden" name="is_published" :value="modalData.is_published ? 1 : 0">
            <div class="flex items-center h-5">
                <input type="checkbox" x-model="modalData.is_published"
                    class="w-5 h-5 bg-midnight border-white/10 rounded text-electric focus:ring-electric/20 focus:ring-offset-midnight cursor-pointer">
            </div>
            <div class="ml-3 text-sm">
                <label class="font-bold text-white">{{ __('Publish Project') }}</label>
                <p class="text-neutral-600 text-[10px] uppercase tracking-widest mt-1">
                    {{ __('Visible to the public immediately.') }}
                </p>
            </div>
        </div>

        <div class="pt-6">
            <button type="submit"
                class="w-full py-6 bg-electric text-midnight font-black rounded-2xl uppercase tracking-[0.3em] text-xs hover:shadow-[0_0_30px_rgba(204,255,0,0.3)] transition-all"
                :class="modalType === 'Edit' ? 'bg-cyan-500 hover:shadow-[0_0_30px_rgba(0,240,255,0.3)]' : 'bg-electric hover:shadow-[0_0_30px_rgba(204,255,0,0.3)]'">
                <span x-text="modalType === 'Create' ? '{{ __('Create Masterpiece') }}' : '{{ __('Update Masterpiece') }}'"></span>
            </button>
        </div>
    </form>
@endpush
