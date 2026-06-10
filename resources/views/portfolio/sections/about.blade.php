<section id="about" class="py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-start">
            <x-section-header label="01 // About" title="Behind the terminal" subtitle="Developer profile & mission parameters." />

            <div class="glass-panel neon-border reveal rounded-2xl p-6 font-mono-ui text-sm sm:p-8" style="transition-delay: 0.1s">
                <div class="mb-4 flex items-center gap-2 border-b border-white/10 pb-4">
                    <span class="h-3 w-3 rounded-full bg-red-500/80"></span>
                    <span class="h-3 w-3 rounded-full bg-yellow-500/80"></span>
                    <span class="h-3 w-3 rounded-full bg-green-500/80"></span>
                    <span class="ml-2 text-slate-500">profile.json</span>
                </div>
                <div class="space-y-3 text-slate-400">
                    <p><span class="text-fuchsia-400">"name"</span>: <span class="text-cyan-300">"{{ $profile->name }}"</span>,</p>
                    <p><span class="text-fuchsia-400">"role"</span>: <span class="text-cyan-300">"{{ $profile->headline }}"</span>,</p>
                    <p><span class="text-fuchsia-400">"status"</span>: <span class="text-green-400">"{{ $profile->available_for_work ? 'available' : 'busy' }}"</span>,</p>
                    <p class="pt-2"><span class="text-fuchsia-400">"bio"</span>: [</p>
                    @foreach (preg_split('/\n\s*\n/', trim($profile->bio ?? '')) as $paragraph)
                        <p class="pl-4 text-slate-300">"{{ $paragraph }}",</p>
                    @endforeach
                    <p>]</p>
                </div>
            </div>
        </div>

        <dl class="mt-12 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['label' => 'Email', 'value' => $profile->email, 'href' => 'mailto:' . $profile->email],
                ['label' => 'Phone', 'value' => $profile->phone, 'href' => $profile->phone ? 'tel:' . $profile->phone : null],
                ['label' => 'Location', 'value' => $profile->location, 'href' => null],
            ] as $item)
                @if ($item['value'])
                    <div class="glass-panel glass-panel-hover reveal rounded-2xl p-6">
                        <dt class="font-mono-ui text-xs uppercase tracking-wider text-slate-500">{{ $item['label'] }}</dt>
                        <dd class="mt-3 text-slate-200">
                            @if ($item['href'])
                                <a href="{{ $item['href'] }}" class="text-cyan-400 transition hover:text-cyan-300">{{ $item['value'] }}</a>
                            @else
                                {{ $item['value'] }}
                            @endif
                        </dd>
                    </div>
                @endif
            @endforeach
        </dl>
    </div>
</section>
