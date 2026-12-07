<?php

namespace App\Http\Controllers;

use App\Models\AppVersion;
use Illuminate\Http\Request;

class AppVersionController extends Controller
{
    public function addVersions()
    {
        $appVersion = AppVersion::findOrFail(1);
        return view('admin.app_version.app_version_add', compact('appVersion'));
    }

    public function updateVersions(Request $request)
    {
        $request->validate([
            'android_version' => 'required|string|max:50',
            'android' => 'required|url',
            'android_des' => 'nullable|string|max:1000',
            'android_update_required' => 'required|in:yes,no',
            'android_update_enabled' => 'required|in:yes,no',

            'ios_version' => 'required|string|max:50',
            'ios' => 'required|url',
            'ios_des' => 'nullable|string|max:1000',
            'ios_update_required' => 'required|in:yes,no',
            'ios_update_enabled' => 'required|in:yes,no',

            'app_type' => 'required|in:free,paid',
        ], [
            'android_version.required' => 'يجب إدخال إصدار تطبيق الأندرويد.',
            'android.required' => 'يجب إدخال رابط التطبيق على Google Play.',
            'android.url' => 'رابط Google Play يجب أن يكون رابطًا صحيحًا.',
            'android_des.max' => 'يجب ألا يتجاوز وصف تحديث الأندرويد 1000 حرف.',

            'ios_version.required' => 'يجب إدخال إصدار تطبيق الآيفون (iOS).',
            'ios.required' => 'يجب إدخال رابط التطبيق على App Store.',
            'ios.url' => 'رابط App Store يجب أن يكون رابطًا صحيحًا.',
            'ios_des.max' => 'يجب ألا يتجاوز وصف تحديث الآيفون 1000 حرف.',
        ]);

        AppVersion::updateOrCreate(
            ['id' => 1],
            [
                // Separate Android settings
                'android_version' => trim($request->android_version),
                'android' => trim($request->android),
                'android_des' => $request->android_des,
                'android_update_required' => $request->android_update_required,
                'android_update_enabled' => $request->android_update_enabled,

                // Separate iOS settings
                'ios_version' => trim($request->ios_version),
                'ios' => trim($request->ios),
                'ios_des' => $request->ios_des,
                'ios_update_required' => $request->ios_update_required,
                'ios_update_enabled' => $request->ios_update_enabled,

                // Keep legacy shared fields synced for backward compatibility with older app versions
                'version' => trim($request->android_version),
                'des' => $request->android_des ?: $request->ios_des,
                'update_required' => $request->android_update_required,

                'app_type' => $request->app_type,
            ]
        );

        $notification = [
            'message' => 'تم تحديث اعدادات التطبيق (أندرويد وآيفون) بنجاح',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }

    /// API
    public function getSettingApp($id)
    {
        $answer = AppVersion::where('id', $id)->first();
        return response()->json($answer);
    }
}
