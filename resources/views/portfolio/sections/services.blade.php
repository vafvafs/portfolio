<section id="services" class="border-t border-white/5 bg-surface-elevated/30 py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-section-header label="02 // Services" title="What I build" subtitle="End-to-end solutions from database to deployment." class="mb-12" />

        <div class="grid gap-6 sm:grid-cols-2">
            @foreach ($services as $index => $service)
                <article class="glass-panel glass-panel-hover tilt-card neon-border reveal group rounded-2xl p-8" data-reveal-delay="{{ $index * 100 }}">
                    <div class="tilt-card-inner">
                        <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-400 ring-1 ring-cyan-500/20 transition duration-500 group-hover:scale-110 group-hover:bg-cyan-500/20 group-hover:shadow-[0_0_30px_-5px_rgba(0,240,255,0.4)]">
                            @include('partials.icons.' . $service['icon'])
                        </div>
                        <h3 class="font-display text-lg font-semibold text-white transition group-hover:text-cyan-300">{{ $service['title'] }}</h3>
                        <p class="mt-3 leading-relaxed text-slate-400">{{ $service['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
