<?php

namespace Modules\Locations\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Locations\Models\District;
use Modules\Locations\Models\Muncipality;
use Illuminate\Http\Request;

class MunicipalityController extends Controller
{
    public function index()
    {
        $municipalities = Muncipality::all();
        return view('locations::municipalities.index', compact('municipalities'));
    }

    // Show the form for creating a new Muncipality
    public function create()
    {
        $districts = District::all(); // Get all districts
        return view('municipalities.create', compact('districts'));
    }

    // Store a newly created Muncipality in storage
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id',
        ]);

        $Muncipality = Muncipality::create($validated);
        return response()->json(['message' => 'Muncipality created successfully!', 'data' => $Muncipality]);
    }

    // Display the specified Muncipality
    public function show($id)
    {
        $Muncipality = Muncipality::findOrFail($id);
        return response()->json($Muncipality);
    }

    // Show the form for editing the specified Muncipality
    public function edit($id)
    {
        $Muncipality = Muncipality::findOrFail($id);
        $districts = District::all(); // Get all districts for the edit form
        return view('municipalities.edit', compact('Muncipality', 'districts'));
    }

    // Update the specified Muncipality in storage
    public function update(Request $request, $id)
    {
        $Muncipality = Muncipality::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id',
        ]);

        $Muncipality->update($validated);
        return response()->json(['message' => 'Muncipality updated successfully!', 'data' => $Muncipality]);
    }

    // Remove the specified Muncipality from storage
    public function destroy($id)
    {
        $Muncipality = Muncipality::findOrFail($id);
        $Muncipality->delete();
        return response()->json(['message' => 'Muncipality deleted successfully!']);
    }

    // Fetch municipalities by selected district
    public function getByDistrict($districtId)
    {
        $municipalities = Muncipality::where('district_id', $districtId)->get();
        return response()->json($municipalities);
    }
}
