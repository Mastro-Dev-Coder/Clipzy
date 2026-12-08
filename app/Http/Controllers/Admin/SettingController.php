<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Services\SettingsService;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct(private readonly SettingsService $settings) {}

    public function edit()
    {
        return view('admin.settings.edit', [
            'rpm' => $this->settings->rpm(),
            'payoutMinimum' => $this->settings->payoutMinimum(),
            'maxUploadSize' => $this->settings->maxUploadSize(),
            'siteName' => AppSetting::get('site_name', config('app.name', 'Clipzy')),
            'siteLogo' => AppSetting::get('site_logo'),
            'siteFavicon' => AppSetting::get('site_favicon'),
            'seoTitle' => AppSetting::get('seo_title', ''),
            'seoDescription' => AppSetting::get('seo_description', ''),
            'seoKeywords' => AppSetting::get('seo_keywords', ''),
            'soundsEnabled' => AppSetting::get('sounds_enabled', true),
            'giphyApiKey' => AppSetting::get('giphy_api_key', config('services.giphy.key')),
            'theme' => ThemeService::colors(),
            'themePresets' => ThemeService::PRESETS,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'rpm' => ['required', 'numeric', 'min:0'],
            'payout_minimum' => ['required', 'numeric', 'min:1'],
            'max_upload_size' => ['required', 'integer', 'min:1024'],
            'site_name' => ['required', 'string', 'max:120'],
            'site_logo' => ['nullable', 'image', 'max:4096'],
            'site_favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,ico', 'max:1024'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'seo_keywords' => ['nullable', 'string', 'max:400'],
            'sounds_enabled' => ['nullable', 'boolean'],
            'giphy_api_key' => ['nullable', 'string', 'max:200'],
            'theme_preset' => ['nullable', 'string', 'in:'.implode(',', array_keys(ThemeService::PRESETS))],
            'theme_primary' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_secondary' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $this->settings->set('rpm', $validated['rpm'], 'float');
        $this->settings->set('payout_minimum', $validated['payout_minimum'], 'float');
        $this->settings->set('max_upload_size', $validated['max_upload_size'], 'integer');
        AppSetting::set('site_name', $validated['site_name']);
        AppSetting::set('seo_title', $validated['seo_title'] ?? '');
        AppSetting::set('seo_description', $validated['seo_description'] ?? '');
        AppSetting::set('seo_keywords', $validated['seo_keywords'] ?? '');
        AppSetting::set('sounds_enabled', $request->boolean('sounds_enabled'), 'boolean');
        AppSetting::set('giphy_api_key', $validated['giphy_api_key'] ?? '');

        $preset = $validated['theme_preset'] ?? null;
        if ($preset) {
            AppSetting::set('theme_preset', $preset);
        }
        AppSetting::set('theme_primary', $validated['theme_primary'] ?? null);
        AppSetting::set('theme_secondary', $validated['theme_secondary'] ?? null);

        if ($request->hasFile('site_logo')) {
            $oldLogo = AppSetting::get('site_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $logoPath = $request->file('site_logo')->store('branding', 'public');
            AppSetting::set('site_logo', $logoPath);
        }

        if ($request->hasFile('site_favicon')) {
            $oldFavicon = AppSetting::get('site_favicon');
            if ($oldFavicon) {
                Storage::disk('public')->delete($oldFavicon);
            }

            $faviconPath = $request->file('site_favicon')->store('branding', 'public');
            AppSetting::set('site_favicon', $faviconPath);
        }

        return back()->with('success', __('messages.settings_saved'));
    }

    public function design()
    {
        return view('admin.settings.design', [
            'theme' => ThemeService::colors(),
            'themePresets' => ThemeService::PRESETS,
        ]);
    }

    public function updateDesign(Request $request)
    {
        $validated = $request->validate([
            'theme_preset' => ['nullable', 'string', 'in:' . implode(',', array_keys(ThemeService::PRESETS))],
            'theme_primary' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'theme_secondary' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        if ($validated['theme_preset'] ?? null) {
            AppSetting::set('theme_preset', $validated['theme_preset']);
        }
        AppSetting::set('theme_primary', $validated['theme_primary'] ?? null);
        AppSetting::set('theme_secondary', $validated['theme_secondary'] ?? null);

        return back()->with('success', __('messages.design_saved'));
    }
}
