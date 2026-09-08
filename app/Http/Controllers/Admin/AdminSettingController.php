<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminSettingController extends Controller
{
    public function social(): View
    {
        $settings = SettingService::all();

        return view('admin.settings.social', [
            'instagram' => $settings['social_instagram'] ?? 'https://www.instagram.com/freeonlineconvert',
            'facebook'  => $settings['social_facebook'] ?? 'https://www.facebook.com/freeonlineconvert',
            'youtube'   => $settings['social_youtube'] ?? 'https://www.youtube.com/@freeonlineconvert',
            'tiktok'    => $settings['social_tiktok'] ?? 'https://www.tiktok.com/@freeonlineconvert',
            'pageHeading' => 'Social Media Profile Links',
        ]);
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'social_instagram' => 'nullable|url',
            'social_facebook'  => 'nullable|url',
            'social_youtube'   => 'nullable|url',
            'social_tiktok'    => 'nullable|url',
        ]);

        SettingService::setMany([
            'social_instagram' => $validated['social_instagram'] ?? '',
            'social_facebook'  => $validated['social_facebook'] ?? '',
            'social_youtube'   => $validated['social_youtube'] ?? '',
            'social_tiktok'    => $validated['social_tiktok'] ?? '',
        ]);

        return redirect()->route('admin.settings.social')->with('success', 'Social media links updated successfully!');
    }
}
