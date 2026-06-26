<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\FileUploadTrait;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use FileUploadTrait;

    public function show($key)
    {
        $setting = Setting::where('key', $key)->first();
        if (!$setting) return response()->json(['success' => true, 'message' => 'Setting not found', 'data' => (object)[]]);

        return response()->json(['success' => true, 'message' => 'Setting retrieved', 'data' => $setting->value]);
    }

    public function update(Request $request, $key)
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $request->value]
        );

        return response()->json(['success' => true, 'message' => 'Setting updated', 'data' => $setting->value]);
    }

    public function uploadMedia(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json(['success' => false, 'message' => 'No file provided'], 400);
        }

        $url = $this->uploadFile($request->file('image'), 'settings');
        return response()->json(['success' => true, 'message' => 'File uploaded', 'data' => compact('url')]);
    }
}
