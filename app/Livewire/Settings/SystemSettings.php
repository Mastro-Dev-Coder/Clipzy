<?php

namespace App\Livewire\Settings;

use App\Models\AppSetting;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class SystemSettings extends Component
{
    public $site_name = '';
    public $site_description = '';
    public $site_url = '';
    public $seo_title = '';
    public $seo_description = '';
    public $maintenance_mode = false;
    public $enable_registrations = true;
    public $max_video_size = 500; // MB
    public $max_video_duration = 600; // seconds
    public $smtp_host = '';
    public $smtp_port = 587;
    public $smtp_user = '';
    public $smtp_password = '';
    public $contact_email = '';

    public function mount()
    {
        $this->authorize('admin');
        
        $this->site_name = AppSetting::get('site_name', 'TikTok Clone');
        $this->site_description = AppSetting::get('site_description', '');
        $this->site_url = AppSetting::get('site_url', config('app.url'));
        $this->seo_title = AppSetting::get('seo_title', '');
        $this->seo_description = AppSetting::get('seo_description', '');
        $this->maintenance_mode = AppSetting::get('maintenance_mode', false);
        $this->enable_registrations = AppSetting::get('enable_registrations', true);
        $this->max_video_size = AppSetting::get('max_video_size', 500);
        $this->max_video_duration = AppSetting::get('max_video_duration', 600);
        $this->contact_email = AppSetting::get('contact_email', '');
    }

    public function save()
    {
        AppSetting::set('site_name', $this->site_name);
        AppSetting::set('site_description', $this->site_description);
        AppSetting::set('site_url', $this->site_url);
        AppSetting::set('seo_title', $this->seo_title);
        AppSetting::set('seo_description', $this->seo_description);
        AppSetting::set('maintenance_mode', $this->maintenance_mode, 'boolean');
        AppSetting::set('enable_registrations', $this->enable_registrations, 'boolean');
        AppSetting::set('max_video_size', $this->max_video_size, 'integer');
        AppSetting::set('max_video_duration', $this->max_video_duration, 'integer');
        AppSetting::set('contact_email', $this->contact_email);

        session()->flash('success', 'Impostazioni salvate con successo!');
    }

    public function authorize($action)
    {
        if (!Auth::user()?->is_admin) {
            abort(403);
        }
    }

    public function render()
    {
        return view('livewire.settings.system-settings');
    }
}
