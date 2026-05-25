<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_published', true)->with('skills')->get();
        $skills = Skill::all()->groupBy('category');

        return Inertia::render('Portfolio/Index', [
            'projects' => $projects,
            'skills' => $skills,
        ]);
    }
}
