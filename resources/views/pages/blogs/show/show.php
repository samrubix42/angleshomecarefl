<?php

use Illuminate\Contracts\View\View;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $blogs = config('site.blogs');

        if (! isset($blogs[$slug])) {
            // The old site used raw titles as URLs (e.g. "/blogs/The Role of ...").
            // Send those to the clean slug so existing links and search results keep working.
            $match = collect($blogs)->search(
                fn (array $blog): bool => Str::slug($blog['title']) === Str::slug($slug)
            );

            abort_if($match === false, 404);

            throw new HttpResponseException(redirect()->route('blogs.show', $match, 301));
        }

        $this->slug = $slug;
    }

    public function render(): View
    {
        $blogs = config('site.blogs');
        $blog = $blogs[$this->slug];

        return $this->view([
            'blog' => $blog,
            'date' => Carbon::parse($blog['date']),
            'others' => collect($blogs)->except($this->slug),
        ])
            ->title($blog['title'])
            ->layoutData(['description' => $blog['excerpt']]);
    }
};
