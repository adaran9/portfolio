<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'profile' => config('portfolio'),
            'projects' => Project::published()->get(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published || auth()->check(), 404);

        return view('projects.show', [
            'profile' => config('portfolio'),
            'project' => $project,
        ]);
    }
}
