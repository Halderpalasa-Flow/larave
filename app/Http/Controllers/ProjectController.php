<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('projects.show', compact('project'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lien_demo' => 'nullable|url',
            'lien_code' => 'nullable|url',
        ]);

        if ($request->hasFile('image_url')) {
            $path = $request->file('image_url')->store('projects', 'public');
            $validated['image_url'] = $path;
        }

        Project::create($validated);
        return redirect()->route('admin.projets.index')->with('success', 'Projet ajouté !');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'lien_demo' => 'nullable|url',
            'lien_code' => 'nullable|url',
        ]);

        if ($request->hasFile('image_url')) {
            $path = $request->file('image_url')->store('projects', 'public');
            $validated['image_url'] = $path;
        }

        $project->update($validated);
        return redirect()->route('admin.projets.index')->with('success', 'Projet modifié !');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projets.index')->with('success', 'Projet supprimé !');
    }
}