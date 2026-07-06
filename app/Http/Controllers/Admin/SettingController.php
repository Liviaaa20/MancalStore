<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => [
                'company_name' => Setting::get('company_name'),
                'company_description' => Setting::get('company_description'),
                'company_phone' => Setting::get('company_phone'),
                'company_email' => Setting::get('company_email'),
                'company_address' => Setting::get('company_address'),
                'company_instagram' => Setting::get('company_instagram'),
                'company_facebook' => Setting::get('company_facebook'),
            ],
        ]);
    }

    public function update()
    {
        $validated = request()->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_description' => ['required', 'string'],
            'company_phone' => ['required', 'string', 'max:20'],
            'company_email' => ['required', 'email'],
            'company_address' => ['required', 'string'],
            'company_instagram' => ['nullable', 'string', 'max:100'],
            'company_facebook' => ['nullable', 'string', 'max:100'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan!');
    }
}
