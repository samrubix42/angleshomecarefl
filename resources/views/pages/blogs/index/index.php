<?php

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    /** Active category slug, or '' for all posts. */
    #[Url(except: '')]
    public string $category = '';

    public function render(): View
    {
        // Only active categories that have at least one active post get a tab.
        $categories = BlogCategory::active()
            ->whereHas('blogs', fn ($q) => $q->active())
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);

        $current = $categories->firstWhere('slug', $this->category);

        return $this->view([
            'categories' => $categories,
            'current' => $current,
            'blogs' => Blog::active()
                ->with('category:id,title,slug,is_active')
                ->when($current, fn ($q) => $q->where('blog_category_id', $current->id))
                ->latestPublished()
                ->get(),
        ])
            ->title($current ? $current->title.' | Blog' : 'Blog')
            ->layoutData(['description' => 'Articles from Angels Home Care on in-home care, dementia support, recovery after surgery, and knowing when a loved one needs help.']);
    }
};
