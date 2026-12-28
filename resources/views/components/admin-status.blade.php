@props(['status', 'label' => null])

@php
    $styles = [
        'new' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'contacted' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'reviewing' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'shortlisted' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'hired' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'closed' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    ];
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset', $styles[$status] ?? $styles['closed']]) }}>
    {{ $label ?? \App\Models\Enquiry::STATUSES[$status] ?? ucfirst($status) }}
</span>
