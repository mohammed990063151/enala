@extends('admin.layouts.dashboard.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-search"></i> إعدادات SEO — {{ $seo->page }}</h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('dashboard.seo.update', $page) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>العنوان (Title)</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $seo->title) }}">
                    </div>

                    <div class="form-group">
                        <label>الوصف (Description)</label>
                        <textarea class="form-control" name="description" rows="3">{{ old('description', $seo->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>الكلمات المفتاحية</label>
                        <textarea class="form-control" name="keywords" rows="2">{{ old('keywords', $seo->keywords) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Canonical URL</label>
                        <input type="text" class="form-control" name="canonical" value="{{ old('canonical', $seo->canonical) }}">
                    </div>

                    <div class="form-group">
                        <label>صورة OG</label>
                        @if($seo->og_image)
                            <div class="mb-2"><img src="{{ asset($seo->og_image) }}" height="80" class="img-thumbnail"></div>
                        @endif
                        <input type="file" class="form-control" name="og_image_file" accept="image/*">
                    </div>

                    <button class="btn btn-success"><i class="fa fa-save"></i> حفظ</button>
                    <a href="javascript:history.back()" class="btn btn-default">رجوع</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
