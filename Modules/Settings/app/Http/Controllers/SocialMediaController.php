<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Settings\Models\SocialMedia;
use Illuminate\Http\Request;

class SocialMediaController extends Controller
{
    public function index()
    {
        $socialMedia = SocialMedia::latest('display_order')->get();
        return view('settings::social-media.index', compact('socialMedia'));
    }

    public function create()
    {
        return view('settings::social-media.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|unique:social_media,platform|max:100',
            'url' => 'required|url|unique:social_media,url|max:255',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        SocialMedia::create($validated);

        return redirect()->route('settings.social-media.index')->with('success', 'Social media link created successfully!');
    }

    public function edit($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        return view('settings::social-media.form', compact('socialMedia'));
    }

    public function update(Request $request, $id)
    {
        $socialMedia = SocialMedia::findOrFail($id);

        $validated = $request->validate([
            'platform' => 'required|string|unique:social_media,platform,' . $socialMedia->id . '|max:100',
            'url' => 'required|url|unique:social_media,url,' . $socialMedia->id . '|max:255',
            'icon' => 'nullable|string|max:100',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $socialMedia->update($validated);

        return redirect()->route('settings.social-media.index')->with('success', 'Social media link updated successfully!');
    }

    public function destroy($id)
    {
        $socialMedia = SocialMedia::findOrFail($id);
        $socialMedia->delete();

        return response()->json(['success' => true, 'message' => 'Social media link deleted successfully!']);
    }

    // API Method for Frontend - Namespace/Route might need check if API uses this
    public function apiIndex()
    {
        $socialMedia = SocialMedia::where('is_active', 1)
            ->orderBy('display_order')
            ->get();

        return response()->json($socialMedia);
    }
}
