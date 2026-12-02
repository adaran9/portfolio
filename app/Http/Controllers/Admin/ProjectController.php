<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project(['is_published' => true])]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = new Project;
        $this->save($project, $request);

        return redirect()->route('admin.projects.index')->with('status', 'Proiect creat.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $this->save($project, $request);

        return redirect()->route('admin.projects.index')->with('status', 'Proiect salvat.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Storage::disk('public')->delete($project->images ?? []);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Proiect șters.');
    }

    private function save(Project $project, ProjectRequest $request): void
    {
        $data = $request->safe()->except(['new_images', 'remove_images', 'cover']);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $images = $project->images ?? [];

        // Only paths that belong to this project may be removed.
        $toRemove = array_values(array_intersect($images, $request->input('remove_images', [])));
        Storage::disk('public')->delete($toRemove);
        $images = array_values(array_diff($images, $toRemove));

        foreach ($request->file('new_images', []) as $file) {
            $images[] = $file->store('projects', 'public');
        }

        $cover = $request->input('cover');
        if ($cover && in_array($cover, $images, true)) {
            $images = array_values(array_unique([$cover, ...$images]));
        }

        $project->fill([...$data, 'images' => $images])->save();
    }
}
