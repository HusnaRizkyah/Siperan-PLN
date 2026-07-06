<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications()->latest()->get();
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, Notification $notification)
    {
        if ($notification->notifiable_id != auth()->id()) {
            abort(403, 'Akses ditolak. ID Notifikasi: ' . $notification->notifiable_id . ', ID Pengguna: ' . auth()->id());
        }

        $notification->markAsRead();

        if ($request->has('redirect_url')) {
            return redirect($request->redirect_url);
        }

        return back()->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function destroy(Notification $notification)
    {
        if ($notification->notifiable_id != auth()->id()) { 
            abort(403, 'Akses ditolak. ID Notifikasi: ' . $notification->notifiable_id . ', ID Pengguna: ' . auth()->id());
        }

        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}