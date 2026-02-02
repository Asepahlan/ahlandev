<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    // Create method removed (handled by modal)

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'content' => 'required',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
            $data['is_published'] = $request->has('is_published');
            $data['published_at'] = $data['is_published'] ? now() : null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'posts/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $data['image'] = $filename;
            }

            Post::create($data);

            DB::commit();
            return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating post: ' . $e->getMessage());
        }
    }

    // Edit method removed (handled by modal)

    public function update(Request $request, Post $post)
    {
        $request->merge(['is_published' => $request->boolean('is_published')]);

        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable|max:500',
            'content' => 'required',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->all();
            if ($request->title !== $post->title) {
                $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
            }

            $data['is_published'] = $request->has('is_published');
            if ($data['is_published'] && !$post->is_published) {
                $data['published_at'] = now();
            }

            if ($request->hasFile('image')) {
                if ($post->image) {
                    Storage::disk('public')->delete($post->image);
                }

                $image = $request->file('image');
                $filename = 'posts/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $data['image'] = $filename;
            }

            $post->update($data);

            DB::commit();
            return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating post: ' . $e->getMessage());
        }
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }
}
