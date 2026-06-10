<section id="skills" class="py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-section-header label="03 // Skills" title="Tech stack" subtitle="Proficiency levels across my core toolchain." class="mb-12" />

        <div class="grid gap-10 lg:grid-cols-2">
            @foreach ($skills as $category => $items)
                <div class="glass-panel tilt-card reveal rounded-2xl p-8" data-reveal-delay="{{ $loop->index * 150 }}">
                    <div class="tilt-card-inner">
                    <h3 class="mb-8 flex items-center gap-3 font-mono-ui text-sm font-semibold uppercase tracking-widest text-cyan-400">
                        <span class="h-px flex-1 bg-gradient-to-r from-cyan-500/50 to-transparent"></span>
                        {{ $category }}
                    </h3>
                    <ul class="space-y-6">
                        @foreach ($items as $skill)
                            <li>
                                <div class="mb-2 flex justify-between font-mono-ui text-sm">
                                    <span class="font-medium text-slate-200">{{ $skill->name }}</span>
                                    <span class="text-cyan-500/80">{{ $skill->proficiency }}%</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-slate-800/80">
                                    <div class="skill-bar-fill h-full rounded-full bg-gradient-to-r from-cyan-500 via-sky-400 to-violet-500 shadow-[0_0_12px_rgba(0,240,255,0.4)]"
                                         style="--skill-width: {{ $skill->proficiency }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
