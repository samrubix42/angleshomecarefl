<?php

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function blogAdmin(): User
{
    return User::factory()->create(['is_admin' => true]);
}

/*
| Public website
*/

test('blog page and home page list only active posts', function () {
    Blog::factory()->create(['title' => 'Visible Care Tips', 'published_at' => now()->addDay()]);
    Blog::factory()->inactive()->create(['title' => 'Hidden Draft Post']);

    $this->get('/blogs')->assertOk()->assertSee('Visible Care Tips')->assertDontSee('Hidden Draft Post');
    $this->get('/')->assertOk()->assertSee('Visible Care Tips')->assertDontSee('Hidden Draft Post');
});

test('post page uses the meta title and description', function () {
    $blog = Blog::factory()->create([
        'title' => 'Staying Safe at Home',
        'meta_title' => 'Home Safety Tips for Seniors',
        'meta_description' => 'Simple ways to keep seniors safe at home.',
        'content' => '<h2>Remove trip hazards</h2><p>Start with the rugs.</p>',
    ]);

    $this->get("/blogs/{$blog->slug}")
        ->assertOk()
        ->assertSee('<title>Home Safety Tips for Seniors | '.e(config('site.name')).'</title>', false)
        ->assertSee('<meta name="description" content="Simple ways to keep seniors safe at home.">', false)
        ->assertSee('<h2>Remove trip hazards</h2>', false)
        ->assertSee('Staying Safe at Home');
});

test('meta tags fall back to the title and content', function () {
    $blog = Blog::factory()->create(['title' => 'Fallback Post', 'meta_title' => null, 'meta_description' => null, 'content' => '<p>Opening line of the post.</p>']);

    $this->get("/blogs/{$blog->slug}")
        ->assertSee('<title>Fallback Post | ', false)
        ->assertSee('<meta name="description" content="Opening line of the post.">', false);
});

test('inactive and unknown posts return 404', function () {
    $blog = Blog::factory()->inactive()->create();

    $this->get("/blogs/{$blog->slug}")->assertNotFound();
    $this->get('/blogs/nope')->assertNotFound();
});

/*
| Admin
*/

test('guests and non-admins cannot open the blog admin', function () {
    $this->get('/admin/blogs')->assertRedirect('/admin/login');

    $this->actingAs(User::factory()->create())->get('/admin/blogs')->assertRedirect('/admin/login');
});

test('admin sees all posts including inactive ones', function () {
    Blog::factory()->inactive()->create(['title' => 'Hidden Draft Post']);

    $this->actingAs(blogAdmin())
        ->get('/admin/blogs')
        ->assertOk()
        ->assertSee('Hidden Draft Post')
        ->assertSee('The Role of In-Home Care');
});

test('admin can create a post with an image', function () {
    Storage::fake('public');
    $this->actingAs(blogAdmin());

    Livewire::test('pages::admin.blogs.form')
        ->set('title', 'Fall Prevention at Home')
        ->set('meta_title', 'Fall Prevention Tips | Seniors')
        ->set('meta_description', 'How to prevent falls at home.')
        ->set('content', '<p>Keep floors clear.</p><script>alert(1)</script>')
        ->set('image', UploadedFile::fake()->image('cover.jpg', 1200, 750))
        ->set('is_active', false)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.blogs.index'));

    $blog = Blog::where('title', 'Fall Prevention at Home')->sole();

    expect($blog)
        ->slug->toBe('fall-prevention-at-home')
        ->meta_title->toBe('Fall Prevention Tips | Seniors')
        ->meta_description->toBe('How to prevent falls at home.')
        ->content->toBe('<p>Keep floors clear.</p>')
        ->is_active->toBeFalse();

    Storage::disk('public')->assertExists($blog->image);
});

test('post validation', function () {
    $this->actingAs(blogAdmin());
    $existing = Blog::factory()->create(['slug' => 'taken']);

    Livewire::test('pages::admin.blogs.form')
        ->set('slug', 'taken')
        ->set('content', '<p>&nbsp;</p>')
        ->call('save')
        ->assertHasErrors(['title', 'slug']);

    Livewire::test('pages::admin.blogs.form')
        ->set('title', 'Something')
        ->set('content', '<p>&nbsp;</p>')
        ->call('save')
        ->assertHasErrors('content');

    expect(Blog::where('title', 'Something')->exists())->toBeFalse();
});

test('admin can edit a post, replace its image and keep the slug', function () {
    Storage::fake('public');
    $this->actingAs(blogAdmin());
    $old = UploadedFile::fake()->image('old.jpg')->store('blogs', 'public');
    $blog = Blog::factory()->create(['slug' => 'my-post', 'image' => $old]);

    Livewire::test('pages::admin.blogs.form', ['blog' => $blog])
        ->assertSet('title', $blog->title)
        ->set('title', 'Renamed Post')
        ->set('image', UploadedFile::fake()->image('new.png'))
        ->call('save')
        ->assertHasNoErrors();

    $blog->refresh();
    expect($blog->title)->toBe('Renamed Post')->and($blog->slug)->toBe('my-post');
    Storage::disk('public')->assertMissing($old);
    Storage::disk('public')->assertExists($blog->image);
});

