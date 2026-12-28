<div>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Welcome back, {{ str(auth()->user()->name)->before(' ') }}</h1>
            <p class="mt-1 text-sm text-slate-500">Here’s what’s happening with website enquiries.</p>
        </div>
        <a href="{{ route('admin.enquiries.index') }}" wire:navigate class="adm-btn-primary">View all enquiries</a>
    </div>

    {{-- Stats --}}
    @php
        $cards = [
            ['label' => 'Unread', 'value' => $this->stats['unread'], 'hint' => 'Need a reply', 'accent' => true],
            ['label' => 'This week', 'value' => $this->stats['week'], 'hint' => 'Since '.now()->startOfWeek()->format('M j')],
            ['label' => 'This month', 'value' => $this->stats['month'], 'hint' => now()->format('F Y')],
            ['label' => 'All time', 'value' => $this->stats['total'], 'hint' => 'Total enquiries'],
        ];
    @endphp
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as $card)
            <div wire:key="stat-{{ $loop->index }}" class="adm-card p-5">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <p @class(['mt-2 text-3xl font-semibold tabular-nums', 'text-brand' => ! empty($card['accent']) && $card['value'] > 0, 'text-slate-900' => empty($card['accent']) || $card['value'] === 0])>{{ number_format($card['value']) }}</p>
                <p class="mt-1 text-xs text-slate-400">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Recent enquiries --}}
        <section class="adm-card lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900">Recent enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" wire:navigate class="text-sm font-medium text-brand hover:underline">See all</a>
            </div>

            @if ($this->recent->isEmpty())
                <div class="px-5 py-14 text-center">
                    <p class="text-sm font-medium text-slate-900">No enquiries yet</p>
                    <p class="mt-1 text-sm text-slate-500">Messages from the website contact form will appear here.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($this->recent as $enquiry)
                        <li wire:key="recent-{{ $enquiry->id }}">
                            <a href="{{ route('admin.enquiries.show', $enquiry) }}" wire:navigate class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-slate-50">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-semibold text-slate-600">{{ str($enquiry->name)->substr(0, 1)->upper() }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="flex items-center gap-2 truncate text-sm {{ $enquiry->isUnread() ? 'font-semibold text-slate-900' : 'text-slate-700' }}">
                                        @if ($enquiry->isUnread()) <span class="size-2 shrink-0 rounded-full bg-brand-500" title="Unread"></span> @endif
                                        {{ $enquiry->name }}
                                    </p>
                                    <p class="truncate text-xs text-slate-500">{{ $enquiry->service_title }}</p>
                                </div>
                                <x-admin-status :status="$enquiry->status" />
                                <time class="hidden w-20 shrink-0 text-right text-xs text-slate-400 sm:block" datetime="{{ $enquiry->created_at->toIso8601String() }}">{{ $enquiry->created_at->diffForHumans(short: true) }}</time>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="space-y-6">
            {{-- Status breakdown --}}
            <section class="adm-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">By status</h2>
                <dl class="mt-4 space-y-3">
                    @foreach ($this->byStatus as $status => $count)
                        <a wire:key="status-{{ $status }}" href="{{ route('admin.enquiries.index', ['status' => $status]) }}" wire:navigate class="flex items-center justify-between text-sm hover:text-slate-900">
                            <dt><x-admin-status :status="$status" /></dt>
                            <dd class="font-medium text-slate-900 tabular-nums">{{ $count }}</dd>
                        </a>
                    @endforeach
                </dl>
            </section>

            {{-- Top services --}}
            <section class="adm-card p-5">
                <h2 class="text-sm font-semibold text-slate-900">Most requested services</h2>
                @php($max = max(1, $this->topServices->max() ?? 1))
                @forelse ($this->topServices as $service => $count)
                    <div wire:key="svc-{{ $service }}" class="mt-4">
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="truncate text-slate-600">{{ config("site.services.{$service}.title", $service) }}</span>
                            <span class="font-medium text-slate-900 tabular-nums">{{ $count }}</span>
                        </div>
                        <div class="mt-1.5 h-1.5 rounded-full bg-slate-100">
                            <div class="h-1.5 rounded-full bg-brand-500" style="width: {{ round($count / $max * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="mt-3 text-sm text-slate-500">No data yet.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
