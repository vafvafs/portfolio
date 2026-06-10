<section id="contact" class="py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-2">
            <div class="reveal">
                <x-section-header label="07 // Contact" title="Open a channel" subtitle="Transmit a message — it routes directly to my inbox." />

                <div class="mt-10 space-y-4">
                    <a href="mailto:{{ $profile->email }}"
                       class="glass-panel glass-panel-hover flex items-center gap-4 rounded-xl p-4 transition">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <p class="font-mono-ui text-xs text-slate-500">email</p>
                            <p class="text-cyan-400">{{ $profile->email }}</p>
                        </div>
                    </a>
                    @if ($profile->phone)
                        <a href="tel:{{ $profile->phone }}"
                           class="glass-panel glass-panel-hover flex items-center gap-4 rounded-xl p-4 transition">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-fuchsia-500/10 text-fuchsia-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <div>
                                <p class="font-mono-ui text-xs text-slate-500">phone</p>
                                <p class="text-slate-200">{{ $profile->phone }}</p>
                            </div>
                        </a>
                    @endif
                </div>
            </div>

            <form action="{{ route('contact.store') }}" method="POST"
                  class="glass-panel neon-border reveal space-y-5 rounded-2xl p-6 sm:p-8" style="transition-delay: 0.1s">
                @csrf

                @if (session('success'))
                    <div class="rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 font-mono-ui text-sm text-green-300" role="status">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                <div>
                    <label for="name" class="mb-1.5 block font-mono-ui text-xs uppercase tracking-wider text-slate-500">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full rounded-lg border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/30">
                    @error('name')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block font-mono-ui text-xs uppercase tracking-wider text-slate-500">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/30">
                    @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="subject" class="mb-1.5 block font-mono-ui text-xs uppercase tracking-wider text-slate-500">Subject <span class="text-slate-600">(optional)</span></label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                           class="w-full rounded-lg border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/30">
                    @error('subject')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="message" class="mb-1.5 block font-mono-ui text-xs uppercase tracking-wider text-slate-500">Message</label>
                    <textarea name="message" id="message" rows="5" required
                              class="w-full resize-y rounded-lg border border-white/10 bg-black/30 px-4 py-3 text-white outline-none transition focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/30">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-neon magnetic w-full sm:w-auto">
                    Transmit message →
                </button>
            </form>
        </div>
    </div>
</section>
