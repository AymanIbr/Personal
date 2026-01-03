<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('dashboard.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $path = $request->file('image')->store('uploads', 'custom');

        Project::create([
            'title' => $request->title,
            'link' => $request->link,
            'image' => $path,
            'description' => $request->description
        ]);
        flash()->success('Project created successfully!');
        return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('dashboard.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            File::delete(public_path($project->image));
            $path = $request->file('image')->store('uploads', 'custom');
        }

        $project->update([
            'title' => $request->title,
            'link' => $request->link,
            'image' => $path ?? $project->image,
            'description' => $request->description
        ]);

        flash()->success('Project updated successfully!');
        return redirect()->route('projects.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        File::delete(public_path($project->image));
        $project->delete();
        flash()->warning('Project deleted successfully!');
        return redirect()->route('projects.index');
    }
}
