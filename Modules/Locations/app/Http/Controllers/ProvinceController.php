<?php

namespace Modules\Locations\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Locations\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index()
    {
        $provinces = Province::all();
        return view('locations::provinces.index', compact('provinces'));
    }

    // Show the form for creating a new province
    public function create()
    {
        return view('provinces.create'); // Return view for creating province
    }

    // Store a newly created province in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $province = Province::create($validated);
        return response()->json(['message' => 'Province created successfully!', 'data' => $province]);
    }

    // Display the specified province
    public function show($id)
    {
        $province = Province::findOrFail($id);
        return response()->json($province);
    }

    // Show the form for editing the specified province
    public function edit($id)
    {
        $province = Province::findOrFail($id);
        return view('provinces.edit', compact('province'));
    }

    // Update the specified province in storage
    public function update(Request $request, $id)
    {
        $province = Province::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $province->update($validated);
        return response()->json(['message' => 'Province updated successfully!', 'data' => $province]);
    }

    // Remove the specified province from storage
    public function destroy($id)
    {
        $province = Province::findOrFail($id);
        $province->delete();
        return response()->json(['message' => 'Province deleted successfully!']);
    }
}
