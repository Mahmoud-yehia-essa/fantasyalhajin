<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdsController extends Controller
{
    // عرض جميع الإعلانات
    public function allAds()
    {
        $values = Ad::latest()->get();
        return view('admin.ads.all_ads', compact('values'));
    }

    // صفحة إضافة إعلان جديد
    public function addAds()
    {
        return view('admin.ads.add_ads');
    }

    // حفظ إعلان جديد
    public function storeAds(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:image,video',
            'status' => 'nullable|in:active,inactive',
            'photo' => 'required_if:type,image|nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/webm,video/x-m4v,video/mpeg|max:51200',
            'video_url' => 'nullable|url|max:1000',
            'link' => 'nullable|url|max:1000',
            'link_text' => 'nullable|string|max:100',
        ], [
            'title.required' => 'الرجاء إدخال عنوان الإعلان',
            'type.required' => 'الرجاء اختيار نوع الإعلان',
            'photo.required_if' => 'الرجاء اختيار صورة للإعلان',
            'photo.image' => 'يجب أن يكون الملف صورة صالحة',
            'video.mimetypes' => 'صيغة الفيديو غير مدعومة (المدعوم: MP4, MOV, WEBM)',
            'video.max' => 'حجم الفيديو يجب ألا يتجاوز 50 ميجابايت',
            'video_url.url' => 'الرجاء إدخال رابط فيديو صحيح',
            'link.url' => 'الرجاء إدخال رابط توجه صحيح (يبدأ بـ http:// أو https://)',
        ]);

        if ($request->type === 'video' && !$request->hasFile('video') && empty(trim((string) $request->video_url))) {
            return back()
                ->withInput()
                ->withErrors(['video' => 'الرجاء رفع ملف فيديو أو إدخال رابط فيديو (يوتيوب أو رابط مباشر)']);
        }

        $photoPath = null;
        $videoPath = null;
        $videoUrl = null;

        if ($request->type === 'image' && $request->hasFile('photo')) {
            $image = $request->file('photo');
            $dir = public_path('upload/ads/images');
            File::ensureDirectoryExists($dir);

            $ext = strtolower($image->getClientOriginalExtension() ?: 'jpg');
            $filename = date('YmdHis') . '_' . uniqid() . '.' . $ext;
            $image->move($dir, $filename);

            $photoPath = 'upload/ads/images/' . $filename;
        }

        if ($request->type === 'video') {
            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $dir = public_path('upload/ads/videos');
                File::ensureDirectoryExists($dir);

                $ext = strtolower($video->getClientOriginalExtension() ?: 'mp4');
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $ext;
                $video->move($dir, $filename);

                $videoPath = 'upload/ads/videos/' . $filename;
            }
            if (!empty(trim((string) $request->video_url))) {
                $videoUrl = trim($request->video_url);
            }
        }

        Ad::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'photo' => $photoPath,
            'video' => $videoPath,
            'video_url' => $videoUrl,
            'link' => trim((string) $request->link) ?: null,
            'link_text' => trim((string) $request->link_text) ?: null,
            'status' => $request->status ?? 'active',
        ]);

        return redirect()->route('all.ads')->with([
            'message' => 'تمت إضافة الإعلان بنجاح',
            'alert-type' => 'success',
        ]);
    }

    // صفحة تعديل إعلان
    public function editAds($id)
    {
        $value = Ad::findOrFail($id);
        return view('admin.ads.edit_ads', compact('value'));
    }

    // تحديث الإعلان
    public function updateAds(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:ads,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:image,video',
            'status' => 'nullable|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/webm,video/x-m4v,video/mpeg|max:51200',
            'video_url' => 'nullable|url|max:1000',
            'link' => 'nullable|url|max:1000',
            'link_text' => 'nullable|string|max:100',
        ], [
            'title.required' => 'الرجاء إدخال عنوان الإعلان',
            'photo.image' => 'يجب أن يكون الملف صورة صالحة',
            'video.mimetypes' => 'صيغة الفيديو غير مدعومة (المدعوم: MP4, MOV, WEBM)',
            'video.max' => 'حجم الفيديو يجب ألا يتجاوز 50 ميجابايت',
            'video_url.url' => 'الرجاء إدخال رابط فيديو صحيح',
            'link.url' => 'الرجاء إدخال رابط توجه صحيح (يبدأ بـ http:// أو https://)',
        ]);

        $ad = Ad::findOrFail($request->id);
        $photoPath = $ad->photo;
        $videoPath = $ad->video;
        $videoUrl = trim((string) $request->video_url) ?: null;

        if ($request->type === 'image') {
            if (!$request->hasFile('photo') && empty($photoPath)) {
                return back()
                    ->withInput()
                    ->withErrors(['photo' => 'الرجاء اختيار صورة للإعلان']);
            }

            if ($request->hasFile('photo')) {
                if ($ad->photo && file_exists(public_path($ad->photo))) {
                    @unlink(public_path($ad->photo));
                }

                $image = $request->file('photo');
                $dir = public_path('upload/ads/images');
                File::ensureDirectoryExists($dir);

                $ext = strtolower($image->getClientOriginalExtension() ?: 'jpg');
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $ext;
                $image->move($dir, $filename);

                $photoPath = 'upload/ads/images/' . $filename;
            }

            // حذف الفيديو القديم عند التحويل إلى إعلان صورة
            if ($ad->video && file_exists(public_path($ad->video))) {
                @unlink(public_path($ad->video));
            }
            $videoPath = null;
            $videoUrl = null;
        } else {
            // نوع الإعلان فيديو
            $removeVideoFile = $request->boolean('remove_video_file');
            if ($removeVideoFile && $ad->video) {
                if (file_exists(public_path($ad->video))) {
                    @unlink(public_path($ad->video));
                }
                $videoPath = null;
            }

            if ($request->hasFile('video')) {
                if ($ad->video && file_exists(public_path($ad->video))) {
                    @unlink(public_path($ad->video));
                }

                $video = $request->file('video');
                $dir = public_path('upload/ads/videos');
                File::ensureDirectoryExists($dir);

                $ext = strtolower($video->getClientOriginalExtension() ?: 'mp4');
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $ext;
                $video->move($dir, $filename);

                $videoPath = 'upload/ads/videos/' . $filename;
            }

            if (empty($videoPath) && empty($videoUrl)) {
                return back()
                    ->withInput()
                    ->withErrors(['video' => 'الرجاء رفع ملف فيديو أو إدخال رابط فيديو']);
            }

            // حذف الصورة القديمة عند التحويل إلى إعلان فيديو
            if ($ad->photo && file_exists(public_path($ad->photo))) {
                @unlink(public_path($ad->photo));
            }
            $photoPath = null;
        }

        $ad->update([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'photo' => $photoPath,
            'video' => $videoPath,
            'video_url' => $videoUrl,
            'link' => trim((string) $request->link) ?: null,
            'link_text' => trim((string) $request->link_text) ?: null,
            'status' => $request->status ?? $ad->status,
        ]);

        return redirect()->route('all.ads')->with([
            'message' => 'تم تحديث الإعلان بنجاح',
            'alert-type' => 'success',
        ]);
    }

    // حذف الإعلان
    public function deleteAds($id)
    {
        $ad = Ad::findOrFail($id);

        if ($ad->photo && file_exists(public_path($ad->photo))) {
            @unlink(public_path($ad->photo));
        }
        if ($ad->video && file_exists(public_path($ad->video))) {
            @unlink(public_path($ad->video));
        }

        $ad->delete();

        return redirect()->route('all.ads')->with([
            'message' => 'تم حذف الإعلان بنجاح',
            'alert-type' => 'success',
        ]);
    }

    // إخفاء الإعلان مؤقتًا
    public function adsInactive($id)
    {
        Ad::findOrFail($id)->update(['status' => 'inactive']);

        return redirect()->route('all.ads')->with([
            'message' => 'تم إخفاء الإعلان مؤقتًا',
            'alert-type' => 'info',
        ]);
    }

    // إظهار / تفعيل الإعلان
    public function adsActive($id)
    {
        Ad::findOrFail($id)->update(['status' => 'active']);

        return redirect()->route('all.ads')->with([
            'message' => 'تم تفعيل وعرض الإعلان بنجاح',
            'alert-type' => 'success',
        ]);
    }

    // API لجلب الإعلانات المفعلة للتطبيق
    public function getAdsApi(Request $request)
    {
        $limit = $request->input('limit');

        $query = Ad::where('status', 'active')->latest();

        if (!is_null($limit) && (int) $limit > 0) {
            $query->take((int) $limit);
        }

        $ads = $query->get();

        return response()->json([
            'success' => true,
            'data' => $ads,
        ]);
    }
}
