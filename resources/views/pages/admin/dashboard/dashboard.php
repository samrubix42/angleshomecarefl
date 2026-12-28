<?php

use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    /**
     * @return array<string, int>
     */
    #[Computed]
    public function stats(): array
    {
        return [
            'total' => Enquiry::count(),
            'unread' => Enquiry::whereNull('read_at')->count(),
            'week' => Enquiry::where('created_at', '>=', now()->startOfWeek())->count(),
            'month' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }

    /**
     * @return Illuminate\Database\Eloquent\Collection<int, Enquiry>
     */
    #[Computed]
    public function recent()
    {
        return Enquiry::latest()->limit(6)->get();
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function byStatus(): array
    {
        $counts = Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(Enquiry::STATUSES)->map(fn ($label, $key) => (int) ($counts[$key] ?? 0))->all();
    }

    /**
     * @return Collection<string, int>
     */
    #[Computed]
    public function topServices()
    {
        return Enquiry::selectRaw('service, count(*) as total')
            ->groupBy('service')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'service')
            ->map(fn ($total) => (int) $total);
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Dashboard');
    }
};
