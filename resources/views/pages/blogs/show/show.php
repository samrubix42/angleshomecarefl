<?php

use App\Models\Blog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public int $blogId;

    public function mount(string $slug): void
    {
        $blog = Blog::active()->where('slug', $slug)->first();

        if (! $blog) {
            // The old site used raw titles as URLs (e.g. "/blogs/The Role of ...").
            // Send those to the clean slug so existing links and search results keep working.
            $match = Blog::active()->get(['slug', 'title'])
                ->first(fn (Blog $b): bool => Str::slug($b->title) === Str::slug($slug));

            abort_if($match === null, 404);

            throw new HttpResponseException(redirect()->route('blogs.show', $match->slug, 301));
        }

        $this->blogId = $blog->id;
    }

    public function render(): View
    {
        $blog = Blog::active()->with('category')->findOrFail($this->blogId);

        return $this->view([
            'blog' => $blog,
            'others' => Blog::active()->whereKeyNot($blog->id)->latestPublished()->limit(4)->get(),
        ])
            ->title($blog->metaTitle())
            ->layoutData(['description' => $blog->metaDescription(), 'image' => $blog->imageUrl()]);
    }
};
