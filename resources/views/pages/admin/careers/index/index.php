<?php

use App\Models\JobOpening;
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

    /**
     * @return Collection<int, JobOpening>
     */
    #[Computed]
    public function jobs(): Collection
    {
        return JobOpening::query()
            ->withCount('applications')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('location', 'like', "%{$this->search}%")))
            ->when($this->filter === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->filter === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->get();
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        $active = JobOpening::where('is_active', true)->count();
        $total = JobOpening::count();

        return ['' => $total, 'active' => $active, 'inactive' => $total - $active];
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['active', 'inactive'], true) ? $filter : '';
    }

    public function toggleActive(int $id): void
    {
        $job = JobOpening::findOrFail($id);
        $job->update(['is_active' => ! $job->is_active]);

        $this->dispatch('notify', message: $job->is_active ? "“{$job->title}” is now active on the website." : "“{$job->title}” is now inactive and hidden.");
    }

    public function delete(int $id): void
    {
        $job = JobOpening::findOrFail($id);
        $job->delete();

        $this->dispatch('notify', message: "“{$job->title}” deleted.");
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Careers');
    }
};
