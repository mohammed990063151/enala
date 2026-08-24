@extends('admin.layouts.dashboard.app')

@section('content')
<style>
    .media-grid { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 12px; }
    .media-card {
        width: 220px; background: #f8f9fa; border: 1px solid #e5e7eb;
        border-radius: 10px; padding: 10px; position: relative;
    }
    .media-card img, .media-card video {
        width: 100%; height: 130px; object-fit: cover; border-radius: 8px; background: #111;
    }
    .media-card .badge-type {
        position: absolute; top: 16px; left: 16px;
        background: #1a4332; color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 20px;
    }
    .media-card .form-control { margin-top: 6px; font-size: 12px; }
    .upload-hint { color: #6b7280; font-size: 13px; margin-top: 6px; }
    .section-box { margin-bottom: 24px; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="row" style="display:flex;align-items:center;">
            <div class="col-xs-8">
                <h1><i class="fa fa-image"></i> بانر الصفحة الرئيسية (صور وفيديو متعددة)</h1>
            </div>
            <div class="col-xs-4 text-left">
                <button class="btn btn-primary" data-toggle="modal" data-target="#seoModal">⚙️ SEO</button>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-default">عرض الموقع</a>
            </div>
        </div>
    </section>

    <section class="content">
        @include('partials._errors')
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('dashboard.sections.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="box box-primary section-box">
                <div class="box-header with-border"><h3 class="box-title">نصوص البانر</h3></div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>عنوان الشريحة (عربي)</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $section->title ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label>وصف المقدمة (عربي)</label>
                                <textarea name="description" class="form-control ckeditor" rows="4">{{ old('description', $section->description ?? '') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>نص الزر (عربي)</label>
                                <input type="text" name="button_text" class="form-control" value="{{ old('button_text', $section->button_text ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>عنوان الشريحة (EN)</label>
                                <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $section->title_en ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label>وصف المقدمة (EN)</label>
                                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', $section->description_en ?? '') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>نص الزر (EN)</label>
                                <input type="text" name="button_text_en" class="form-control" value="{{ old('button_text_en', $section->button_text_en ?? '') }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group" style="max-width:220px;">
                        <label>عدد العملاء (اختياري)</label>
                        <input type="number" name="clients_count" class="form-control" value="{{ old('clients_count', $section->clients_count ?? '') }}">
                    </div>
                </div>
            </div>

            <div class="box box-success section-box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-film"></i> وسائط السلايدر (صور + فيديو)</h3>
                </div>
                <div class="box-body">
                    <p class="upload-hint">يمكنك رفع عدة صور وفيديوهات دفعة واحدة. كل ملف يظهر كشريحة في الهيرو. الترتيب: الأصغر أولاً.</p>

                    @if($section->media->count())
                        <h4>الوسائط الحالية ({{ $section->media->count() }})</h4>
                        <div class="media-grid">
                            @foreach($section->media as $item)
                                <div class="media-card">
                                    <span class="badge-type">{{ $item->is_video ? 'VIDEO' : 'IMAGE' }}</span>
                                    @if($item->is_video)
                                        <video src="{{ $item->url }}" muted></video>
                                    @else
                                        <img src="{{ $item->url }}" alt="">
                                    @endif
                                    <input type="text" name="existing_titles[{{ $item->id }}]" class="form-control" placeholder="عنوان الشريحة عربي" value="{{ $item->title }}">
                                    <input type="text" name="existing_titles_en[{{ $item->id }}]" class="form-control" placeholder="Slide title EN" value="{{ $item->title_en }}">
                                    <input type="number" name="existing_sort[{{ $item->id }}]" class="form-control" placeholder="الترتيب" value="{{ $item->sort_order }}" min="0">
                                    <a href="{{ route('dashboard.sections.media.delete', $item->id) }}"
                                       class="btn btn-danger btn-xs btn-block"
                                       style="margin-top:8px;"
                                       onclick="return confirm('حذف هذا الملف؟')">
                                        <i class="fa fa-trash"></i> حذف
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <hr>
                    @endif

                    <div class="form-group">
                        <label>إضافة ملفات جديدة (متعدد)</label>
                        <input type="file" name="media_files[]" class="form-control" accept="image/*,video/*" multiple>
                        <p class="upload-hint">الصور: JPG/PNG/WEBP — الفيديو: MP4/WEBM — حتى 50MB لكل ملف</p>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-save"></i> حفظ الكل</button>
                </div>
            </div>
        </form>

        {{-- Legacy single cover preview --}}
        @if($section->image && $section->media->isEmpty())
            <div class="box box-warning">
                <div class="box-header"><h3 class="box-title">صورة قديمة (سيتم استبدالها عند رفع وسائط جديدة)</h3></div>
                <div class="box-body">
                    @php $ext = strtolower(pathinfo($section->image, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext, ['mp4','webm','ogg','mov']))
                        <video src="{{ asset($section->image) }}" controls style="max-width:320px;"></video>
                    @else
                        <img src="{{ asset($section->image) }}" style="max-width:320px;border-radius:8px;">
                    @endif
                </div>
            </div>
        @endif
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof CKEDITOR !== 'undefined') {
        ['description', 'description_en'].forEach(function (id) {
            if (document.querySelector('[name="'+id+'"]')) {
                try { CKEDITOR.replace(id, { height: 200, language: 'ar', contentsLangDirection: id === 'description' ? 'rtl' : 'ltr' }); } catch (e) {}
            }
        });
    }
});
</script>
@endsection
