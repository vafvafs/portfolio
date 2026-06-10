@extends('layouts.portfolio')

@section('title', $project->title . ' — ' . $profile->name)

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-20 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}#projects" class="font-mono-ui text-sm text-cyan-400 transition hover:text-cyan-300">← return_to_projects</a>

        <header class="mt-10 reveal is-visible">
            <p class="section-label">{{ $project->featured ? 'Featured project' : 'Project archive' }}</p>
            <h1 class="font-display mt-4 text-4xl font-bold text-white sm:text-5xl">{{ $project->title }}</h1>
            <p class="mt-6 text-xl text-slate-400">{{ $project->summary }}</p>

            @if ($project->tech_stack)
                <ul class="mt-8 flex flex-wrap gap-2">
                    @foreach ($project->tech_stack as $tech)
                        <li class="rounded-md border border-cyan-500/20 bg-cyan-500/5 px-3 py-1 font-mono-ui text-sm text-cyan-300">{{ $tech }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-10 flex flex-wrap gap-4">
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="btn-neon">Launch demo</a>
                @endif
                @if ($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="btn-ghost">View source</a>
                @endif
            </div>
        </header>

        @if ($project->description)
            <div class="glass-panel neon-border reveal mt-16 space-y-4 rounded-2xl p-8 text-lg leading-relaxed text-slate-300">
                @foreach (preg_split('/\n\s*\n/', trim($project->description)) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        @endif
    </article>
@endsection
