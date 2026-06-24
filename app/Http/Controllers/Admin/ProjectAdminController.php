<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectAdminController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(20);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project, 'categories' => Project::categories()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);
        $validated['slug'] = Str::slug($validated['title_en']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        if ($request->hasFile('before_image')) {
            $validated['before_image'] = $request->file('before_image')->store('projects', 'public');
        }

        if ($request->hasFile('after_image')) {
            $validated['after_image'] = $request->file('after_image')->store('projects', 'public');
        }

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', ['project' => $project, 'categories' => Project::categories()]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request);

        foreach (['image', 'before_image', 'after_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($project->$field) {
                    Storage::disk('public')->delete($project->$field);
                }
                $validated[$field] = $request->file($field)->store('projects', 'public');
            }
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function validateProject(Request $request): array
    {
        return $request->validate([
            'title_en' => 'required|string|max:255',
            'title_dv' => 'nullable|string|max:255',
            'description_en' => 'required|string',
            'description_dv' => 'nullable|string',
            'category' => 'required|string',
            'image' => $request->isMethod('post') ? 'required|image|max:5120' : 'nullable|image|max:5120',
            'before_image' => 'nullable|image|max:5120',
            'after_image' => 'nullable|image|max:5120',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'completed_at' => 'nullable|date',
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
