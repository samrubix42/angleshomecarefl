<div>
    <a href="{{ route('admin.blogs.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        All posts
    </a>

    <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Blog categories</h1>
            <p class="mt-1 text-sm text-slate-500">Group posts by topic. Inactive categories are hidden on the website, but their posts stay visible.</p>
        </div>
        <button type="button" wire:click="create" class="adm-btn-primary">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            New category
        </button>
    </div>

    <div class="adm-card mt-6">
        <div class="border-b border-slate-200 p-4">
            <div class="relative md:w-72">
                <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search categories…" aria-label="Search categories" class="adm-input pl-9">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium tracking-wide text-slate-500 uppercase">
                        <th scope="col" class="py-3 pr-3 pl-5">Title</th>
                        <th scope="col" class="hidden px-3 py-3 sm:table-cell">Slug</th>
                        <th scope="col" class="px-3 py-3 text-center">Posts</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="sticky right-0 bg-white py-3 pr-5 pl-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->categories as $category)
                        <tr wire:key="category-{{ $category->id }}" class="group transition hover:bg-slate-50">
                            <td class="py-3 pr-3 pl-5">
                                <button type="button" wire:click="edit({{ $category->id }})" class="text-left font-medium text-slate-900 hover:text-brand">{{ $category->title }}</button>
                            </td>
                            <td class="hidden px-3 py-3 text-slate-500 sm:table-cell">{{ $category->slug }}</td>
                            <td class="px-3 py-3 text-center">
                                <span class="inline-flex min-w-8 justify-center rounded-md bg-slate-100 px-2 py-0.5 font-medium text-slate-700 tabular-nums">{{ $category->blogs_count }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <button type="button" wire:click="toggleActive({{ $category->id }})" role="switch" aria-checked="{{ $category->is_active ? 'true' : 'false' }}" aria-label="Show “{{ $category->title }}” on the website"
                                    class="inline-flex items-center gap-2">
                                    <span @class(['relative inline-flex h-5 w-9 shrink-0 rounded-full transition', 'bg-emerald-500' => $category->is_active, 'bg-slate-300' => ! $category->is_active])>
                                        <span @class(['absolute top-0.5 size-4 rounded-full bg-white shadow-sm transition-all', 'left-[18px]' => $category->is_active, 'left-0.5' => ! $category->is_active])></span>
                                    </span>
                                    <span @class(['text-xs font-medium', 'text-emerald-700' => $category->is_active, 'text-slate-500' => ! $category->is_active])>{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                </button>
                            </td>
                            <td class="sticky right-0 bg-white py-3 pr-5 pl-3 transition group-hover:bg-slate-50">
                                <div class="flex items-center justify-end gap-1">
                                    <button type="button" wire:click="edit({{ $category->id }})" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Edit" aria-label="Edit “{{ $category->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/></svg>
                                    </button>
                                    <button type="button" @click="$dispatch('confirm', {
                                            title: 'Delete category?',
                                            message: @js("“{$category->title}” will be deleted. Its {$category->blogs_count} post(s) are kept but will have no category."),
                                            confirmText: 'Delete category',
                                            action: () => $wire.delete({{ $category->id }}),
                                        })"
                                        class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete “{{ $category->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No categories found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($search !== '')
                                        Try a different search.
                                    @else
                                        <button type="button" wire:click="create" class="font-medium text-brand hover:underline">Add your first category</button>.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add / edit modal --}}
    <div x-data @open-category-form.window="$refs.dialog.showModal(); $nextTick(() => $refs.title.focus())" @close-category-form.window="$refs.dialog.close()">
        <dialog x-ref="dialog" wire:ignore.self @click.self="$refs.dialog.close()" aria-labelledby="category-form-title"
            class="m-auto w-full max-w-md rounded-xl bg-white p-0 shadow-xl backdrop:bg-slate-900/50">
            <form wire:submit="save" class="p-6" novalidate>
                <h2 id="category-form-title" class="text-lg font-semibold text-slate-900">{{ $editingId ? 'Edit category' : 'New category' }}</h2>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="category-title" class="adm-label">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="category-title" x-ref="title" wire:model="title" placeholder="e.g. Dementia Care" class="adm-input" @error('title') aria-invalid="true" @enderror>
                        @error('title') <p class="adm-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category-slug" class="adm-label">Slug <span class="font-normal text-slate-400">(optional)</span></label>
                        <input type="text" id="category-slug" wire:model="slug" placeholder="auto from title" class="adm-input" @error('slug') aria-invalid="true" @enderror>
                        @error('slug') <p class="adm-error">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex cursor-pointer items-start gap-3">
                        <span class="relative mt-0.5 inline-flex h-5 w-9 shrink-0">
                            <input type="checkbox" wire:model="is_active" class="peer sr-only">
                            <span class="absolute inset-0 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus-visible:ring-3 peer-focus-visible:ring-emerald-500/30"></span>
                            <span class="absolute top-0.5 left-0.5 size-4 rounded-full bg-white shadow-sm transition-all peer-checked:left-[18px]"></span>
                        </span>
                        <span class="text-sm">
                            <span class="block font-medium text-slate-900">Active</span>
                            <span class="block text-slate-500">Shown on the website as a filter and on its posts.</span>
                        </span>
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="$refs.dialog.close()" class="adm-btn-secondary">Cancel</button>
                    <button type="submit" class="adm-btn-primary" wire:loading.attr="disabled" wire:target="save">
                        <svg wire:loading wire:target="save" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        {{ $editingId ? 'Save changes' : 'Add category' }}
                    </button>
                </div>
            </form>
        </dialog>
    </div>
</div>
