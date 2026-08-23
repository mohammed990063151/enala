@extends('admin.layouts.dashboard.app')

@section('content')
<style>
    .msg-wrapper { padding:25px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); margin-bottom:25px; }
    .table th { background:#eef3ea; color:#294330; font-weight:700; text-align:center; }
    .badge-individual { background:#365140; color:#fff; padding:4px 10px; border-radius:20px; font-size:11px; }
    .badge-quote { background:#D9EF82; color:#294330; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; }
    .filter-bar { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
    .filter-bar a { padding:8px 16px; border-radius:20px; border:1px solid #ddd; color:#333; }
    .filter-bar a.active { background:#365140; color:#fff; border-color:#365140; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-envelope"></i> الرسائل الواردة</h1>
    </section>

    <section class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="msg-wrapper">
            <div class="filter-bar">
                <a href="{{ route('dashboard.messages', ['type' => 'all']) }}" class="{{ !request('type') || request('type') === 'all' ? 'active' : '' }}">الكل</a>
                <a href="{{ route('dashboard.messages', ['type' => 'individual']) }}" class="{{ request('type') === 'individual' ? 'active' : '' }}">تواصل فردي</a>
                <a href="{{ route('dashboard.messages', ['type' => 'quote']) }}" class="{{ request('type') === 'quote' ? 'active' : '' }}">طلبات عرض سعر</a>
            </div>

            <table class="table table-bordered table-hover text-center">
                <thead>
                    <tr>
                        <th>النوع</th>
                        <th>الاسم</th>
                        <th>الجهة</th>
                        <th>البريد</th>
                        <th>الهاتف</th>
                        <th>التاريخ</th>
                        <th>عرض</th>
                        <th>حذف</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($msgs as $msg)
                    <tr class="{{ !$msg->is_seen ? 'info' : '' }}">
                        <td>
                            @if($msg->type === 'quote')
                                <span class="badge-quote">عرض سعر</span>
                            @else
                                <span class="badge-individual">فردي</span>
                            @endif
                        </td>
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->company_name ?? '—' }}</td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ $msg->phone ?? '—' }}</td>
                        <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('dashboard.messages.show', $msg) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        </td>
                        <td>
                            <form action="{{ route('dashboard.messages.delete', $msg) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('حذف هذه الرسالة؟');"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8">لا توجد رسائل</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $msgs->links() }}
        </div>
    </section>
</div>
@endsection
