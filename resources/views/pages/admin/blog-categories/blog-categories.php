<?php

use App\Models\BlogCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    #[Url(as: 'q', except: '')]
    public string $search = '';

    /** Category being edited in the modal (null = new). */
    #[Locked]
    public ?int $editingId = null;

    public string $title = '';

    public string $slug = '';

    public bool $is_active = true;

    /**
     * @return Collection<int, BlogCategory>
     */
    #[Computed]
    public function categories(): Collection
    {
        return BlogCategory::query()
            ->withCount('blogs')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%")))
            ->orderBy('title')
            ->get();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->dispatch('open-category-form');
    }

    public function edit(int $id): void
    {
        $category = BlogCategory::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $category->id;
        $this->title = $category->title;
        $this->slug = $category->slug;
        $this->is_active = $category->is_active;

        $this->dispatch('open-category-form');
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('blog_categories', 'slug')->ignore($this->editingId)],
            'is_active' => ['boolean'],
        ], [], ['slug' => 'slug']);

        $data['slug'] = filled($data['slug']) ? Str::slug($data['slug']) : BlogCategory::uniqueSlug($data['title'], $this->editingId);

        BlogCategory::updateOrCreate(['id' => $this->editingId], $data);

        $this->dispatch('notify', message: $this->editingId ? 'Category updated.' : 'Category added.');
        $this->dispatch('close-category-form');
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        $category = BlogCategory::findOrFail($id);
        $category->update(['is_active' => ! $category->is_active]);

        $this->dispatch('notify', message: $category->is_active ? "“{$category->title}” is now active." : "“{$category->title}” is now inactive and hidden on the website.");
    }

    public function delete(int $id): void
    {
        $category = BlogCategory::findOrFail($id);
        $category->delete();

        $this->dispatch('notify', message: "“{$category->title}” deleted.");
    }

    private function resetForm(): void
    {
        $this->reset('editingId', 'title', 'slug', 'is_active');
        $this->resetValidation();
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Blog categories');
    }
};
