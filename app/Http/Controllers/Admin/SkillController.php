<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();
        return Inertia::render('Admin/Skills/Index', [
            'skills' => $skills,
        ]);
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(Skill $skill) {}
    public function edit(Skill $skill) {}
    public function update(Request $request, Skill $skill) {}
    public function destroy(Skill $skill) {}
}
