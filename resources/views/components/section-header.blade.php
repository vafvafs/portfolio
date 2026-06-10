@props(['label', 'title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'reveal']) }}>
    <p class="section-label">{{ $label }}</p>
    <h2 class="font-display mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $title }}</h2>
    @if ($subtitle)
        <p class="mt-3 max-w-2xl text-slate-400">{{ $subtitle }}</p>
    @endif
</div>
