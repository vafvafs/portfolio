<section id="experience" class="py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-section-header label="05 // Experience" title="Career timeline" subtitle="Professional trajectory across teams and products." class="mb-12" />

        <ol class="relative space-y-0">
            <div class="absolute left-4 top-2 bottom-2 w-px bg-gradient-to-b from-cyan-500/50 via-violet-500/30 to-transparent sm:left-8"></div>

            @foreach ($experiences as $index => $experience)
                <li class="relative pb-12 pl-12 last:pb-0 sm:pl-20 reveal" style="transition-delay: {{ $index * 0.1 }}s">
                    <span class="absolute left-2.5 top-6 flex h-4 w-4 items-center justify-center rounded-full border-2 border-surface bg-cyan-400 shadow-[0_0_12px_rgba(0,240,255,0.6)] sm:left-[1.625rem]"></span>
                    <article class="glass-panel glass-panel-hover tilt-card neon-border rounded-2xl p-6 sm:p-8">
                        <div class="tilt-card-inner">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="font-display text-lg font-semibold text-white">{{ $experience->role }}</h3>
                            <span class="font-mono-ui text-xs text-slate-500">{{ $experience->period }}</span>
                        </div>
                        <p class="mt-2 font-mono-ui text-sm text-cyan-400">
                            @ {{ $experience->company }}
                            @if ($experience->is_current)
                                <span class="ml-2 rounded border border-green-500/30 bg-green-500/10 px-2 py-0.5 text-[10px] uppercase tracking-wider text-green-400">Active</span>
                            @endif
                        </p>
                        <p class="mt-4 leading-relaxed text-slate-400">{{ $experience->description }}</p>
                        </div>
                    </article>
                </li>
            @endforeach
        </ol>
    </div>
</section>
