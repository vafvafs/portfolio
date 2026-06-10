@php
    $assistantName = strtok($profile->name ?? 'Paul', ' ') . ' AI';
@endphp

<div id="chat-widget" class="chat-widget" data-chat-url="{{ route('chat.store') }}" data-clear-url="{{ route('chat.clear') }}">
    {{-- Toggle button --}}
    <button id="chat-toggle" type="button" aria-expanded="false" aria-controls="chat-panel"
            class="chat-toggle magnetic" aria-label="Open AI chat assistant">
        <span class="chat-toggle-icon-open">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
        </span>
        <span class="chat-toggle-icon-close hidden">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </span>
        <span class="chat-pulse-ring" aria-hidden="true"></span>
    </button>

    {{-- Chat panel --}}
    <div id="chat-panel" class="chat-panel hidden" role="dialog" aria-label="AI chat assistant">
        <div class="chat-panel-header">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-500/20 text-cyan-400 ring-1 ring-cyan-500/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="font-display text-sm font-semibold text-white">{{ $assistantName }}</p>
                    <p class="font-mono-ui text-[10px] text-cyan-500/80">
                        <span class="inline-block h-1.5 w-1.5 animate-pulse rounded-full bg-green-400"></span>
                        online · portfolio assistant
                    </p>
                </div>
            </div>
            <button type="button" id="chat-clear" class="rounded-lg p-2 text-slate-500 transition hover:bg-white/5 hover:text-cyan-400" title="Clear chat" aria-label="Clear chat history">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </div>

        <div id="chat-messages" class="chat-messages" aria-live="polite">
            <div class="chat-bubble chat-bubble-bot">
                <p>Hey! I'm <strong>{{ $assistantName }}</strong>. Ask me anything about {{ $profile->name ?? 'Paul' }} — skills, projects, experience, or how to hire. I can also help with general tech questions!</p>
            </div>
        </div>

        <div id="chat-typing" class="chat-typing hidden" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>

        <form id="chat-form" class="chat-form">
            @csrf
            <input type="text" id="chat-input" name="message" autocomplete="off" maxlength="1000"
                   placeholder="Ask about skills, projects, contact..."
                   class="chat-input" required>
            <button type="submit" id="chat-send" class="chat-send" aria-label="Send message">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
    </div>
</div>
