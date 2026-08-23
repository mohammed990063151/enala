@extends('admin.layouts.dashboard.app')

@section('content')
<style>
    .msg-view-wrapper { background:#f7f9fa; padding:25px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); }
    .info-label { color:#355a3b; font-weight:600; margin-bottom:4px; }
    .info-box { background:#fff; padding:12px 15px; border-radius:10px; border:1px solid #eee; margin-bottom:15px; }
    .msg-content { background:#fff; border:1px solid #eee; border-radius:10px; padding:18px; line-height:1.9; }
    .badge-quote { background:#D9EF82; color:#294330; padding:6px 14px; border-radius:20px; font-weight:700; display:inline-block; margin-bottom:15px; }
    .badge-individual { background:#365140; color:#fff; padding:6px 14px; border-radius:20px; display:inline-block; margin-bottom:15px; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-envelope-open"></i> عرض الرسالة</h1>
    </section>

    <section class="content">
        <div class="msg-view-wrapper">
            @if($message->type === 'quote')
                <span class="badge-quote"><i class="fa fa-file-invoice"></i> طلب عرض سعر</span>
            @else
                <span class="badge-individual"><i class="fa fa-user"></i> تواصل فردي</span>
            @endif

            @if($message->company_name)
                <div class="info-label"><i class="fa fa-building"></i> الجهة / الشركة</div>
                <div class="info-box">{{ $message->company_name }}</div>
            @endif

            <div class="info-label"><i class="fa fa-user"></i> الاسم</div>
            <div class="info-box">{{ $message->name }}</div>

            <div class="info-label"><i class="fa fa-envelope"></i> البريد</div>
            <div class="info-box"><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>

            <div class="info-label"><i class="fa fa-phone"></i> الهاتف</div>
            <div class="info-box">{{ $message->phone ?? '—' }}</div>

            @if($message->type === 'quote')
                <div class="row">
                    @if($message->project_size)
                        <div class="col-md-4"><div class="info-label">حجم المشروع</div><div class="info-box">{{ $message->project_size }}</div></div>
                    @endif
                    @if($message->budget)
                        <div class="col-md-4"><div class="info-label">الميزانية</div><div class="info-box">{{ $message->budget }}</div></div>
                    @endif
                    @if($message->deadline)
                        <div class="col-md-4"><div class="info-label">الموعد المطلوب</div><div class="info-box">{{ $message->deadline }}</div></div>
                    @endif
                </div>
            @endif

            @if($message->subject)
                <div class="info-label"><i class="fa fa-tag"></i> الموضوع</div>
                <div class="info-box">{{ $message->subject }}</div>
            @endif

            <div class="info-label"><i class="fa fa-comment"></i> الرسالة</div>
            <div class="msg-content">{{ $message->message }}</div>

            <div class="info-label mt-3"><i class="fa fa-clock-o"></i> التاريخ</div>
            <div class="info-box">{{ $message->created_at->format('Y-m-d H:i') }}</div>

            <a href="{{ route('dashboard.messages') }}" class="btn btn-dark btn-md mt-3"><i class="fa fa-arrow-right"></i> رجوع</a>
        </div>
    </section>
</div>
@endsection
