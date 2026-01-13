<?php

namespace Modules\Locations\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Locations\Models\District;
use Modules\Locations\Models\Province;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::all();
        return view('locations::districts.index', compact('districts'));
    }

    // Show the form for creating a new district
    public function create()
    {
        $provinces = Province::all(); // Get all provinces
        return view('districts.create', compact('provinces'));
    }

    // Store a newly created district in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
        ]);

        $district = District::create($validated);
        return response()->json(['message' => 'District created successfully!', 'data' => $district]);
    }

    // Display the specified district
    public function show($id)
    {
        $district = District::findOrFail($id);
        return response()->json($district);
    }

    // Show the form for editing the specified district
    public function edit($id)
    {
        $district = District::findOrFail($id);
        $provinces = Province::all(); // Get all provinces for the edit form
        return view('districts.edit', compact('district', 'provinces'));
    }

    // Update the specified district in storage
    public function update(Request $request, $id)
    {
        $district = District::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
        ]);

        $district->update($validated);
        return response()->json(['message' => 'District updated successfully!', 'data' => $district]);
    }

    // Remove the specified district from storage
    public function destroy($id)
    {
        $district = District::findOrFail($id);
        $district->delete();
        return response()->json(['message' => 'District deleted successfully!']);
    }

    // Fetch districts by selected province
    public function getByProvince($provinceId)
    {
        $districts = District::where('province_id', $provinceId)->get();
        return response()->json($districts);
    }
}
