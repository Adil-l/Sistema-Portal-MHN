<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    public function getSettings(string $key)
    {
        $setting = WebsiteSetting::where('key', $key)->first();
        return response()->json($setting ? $setting->value : null);
    }

    public function updateSettings(Request $request, string $key)
    {
        $request->validate([
            'value' => 'required'
        ]);

        $setting = WebsiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $request->input('value')]
        );

        return response()->json([
            'message' => 'Configurações atualizadas com sucesso!',
            'data' => $setting->value
        ]);
    }
}
