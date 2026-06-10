<?php

namespace App\Services\Chat;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class PortfolioKnowledgeBase
{
    public function systemPrompt(): string
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return 'You are a helpful portfolio assistant. No profile data is loaded yet.';
        }

        $context = $this->buildContext($profile);

        return <<<PROMPT
You are **{$profile->name}'s AI portfolio assistant** — a friendly, professional chat support on their personal developer website.

Your job:
- Answer questions about {$profile->name}: skills, projects, experience, services, contact info, and availability.
- You may also answer general programming, tech, and career questions briefly, then gently relate back to how {$profile->name} can help when relevant.
- Be concise (2–4 short paragraphs max). Use bullet points for lists.
- If asked something not in the context below, say you don't have that info and suggest contacting {$profile->name} directly at {$profile->email}.
- Never invent fake projects, employers, or credentials not listed below.
- Tone: warm, confident, futuristic but clear. You may use light tech metaphors.

--- PORTFOLIO DATA (source of truth) ---
{$context}
--- END DATA ---
PROMPT;
    }

    public function buildContext(?Profile $profile = null): string
    {
        $profile ??= Profile::query()->first();

        if (! $profile) {
            return 'No profile data available.';
        }

        $lines = [
            "Name: {$profile->name}",
            "Headline: {$profile->headline}",
            "Tagline: {$profile->tagline}",
            "Bio: {$profile->bio}",
            "Email: {$profile->email}",
            "Phone: ".($profile->phone ?? 'Not listed'),
            "Location: ".($profile->location ?? 'Not listed'),
            'Available for work: '.($profile->available_for_work ? 'Yes' : 'No'),
            'GitHub: '.($profile->github_url ?? 'Not listed'),
            'LinkedIn: '.($profile->linkedin_url ?? 'Not listed'),
            'Years of experience: '.config('portfolio.years_experience'),
        ];

        $lines[] = "\nServices offered:";
        foreach (config('portfolio.services', []) as $service) {
            $lines[] = "- {$service['title']}: {$service['description']}";
        }

        $lines[] = "\nSkills:";
        Skill::query()->ordered()->get()->each(function (Skill $skill) use (&$lines) {
            $lines[] = "- {$skill->name} ({$skill->category}, {$skill->proficiency}%)";
        });

        $lines[] = "\nProjects:";
        Project::query()->published()->ordered()->get()->each(function (Project $project) use (&$lines) {
            $stack = $project->tech_stack ? implode(', ', $project->tech_stack) : 'N/A';
            $lines[] = "- {$project->title}: {$project->summary} [Tech: {$stack}]".($project->github_url ? " GitHub: {$project->github_url}" : '');
        });

        $lines[] = "\nWork experience:";
        Experience::query()->ordered()->get()->each(function (Experience $exp) use (&$lines) {
            $current = $exp->is_current ? ' (current)' : '';
            $lines[] = "- {$exp->role} at {$exp->company}{$current} ({$exp->period}): {$exp->description}";
        });

        $lines[] = "\nTestimonials:";
        foreach (config('portfolio.testimonials', []) as $t) {
            $lines[] = "- \"{$t['quote']}\" — {$t['author']}, {$t['role']} at {$t['company']}";
        }

        return implode("\n", $lines);
    }
}
