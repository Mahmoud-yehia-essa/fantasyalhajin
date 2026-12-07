@extends('admin.master_admin')
@section('admin')

<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">الإعلانات</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                <li class="breadcrumb-item active" aria-current="page">عرض جميع الإعلانات</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <div class="btn-group">
            <a href="{{ route('add.ads') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> إضافة إعلان جديد
            </a>
        </div>
    </div>
</div>
<!--end breadcrumb-->

<hr/>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="example" class="table table-striped table-bordered align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>النوع</th>
                        <th>الوسائط</th>
                        <th>الوصف / النص</th>
                        <th>الرابط</th>
                        <th>الحالة</th>
                        <th>تاريخ الإضافة</th>
                        <th>الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($values as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="fw-bold">{{ $item->title }}</td>
                            <td>
                                @if($item->type === 'video')
                                    <span class="badge bg-danger"><i class="fa-solid fa-video me-1"></i> فيديو</span>
                                @else
                                    <span class="badge bg-info text-dark"><i class="fa-solid fa-image me-1"></i> صورة</span>
                                @endif
                            </td>
                            <td>
                                @if($item->type === 'image')
                                    <img
                                        onclick="showAdImageModal(this.src)"
                                        src="{{ asset($item->photo ?? 'upload/no_image.jpg') }}"
                                        style="width: 80px; height: 50px; object-fit: cover; cursor: pointer;"
                                        class="rounded border"
                                    >
                                @else
                                    @if($item->video)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="showAdVideoModal('{{ asset($item->video) }}')"
                                        >
                                            <i class="fa-solid fa-play"></i> معاينة الفيديو
                                        </button>
                                    @elseif($item->video_url)
                                        <a href="{{ $item->video_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-link"></i> فتح رابط الفيديو
                                        </a>
                                    @else
                                        <span class="text-muted">غير متوفر</span>
                                    @endif
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($item->description ?? '-', 60) }}</td>
                            <td>
                                @if(!empty($item->link))
                                    <a href="{{ $item->link }}" target="_blank" class="btn btn-sm btn-outline-primary" title="{{ $item->link }}">
                                        <i class="fa-solid fa-up-right-from-square"></i> {{ $item->link_text ?: 'زيارة الرابط' }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'active')
                                    <span class="badge bg-success">مفعل (معروض)</span>
                                @else
                                    <span class="badge bg-secondary">مخفي مؤقتًا</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at ? $item->created_at->diffForHumans() : 'غير محدد' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @if($item->status === 'active')
                                        <a href="{{ route('inactive.ads', $item->id) }}" class="btn btn-sm btn-warning text-dark" title="إخفاء الإعلان مؤقتًا">
                                            <i class="fa-solid fa-eye-slash"></i> إخفاء
                                        </a>
                                    @else
                                        <a href="{{ route('active.ads', $item->id) }}" class="btn btn-sm btn-success" title="إظهار الإعلان">
                                            <i class="fa-solid fa-eye"></i> إظهار
                                        </a>
                                    @endif

                                    <a href="{{ route('edit.ads', $item->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="fa-solid fa-pen"></i> تعديل
                                    </a>

                                    <a href="{{ route('delete.ads', $item->id) }}" class="btn btn-sm btn-danger" id="delete">
                                        <i class="fa-solid fa-trash"></i> حذف
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>النوع</th>
                        <th>الوسائط</th>
                        <th>الوصف / النص</th>
                        <th>الرابط</th>
                        <th>الحالة</th>
                        <th>تاريخ الإضافة</th>
                        <th>الإجراء</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="adImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <button type="button" class="btn text-white" data-bs-dismiss="modal" style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,0.7);z-index:10;">&times;</button>
            <img id="adModalImage" src="" class="img-fluid rounded shadow">
        </div>
    </div>
</div>

<!-- Video Preview Modal -->
<div class="modal fade" id="adVideoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0">
                <h6 class="modal-title text-white">معاينة فيديو الإعلان</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <video id="adModalVideo" controls style="width:100%; max-height:70vh; background:#000;"></video>
            </div>
        </div>
    </div>
</div>

<script>
    function showAdImageModal(src) {
        document.getElementById('adModalImage').src = src;
        var modal = new bootstrap.Modal(document.getElementById('adImageModal'));
        modal.show();
    }

    function showAdVideoModal(src) {
        var videoEl = document.getElementById('adModalVideo');
        videoEl.src = src;
        var modalEl = document.getElementById('adVideoModal');
        var modal = new bootstrap.Modal(modalEl);
        modal.show();

        modalEl.addEventListener('hidden.bs.modal', function () {
            videoEl.pause();
            videoEl.src = '';
        }, { once: true });
    }
</script>

@endsection
