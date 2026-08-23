<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function inbox(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $msgs = $query->paginate(15)->withQueryString();

        return view('admin.messages.index', compact('msgs'));
    }

    public function show(ContactMessage $message)
    {
        $message->update(['is_seen' => true]);
        return view('admin.messages.show', compact('message'));
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', '🗑️ تم حذف الرسالة بنجاح');
    }
}
