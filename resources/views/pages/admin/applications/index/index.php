<?php

use App\Models\JobApplication;
use App\Models\JobOpening;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: '')]
    public string $job = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'job'], true)) {
            $this->resetPage();
        }
    }

    public function setStatus(string $status): void
    {
        $this->status = array_key_exists($status, JobApplication::STATUSES) ? $status : '';
        $this->resetPage();
    }

    /**
     * @return LengthAwarePaginator<int, JobApplication>
     */
    #[Computed]
    public function applications(): LengthAwarePaginator
    {
        return JobApplication::query()
            ->search($this->search)
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->when($this->job !== '', fn ($q) => $q->where('job_opening_id', (int) $this->job))
            ->latest()
            ->paginate(15);
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        $counts = JobApplication::query()
            ->when($this->job !== '', fn ($q) => $q->where('job_opening_id', (int) $this->job))
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return ['' => (int) $counts->sum()] + collect(JobApplication::STATUSES)->map(fn ($l, $key) => (int) ($counts[$key] ?? 0))->all();
    }

    /**
     * @return Collection<int, string>
     */
    #[Computed]
    public function jobOptions(): Collection
    {
        return JobOpening::orderBy('title')->pluck('title', 'id');
    }

    public function delete(int $id): void
    {
        $application = JobApplication::findOrFail($id);
        $application->delete();

        // Step back if that was the last row on this page.
        unset($this->applications, $this->counts);
        if ($this->applications->isEmpty() && $this->getPage() > 1) {
            $this->previousPage();
        }

        $this->dispatch('notify', message: "Application from {$application->name} deleted.");
    }

    public function render(): View
    {
        return $this->view()->layout('layouts::admin')->title('Applications');
    }
};
