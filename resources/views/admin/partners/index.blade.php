@extends('admin.layouts.dashboard.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-handshake-o"></i> شركاء النجاح / العملاء</h1>
    </section>
    <section class="content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @include('partials._errors')

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">إضافة شريك</h3></div>
            <form action="{{ route('dashboard.partners.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4"><div class="form-group"><label>الاسم عربي</label><input type="text" name="name" class="form-control" required></div></div>
                        <div class="col-md-4"><div class="form-group"><label>Name EN</label><input type="text" name="name_en" class="form-control"></div></div>
                        <div class="col-md-4"><div class="form-group"><label>الرابط (اختياري)</label><input type="url" name="url" class="form-control" placeholder="https://"></div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-4"><div class="form-group"><label>الشعار</label><input type="file" name="logo" class="form-control" accept="image/*"></div></div>
                        <div class="col-md-2"><div class="form-group"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="0"></div></div>
                        <div class="col-md-2" style="padding-top:28px;"><label><input type="checkbox" name="is_active" value="1" checked> نشط</label></div>
                    </div>
                </div>
                <div class="box-footer"><button class="btn btn-primary"><i class="fa fa-plus"></i> إضافة</button></div>
            </form>
        </div>

        <div class="box">
            <div class="box-body table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>الشعار</th><th>الاسم</th><th>الرابط</th><th>ترتيب</th><th>حالة</th><th></th></tr></thead>
                    <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td style="width:90px;">
                                @if($partner->logo)
                                    <img src="{{ $partner->logo_url }}" style="height:40px;object-fit:contain;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('dashboard.partners.update', $partner) }}" method="post" enctype="multipart/form-data" id="pf-{{ $partner->id }}">
                                    @csrf @method('put')
                                    <input type="text" name="name" class="form-control input-sm" value="{{ $partner->name }}" required>
                                    <input type="text" name="name_en" class="form-control input-sm" style="margin-top:4px;" value="{{ $partner->name_en }}" placeholder="EN">
                                    <input type="file" name="logo" class="form-control input-sm" style="margin-top:4px;" accept="image/*">
                            </td>
                            <td><input type="url" name="url" class="form-control input-sm" form="pf-{{ $partner->id }}" value="{{ $partner->url }}"></td>
                            <td style="width:80px;"><input type="number" name="sort_order" class="form-control input-sm" form="pf-{{ $partner->id }}" value="{{ $partner->sort_order }}"></td>
                            <td><label><input type="checkbox" name="is_active" value="1" form="pf-{{ $partner->id }}" @checked($partner->is_active)> نشط</label></td>
                            <td style="white-space:nowrap;">
                                    <button class="btn btn-success btn-xs">حفظ</button>
                                </form>
                                <form action="{{ route('dashboard.partners.destroy', $partner) }}" method="post" style="display:inline;" onsubmit="return confirm('حذف؟')">
                                    @csrf @method('delete')
                                    <button class="btn btn-danger btn-xs">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">لا يوجد شركاء بعد</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
