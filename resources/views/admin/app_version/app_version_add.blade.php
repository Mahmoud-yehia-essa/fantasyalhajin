@extends('admin.master_admin')
@section('admin')

<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">إعدادات التطبيق</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">إدارة التحديثات (أندرويد و آيفون)</li>
            </ol>
        </nav>
    </div>
</div>
<!--end breadcrumb-->

<hr/>

{{-- Display Success Message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Display Validation Errors --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('update.versions.store') }}">
    @csrf

    <div class="row g-4">
        {{-- Android Update Card --}}
        <div class="col-lg-6">
            <div class="card border-top border-0 border-4 border-success h-100">
                <div class="card-header bg-light d-flex align-items-center justify-content-between py-3">
                    <h5 class="mb-0 text-success fw-bold">
                        <i class="fa-brands fa-android me-2"></i> إعدادات تحديث الأندرويد (Android)
                    </h5>
                    <span class="badge bg-success">Google Play</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">إصدار الأندرويد الحالي (مثلاً: 1.0.9)</label>
                        <input
                            type="text"
                            class="form-control @error('android_version') is-invalid @enderror"
                            name="android_version"
                            value="{{ old('android_version', $appVersion->android_version ?? $appVersion->version) }}"
                            placeholder="1.0.9"
                            required
                        >
                        <small class="text-muted">يظهر تنبيه التحديث لمستخدمي أندرويد فقط عندما يكون إصدارهم أقل من هذا الرقم.</small>
                        @error('android_version')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تفعيل تنبيه التحديث للأندرويد</label>
                            <select name="android_update_enabled" class="form-select">
                                <option value="yes" {{ old('android_update_enabled', $appVersion->android_update_enabled ?? 'yes') == 'yes' ? 'selected' : '' }}>مفعّل (يعمل)</option>
                                <option value="no" {{ old('android_update_enabled', $appVersion->android_update_enabled ?? 'yes') == 'no' ? 'selected' : '' }}>متوقف (لا يظهر تنبيه)</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">هل تحديث الأندرويد إلزامي؟</label>
                            <select name="android_update_required" class="form-select">
                                <option value="no" {{ old('android_update_required', $appVersion->android_update_required ?? $appVersion->update_required) == 'no' ? 'selected' : '' }}>لا (اختياري - يمكن التخطي)</option>
                                <option value="yes" {{ old('android_update_required', $appVersion->android_update_required ?? $appVersion->update_required) == 'yes' ? 'selected' : '' }}>نعم (إلزامي - إجباري)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">رابط التطبيق على Google Play</label>
                        <input
                            type="url"
                            class="form-control @error('android') is-invalid @enderror"
                            name="android"
                            value="{{ old('android', $appVersion->android) }}"
                            placeholder="https://play.google.com/store/apps/details?id=..."
                            required
                        >
                        @error('android')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">وصف تحديث الأندرويد</label>
                        <textarea
                            name="android_des"
                            class="form-control @error('android_des') is-invalid @enderror"
                            rows="4"
                            placeholder="اكتب ملاحظات التحديث التي ستظهر لمستخدمي أندرويد..."
                        >{{ old('android_des', $appVersion->android_des ?? $appVersion->des) }}</textarea>
                        @error('android_des')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- iOS Update Card --}}
        <div class="col-lg-6">
            <div class="card border-top border-0 border-4 border-dark h-100">
                <div class="card-header bg-light d-flex align-items-center justify-content-between py-3">
                    <h5 class="mb-0 text-dark fw-bold">
                        <i class="fa-brands fa-apple me-2"></i> إعدادات تحديث الآيفون (iOS)
                    </h5>
                    <span class="badge bg-dark">App Store</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">إصدار الآيفون الحالي (مثلاً: 1.0.9)</label>
                        <input
                            type="text"
                            class="form-control @error('ios_version') is-invalid @enderror"
                            name="ios_version"
                            value="{{ old('ios_version', $appVersion->ios_version ?? $appVersion->version) }}"
                            placeholder="1.0.9"
                            required
                        >
                        <small class="text-muted">يظهر تنبيه التحديث لمستخدمي آيفون فقط عندما يكون إصدارهم أقل من هذا الرقم.</small>
                        @error('ios_version')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تفعيل تنبيه التحديث للآيفون</label>
                            <select name="ios_update_enabled" class="form-select">
                                <option value="yes" {{ old('ios_update_enabled', $appVersion->ios_update_enabled ?? 'yes') == 'yes' ? 'selected' : '' }}>مفعّل (يعمل)</option>
                                <option value="no" {{ old('ios_update_enabled', $appVersion->ios_update_enabled ?? 'yes') == 'no' ? 'selected' : '' }}>متوقف (لا يظهر تنبيه)</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">هل تحديث الآيفون إلزامي؟</label>
                            <select name="ios_update_required" class="form-select">
                                <option value="no" {{ old('ios_update_required', $appVersion->ios_update_required ?? $appVersion->update_required) == 'no' ? 'selected' : '' }}>لا (اختياري - يمكن التخطي)</option>
                                <option value="yes" {{ old('ios_update_required', $appVersion->ios_update_required ?? $appVersion->update_required) == 'yes' ? 'selected' : '' }}>نعم (إلزامي - إجباري)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">رابط التطبيق على App Store</label>
                        <input
                            type="url"
                            class="form-control @error('ios') is-invalid @enderror"
                            name="ios"
                            value="{{ old('ios', $appVersion->ios) }}"
                            placeholder="https://apps.apple.com/..."
                            required
                        >
                        @error('ios')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">وصف تحديث الآيفون</label>
                        <textarea
                            name="ios_des"
                            class="form-control @error('ios_des') is-invalid @enderror"
                            rows="4"
                            placeholder="اكتب ملاحظات التحديث التي ستظهر لمستخدمي آيفون..."
                        >{{ old('ios_des', $appVersion->ios_des ?? $appVersion->des) }}</textarea>
                        @error('ios_des')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- General Settings Card --}}
    <div class="card mt-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-sm-3">
                    <h6 class="mb-0 fw-bold">الألعاب في التطبيق ؟</h6>
                </div>
                <div class="col-sm-5 text-secondary">
                    <select name="app_type" class="form-select">
                        <option value="free" {{ old('app_type', $appVersion->app_type) == 'free' ? 'selected' : '' }}>مجانية</option>
                        <option value="paid" {{ old('app_type', $appVersion->app_type) == 'paid' ? 'selected' : '' }}>مدفوعة</option>
                    </select>
                </div>
                <div class="col-sm-4 text-end mt-3 mt-sm-0">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bx bx-save me-1"></i> حفظ الإعدادات
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
