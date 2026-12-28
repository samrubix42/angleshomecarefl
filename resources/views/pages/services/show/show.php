<?php

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $slug;

    /** @var array{title: string, image: string, items: list<string>} */
    #[Locked]
    public array $service;

    public function mount(string $slug): void
    {
        $service = config("site.services.{$slug}");

        abort_if($service === null, 404);

        $this->slug = $slug;
        $this->service = $service;
    }

    public function render(): View
    {
        return $this->view()
            ->title($this->service['title'])
            ->layoutData([
                'description' => $this->service['title'].' in Mount Dora, FL: '.implode(', ', array_slice($this->service['items'], 0, 4)).'.',
            ]);
    }
};
