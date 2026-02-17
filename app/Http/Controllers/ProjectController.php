<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->get();
        $categories = $projects->pluck('category')->unique()->values();

        return view('projects.index', compact('projects', 'categories'));
    }

    public function show(Project $project)
    {
        $project->load('testimonials');
        $related = Project::where('id', '!=', $project->id)
            ->where('category', $project->category)
            ->limit(2)
            ->get();

        return view('projects.show', compact('project', 'related'));
    }
}
