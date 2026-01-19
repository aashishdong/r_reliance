<?php

namespace Modules\Distributors\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Distributors\Models\Distributor;
use Modules\Locations\Models\Province;
use Modules\Locations\Models\District;
use Modules\Locations\Models\Muncipality;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DistributorController extends Controller
{
    // Display a listing of distributors
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Distributor::select([
                'id', 'name', 'contact_number', 'email_address', 'city', 'website', 'google_maps_address', 'remarks', 'province_id', 'district_id', 'muncipality_id'
            ]);

            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('province', function ($row) {
                // Check if the province is set; otherwise, return 'Not Added'
                return $row->province && $row->province->province_name ? $row->province->province_name : '';
            })
            ->addColumn('district', function ($row) {
                // Check if the district is set; otherwise, return ''
                return $row->district && $row->district->district_name ? $row->district->district_name : '';
            })
            ->addColumn('municipality', function ($row) {
                // Check if the municipality is set; otherwise, return ''
                return $row->municipality && $row->municipality->name ? $row->municipality->name : '';
            })
            ->addColumn('address', function ($row) {
                $address = $row->city ?? '';

                return $address;
            })
            ->addColumn('actions', function ($row) {
                return view('components.action-dropdown', [
                    'show' => route('distributors.show', $row->id),
                    'edit' => route('distributors.edit', $row->id),
                    'delete' => route('distributors.destroy', $row->id),
                ])->render();
            })
            ->rawColumns(['province', 'district', 'municipality', 'actions'])
            ->make(true);
        }
        $distributors = Distributor::latest()->paginate(25);
        return view('distributors::index', compact('distributors'));
    }

    public function create()
    {
        $provinces = Province::all();
        return view('distributors::create', compact('provinces'));
    }

    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        $provinces = Province::all();
        return view('distributors::create', compact('distributor', 'provinces'));
    }

    // Store a newly created distributor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
            'email_address' => 'nullable|email|max:255',
            'google_maps_address' => 'nullable|string',
            'website' => 'nullable|url',
            'remarks' => 'nullable|string',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'muncipality_id' => 'required|exists:municipalities,id',
            'city' => 'required|string|max:255',
        ]);

        if ($request->distributor_id == null) {
            $distributor = new Distributor($validated);
            $distributor->save();
        } else {
            $distributor = Distributor::findOrFail($request->distributor_id);
            $distributor->update($validated);
        }
        // return response()->json(['message' => 'Distributor added successfully.']);

            return redirect(route('distributors.index'));
}

    // Show the details of a specific distributor
    public function show($id)
    {
        $distributor = Distributor::with(['province', 'district', 'municipality'])->findOrFail($id);
        return view('distributors::show', compact('distributor'));
    }

    // Update the specified distributor in storage
    public function update(Request $request, Distributor $distributor)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'google_maps_address' => 'nullable|string',
            'website' => 'nullable|url',
            'remarks' => 'nullable|string',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'muncipality_id' => 'required|exists:municipalities,id',
            'city' => 'required|string|max:255',
        ]);

        $distributor->update([
            'name' => $validated['name'] ?? $distributor->name,
            'contact_number' => $validated['contact_number'] ?? $distributor->contact_number,
            'email_address' => $validated['email_address'] ?? $distributor->email_address,
            'google_maps_address' => $validated['google_maps_address'] ?? $distributor->google_maps_address,
            'website' => $validated['website'] ?? $distributor->website,
            'remarks' => $validated['remarks'] ?? $distributor->remarks,
            'province_id' => $validated['province_id'] ?? $distributor->province_id,
            'district_id' => $validated['district_id'] ?? $distributor->district_id,
            'muncipality_id' => $validated['muncipality_id'] ?? $distributor->muncipality_id,
            'city' => $validated['city'] ?? $distributor->city,
        ]);

        // Return a response indicating the update was successful
        // return response()->json(['message' => 'Distributor updated successfully.']);
        return redirect(route('distributors.index'));
    }


    // Soft delete the specified distributor
    public function destroy(Distributor $distributor)
    {
        $distributor->delete();
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Distributor deleted successfully.']);
            }
            return redirect(route('distributors.index'));
    }

    // Fetch districts by province
    public function getDistricts(Request $request)
    {
        $districts = District::where('province_id', $request->province_id)->get();
        return response()->json($districts);
    }

    // Fetch municipalities by district
    public function getMunicipalities(Request $request)
    {
        $municipalities = Muncipality::where('district_id', $request->district_id)->get();
        return response()->json($municipalities);
    }

// Method apiIndex moved to Api\DistributorController
}

