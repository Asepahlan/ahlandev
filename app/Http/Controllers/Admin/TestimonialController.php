<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    // Create method removed (handled by modal)

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = 'testimonials/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $validated['image'] = $filename;
            }

            Testimonial::create($validated);

            DB::commit();
            return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error adding testimonial: ' . $e->getMessage());
        }
    }

    // Edit method removed (handled by modal)

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_role' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                if ($testimonial->image) {
                    Storage::disk('public')->delete($testimonial->image);
                }

                $image = $request->file('image');
                $filename = 'testimonials/' . time() . '_' . Str::random(10) . '.webp';
                $encoded = Image::read($image)->toWebp(85);
                Storage::disk('public')->put($filename, $encoded);
                $validated['image'] = $filename;
            }

            $testimonial->update($validated);

            DB::commit();
            return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating testimonial: ' . $e->getMessage());
        }
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->image) {
            Storage::disk('public')->delete($testimonial->image);
        }
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
