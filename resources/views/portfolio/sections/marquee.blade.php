@if ($skillNames->isNotEmpty())
<section class="overflow-hidden border-b border-white/5 py-6" aria-hidden="true">
    <div class="relative flex">
        <div class="marquee-track flex shrink-0 gap-8 whitespace-nowrap">
            @foreach ($skillNames->merge($skillNames) as $skill)
                <span class="flex items-center gap-3 font-mono-ui text-sm text-slate-500">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-500/60"></span>
                    {{ $skill }}
                </span>
            @endforeach
        </div>
    </div>
</section>
@endif
