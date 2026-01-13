<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Settings\Models\RegionCategory;
use Illuminate\Http\Request;

class RegionCategoryController extends Controller
{
    public function index()
    {
        $regionCategories = RegionCategory::latest()->paginate(25);
        return view('settings::region-categories.index', compact('regionCategories'));
    }

    public function create()
    {
        return view('settings::region-categories.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_code' => 'required|string|max:50|unique:region_categories,short_code',
            'description' => 'nullable|string',
        ]);

        RegionCategory::create($validated);

        return redirect()->route('settings.region-categories.index')->with('success', 'Region category created successfully!');
    }

    public function edit($id)
    {
        $regionCategory = RegionCategory::findOrFail($id);
        return view('settings::region-categories.form', compact('regionCategory'));
    }

    public function update(Request $request, $id)
    {
        $regionCategory = RegionCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_code' => 'required|string|max:50|unique:region_categories,short_code,' . $id,
            'description' => 'nullable|string',
        ]);

        $regionCategory->update($validated);

        return redirect()->route('settings.region-categories.index')->with('success', 'Region category updated successfully!');
    }

    public function destroy($id)
    {
        $regionCategory = RegionCategory::findOrFail($id);
        $regionCategory->delete();

        return response()->json(['success' => true, 'message' => 'Region category deleted successfully!']);
    }
}
