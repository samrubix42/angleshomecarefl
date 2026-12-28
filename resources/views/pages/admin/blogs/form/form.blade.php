<div>
    <a href="{{ route('admin.blogs.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
        All posts
    </a>

    <h1 class="mt-4 text-2xl font-semibold text-slate-900">{{ $blogId ? 'Edit post' : 'New post' }}</h1>
    <p class="mt-1 text-sm text-slate-500">{{ $blogId ? 'Update this blog post.' : 'Write a new article for the Blog page.' }}</p>

    <form wire:submit="save" class="mt-6 grid gap-6 lg:grid-cols-3" novalidate>
        <div class="space-y-6 lg:col-span-2">
            <section class="adm-card space-y-5 p-6">
                <div>
                    <label for="title" class="adm-label">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" wire:model="title" placeholder="e.g. 5 Signs It’s Time to Consider In-Home Care" class="adm-input" @error('title') aria-invalid="true" @enderror>
                    @error('title') <p class="adm-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <span class="adm-label">Content <span class="text-red-500">*</span></span>
                    <div wire:ignore x-data="richEditor('content', @js(asset('tinymce')))" class="overflow-hidden rounded-lg border border-slate-300">
                        <textarea x-ref="textarea" class="block h-[460px] w-full p-3 text-sm" aria-label="Content"></textarea>
                        <p x-show="failed" x-cloak class="border-t border-slate-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">The rich text editor could not load. Refresh the page to try again.</p>
                    </div>
                    @error('content') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="adm-card space-y-5 p-6" x-data="{ metaTitle: $wire.entangle('meta_title'), metaDescription: $wire.entangle('meta_description') }">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">SEO</h2>
                    <p class="mt-1 text-sm text-slate-500">How the post appears in Google and when shared. Leave empty to use the title and the start of the content.</p>
                </div>
                <div>
                    <div class="flex items-baseline justify-between">
                        <label for="meta_title" class="adm-label">Meta title</label>
                        <span class="text-xs tabular-nums" :class="(metaTitle?.length ?? 0) > 60 ? 'text-amber-600' : 'text-slate-400'"><span x-text="metaTitle?.length ?? 0"></span>/60</span>
                    </div>
                    <input type="text" id="meta_title" x-model="metaTitle" placeholder="Defaults to the post title" class="adm-input" @error('meta_title') aria-invalid="true" @enderror>
                    @error('meta_title') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <div class="flex items-baseline justify-between">
                        <label for="meta_description" class="adm-label">Meta description</label>
                        <span class="text-xs tabular-nums" :class="(metaDescription?.length ?? 0) > 160 ? 'text-amber-600' : 'text-slate-400'"><span x-text="metaDescription?.length ?? 0"></span>/160</span>
                    </div>
                    <textarea id="meta_description" x-model="metaDescription" rows="3" placeholder="A one or two sentence summary. Also shown on the blog cards." class="adm-input" @error('meta_description') aria-invalid="true" @enderror></textarea>
                    @error('meta_description') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="adm-card p-6">
                <h2 class="text-sm font-semibold text-slate-900">Visibility</h2>
                <label class="mt-4 flex cursor-pointer items-start gap-3">
                    <span class="relative mt-0.5 inline-flex h-5 w-9 shrink-0">
                        <input type="checkbox" wire:model="is_active" class="peer sr-only">
                        <span class="absolute inset-0 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500 peer-focus-visible:ring-3 peer-focus-visible:ring-emerald-500/30"></span>
                        <span class="absolute top-0.5 left-0.5 size-4 rounded-full bg-white shadow-sm transition-all peer-checked:left-[18px]"></span>
                    </span>
                    <span class="text-sm">
                        <span class="block font-medium text-slate-900">Active</span>
                        <span class="block text-slate-500">Inactive posts are hidden from the website.</span>
                    </span>
                </label>
            </section>

            <section class="adm-card space-y-3 p-6">
                <h2 class="text-sm font-semibold text-slate-900">Featured image</h2>

                @php($preview = $image && ! $errors->has('image') ? $image->temporaryUrl() : ($removeImage ? null : $currentImage))

                @if ($preview)
                    <div class="relative overflow-hidden rounded-lg border border-slate-200">
                        <img src="{{ $preview }}" alt="" class="aspect-[16/10] w-full object-cover">
                        <button type="button" wire:click="clearImage" class="absolute top-2 right-2 rounded-md bg-white/90 px-2 py-1 text-xs font-medium text-slate-700 shadow-sm hover:bg-white">Remove</button>
                    </div>
                @endif

                <label for="image" class="flex cursor-pointer flex-col items-center gap-1 rounded-lg border border-dashed border-slate-300 px-4 py-5 text-center hover:border-slate-400 hover:bg-slate-50">
                    <svg class="size-6 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/></svg>
                    <span class="text-sm font-medium text-slate-700">{{ $preview ? 'Replace image' : 'Upload image' }}</span>
                    <span class="text-xs text-slate-500">JPG, PNG or WebP, up to 4 MB</span>
                    <input type="file" id="image" wire:model="image" accept=".jpg,.jpeg,.png,.webp" class="sr-only">
                </label>
                <p wire:loading wire:target="image" class="text-xs text-slate-500">Uploading…</p>
                @error('image') <p class="adm-error">{{ $message }}</p> @enderror
                @if (! $preview && ! $image)
                    <p class="text-xs text-slate-500">Without an image a default photo is shown.</p>
                @endif
            </section>

            <section class="adm-card space-y-5 p-6">
                <h2 class="text-sm font-semibold text-slate-900">Details</h2>
                <div>
                    <div class="flex items-baseline justify-between">
                        <label for="blog_category_id" class="adm-label">Category</label>
                        <a href="{{ route('admin.blog-categories.index') }}" wire:navigate class="text-xs font-medium text-slate-500 hover:text-slate-900">Manage</a>
                    </div>
                    <select id="blog_category_id" wire:model="blog_category_id" class="adm-input" @error('blog_category_id') aria-invalid="true" @enderror>
                        <option value="">No category</option>
                        @foreach ($this->categories as $category)
                            <option wire:key="cat-{{ $category->id }}" value="{{ $category->id }}">{{ $category->title }}{{ $category->is_active ? '' : ' (inactive)' }}</option>
                        @endforeach
                    </select>
                    @error('blog_category_id') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="published_at" class="adm-label">Publish date <span class="text-red-500">*</span></label>
                    <input type="date" id="published_at" wire:model="published_at" class="adm-input" @error('published_at') aria-invalid="true" @enderror>
                    @error('published_at') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="slug" class="adm-label">Slug <span class="font-normal text-slate-400">(optional)</span></label>
                    <div class="flex rounded-lg shadow-xs">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-2.5 text-xs text-slate-500">/blogs/</span>
                        <input type="text" id="slug" wire:model="slug" placeholder="auto from title" class="adm-input rounded-l-none shadow-none" @error('slug') aria-invalid="true" @enderror>
                    </div>
                    @error('slug') <p class="adm-error">{{ $message }}</p> @enderror
                </div>
            </section>

            <div class="flex gap-2">
                <button type="submit" class="adm-btn-primary flex-1" wire:loading.attr="disabled" wire:target="save,image">
                    <svg wire:loading wire:target="save" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" class="opacity-30"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    {{ $blogId ? 'Save changes' : 'Publish post' }}
                </button>
                <a href="{{ route('admin.blogs.index') }}" wire:navigate class="adm-btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
