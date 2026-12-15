<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingsController extends Controller
{
    public function editSite(): View
    {
        $settings = $this->settings();

        return view('settings.site', compact('settings'));
    }

    public function updateSite(Request $request): RedirectResponse
    {
        $settings = $this->settings();
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        unset($data['logo']);
        if ($request->hasFile('logo')) {
            $newLogoPath = $request->file('logo')->store('site', 'public');
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = $newLogoPath;
        }

        $settings->fill($data)->save();

        return redirect()->route('site-settings.edit')->with('success', 'Site settings saved.');
    }

    public function editSocial(): View
    {
        $settings = $this->settings();

        return view('settings.social', compact('settings'));
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'facebook_url' => ['nullable', 'url:http,https', 'max:2048'],
            'youtube_url' => ['nullable', 'url:http,https', 'max:2048'],
            'instagram_url' => ['nullable', 'url:http,https', 'max:2048'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:2048'],
        ]);

        $this->settings()->fill($data)->save();

        return redirect()->route('social-media-settings.edit')->with('success', 'Social media links saved.');
    }

    private function settings(): SiteSetting
    {
        return SiteSetting::query()->firstOrCreate(['id' => 1], [
            'site_name' => 'F.M Auto Rice Mill',
            'slogan' => 'Three Mango Brand',
            'short_description' => 'Rice milling and processing.',
            'address' => 'Rajshahi, Bangladesh',
        ]);
    }
}
