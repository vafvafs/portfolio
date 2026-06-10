<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = Profile::current();

        $projects = Project::query()
            ->published()
            ->ordered()
            ->get();

        $skills = Skill::query()
            ->ordered()
            ->get()
            ->groupBy('category');

        $experiences = Experience::query()
            ->ordered()
            ->get();

        $stats = [
            'projects' => $projects->count(),
            'skills' => $skills->flatten()->count(),
            'experiences' => $experiences->count(),
            'years' => config('portfolio.years_experience'),
        ];

        $skillNames = $skills->flatten()->pluck('name');
        $roles = config('portfolio.roles');
        $services = config('portfolio.services');
        $testimonials = config('portfolio.testimonials');

        return view('portfolio.index', compact(
            'profile',
            'projects',
            'skills',
            'experiences',
            'stats',
            'skillNames',
            'roles',
            'services',
            'testimonials',
        ));
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $profile = Profile::current();

        return view('portfolio.project', compact('profile', 'project'));
    }
}
