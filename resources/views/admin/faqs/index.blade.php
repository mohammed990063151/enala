@extends('admin.layouts.dashboard.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-question-circle"></i> الأسئلة الشائعة (FAQ)</h1>
    </section>
    <section class="content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @include('partials._errors')

        <div class="box box-primary">
            <div class="box-header with-border"><h3 class="box-title">إضافة سؤال</h3></div>
            <form action="{{ route('dashboard.faqs.store') }}" method="post">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group"><label>السؤال (عربي)</label><input type="text" name="question" class="form-control" required></div>
                            <div class="form-group"><label>الإجابة (عربي)</label><textarea name="answer" class="form-control" rows="3" required></textarea></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><label>Question (EN)</label><input type="text" name="question_en" class="form-control"></div>
                            <div class="form-group"><label>Answer (EN)</label><textarea name="answer_en" class="form-control" rows="3"></textarea></div>
                        </div>
                    </div>
                    <div class="form-group" style="max-width:160px;"><label>الترتيب</label><input type="number" name="sort_order" class="form-control" value="0"></div>
                    <label><input type="checkbox" name="is_active" value="1" checked> نشط</label>
                </div>
                <div class="box-footer"><button class="btn btn-primary"><i class="fa fa-plus"></i> إضافة</button></div>
            </form>
        </div>

        <div class="box box-success">
            <div class="box-header"><h3 class="box-title">الأسئلة الحالية</h3></div>
            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead><tr><th>#</th><th>السؤال</th><th>الترتيب</th><th>الحالة</th><th>إجراءات</th></tr></thead>
                    <tbody>
                    @forelse($faqs as $faq)
                        <tr>
                            <td colspan="5" style="background:#fafafa;">
                                <form action="{{ route('dashboard.faqs.update', $faq) }}" method="post" style="margin:0;">
                                    @csrf @method('put')
                                    <div class="row">
                                        <div class="col-md-5">
                                            <input type="text" name="question" class="form-control" value="{{ $faq->question }}" required>
                                            <textarea name="answer" class="form-control" rows="2" style="margin-top:6px;" required>{{ $faq->answer }}</textarea>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="question_en" class="form-control" value="{{ $faq->question_en }}" placeholder="EN">
                                            <textarea name="answer_en" class="form-control" rows="2" style="margin-top:6px;" placeholder="EN">{{ $faq->answer_en }}</textarea>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="number" name="sort_order" class="form-control" value="{{ $faq->sort_order }}">
                                            <label style="margin-top:8px;display:block;"><input type="checkbox" name="is_active" value="1" @checked($faq->is_active)> نشط</label>
                                            <button class="btn btn-success btn-sm btn-block" style="margin-top:6px;">حفظ</button>
                                        </div>
                                    </div>
                                </form>
                                <form action="{{ route('dashboard.faqs.destroy', $faq) }}" method="post" style="margin-top:8px;" onsubmit="return confirm('حذف؟')">
                                    @csrf @method('delete')
                                    <button class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">لا توجد أسئلة بعد</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
