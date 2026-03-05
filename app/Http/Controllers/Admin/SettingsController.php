<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'center_name'      => 'nullable|string|max:200',
            'center_email'     => 'nullable|email',
            'center_phone'     => 'nullable|string|max:50',
            'center_address'   => 'nullable|string',
            'pass_percentage'  => 'nullable|integer|min:0|max:100',
            'max_attempts'     => 'nullable|integer|min:1',
            'show_answers'     => 'nullable|boolean',
            'primary_color'    => 'nullable|string',
            'logo_url'         => 'nullable|url',
        ]);

        // Store settings in cache
        foreach ($validated as $key => $value) {
            Cache::forever("setting_{$key}", $value);
        }

        return back()->with('success', 'تم حفظ الإعدادات بنجاح');
    }

    private function getSettings()
    {
        return [
            'center_name'     => Cache::get('setting_center_name', 'EduCenter Pro'),
            'center_email'    => Cache::get('setting_center_email', 'info@educenter.com'),
            'center_phone'    => Cache::get('setting_center_phone', '+20 123 456 7890'),
            'center_address'  => Cache::get('setting_center_address', 'القاهرة، مصر'),
            'pass_percentage' => Cache::get('setting_pass_percentage', 50),
            'max_attempts'    => Cache::get('setting_max_attempts', 3),
            'show_answers'    => Cache::get('setting_show_answers', true),
            'primary_color'   => Cache::get('setting_primary_color', '#6c63ff'),
            'logo_url'        => Cache::get('setting_logo_url', ''),
        ];
    }
}
