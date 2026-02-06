<?php

namespace App\Http\Controllers;

use App\Models\PosSetting;
use Illuminate\Http\Request;

class PosSettingController extends Controller
{
    public function index()
    {
        $setting = PosSetting::first();
        return view('pos_settings.index', compact('setting'));
    }

    public function edit()
    {
        $setting = PosSetting::firstOrCreate([]);
        return view('pos_settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'api_key' => 'nullable|string|max:255',
            'api_secret' => 'nullable|string|max:255',
            'base_url' => 'nullable|url',
            'mode' => 'required|in:sandbox,live',
            'enable_pos' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $setting = PosSetting::firstOrCreate([]);
        $setting->update($validated);

        return redirect()->route('pos-settings.index')->with('success', 'POS settings updated successfully.');
    }
}
