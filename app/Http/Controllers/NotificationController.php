<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('id_user', Auth::id())
            ->where('done', false)
            ->orderBy('date_', 'desc')
            ->get();

        return response()->json($notifications);
    }

    public function markRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('id_user', Auth::id())
            ->first();

        if ($notification) {
            $notification->done = true;
            $notification->save();
        }

        return redirect()->back();
    }

    public function markAllRead()
    {
        Notification::where('id_user', Auth::id())
            ->update(['done' => true]);

            return redirect()->back();
    }


}
