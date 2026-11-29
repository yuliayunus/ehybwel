<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class NotificationController extends Controller
{
    public function index()
    {
       /** @var User $user */
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        return $user->unreadNotifications()
            ->latest()
            ->take(10)
            ->get();
    }
    
    public function read($id)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notif = $user->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notif->markAsRead();

        return redirect($notif->data['url']);
    }





    public function readAll()
    {
        $user = Auth::user();

        $user->unreadNotifications->markAsRead();

        return back();
    }
}
