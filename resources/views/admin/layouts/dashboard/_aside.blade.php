<aside class="main-sidebar">
    <section class="sidebar">
        <div class="user-panel">
            <div class="pull-left info">
                <p>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                <a href="#"><i class="fa fa-circle text-success"></i> TreeLine Admin</a>
            </div>
        </div>

        <ul class="sidebar-menu" data-widget="tree">
            @if (auth()->user()->hasPermission('read_home'))
            <li>
                <a href="{{ route('dashboard.home') }}"><i class="fa fa-tachometer"></i> <span>لوحة التحكم</span></a>
            </li>
            @endif

            @if (auth()->user()->hasPermission('read_settings'))
            <li>
                <a href="{{ route('dashboard.settings.edit') }}"><i class="fa fa-cogs"></i> <span>إعدادات الشركة</span></a>
            </li>
            @endif

            <li class="header">🏠 الصفحة الرئيسية</li>

            @if (auth()->user()->hasPermission('read_banners'))
            <li><a href="{{ route('dashboard.sections.edit') }}"><i class="fa fa-image"></i> <span>بانر Hero (صور/فيديو)</span></a></li>
            <li><a href="{{ route('dashboard.faqs.index') }}"><i class="fa fa-question-circle"></i> <span>الأسئلة الشائعة</span></a></li>
            <li><a href="{{ route('dashboard.partners.index') }}"><i class="fa fa-handshake-o"></i> <span>شركاء النجاح</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('read_whyus'))
            <li><a href="{{ route('dashboard.whyus.index') }}"><i class="fa fa-check-circle"></i> <span>ليش تختارونا</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('read_settings'))
            <li><a href="{{ route('dashboard.counters.index') }}"><i class="fa fa-chart-bar"></i> <span>أرقام الثقة</span></a></li>
            <li><a href="{{ route('dashboard.gallery.index') }}"><i class="fa fa-th"></i> <span>معرض الصور</span></a></li>
            @endif

            <li class="header">📄 صفحات الموقع</li>

            @if (auth()->user()->hasPermission('read_pages'))
            <li><a href="{{ route('dashboard.company_about.index') }}"><i class="fa fa-building"></i> <span>من نحن</span></a></li>
            <li><a href="{{ route('dashboard.Pag_services.index') }}"><i class="fa fa-leaf"></i> <span>الخدمات</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('read_projects'))
            <li><a href="{{ route('dashboard.projects.index') }}"><i class="fa fa-images"></i> <span>المشاريع</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('read_pages'))
            <li><a href="{{ route('dashboard.contact.settings') }}"><i class="fa fa-phone"></i> <span>التواصل</span></a></li>
            <li><a href="{{ route('dashboard.branches.index') }}"><i class="fa fa-map-marker"></i> <span>الفروع</span></a></li>
            <li><a href="{{ route('dashboard.messages') }}"><i class="fa fa-envelope"></i> <span>الرسائل</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('read_users'))
            <li><a href="{{ route('dashboard.users.index') }}"><i class="fa fa-users"></i> <span>المستخدمون</span></a></li>
            @endif

            <li class="header">🔗</li>
            <li><a href="{{ url('/') }}" target="_blank"><i class="fa fa-external-link"></i> <span>عرض الموقع</span></a></li>
        </ul>
    </section>
</aside>
