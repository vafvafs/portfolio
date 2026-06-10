<section id="hero" class="relative mx-auto max-w-6xl px-4 pb-20 pt-12 sm:px-6 sm:pt-20 lg:px-8 lg:pt-24">
    {{-- Decorative data stream --}}
    <div class="pointer-events-none absolute right-0 top-20 hidden w-32 select-none lg:block" aria-hidden="true">
        <div class="data-stream" data-parallax="0.15">
            01001000 01101001<br>
            01110000 01101111<br>
            01110010 01110100<br>
            :: NODE_ACTIVE<br>
            :: SYNC_OK
        </div>
    </div>

    <div class="flex flex-col gap-16 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            @if ($profile->available_for_work)
                <p class="hero-stagger reveal mb-6 inline-flex items-center gap-2 rounded-full border border-cyan-500/40 bg-cyan-500/10 px-4 py-1.5 font-mono-ui text-xs uppercase tracking-widest text-cyan-300 pulse-ring relative">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-cyan-400"></span>
                    </span>
                    System online — open to work
                </p>
            @endif

            <p class="hero-stagger reveal font-mono-ui text-sm text-slate-500" data-reveal-delay="100">
                <span class="text-cyan-500/60">&gt;</span> initializing portfolio.exe<span class="cursor-blink"></span>
            </p>

            <h1 class="hero-stagger reveal mt-4 font-display text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:text-6xl" data-reveal-delay="200">
                <span class="text-slate-500">Hi, I'm</span><br>
                <span class="text-gradient glitch-hover inline-block">{{ $profile->name }}</span>
            </h1>

            <p class="hero-stagger reveal mt-6 font-display text-xl sm:text-2xl" data-reveal-delay="300">
                <span class="text-slate-500">&gt; </span>
                <span id="typing-role" class="cursor-blink text-cyan-300" data-roles='@json($roles)'></span>
            </p>

            <p class="hero-stagger reveal mt-6 max-w-xl text-lg leading-relaxed text-slate-400" data-reveal-delay="400">{{ $profile->tagline }}</p>

            <div class="hero-stagger reveal mt-10 flex flex-wrap gap-4" data-reveal-delay="500">
                <a href="#projects" class="btn-neon magnetic group">
                    <span class="relative z-10 flex items-center gap-2">
                        Explore projects
                        <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </a>
                <a href="#contact" class="btn-ghost magnetic">Initialize contact</a>
            </div>

            <div class="hero-stagger reveal mt-10 flex flex-wrap gap-3" data-reveal-delay="600">
                @if ($profile->github_url)
                    <a href="{{ $profile->github_url }}" target="_blank" rel="noopener"
                       class="glass-panel glass-panel-hover tilt-card rounded-lg px-4 py-2 font-mono-ui text-xs text-slate-400 hover:text-cyan-300">
                        <span class="tilt-card-inner">github://vafvafs</span>
                    </a>
                @endif
                @if ($profile->location)
                    <span class="glass-panel flex items-center gap-2 rounded-lg px-4 py-2 font-mono-ui text-xs text-slate-400">
                        <svg class="h-3.5 w-3.5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $profile->location }}
                    </span>
                @endif
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-sm lg:mx-0 hero-float" data-parallax="0.08">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="holo-ring absolute h-[115%] w-[115%] rounded-full border border-dashed border-cyan-500/30"></div>
                <div class="holo-ring-reverse absolute h-[125%] w-[125%] rounded-full border border-dotted border-fuchsia-500/20"></div>
            </div>

            <div class="tilt-card neon-border avatar-scan relative aspect-square overflow-hidden rounded-3xl glass-panel">
                <div class="tilt-card-inner h-full w-full">
                    @if ($profile->avatar)
                        <img src="{{ asset($profile->avatar) }}" alt="{{ $profile->name }}"
                             class="h-full w-full object-cover object-top transition duration-700 hover:scale-105">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-surface via-transparent to-cyan-500/15"></div>
                    @else
                        <div class="flex h-full items-center justify-center font-display text-6xl font-bold text-cyan-300/30">
                            {{ strtoupper(substr($profile->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="absolute -bottom-4 -right-4 glass-panel hero-float-delay rounded-xl px-4 py-2 font-mono-ui text-xs text-cyan-400">
                v{{ date('Y') }}.{{ $stats['projects'] }}_stable
            </div>
            <div class="absolute -left-6 top-1/4 hidden rounded-lg border border-cyan-500/20 bg-surface/80 px-3 py-2 font-mono-ui text-[10px] text-cyan-500/70 backdrop-blur sm:block hero-float-delay">
                IMG_LOADED ✓
            </div>
        </div>
    </div>
</section>
