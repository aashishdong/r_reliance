<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\ImpactStat;
use Illuminate\Http\Request;

class ImpactStatController extends Controller
{
    public function index()
    {
        $impactStats = ImpactStat::latest('display_order')->get();
        return view('homepage::impact-stats.index', compact('impactStats'));
    }

    public function create()
    {
        return view('homepage::impact-stats.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        ImpactStat::create($validated);

        return redirect()->route('homepage.impact-stats.index')->with('success', 'Impact stat created successfully!');
    }

    public function edit($id)
    {
        $impactStat = ImpactStat::findOrFail($id);
        return view('homepage::impact-stats.form', compact('impactStat'));
    }

    public function update(Request $request, $id)
    {
        $impactStat = ImpactStat::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'value' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $impactStat->update($validated);

        return redirect()->route('homepage.impact-stats.index')->with('success', 'Impact stat updated successfully!');
    }

    public function destroy($id)
    {
        $impactStat = ImpactStat::findOrFail($id);
        $impactStat->delete();

        return response()->json(['success' => true, 'message' => 'Impact stat deleted successfully!']);
    }

    // API Method for Frontend
// Method apiIndex moved to Api\ImpactStatController
}
