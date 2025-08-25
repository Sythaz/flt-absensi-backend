<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\NotificationModel;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // get notification histori
    public function getNotification(Request $request)
    {
        $notifications = NotificationModel::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'DESC')
            ->get();
        return response()->json(['notifications' => $notifications], 200);
    }

    // read notification
    public function readNotification(Request $request)
    {
        $notification = NotificationModel::where('id', $request->id)->update(['is_read' => 1]);
        return response()->json(['success' => 'Notification marked as read'], 200);
    }
}
