@extends('admin.layouts.dashboard.app')

@section('content')
<style>
.small-box-icon { font-size:60px; position:absolute; right:20px; top:20px; opacity:0.2; }
.quick-link { display:block; padding:14px 18px; background:#fff; border-radius:10px; border:1px solid #e5e9ec; margin-bottom:10px; color:#333; transition:.2s; }
.quick-link:hover { background:#365140; color:#fff; border-color:#365140; text-decoration:none; }
.quick-link i { width:24px; margin-left:8px; color:#D9EF82; }
.quick-link:hover i { color:#fff; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-leaf"></i> لوحة تحكم TreeLine</h1>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-success btn-sm"><i class="fa fa-external-link"></i> عرض الموقع</a>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-aqua">
                    <div class="inner"><h3>{{ $messagesCount }}</h3><p>الرسائل</p></div>
                    <i class="fa fa-envelope small-box-icon"></i>
                    <a href="{{ route('dashboard.messages') }}" class="small-box-footer">عرض <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-yellow">
                    <div class="inner"><h3>{{ $quoteCount }}</h3><p>طلبات عرض سعر</p></div>
                    <i class="fa fa-file-invoice small-box-icon"></i>
                    <a href="{{ route('dashboard.messages', ['type' => 'quote']) }}" class="small-box-footer">عرض <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-green">
                    <div class="inner"><h3>{{ $servicesCount }}</h3><p>الخدمات</p></div>
                    <i class="fa fa-seedling small-box-icon"></i>
                    <a href="{{ route('dashboard.Pag_services.index') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-red">
                    <div class="inner"><h3>{{ $projectsCount }}</h3><p>المشاريع</p></div>
                    <i class="fa fa-images small-box-icon"></i>
                    <a href="{{ route('dashboard.projects.index') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-purple">
                    <div class="inner"><h3>{{ $faqsCount }}</h3><p>الأسئلة الشائعة</p></div>
                    <i class="fa fa-question-circle small-box-icon"></i>
                    <a href="{{ route('dashboard.faqs.index') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-teal">
                    <div class="inner"><h3>{{ $partnersCount }}</h3><p>شركاء النجاح</p></div>
                    <i class="fa fa-handshake-o small-box-icon"></i>
                    <a href="{{ route('dashboard.partners.index') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-maroon">
                    <div class="inner"><h3>{{ $heroMediaCount }}</h3><p>وسائط البانر</p></div>
                    <i class="fa fa-film small-box-icon"></i>
                    <a href="{{ route('dashboard.sections.edit') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-xs-6">
                <div class="small-box bg-navy">
                    <div class="inner"><h3>{{ $galleryCount }}</h3><p>معرض الصور</p></div>
                    <i class="fa fa-th small-box-icon"></i>
                    <a href="{{ route('dashboard.gallery.index') }}" class="small-box-footer">إدارة <i class="fa fa-arrow-circle-left"></i></a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5">
                <div class="box box-primary">
                    <div class="box-header"><h3 class="box-title">إدارة صفحات الموقع</h3></div>
                    <div class="box-body">
                        <a href="{{ route('dashboard.sections.edit') }}" class="quick-link"><i class="fa fa-home"></i> بانر Hero (صور/فيديو)</a>
                        <a href="{{ route('dashboard.faqs.index') }}" class="quick-link"><i class="fa fa-question-circle"></i> الأسئلة الشائعة (FAQ)</a>
                        <a href="{{ route('dashboard.partners.index') }}" class="quick-link"><i class="fa fa-handshake-o"></i> شركاء النجاح</a>
                        <a href="{{ route('dashboard.gallery.index') }}" class="quick-link"><i class="fa fa-th"></i> معرض الصور</a>
                        <a href="{{ route('dashboard.counters.index') }}" class="quick-link"><i class="fa fa-chart-bar"></i> أرقام الثقة / الإحصائيات</a>
                        <a href="{{ route('dashboard.whyus.index') }}" class="quick-link"><i class="fa fa-star"></i> ليش تختارونا</a>
                        <a href="{{ route('dashboard.company_about.index') }}" class="quick-link"><i class="fa fa-building"></i> صفحة من نحن</a>
                        <a href="{{ route('dashboard.Pag_services.index') }}" class="quick-link"><i class="fa fa-tree"></i> صفحة الخدمات</a>
                        <a href="{{ route('dashboard.projects.index') }}" class="quick-link"><i class="fa fa-images"></i> صفحة المشاريع</a>
                        <a href="{{ route('dashboard.contact.settings') }}" class="quick-link"><i class="fa fa-phone"></i> صفحة التواصل</a>
                        <a href="{{ route('dashboard.settings.edit') }}" class="quick-link"><i class="fa fa-cogs"></i> إعدادات الشركة والسوشيال</a>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="box">
                    <div class="box-header"><h3 class="box-title">آخر الرسائل</h3></div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered">
                            <tr><th>النوع</th><th>الاسم</th><th>البريد</th><th>التاريخ</th></tr>
                            @forelse($lastMessages as $msg)
                                <tr>
                                    <td>{{ $msg->type === 'quote' ? 'عرض سعر' : 'فردي' }}</td>
                                    <td>{{ $msg->name }}</td>
                                    <td>{{ $msg->email }}</td>
                                    <td>{{ $msg->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">لا توجد رسائل</td></tr>
                            @endforelse
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
