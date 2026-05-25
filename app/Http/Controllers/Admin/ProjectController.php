<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('skills')->latest()->get();
        return Inertia::render('Admin/Projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create()
    {
        $skills = Skill::all();
        return Inertia::render('Admin/Projects/Create', [
            'skills' => $skills,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|max:255|unique:projects,slug',
            'summary'      => 'required|string|max:255',
            'content'      => 'required|string',
            'live_url'     => 'nullable|url|max:255',
            'repo_url'     => 'nullable|url|max:255',
            'is_published' => 'boolean',
            'skills'       => 'nullable|array',
            'skills.*'     => 'exists:skills,id',
        ]);

        $project = Project::create([
            'title'        => $validated['title'],
            'slug'         => $validated['slug'],
            'summary'      => $validated['summary'],
            'content'      => $validated['content'],
            'live_url'     => $validated['live_url'] ?? null,
            'repo_url'     => $validated['repo_url'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        $project->skills()->sync($validated['skills'] ?? []);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        return redirect()->route('admin.projects.edit', $project);
    }

    public function edit(Project $project)
    {
        $project->load('skills');
        $skills = Skill::all();

        return Inertia::render('Admin/Projects/Edit', [
            'project' => $project,
            'skills'  => $skills,
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'required|string|max:255|unique:projects,slug,' . $project->id,
            'summary'      => 'required|string|max:255',
            'content'      => 'required|string',
            'live_url'     => 'nullable|url|max:255',
            'repo_url'     => 'nullable|url|max:255',
            'is_published' => 'boolean',
            'skills'       => 'nullable|array',
            'skills.*'     => 'exists:skills,id',
        ]);

        $project->update([
            'title'        => $validated['title'],
            'slug'         => $validated['slug'],
            'summary'      => $validated['summary'],
            'content'      => $validated['content'],
            'live_url'     => $validated['live_url'] ?? null,
            'repo_url'     => $validated['repo_url'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
        ]);

        $project->skills()->sync($validated['skills'] ?? []);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }
}
