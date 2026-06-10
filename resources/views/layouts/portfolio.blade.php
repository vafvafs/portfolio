<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', $profile->tagline ?? $profile->headline)">
    <meta name="theme-color" content="#020308">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $profile->name . ' — ' . $profile->headline)</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden">
    {{-- Boot preloader --}}
    <div id="preloader" class="preloader" aria-hidden="true">
        <div class="text-center">
            <p class="font-display text-2xl font-bold tracking-[0.3em] text-gradient-animated">BOOT</p>
            <div class="preloader-bar"><div class="preloader-bar-fill"></div></div>
            <p id="preloader-text" class="mt-4 font-mono-ui text-xs text-slate-500">initializing...</p>
        </div>
    </div>

  {{-- Custom cursor (desktop) --}}
    <div id="cursor-dot" aria-hidden="true"></div>
    <div id="cursor-ring" aria-hidden="true"></div>

    {{-- Scroll progress --}}
    <div id="scroll-progress" role="progressbar" aria-hidden="true"></div>

    {{-- Ambient layers --}}
    <canvas id="particle-canvas" class="pointer-events-none fixed inset-0 -z-20 opacity-70" aria-hidden="true"></canvas>
    <div class="pointer-events-none fixed inset-0 -z-10 aurora" aria-hidden="true"></div>
    <div class="pointer-events-none fixed inset-0 -z-10 grid-bg opacity-50" aria-hidden="true"></div>
    <div class="pointer-events-none fixed inset-0 -z-10 scanlines opacity-20" aria-hidden="true"></div>

    {{-- Floating orbs --}}
    <div class="float-orb -left-20 top-1/4 h-72 w-72 bg-cyan-500/20" style="animation-delay: 0s" aria-hidden="true"></div>
    <div class="float-orb right-0 top-1/3 h-96 w-96 bg-violet-500/15" style="animation-delay: 2s" aria-hidden="true"></div>
    <div class="float-orb bottom-1/4 left-1/3 h-64 w-64 bg-fuchsia-500/10" style="animation-delay: 4s" aria-hidden="true"></div>

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @isset($profile)
        @include('partials.chat-widget')
    @endisset

    <button id="back-to-top" type="button" aria-label="Back to top"
            class="fixed bottom-6 right-6 z-50 flex h-12 w-12 translate-y-4 items-center justify-center rounded-xl border border-cyan-500/30 bg-surface-elevated/90 text-cyan-400 opacity-0 shadow-lg backdrop-blur-xl transition-all duration-500 hover:border-cyan-400 hover:bg-cyan-500/10 hover:text-white pointer-events-none magnetic">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    @stack('scripts')
</body>
</html>
