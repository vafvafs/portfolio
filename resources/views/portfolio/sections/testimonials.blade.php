@if (count($testimonials))
<section id="testimonials" class="border-t border-white/5 bg-surface-elevated/30 py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-section-header label="06 // Testimonials" title="Client signals" subtitle="Feedback from people I've collaborated with." class="mb-12" />

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($testimonials as $index => $testimonial)
                <blockquote class="glass-panel neon-border reveal rounded-2xl p-8" style="transition-delay: {{ $index * 0.1 }}s">
                    <div class="mb-6 font-mono-ui text-4xl leading-none text-cyan-500/40">"</div>
                    <p class="text-lg leading-relaxed text-slate-300">{{ $testimonial['quote'] }}</p>
                    <footer class="mt-8 flex items-center gap-4 border-t border-white/5 pt-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-cyan-500/30 to-violet-500/30 font-display text-sm font-bold text-white">
                            {{ strtoupper(substr($testimonial['author'], 0, 1)) }}
                        </div>
                        <div>
                            <cite class="not-italic font-semibold text-white">{{ $testimonial['author'] }}</cite>
                            <p class="font-mono-ui text-xs text-slate-500">{{ $testimonial['role'] }} · {{ $testimonial['company'] }}</p>
                        </div>
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif
