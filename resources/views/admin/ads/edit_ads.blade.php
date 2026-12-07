@extends('admin.master_admin')
@section('admin')

<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">الإعلانات</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item"><a href="{{ route('all.ads') }}">عرض الإعلانات</a></li>
                <li class="breadcrumb-item active" aria-current="page">تعديل الإعلان</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <a href="{{ route('all.ads') }}" class="btn btn-secondary">عودة لقائمة الإعلانات</a>
    </div>
</div>
<!--end breadcrumb-->

<hr/>

<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('edit.ads.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $value->id }}">

                <!-- نوع الإعلان -->
                <div class="row mb-4">
                    <div class="col-sm-3"><h6 class="mb-0">نوع الإعلان <span class="text-danger">*</span></h6></div>
                    <div class="col-sm-9">
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="form-check form-check-inline border rounded px-4 py-2">
                                <input class="form-check-input" type="radio" name="type" id="type_image" value="image" {{ old('type', $value->type) === 'image' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="type_image">
                                    <i class="fa-solid fa-image text-info me-1"></i> عنوان + صورة + وصف
                                </label>
                            </div>
                            <div class="form-check form-check-inline border rounded px-4 py-2">
                                <input class="form-check-input" type="radio" name="type" id="type_video" value="video" {{ old('type', $value->type) === 'video' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="type_video">
                                    <i class="fa-solid fa-video text-danger me-1"></i> عنوان + فيديو + نص
                                </label>
                            </div>
                        </div>
                        @error('type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- العنوان -->
                <div class="row mb-3">
                    <div class="col-sm-3"><h6 class="mb-0">عنوان الإعلان <span class="text-danger">*</span></h6></div>
                    <div class="col-sm-9 text-secondary">
                        <input type="text" class="form-control" name="title" value="{{ old('title', $value->title) }}" required>
                        @error('title') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- قسم الصورة -->
                <div id="image_section" class="row mb-3">
                    <div class="col-sm-3"><h6 class="mb-0">صورة الإعلان</h6></div>
                    <div class="col-sm-9 text-secondary">
                        <input type="file" name="photo" class="form-control" id="ad_image_input" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small class="text-muted d-block mt-1">اتركه فارغًا للإبقاء على الصورة الحالية</small>
                        <img id="ad_image_preview" src="{{ !empty($value->photo) ? asset($value->photo) : url('upload/no_image.jpg') }}" alt="Preview" style="max-width: 240px; max-height: 160px; object-fit: cover;" class="mt-2 rounded border">
                        @error('photo') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- قسم الفيديو -->
                <div id="video_section" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-sm-3"><h6 class="mb-0">رفع ملف فيديو جديد</h6></div>
                        <div class="col-sm-9 text-secondary">
                            <input type="file" name="video" class="form-control" id="ad_video_input" accept="video/mp4,video/quicktime,video/webm">
                            <small class="text-muted d-block mt-1">الصيغ المدعومة: MP4, MOV, WEBM (الحد الأقصى 50MB)</small>

                            @if(!empty($value->video))
                                <div class="mt-2">
                                    <video id="ad_video_preview" src="{{ asset($value->video) }}" controls style="max-width: 320px; max-height: 200px; background:#000;" class="rounded border"></video>
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" name="remove_video_file" value="1" id="remove_video_file">
                                        <label class="form-check-label text-danger" for="remove_video_file">حذف ملف الفيديو المرفوع (في حال الرغبة باستخدام رابط خارجي بدلاً منه)</label>
                                    </div>
                                </div>
                            @else
                                <video id="ad_video_preview" controls style="display:none; max-width: 320px; max-height: 200px; background:#000;" class="mt-2 rounded border"></video>
                            @endif
                            @error('video') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3"><h6 class="mb-0">أو رابط فيديو (يوتيوب / رابط مباشر)</h6></div>
                        <div class="col-sm-9 text-secondary">
                            <input type="url" class="form-control" name="video_url" value="{{ old('video_url', $value->video_url) }}" placeholder="https://www.youtube.com/watch?v=... أو رابط MP4 مباشر">
                            @error('video_url') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- الوصف / النص -->
                <div class="row mb-3">
                    <div class="col-sm-3"><h6 class="mb-0" id="desc_label">وصف الإعلان</h6></div>
                    <div class="col-sm-9 text-secondary">
                        <textarea class="form-control" name="description" rows="4">{{ old('description', $value->description) }}</textarea>
                        @error('description') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- رابط التوجه (اختياري) -->
                <div class="row mb-3">
                    <div class="col-sm-3"><h6 class="mb-0">رابط التوجه (اختياري)</h6></div>
                    <div class="col-sm-9 text-secondary">
                        <input type="url" class="form-control" name="link" value="{{ old('link', $value->link) }}" placeholder="https://example.com (اختياري - عند الضغط عليه يتم توجيه المستخدم)">
                        <small class="text-muted d-block mt-1">في حال إضافة رابط، سيظهر زر داخل الإعلان يوجّه المستخدم لهذا الرابط</small>
                        @error('link') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- نص زر الرابط (اختياري) -->
                <div class="row mb-3">
                    <div class="col-sm-3"><h6 class="mb-0">نص زر الرابط (اختياري)</h6></div>
                    <div class="col-sm-9 text-secondary">
                        <input type="text" class="form-control" name="link_text" value="{{ old('link_text', $value->link_text) }}" maxlength="100" placeholder="مثلاً: حمّل التطبيق الآن، تصفح العرض، اشترك الآن... (الافتراضي: زيارة الرابط)">
                        <small class="text-muted d-block mt-1">النص الذي سيظهر على الزر داخل الإعلان بدل "زيارة الرابط"</small>
                        @error('link_text') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- الحالة -->
                <div class="row mb-4">
                    <div class="col-sm-3"><h6 class="mb-0">حالة العرض</h6></div>
                    <div class="col-sm-9 text-secondary">
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $value->status) === 'active' ? 'selected' : '' }}>مفعل (يظهر في الشاشة الرئيسية)</option>
                            <option value="inactive" {{ old('status', $value->status) === 'inactive' ? 'selected' : '' }}>مخفي مؤقتًا (لا يظهر الآن)</option>
                        </select>
                        @error('status') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-9 text-secondary">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bx bx-save"></i> حفظ التعديلات
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeImage = document.getElementById('type_image');
        const typeVideo = document.getElementById('type_video');
        const imageSection = document.getElementById('image_section');
        const videoSection = document.getElementById('video_section');
        const descLabel = document.getElementById('desc_label');

        function toggleMediaSections() {
            if (typeVideo.checked) {
                imageSection.style.display = 'none';
                videoSection.style.display = 'block';
                descLabel.textContent = 'نص الإعلان';
            } else {
                imageSection.style.display = 'flex';
                videoSection.style.display = 'none';
                descLabel.textContent = 'وصف الإعلان';
            }
        }

        typeImage.addEventListener('change', toggleMediaSections);
        typeVideo.addEventListener('change', toggleMediaSections);
        toggleMediaSections();

        document.getElementById('ad_image_input').addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    document.getElementById('ad_image_preview').src = ev.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        document.getElementById('ad_video_input').addEventListener('change', function (e) {
            const videoPreview = document.getElementById('ad_video_preview');
            if (e.target.files && e.target.files[0]) {
                videoPreview.src = URL.createObjectURL(e.target.files[0]);
                videoPreview.style.display = 'block';
            }
        });
    });
</script>

@endsection
