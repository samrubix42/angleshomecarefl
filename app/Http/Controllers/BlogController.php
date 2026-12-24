<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('blogs.index');
    }

    public function show(string $slug): View|RedirectResponse
    {
        $blogs = config('site.blogs');

        if (! isset($blogs[$slug])) {
            // The old site used raw titles as URLs (e.g. "/blogs/The Role of ...").
            // Send those to the clean slug so existing links and search results keep working.
            $match = collect($blogs)->search(
                fn (array $blog): bool => Str::slug($blog['title']) === Str::slug($slug)
            );

            abort_if($match === false, 404);

            return redirect()->route('blogs.show', $match, 301);
        }

        return view('blogs.show', [
            'slug' => $slug,
            'blog' => $blogs[$slug],
            'others' => collect($blogs)->except($slug),
        ]);
    }
}
