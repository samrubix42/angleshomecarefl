<?php

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Support\Html;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $blogId = null;

    public string $title = '';

    public string $slug = '';

    /** Category id as a string ('' = none), to match the <select>. */
    public string $blog_category_id = '';

    public string $meta_title = '';

    public string $meta_description = '';

    public string $content = '';

    public string $published_at = '';

    public bool $is_active = true;

    /** @var TemporaryUploadedFile|null */
    public $image = null;

    /** URL of the saved image, if any. */
    #[Locked]
    public ?string $currentImage = null;

    public bool $removeImage = false;

    public function mount(?Blog $blog = null): void
    {
        if ($blog?->exists) {
            $this->blogId = $blog->id;
            $this->title = $blog->title;
            $this->slug = $blog->slug;
            $this->blog_category_id = (string) $blog->blog_category_id;
            $this->meta_title = (string) $blog->meta_title;
            $this->meta_description = (string) $blog->meta_description;
            $this->content = $blog->content;
            $this->is_active = $blog->is_active;
            $this->published_at = $blog->date()->toDateString();
            $this->currentImage = $blog->image ? $blog->imageUrl() : null;
        } else {
            $this->published_at = now()->toDateString();
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'blog_category_id' => ['nullable', 'integer', Rule::exists('blog_categories', 'id')],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash', Rule::unique('blogs', 'slug')->ignore($this->blogId)],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'max:200000'],
            'published_at' => ['required', 'date'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return ['slug' => 'URL', 'published_at' => 'publish date', 'blog_category_id' => 'category'];
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    #[Computed]
    public function categories(): Collection
    {
        return BlogCategory::orderBy('title')->get(['id', 'title', 'is_active']);
    }

    public function updatedImage(): void
    {
        $this->validateOnly('image');
        $this->removeImage = false;
    }

    public function clearImage(): void
    {
        $this->reset('image');
        $this->removeImage = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        $data['content'] = Html::clean($data['content']);

        // Editor "empty" content is usually <p>&nbsp;</p>, so ignore tags, entities and all whitespace.
        if (preg_replace('/[\s\x{00A0}]+/u', '', html_entity_decode(strip_tags($data['content']), ENT_QUOTES | ENT_HTML5)) === '') {
            $this->addError('content', 'The content field is required.');

            return;
        }

        $blog = $this->blogId ? Blog::findOrFail($this->blogId) : new Blog;

        $data['slug'] = filled($data['slug']) ? Str::slug($data['slug']) : Blog::uniqueSlug($data['title'], $this->blogId);
        $data['blog_category_id'] = filled($data['blog_category_id']) ? (int) $data['blog_category_id'] : null;
        $data['meta_title'] = $data['meta_title'] ?: null;
        $data['meta_description'] = $data['meta_description'] ?: null;
        unset($data['image']);

        if ($this->image || $this->removeImage) {
            $blog->deleteUploadedImage();
            $data['image'] = $this->image?->store('blogs', Blog::IMAGE_DISK) ?: null;
        }

        $blog->fill($data)->save();

        session()->flash('notify', $this->blogId ? 'Post updated.' : 'Post published.');

        $this->redirectRoute('admin.blogs.index', navigate: true);
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title($this->blogId ? 'Edit post' : 'New post');
    }
};
