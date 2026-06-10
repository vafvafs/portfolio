<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::query()->updateOrCreate(
            ['email' => 'vaflor159@gmail.com'],
            [
                'name' => 'Paul Vincent Vaflor',
                'headline' => 'Full-Stack Developer',
                'tagline' => 'I build fast, accessible web apps with Laravel & modern frontends.',
                'bio' => 'I am a developer passionate about clean code, thoughtful UX, and shipping products that solve real problems. When I am not coding, you will find me learning new tools, contributing to open source, or exploring coffee shops.',
                'phone' => '09054340404',
                'location' => 'Mabolo Cebu City, Philippines',
                'avatar' => 'images/paul.jpeg',
                'resume_url' => null,
                'github_url' => 'https://github.com/vafvafs',
                'linkedin_url' => 'https://linkedin.com/in/yourusername',
                'twitter_url' => null,
                'website_url' => null,
                'available_for_work' => true,
            ]
        );

        $projects = [
            [
                'title' => 'Portfolio CMS',
                'slug' => 'portfolio-cms',
                'summary' => 'A Laravel-powered portfolio with dynamic projects, skills, and contact inbox.',
                'description' => 'Built with Laravel, Blade, Tailwind CSS, and MySQL. Features a contact form, seeded demo content, and deployment configs for Railway and Render.',
                'tech_stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'MySQL'],
                'featured' => true,
                'sort_order' => 1,
                'live_url' => null,
                'github_url' => 'https://github.com/yourusername/portfolio',
            ],
            [
                'title' => 'Task Flow API',
                'slug' => 'task-flow-api',
                'summary' => 'REST API for team task management with role-based access.',
                'description' => 'Sanctum-authenticated API with policies, queues for notifications, and PHPUnit coverage for core endpoints.',
                'tech_stack' => ['Laravel', 'MySQL', 'Redis', 'PHPUnit'],
                'featured' => true,
                'sort_order' => 2,
                'live_url' => null,
                'github_url' => 'https://github.com/yourusername/task-flow-api',
            ],
            [
                'title' => 'Weather Dashboard',
                'slug' => 'weather-dashboard',
                'summary' => 'Real-time weather UI with geolocation and 7-day forecasts.',
                'description' => 'Consumes a public weather API, caches responses, and uses responsive charts for trends.',
                'tech_stack' => ['JavaScript', 'Tailwind CSS', 'Chart.js'],
                'featured' => false,
                'sort_order' => 3,
                'live_url' => '#',
                'github_url' => 'https://github.com/yourusername/weather-dashboard',
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }

        $skills = [
            ['name' => 'PHP / Laravel', 'category' => 'Backend', 'proficiency' => 92, 'sort_order' => 1],
            ['name' => 'MySQL', 'category' => 'Backend', 'proficiency' => 88, 'sort_order' => 2],
            ['name' => 'REST APIs', 'category' => 'Backend', 'proficiency' => 90, 'sort_order' => 3],
            ['name' => 'Blade & Tailwind', 'category' => 'Frontend', 'proficiency' => 90, 'sort_order' => 4],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'proficiency' => 85, 'sort_order' => 5],
            ['name' => 'Git & CI/CD', 'category' => 'Tools', 'proficiency' => 86, 'sort_order' => 6],
            ['name' => 'Docker', 'category' => 'Tools', 'proficiency' => 75, 'sort_order' => 7],
        ];

        foreach ($skills as $skill) {
            Skill::query()->updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }

        $experiences = [
            [
                'company' => 'Tech Company Inc.',
                'role' => 'Full-Stack Developer',
                'period' => '2023 — Present',
                'description' => 'Shipped Laravel features for internal tools, improved API response times by 40%, and mentored junior developers on code reviews.',
                'is_current' => true,
                'sort_order' => 1,
            ],
            [
                'company' => 'Startup Labs',
                'role' => 'Junior Web Developer',
                'period' => '2021 — 2023',
                'description' => 'Built customer-facing dashboards, integrated payment gateways, and maintained MySQL schemas with zero-downtime migrations.',
                'is_current' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(
                ['company' => $experience['company'], 'role' => $experience['role']],
                $experience
            );
        }
    }
}
