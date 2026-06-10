<header id="site-header" class="sticky top-0 z-50 border-b border-white/5 bg-surface/60 backdrop-blur-2xl transition-all duration-500">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}#hero" class="group relative font-display text-lg font-bold tracking-widest text-white transition hover:text-cyan-300">
            <span class="text-cyan-400 transition group-hover:text-fuchsia-400">&lt;</span>{{ strtok($profile->name, ' ') }}<span class="text-fuchsia-400 transition group-hover:text-cyan-400">/&gt;</span>
        </a>

        <div class="hidden items-center gap-2 font-mono-ui text-[10px] text-slate-600 md:flex" aria-hidden="true">
            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-green-400"></span>
            SYS <span id="live-clock">--:--:--</span>
        </div>

        <nav class="hidden items-center gap-1 text-sm md:flex" aria-label="Main">
            @foreach (['about' => 'About', 'services' => 'Services', 'skills' => 'Skills', 'projects' => 'Projects', 'experience' => 'Experience', 'contact' => 'Contact'] as $id => $label)
                <a href="#{{ $id }}" data-nav-link
                   class="relative rounded-lg px-3 py-2 text-slate-400 transition-all duration-300 hover:bg-white/5 hover:text-white hover:shadow-[0_0_20px_-5px_rgba(0,240,255,0.3)]">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @if ($profile->resume_url)
                <a href="{{ $profile->resume_url }}" target="_blank" rel="noopener"
                   class="btn-ghost magnetic hidden !px-4 !py-2 text-sm sm:inline-block">
                    Resume
                </a>
            @endif
            <a href="#contact" class="btn-neon magnetic hidden !px-4 !py-2 text-sm sm:inline-block">
                Hire me
            </a>
            <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border border-white/10 text-slate-300 transition hover:border-cyan-500/40 md:hidden">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-white/5 bg-surface-elevated/95 px-4 py-4 md:hidden" aria-label="Mobile">
        <div class="flex flex-col gap-1">
            @foreach (['about' => 'About', 'services' => 'Services', 'skills' => 'Skills', 'projects' => 'Projects', 'experience' => 'Experience', 'contact' => 'Contact'] as $id => $label)
                <a href="#{{ $id }}" class="rounded-lg px-4 py-3 text-slate-300 transition hover:bg-white/5 hover:text-cyan-300">{{ $label }}</a>
            @endforeach
            <a href="#contact" class="btn-neon magnetic mt-2 text-center text-sm">Hire me</a>
        </div>
    </nav>
</header>
