<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        // Define settings groups/defaults just for structure if needed
        // Or simply pull specific keys we know we want
        $keys = [
            'site_name',
            'site_description',
            'site_favicon',
            'contact_email',
            'contact_phone',
            'contact_address',
            'social_instagram',
            'social_linkedin',
            'social_dribbble',
            'meta_default_description'
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = Setting::get($key);
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'site_favicon']);

        // Handle Favicon Upload
        if ($request->hasFile('site_favicon')) {
            $file = $request->file('site_favicon');
            $path = $file->store('settings', 'public');

            // Delete old favicon if exists
            $oldFavicon = Setting::get('site_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }

            Setting::set('site_favicon', $path);
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
