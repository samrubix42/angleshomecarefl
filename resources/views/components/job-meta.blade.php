@props(['job'])

@php
    $items = array_filter([
        ['icon' => '<path d="M12 21s-7-6.1-7-11a7 7 0 1 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>', 'label' => 'Location', 'value' => $job->location],
        ['icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>', 'label' => 'Working hours', 'value' => $job->working_hours],
        ['icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>', 'label' => 'Experience', 'value' => $job->experience],
    ], fn ($item) => filled($item['value']));
@endphp

<ul {{ $attributes->class('flex flex-wrap gap-x-6 gap-y-2 text-sm') }}>
    @foreach ($items as $item)
        <li class="flex items-center gap-2">
            <svg class="size-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg>
            <span class="sr-only">{{ $item['label'] }}:</span>
            <span class="text-neutral-200">{{ $item['value'] }}</span>
        </li>
    @endforeach
</ul>
