<div>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Blog</h1>
            <p class="mt-1 text-sm text-slate-500">Articles shown on the website’s Blog page and home page.</p>
        </div>
        <div class="flex gap-2">
        <a href="{{ route('admin.blog-categories.index') }}" wire:navigate class="adm-btn-secondary">Categories</a>
        <a href="{{ route('admin.blogs.create') }}" wire:navigate class="adm-btn-primary">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            New post
        </a>
        </div>
    </div>

    <div class="adm-card mt-6">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 xl:flex-row xl:items-center xl:justify-between">
            <nav class="flex flex-wrap gap-1" aria-label="Filter posts">
                @foreach (['' => 'All', 'active' => 'Active', 'inactive' => 'Inactive'] as $key => $label)
                    <button type="button" wire:key="filter-{{ $key ?: 'all' }}" wire:click="setFilter('{{ $key }}')"
                        @class([
                            'flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm font-medium transition',
                            'bg-slate-900 text-white' => $filter === $key,
                            'text-slate-600 hover:bg-slate-100' => $filter !== $key,
                        ])>
                        {{ $label }}
                        <span @class(['rounded-full px-1.5 text-xs tabular-nums', 'bg-white/20' => $filter === $key, 'bg-slate-100 text-slate-500' => $filter !== $key])>{{ $this->counts[$key] }}</span>
                    </button>
                @endforeach
            </nav>

            <div class="flex flex-col gap-2 sm:flex-row">
            <select wire:model.live="category" aria-label="Filter by category" class="adm-input sm:w-48">
                <option value="">All categories</option>
                @foreach ($this->categories as $cat)
                    <option wire:key="cat-opt-{{ $cat->id }}" value="{{ $cat->id }}">{{ $cat->title }}</option>
                @endforeach
                <option value="none">No category</option>
            </select>
            <div class="relative sm:flex-1 xl:w-72 xl:flex-none">
                <svg class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search title or URL…" aria-label="Search posts" class="adm-input pl-9">
            </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs font-medium tracking-wide text-slate-500 uppercase">
                        <th scope="col" class="py-3 pr-3 pl-5">Post</th>
                        <th scope="col" class="hidden px-3 py-3 md:table-cell">Category</th>
                        <th scope="col" class="hidden px-3 py-3 xl:table-cell">SEO</th>
                        <th scope="col" class="hidden px-3 py-3 md:table-cell">Published</th>
                        <th scope="col" class="px-3 py-3">Status</th>
                        <th scope="col" class="sticky right-0 bg-white py-3 pr-5 pl-3 text-right"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->blogs as $blog)
                        <tr wire:key="blog-{{ $blog->id }}" class="group transition hover:bg-slate-50">
                            <td class="py-3 pr-3 pl-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $blog->imageUrl() }}" alt="" class="h-10 w-14 shrink-0 rounded-md bg-slate-100 object-cover" loading="lazy" width="56" height="40">
                                    <div class="w-48 sm:w-60 2xl:w-96">
                                        <a href="{{ route('admin.blogs.edit', $blog) }}" wire:navigate class="line-clamp-1 font-medium text-slate-900 hover:text-brand">{{ $blog->title }}</a>
                                        <p class="truncate text-xs text-slate-500">/blogs/{{ $blog->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-3 py-3 md:table-cell">
                                @if ($blog->category)
                                    <span @class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium whitespace-nowrap', 'bg-slate-100 text-slate-700' => $blog->category->is_active, 'bg-slate-50 text-slate-400 line-through' => ! $blog->category->is_active]) @if (! $blog->category->is_active) title="Category is inactive" @endif>{{ $blog->category->title }}</span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="hidden px-3 py-3 xl:table-cell">
                                <div class="flex gap-1.5 text-xs">
                                    <span @class(['rounded-md px-1.5 py-0.5 font-medium', 'bg-emerald-50 text-emerald-700' => filled($blog->meta_title), 'bg-amber-50 text-amber-700' => blank($blog->meta_title)]) title="{{ filled($blog->meta_title) ? 'Meta title set' : 'No meta title, the post title is used' }}">Title</span>
                                    <span @class(['rounded-md px-1.5 py-0.5 font-medium', 'bg-emerald-50 text-emerald-700' => filled($blog->meta_description), 'bg-amber-50 text-amber-700' => blank($blog->meta_description)]) title="{{ filled($blog->meta_description) ? 'Meta description set' : 'No meta description, an excerpt is used' }}">Description</span>
                                </div>
                            </td>
                            <td class="hidden px-3 py-3 whitespace-nowrap text-slate-600 md:table-cell">{{ $blog->date()->format('M j, Y') }}</td>
                            <td class="px-3 py-3">
                                <button type="button" wire:click="toggleActive({{ $blog->id }})" role="switch" aria-checked="{{ $blog->is_active ? 'true' : 'false' }}" aria-label="Show “{{ $blog->title }}” on the website"
                                    class="group inline-flex items-center gap-2">
                                    <span @class(['relative inline-flex h-5 w-9 shrink-0 rounded-full transition', 'bg-emerald-500' => $blog->is_active, 'bg-slate-300' => ! $blog->is_active])>
                                        <span @class(['absolute top-0.5 size-4 rounded-full bg-white shadow-sm transition-all', 'left-[18px]' => $blog->is_active, 'left-0.5' => ! $blog->is_active])></span>
                                    </span>
                                    <span @class(['text-xs font-medium', 'text-emerald-700' => $blog->is_active, 'text-slate-500' => ! $blog->is_active])>{{ $blog->is_active ? 'Active' : 'Inactive' }}</span>
                                </button>
                            </td>
                            <td class="sticky right-0 bg-white py-3 pr-5 pl-3 transition group-hover:bg-slate-50">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($blog->is_active)
                                        <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="View on website" aria-label="View “{{ $blog->title }}” on website">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" wire:navigate class="rounded-md p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Edit" aria-label="Edit “{{ $blog->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/></svg>
                                    </a>
                                    <button type="button" @click="$dispatch('confirm', {
                                            title: 'Delete post?',
                                            message: @js("“{$blog->title}” and its image will be permanently deleted. This cannot be undone."),
                                            confirmText: 'Delete post',
                                            action: () => $wire.delete({{ $blog->id }}),
                                        })"
                                        class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete “{{ $blog->title }}”">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <p class="text-sm font-medium text-slate-900">No posts found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    @if ($search !== '' || $filter !== '' || $category !== '')
                                        Try a different search or filter.
                                    @else
                                        <a href="{{ route('admin.blogs.create') }}" wire:navigate class="font-medium text-brand hover:underline">Write your first post</a>.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
