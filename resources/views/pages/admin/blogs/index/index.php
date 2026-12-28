<?php

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    /** '', 'active' or 'inactive' */
    #[Url(except: '')]
    public string $filter = '';

    /** Category id, 'none' for uncategorised, or '' for all. */
    #[Url(except: '')]
    public string $category = '';

    /**
     * @return Collection<int, Blog>
     */
    #[Computed]
    public function blogs(): Collection
    {
        return Blog::query()
            ->with('category:id,title,is_active')
            ->select(['id', 'blog_category_id', 'title', 'slug', 'meta_title', 'meta_description', 'image', 'published_at', 'is_active', 'created_at'])
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%")))
            ->when($this->filter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->filter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($this->category === 'none', fn ($q) => $q->whereNull('blog_category_id'))
            ->when(ctype_digit($this->category), fn ($q) => $q->where('blog_category_id', (int) $this->category))
            ->latestPublished()
            ->get();
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        $active = Blog::where('is_active', true)->count();
        $total = Blog::count();

        return ['' => $total, 'active' => $active, 'inactive' => $total - $active];
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    #[Computed]
    public function categories(): Collection
    {
        return BlogCategory::orderBy('title')->get(['id', 'title']);
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['active', 'inactive'], true) ? $filter : '';
    }

    public function toggleActive(int $id): void
    {
        $blog = Blog::findOrFail($id);
        $blog->update(['is_active' => ! $blog->is_active]);

        $this->dispatch('notify', message: $blog->is_active ? "“{$blog->title}” is now live on the website." : "“{$blog->title}” is now inactive and hidden.");
    }

    public function delete(int $id): void
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        $this->dispatch('notify', message: "“{$blog->title}” deleted.");
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Blog');
    }
};
