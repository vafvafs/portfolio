<section id="projects" class="border-t border-white/5 bg-surface-elevated/30 py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between">
            <x-section-header label="04 // Projects" title="Deployed systems" subtitle="Filter by featured work or browse the full archive." />
            <div class="flex gap-2 reveal">
                <button type="button" data-project-filter="all"
                        class="rounded-lg border border-cyan-400/50 bg-cyan-500/20 px-4 py-2 font-mono-ui text-xs uppercase tracking-wider text-cyan-300 transition">
                    All
                </button>
                <button type="button" data-project-filter="featured"
                        class="rounded-lg border border-white/10 px-4 py-2 font-mono-ui text-xs uppercase tracking-wider text-slate-400 transition hover:border-cyan-500/30">
                    Featured
                </button>
            </div>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            @foreach ($projects as $index => $project)
                <article data-project-card data-featured="{{ $project->featured ? '1' : '0' }}"
                         class="project-card glass-panel glass-panel-hover tilt-card neon-border reveal is-visible group flex flex-col overflow-hidden rounded-2xl"
                         data-reveal-delay="{{ $index * 100 }}">
                    <div class="relative flex h-52 items-center justify-center overflow-hidden bg-gradient-to-br from-slate-900 via-surface-elevated to-slate-900">
                        <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(0,240,255,0.05)_0%,transparent_50%,rgba(255,43,214,0.05)_100%)]"></div>
                        @if ($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <span class="font-display text-7xl font-bold text-slate-800 transition duration-500 group-hover:text-cyan-500/20">
                                {{ strtoupper(substr($project->title, 0, 1)) }}
                            </span>
                        @endif
                        @if ($project->featured)
                            <span class="absolute right-4 top-4 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-3 py-1 font-mono-ui text-[10px] uppercase tracking-widest text-cyan-300">
                                Featured
                            </span>
                        @endif
                    </div>
                    <div class="tilt-card-inner flex flex-1 flex-col p-6">
                        <h3 class="font-display text-xl font-semibold text-white">
                            <a href="{{ route('projects.show', $project) }}" class="transition hover:text-cyan-400">
                                {{ $project->title }}
                            </a>
                        </h3>
                        <p class="mt-3 flex-1 text-slate-400">{{ $project->summary }}</p>
                        @if ($project->tech_stack)
                            <ul class="mt-5 flex flex-wrap gap-2">
                                @foreach ($project->tech_stack as $tech)
                                    <li class="rounded-md border border-white/5 bg-white/5 px-2.5 py-1 font-mono-ui text-[11px] text-slate-300">{{ $tech }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="mt-6 flex gap-4 font-mono-ui text-xs">
                            <a href="{{ route('projects.show', $project) }}" class="text-cyan-400 hover:text-cyan-300">[ view_details ]</a>
                            @if ($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="text-slate-500 hover:text-white">[ source ]</a>
                            @endif
                            @if ($project->live_url)
                                <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="text-slate-500 hover:text-white">[ live ]</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
