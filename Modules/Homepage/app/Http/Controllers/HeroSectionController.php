<?php

namespace Modules\Homepage\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Homepage\Models\HeroSection;

class HeroSectionController extends Controller
{
    public function index()
    {
        $heroes = HeroSection::latest()->paginate(10);
        return view('homepage::hero.index', compact('heroes'));
    }

    public function create()
    {
        return view('homepage::hero.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'main_header' => 'required|string|max:255',
            'sub_header' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $hero = new HeroSection();
        $hero->main_header = $request->main_header;
        $hero->sub_header = $request->sub_header;
        $hero->status = $request->status; // Ensure checkbox handling logic

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('hero', 'public');
            $hero->image = 'storage/' . $path;
        }

        $hero->save();

        return redirect()->route('homepage.hero.index')->with('success', 'Hero section created successfully.');
    }

    public function edit($id)
    {
        $hero = HeroSection::findOrFail($id);
        return view('homepage::hero.form', compact('hero'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'main_header' => 'required|string|max:255',
            'sub_header' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $hero = HeroSection::findOrFail($id);
        $hero->main_header = $request->main_header;
        $hero->sub_header = $request->sub_header;
        $hero->status = $request->status;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('hero', 'public');
            $hero->image = 'storage/' . $path;
        }

        $hero->save();

        return redirect()->route('homepage.hero.index')->with('success', 'Hero section updated successfully.');
    }

    public function destroy($id)
    {
        $hero = HeroSection::findOrFail($id);
        $hero->delete();
        return redirect()->route('homepage.hero.index')->with('success', 'Hero section deleted successfully.');
    }
}
