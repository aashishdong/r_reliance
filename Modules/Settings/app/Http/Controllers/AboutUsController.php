<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Settings\Models\GeneralSetting;
use Modules\Settings\Http\Requests\UpdateAboutUsRequest;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function edit()
    {
        // Fetch all about-us related settings
        $settingsData = GeneralSetting::whereIn('name', [
            'about_title',
            'about_content',
            'about_image',
            'mission_statement',
            'vision_statement',


            'meta_title',
            'meta_description',
            'meta_keywords',
        ])->pluck('value', 'name')->toArray();

        $settings = $settingsData;

        return view('settings::about-us', compact('settings'));
    }

    public function update(UpdateAboutUsRequest $request)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('about_image')) {
            // Delete old image
            $oldImage = GeneralSetting::where('name', 'about_image')->first();
            if ($oldImage && $oldImage->value) {
                Storage::disk('public')->delete($oldImage->value);
            }

            $path = $request->file('about_image')->store('settings/about', 'public');
            $validated['about_image'] = $path;
        }

        // Update or create each setting
        foreach ($validated as $key => $value) {
            GeneralSetting::updateOrCreate(
                ['name' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('about-us.edit')->with('success', 'About Us content updated successfully!');
    }
}
