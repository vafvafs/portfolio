<?php

namespace App\Services\Chat;

use App\Models\Profile;
use Illuminate\Support\Str;

class LocalChatResponder
{
    public function __construct(
        private PortfolioKnowledgeBase $knowledge,
    ) {}

    public function reply(string $message): string
    {
        $profile = Profile::query()->first();
        if (! $profile) {
            return 'Portfolio data is not loaded yet. Please try again later.';
        }

        $q = Str::lower($message);

        if ($this->matchesAny($q, ['who are you', 'who is paul', 'about paul', 'about you', 'introduce'])) {
            return "I'm {$profile->name}'s portfolio AI assistant.\n\n{$profile->headline} — {$profile->tagline}\n\n{$profile->bio}\n\nAsk me about skills, projects, experience, or how to hire {$profile->name}!";
        }

        if ($this->matchesAny($q, ['contact', 'email', 'reach', 'hire', 'message', 'phone'])) {
            $phone = $profile->phone ? "\nPhone: {$profile->phone}" : '';

            return "You can reach {$profile->name} at:\n\nEmail: {$profile->email}{$phone}\nLocation: {$profile->location}\n\n".($profile->available_for_work
                ? "He's currently **available** for freelance and full-time opportunities."
                : "He's not actively looking right now, but feel free to reach out.");
        }

        if ($this->matchesAny($q, ['skill', 'tech', 'stack', 'language', 'framework', 'laravel', 'php', 'mysql'])) {
            $context = $this->knowledge->buildContext($profile);
            preg_match('/Skills:\n((?:- .+\n?)+)/', $context, $m);
            $block = trim($m[1] ?? '');

            return "Here are {$profile->name}'s core skills:\n\n{$block}\n\nHe specializes in Laravel, MySQL, Blade/Tailwind, and full-stack web development.";
        }

        if ($this->matchesAny($q, ['project', 'portfolio', 'work', 'built', 'app'])) {
            $context = $this->knowledge->buildContext($profile);
            preg_match('/Projects:\n((?:- .+\n?)+)/', $context, $m);
            $block = trim($m[1] ?? '');

            return "Featured projects by {$profile->name}:\n\n{$block}\n\nClick any project card on the site for full details!";
        }

        if ($this->matchesAny($q, ['experience', 'job', 'work history', 'career', 'company'])) {
            $context = $this->knowledge->buildContext($profile);
            preg_match('/Work experience:\n((?:- .+\n?)+)/', $context, $m);
            $block = trim($m[1] ?? '');

            return "{$profile->name}'s professional experience:\n\n{$block}";
        }

        if ($this->matchesAny($q, ['github', 'linkedin', 'social'])) {
            return "Social links:\n\nGitHub: ".($profile->github_url ?? 'Not listed')."\nLinkedIn: ".($profile->linkedin_url ?? 'Not listed');
        }

        if ($this->matchesAny($q, ['location', 'where', 'based', 'cebu', 'philippines'])) {
            return "{$profile->name} is based in {$profile->location}.";
        }

        if ($this->matchesAny($q, ['service', 'offer', 'do for', 'help with'])) {
            $services = collect(config('portfolio.services', []))
                ->map(fn ($s) => "• **{$s['title']}** — {$s['description']}")
                ->implode("\n");

            return "Services {$profile->name} offers:\n\n{$services}";
        }

        if ($this->matchesAny($q, ['hello', 'hi', 'hey', 'good morning', 'good afternoon'])) {
            return "Hey! I'm {$profile->name}'s AI assistant. Ask me about his skills, projects, experience, or how to get in touch!";
        }

        return "I'm running in **offline mode** (no AI API key configured yet).\n\nI can help with questions about {$profile->name}'s skills, projects, experience, services, and contact info. Try asking:\n• \"What are Paul's skills?\"\n• \"Tell me about his projects\"\n• \"How can I hire him?\"\n\nFor full AI answers, add a free Groq API key to `.env` — see README.";
    }

    private function matchesAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }
}
