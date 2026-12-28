<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\BlogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $blog_category_id
 * @property string $title
 * @property string $slug
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $image
 * @property string $content
 * @property CarbonImmutable|null $published_at
 * @property bool $is_active
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read BlogCategory|null $category
 */
#[Fillable(['blog_category_id', 'title', 'slug', 'meta_title', 'meta_description', 'image', 'content', 'published_at', 'is_active'])]
class Blog extends Model
{
    /** @use HasFactory<BlogFactory> */
    use HasFactory;

    /** Disk for images uploaded from the admin (served through the public/storage link). */
    public const IMAGE_DISK = 'public';

    /** Shown when a post has no image. */
    public const FALLBACK_IMAGE = 'images/blog-5-signs.jpg';

    protected static function booted(): void
    {
        static::deleted(fn (Blog $blog) => $blog->deleteUploadedImage());
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<BlogCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /** The category to show on the website (hidden while the category is inactive). */
    public function visibleCategory(): ?BlogCategory
    {
        return $this->category?->is_active ? $this->category : null;
    }

    /**
     * @param  Builder<Blog>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Newest first.
     *
     * @param  Builder<Blog>  $query
     */
    public function scopeLatestPublished(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function date(): CarbonInterface
    {
        return $this->published_at ?? $this->created_at ?? now();
    }

    /** Built-in site images live in public/images; admin uploads live on the public disk. */
    public function imageUrl(): string
    {
        $image = $this->image ?: self::FALLBACK_IMAGE;

        return $this->isUploadedImage($image) ? Storage::disk(self::IMAGE_DISK)->url($image) : asset($image);
    }

    public function deleteUploadedImage(): void
    {
        if ($this->image && $this->isUploadedImage($this->image)) {
            Storage::disk(self::IMAGE_DISK)->delete($this->image);
        }
    }

    public function metaTitle(): string
    {
        return $this->meta_title ?: $this->title;
    }

    public function metaDescription(): string
    {
        return $this->meta_description ?: $this->excerpt();
    }

    /** Plain-text preview of the content. */
    public function excerpt(int $limit = 160): string
    {
        return Str::limit(trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $this->content))))), $limit);
    }

    /** A unique slug for the given title, ignoring this record. */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function isUploadedImage(string $path): bool
    {
        return str_starts_with($path, 'blogs/');
    }
}
