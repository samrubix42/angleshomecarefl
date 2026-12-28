@props(['slug', 'service', 'list' => false])

<article {{ $attributes->class('group relative flex flex-col overflow-hidden rounded-xl border border-line bg-panel transition duration-300 hover:-translate-y-1 hover:border-gold/60 hover:shadow-2xl hover:shadow-gold/10') }}>
    <a wire:navigate href="{{ route('services.show', $slug) }}" class="block aspect-[4/3] overflow-hidden" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($service['image']) }}" alt="" loading="lazy" width="600" height="450"
            class="size-full object-cover transition duration-700 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col items-center p-6 text-center">
        <h3 class="text-xl leading-snug">
            <a wire:navigate href="{{ route('services.show', $slug) }}" class="hover:text-gold">{{ $service['title'] }}</a>
        </h3>

        @if ($list)
            <ul class="mt-4 space-y-1.5 text-sm text-neutral-400">
                @foreach (array_slice($service['items'], 0, 3) as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif

        <div class="mt-auto pt-6">
            <a wire:navigate href="{{ route('services.show', $slug) }}" class="btn-gold !px-6 !py-2.5">
                Read More <span class="sr-only">about {{ $service['title'] }}</span>
            </a>
        </div>
    </div>
</article>
