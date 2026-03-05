<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Notification, User, Batch, StudentProfile};
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('user')->latest()->paginate(20);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'target' => 'required|string',
            'title'  => 'required|string|max:200',
            'body'   => 'required|string',
            'type'   => 'required|in:info,warning,success,danger',
        ]);

        $userIds = $this->getTargetUsers($validated['target']);

        Notification::sendBulk($userIds, [
            'title' => $validated['title'],
            'body'  => $validated['body'],
            'type'  => $validated['type'],
        ]);

        return back()->with('success', 'تم إرسال الإشعار إلى ' . count($userIds) . ' مستخدم');
    }

    public function unread()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->latest()
            ->get();

        return response()->json($notifications);
    }

    public function markRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    private function getTargetUsers(string $target): array
    {
        if ($target === 'all') {
            return User::pluck('id')->toArray();
        }

        if ($target === 'students') {
            return User::where('role', 'student')->pluck('id')->toArray();
        }

        if ($target === 'parents') {
            return User::where('role', 'parent')->pluck('id')->toArray();
        }

        if (str_starts_with($target, 'batch_')) {
            $batchId = str_replace('batch_', '', $target);
            return \App\Models\StudentProfile::where('batch_id', $batchId)->pluck('user_id')->toArray();
        }

        return [];
    }
}
