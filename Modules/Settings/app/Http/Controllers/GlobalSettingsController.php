<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Settings\Models\GeneralSetting;
use Modules\Settings\Http\Requests\UpdateGlobalSettingsRequest;
use Illuminate\Support\Facades\Storage;

class GlobalSettingsController extends Controller
{
    public function edit()
    {
        // Fetch all global settings
        $settingsData = GeneralSetting::whereIn('name', [
            'site_name',
            'site_logo',
            'site_favicon',
            'footer_text',
            'site_email',
            'site_phone',
            'site_address',
        ])->pluck('value', 'name')->toArray();

        // Pass settings as array. Handle missing keys in view or fill here.
        $settings = $settingsData;

        return view('settings::global', compact('settings'));
    }

    public function update(UpdateGlobalSettingsRequest $request)
    {
        $validated = $request->validated();

        // Handle Site Logo Upload
        if ($request->hasFile('site_logo')) {
            $oldLogo = GeneralSetting::where('name', 'site_logo')->first();
            if ($oldLogo && $oldLogo->value) {
                Storage::disk('public')->delete($oldLogo->value);
            }
            $path = $request->file('site_logo')->store('settings/global', 'public');
            $validated['site_logo'] = $path;

            // Auto-generate favicon if not provided
            if (!$request->hasFile('site_favicon')) {
                 $oldFavicon = GeneralSetting::where('name', 'site_favicon')->first();
                 if ($oldFavicon && $oldFavicon->value) {
                     Storage::disk('public')->delete($oldFavicon->value);
                 }
                 try {
                     $faviconPath = $this->generateFavicon($path);
                     if ($faviconPath) {
                         $validated['site_favicon'] = $faviconPath;
                     }
                 } catch (\Exception $e) {
                     // Log error or ignore if generation fails
                 }
            }
        }

        // Handle Site Favicon Upload
        if ($request->hasFile('site_favicon')) {
            $oldFavicon = GeneralSetting::where('name', 'site_favicon')->first();
            if ($oldFavicon && $oldFavicon->value) {
                Storage::disk('public')->delete($oldFavicon->value);
            }
            $path = $request->file('site_favicon')->store('settings/global', 'public');
            $validated['site_favicon'] = $path;
        }

        // Update or Create Settings
        foreach ($validated as $key => $value) {
            GeneralSetting::updateOrCreate(
                ['name' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('global-settings.edit')->with('success', 'Global settings updated successfully!');
    }
    private function generateFavicon($sourcePath)
    {
        $fullSourcePath = storage_path('app/public/' . $sourcePath);
        if (!file_exists($fullSourcePath)) return null;

        $info = getimagesize($fullSourcePath);
        if (!$info) return null;
        $mime = $info['mime'];

        $sourceElement = null;
        switch ($mime) {
            case 'image/jpeg': $sourceElement = imagecreatefromjpeg($fullSourcePath); break;
            case 'image/png': $sourceElement = imagecreatefrompng($fullSourcePath); break;
            case 'image/gif': $sourceElement = imagecreatefromgif($fullSourcePath); break;
        }

        if (!$sourceElement) return null;

        $width = 32;
        $height = 32;
        $favicon = imagecreatetruecolor($width, $height);
        
        // Preserve transparency
        if ($mime == 'image/png' || $mime == 'image/gif') {
            imagecolortransparent($favicon, imagecolorallocatealpha($favicon, 0, 0, 0, 127));
            imagealphablending($favicon, false);
            imagesavealpha($favicon, true);
        }

        imagecopyresampled($favicon, $sourceElement, 0, 0, 0, 0, $width, $height, imagesx($sourceElement), imagesy($sourceElement));

        $fileName = 'favicon_' . time() . '.png';
        $relativePath = 'settings/global/' . $fileName;
        $fullDestPath = storage_path('app/public/' . $relativePath);

        imagepng($favicon, $fullDestPath);
        
        imagedestroy($sourceElement);
        imagedestroy($favicon);

        return $relativePath;
    }
}