test('admin can remove an image', function () {
    Storage::fake('public');
    $this->actingAs(blogAdmin());
    $old = UploadedFile::fake()->image('old.jpg')->store('blogs', 'public');
    $blog = Blog::factory()->create(['image' => $old]);

    Livewire::test('pages::admin.blogs.form', ['blog' => $blog])
        ->call('clearImage')
        ->call('save')
        ->assertHasNoErrors();

    expect($blog->refresh()->image)->toBeNull();
    Storage::disk('public')->assertMissing($old);
});

test('admin can toggle and delete posts', function () {
    Storage::fake('public');
    $this->actingAs(blogAdmin());
    $image = UploadedFile::fake()->image('a.jpg')->store('blogs', 'public');
    $blog = Blog::factory()->create(['image' => $image]);

    Livewire::test('pages::admin.blogs.index')
        ->call('toggleActive', $blog->id)
        ->assertDispatched('notify');

    expect($blog->refresh()->is_active)->toBeFalse();

    Livewire::test('pages::admin.blogs.index')->call('delete', $blog->id);

    expect(Blog::find($blog->id))->toBeNull();
    Storage::disk('public')->assertMissing($image);
});

test('admin blog list filters and searches', function () {
    $this->actingAs(blogAdmin());
    Blog::factory()->inactive()->create(['title' => 'Hidden Draft Post']);

    Livewire::test('pages::admin.blogs.index')
        ->call('setFilter', 'inactive')
        ->assertSee('Hidden Draft Post')
        ->assertDontSee('The Role of In-Home Care')
        ->call('setFilter', '')
        ->set('search', 'Recovery')
        ->assertSee('How Home Care Improves Recovery')
        ->assertDontSee('Hidden Draft Post');
});

/*
| Categories
*/

test('old posts are placed in the starter category', function () {
    $category = BlogCategory::where('slug', 'in-home-care')->sole();

    expect($category->blogs()->count())->toBe(3);
});

test('admin can create, edit, toggle and delete categories', function () {
    $this->actingAs(blogAdmin());

    $this->get('/admin/blog-categories')->assertOk()->assertSee('In-Home Care');

    Livewire::test('pages::admin.blog-categories')
        ->call('create')
        ->assertDispatched('open-category-form')
        ->set('title', 'Dementia Care')
        ->call('save')
        ->assertHasNoErrors()
        ->assertDispatched('close-category-form')
        ->assertSee('Dementia Care');

    $category = BlogCategory::where('title', 'Dementia Care')->sole();
    expect($category->slug)->toBe('dementia-care')->and($category->is_active)->toBeTrue();

    Livewire::test('pages::admin.blog-categories')
        ->call('edit', $category->id)
        ->assertSet('title', 'Dementia Care')
        ->set('title', 'Memory Care')
        ->set('slug', 'memory-care')
        ->call('save')
        ->assertHasNoErrors();

    expect($category->refresh())->title->toBe('Memory Care')->slug->toBe('memory-care');

    Livewire::test('pages::admin.blog-categories')->call('toggleActive', $category->id);
    expect($category->refresh()->is_active)->toBeFalse();

    $post = Blog::factory()->for($category, 'category')->create();
    Livewire::test('pages::admin.blog-categories')->call('delete', $category->id);

    expect(BlogCategory::find($category->id))->toBeNull()
        ->and($post->refresh()->blog_category_id)->toBeNull();
});

test('category validation', function () {
    $this->actingAs(blogAdmin());

    Livewire::test('pages::admin.blog-categories')
        ->call('save')->assertHasErrors('title')
        ->set('title', 'Anything')->set('slug', 'in-home-care')
        ->call('save')->assertHasErrors('slug');
});

test('a post can be given a category', function () {
    $this->actingAs(blogAdmin());
    $category = BlogCategory::factory()->create();
    $blog = Blog::factory()->create(['blog_category_id' => null]);

    Livewire::test('pages::admin.blogs.form', ['blog' => $blog])
        ->assertSee($category->title)
        ->set('blog_category_id', (string) $category->id)
        ->call('save')
        ->assertHasNoErrors();

    expect($blog->refresh()->blog_category_id)->toBe($category->id);

    Livewire::test('pages::admin.blogs.form', ['blog' => $blog])
        ->set('blog_category_id', '999999')
        ->call('save')
        ->assertHasErrors('blog_category_id');
});

test('blog page filters by active category and hides inactive ones', function () {
    $tips = BlogCategory::factory()->create(['title' => 'Caregiver Tips', 'slug' => 'caregiver-tips']);
    $hidden = BlogCategory::factory()->inactive()->create(['title' => 'Secret Topic', 'slug' => 'secret-topic']);
    Blog::factory()->for($tips, 'category')->create(['title' => 'Tip Post One']);
    Blog::factory()->for($hidden, 'category')->create(['title' => 'Post In Hidden Category']);

    $this->get('/blogs')
        ->assertOk()
        ->assertSee('Caregiver Tips')
        ->assertDontSee('Secret Topic')
        ->assertSee('Post In Hidden Category'); // posts stay visible, only the category is hidden

    $this->get('/blogs?category=caregiver-tips')
        ->assertOk()
        ->assertSee('Tip Post One')
        ->assertDontSee('Post In Hidden Category')
        ->assertDontSee('The Role of In-Home Care');

    // An inactive or unknown category just shows everything.
    $this->get('/blogs?category=secret-topic')->assertOk()->assertSee('Tip Post One');
});
