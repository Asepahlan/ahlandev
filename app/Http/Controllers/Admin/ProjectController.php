<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    // Create method removed (handled by modal)

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['is_published' => $request->boolean('is_published')]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'client' => 'nullable|string',
            'category' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = $request->slug
            ? Str::slug($request->slug)
            : Str::slug($request->title) . '-' . rand(1000, 9999);

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'projects/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $validated['image'] = $filename;
            }

            $project = Project::create($validated);

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {
                    $filename = 'projects/gallery/' . time() . '_' . Str::random(10) . '.webp';
                    $encoded = Image::read($image)->toWebp(85);
                    Storage::disk('public')->put($filename, $encoded);

                    $project->images()->create(['image' => $filename]);
                }
            }

            DB::commit();
            return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating project: ' . $e->getMessage());
        }
    }

    // Edit method removed (handled by modal)

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $request->merge(['is_published' => $request->boolean('is_published')]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'client' => 'nullable|string',
            'category' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'is_published' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                if ($project->image) {
                    Storage::disk('public')->delete($project->image);
                }

                $image = $request->file('image');
                $filename = 'projects/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $validated['image'] = $filename;
            }

            // Handle Slug Update
            if ($request->filled('slug') && $request->slug !== $project->slug) {
                $validated['slug'] = Str::slug($request->slug);
            } elseif ($request->title !== $project->title && !$request->filled('slug')) {
                // Only auto-regenerate if title changed AND no custom slug provided
                $validated['slug'] = Str::slug($request->title) . '-' . rand(1000, 9999);
            }

            $project->update($validated);

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {
                    $filename = 'projects/gallery/' . time() . '_' . Str::random(10) . '.webp';
                    $encoded = Image::read($image)->toWebp(85);
                    Storage::disk('public')->put($filename, $encoded);

                    $project->images()->create(['image' => $filename]);
                }
            }

            DB::commit();
            return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating project: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    public function destroyImage(\App\Models\ProjectImage $projectImage)
    {
        Storage::disk('public')->delete($projectImage->image);
        $projectImage->delete();
        return back()->with('success', 'Gallery image removed.');
    }
}
