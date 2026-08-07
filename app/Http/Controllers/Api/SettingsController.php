<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Transform image paths to full URLs
        if (isset($settings['site_logo'])) {
            $settings['site_logo'] = $settings['site_logo'] ? Storage::disk('public')->url($settings['site_logo']) : null;
        }
        
        if (isset($settings['site_favicon'])) {
            $settings['site_favicon'] = $settings['site_favicon'] ? Storage::disk('public')->url($settings['site_favicon']) : null;
        }
        
        return response()->json([
            'status' => 'success',
            'data' => $settings
        ]);
    }
}
