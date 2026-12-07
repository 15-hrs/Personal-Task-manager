<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return view('notifications', [
            'notifications' => $request->user()->notifications()->latest()->paginate(25),
        ]);
    }

    public function feed(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'unread' => $user->notifications()->unread()->count(),
            'items' => $user->notifications()->latest()->limit(8)->get()->map(fn (Notification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'body' => $n->body,
                'read' => (bool) $n->read_at,
                'time' => $n->created_at->diffForHumans(),
                'url' => $n->task_id ? route('tasks.edit', $n->task_id) : route('notifications.index'),
            ]),
        ]);
    }

    public function markRead(Request $request, Notification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 404);

        $notification->update(['read_at' => now()]);

        return $request->wantsJson()
            ? response()->json(['ok' => true])
            : back();
    }

    public function markAllRead(Request $request)
    {
        $request->user()->notifications()->unread()->update(['read_at' => now()]);

        return back()->with('status', 'All caught up.');
    }
}
