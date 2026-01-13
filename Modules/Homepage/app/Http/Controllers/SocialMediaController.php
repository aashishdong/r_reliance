<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index()
    {
        $socialMedia = SocialMedia::latest('display_order')->get();
        return view('homepage::social-media.index', compact('socialMedia'));
    }

    public function create()
    {
        return view('homepage::social-media.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:100',
            'url' => 'required|url|max:255',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        SocialMedia::create($validated);

        return redirect()->route('homepage.social-media.index')->with('success', 'Social media link created successfully!');
    }

    public function edit($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        return view('homepage::social-media.form', compact('socialMedia'));
    }

    public function update(Request $request, $id)
    {
        $socialMedia = SocialMedia::findOrFail($id);

        $validated = $request->validate([
            'platform' => 'required|string|max:100',
            'url' => 'required|url|max:255',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $socialMedia->update($validated);

        return redirect()->route('homepage.social-media.index')->with('success', 'Social media link updated successfully!');
    }

    public function destroy($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        $socialMedia->delete();

        return response()->json(['success' => true, 'message' => 'Social media link deleted successfully!']);
    }

    // API Method for Frontend
// Method apiIndex moved to Api\SocialMediaController
}
