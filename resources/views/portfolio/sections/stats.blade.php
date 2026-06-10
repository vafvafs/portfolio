<section id="stats" class="border-y border-white/5 py-12">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['value' => $stats['projects'], 'suffix' => '+', 'label' => 'Projects shipped', 'color' => 'text-cyan-400'],
                ['value' => $stats['skills'], 'suffix' => '', 'label' => 'Core skills', 'color' => 'text-fuchsia-400'],
                ['value' => $stats['years'], 'suffix' => '+', 'label' => 'Years coding', 'color' => 'text-violet-400'],
                ['value' => $stats['experiences'], 'suffix' => '', 'label' => 'Roles held', 'color' => 'text-sky-400'],
            ] as $index => $stat)
                <div class="glass-panel glass-panel-hover tilt-card reveal rounded-2xl p-6 text-center" data-reveal-delay="{{ $index * 100 }}">
                    <div class="tilt-card-inner">
                        <p class="font-display text-4xl font-bold {{ $stat['color'] }}" data-counter="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</p>
                        <p class="mt-2 font-mono-ui text-xs uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
