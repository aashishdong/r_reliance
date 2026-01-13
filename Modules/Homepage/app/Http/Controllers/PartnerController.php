<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Homepage\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::latest('display_order')->paginate(25);
        return view('homepage::partners.index', compact('partners'));
    }

    public function create()
    {
        return view('homepage::partners.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('partners/logos', 'public');
            $validated['logo'] = $path;
        }

        Partner::create($validated);

        return redirect()->route('homepage.partners.index')->with('success', 'Partner created successfully!');
    }

    public function edit($id)
    {
        $partner = Partner::findOrFail($id);
        return view('homepage::partners.form', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $path = $request->file('logo')->store('partners/logos', 'public');
            $validated['logo'] = $path;
        }

        $partner->update($validated);

        return redirect()->route('homepage.partners.index')->with('success', 'Partner updated successfully!');
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);

        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return response()->json(['success' => true, 'message' => 'Partner deleted successfully!']);
    }

    // API Methods for Frontend
// Methods apiIndex and apiShow moved to Api\PartnerController
}
