<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest('display_order')->paginate(25);
        return view('homepage::testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('homepage::testimonials.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('testimonials/photos', 'public');
            $validated['photo'] = $path;
        }

        Testimonial::create($validated);

        return redirect()->route('homepage.testimonials.index')->with('success', 'Testimonial created successfully!');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('homepage::testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('photo')) {
            if ($testimonial->photo) {
                Storage::disk('public')->delete($testimonial->photo);
            }
            $path = $request->file('photo')->store('testimonials/photos', 'public');
            $validated['photo'] = $path;
        }

        $testimonial->update($validated);

        return redirect()->route('homepage.testimonials.index')->with('success', 'Testimonial updated successfully!');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        if ($testimonial->photo) {
            Storage::disk('public')->delete($testimonial->photo);
        }

        $testimonial->delete();

         return redirect()->route('homepage.testimonials.index')->with('success', 'Testimonial deleted successfully!');

        // return response()->json(['success' => true, 'message' => 'Testimonial deleted successfully!']);
    }

    // API Methods for Frontend
// Methods apiIndex and apiShow moved to Api\TestimonialController
}
