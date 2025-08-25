<?php

namespace App\Http\Controllers;

use App\Models\NotificationModel;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('user')
            ->when(request()->input('name'), function ($query, $name) {
                $query->whereHas('user', function ($query) use ($name) {
                    $query->where('name', 'like', "%.$name.%");
                });
            })->orderBy('id', 'desc')->paginate(10);
        return view('pages.permission.index', compact('permissions'));
    }

    // Show
    public function show($id)
    {
        $permission = Permission::with('user')->findOrFail($id);
        return view('pages.permission.show', compact('permission'));
    }

    // edit
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('pages.permission.edit', compact('permission'));
    }

    // update
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $permission->is_approved = $request->is_approved;
        $status = $request->is_approved ? 'Disetujui' : 'Ditolak';
        $permission->save();

        $result = $this->sendNotificationToUser($permission->user_id, 'Permohonan izin Anda telah ' . $status . '');

        if ($result) {
            NotificationModel::create([
                'user_id' => $permission->user_id,
                'title' => 'Status Izin',
                'reason' => $permission->reason,
                'message' => 'Permohonan izin Anda telah ' . $status . '',
                'is_read' => false
            ]);

            return redirect()->route('permissions.index')->with('success', 'Notification sent successfully');
        } else {
            return redirect()->route('permissions.index')->with('error', 'Failed to send notification');
        }
    }


    public function sendNotificationToUser($userId, $messageText)
    {
        try {
            $user = User::find($userId);
            if (!$user || !$user->fcm_token) {
                Log::warning("FCM token tidak tersedia untuk user ID $userId");
                return false;
            }

            $messaging = app('firebase.messaging');
            $notification = Notification::fromArray([
                'title' => 'Status Izin',
                'body' => $messageText,
            ]);

            $cloudMessage = CloudMessage::withTarget('token', $user->fcm_token)
                ->withNotification($notification)
                ->withData([
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    'status' => 'done',
                ]);

            $messaging->send($cloudMessage);

            return true;
        } catch (\Throwable $e) {
            Log::error("Gagal kirim FCM ke user ID $userId: " . $e->getMessage());
            return false;
        }
    }
}
