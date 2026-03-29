<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // public function index()
    // {
    //     return inertia('Admin/Notifications/Index', [
    //         'notifications' => Notification::with('user')
    //             ->orderBy('created_at', 'desc')
    //             ->get()
    //     ]);
    // }
  public function index()
{
    // Récupère toutes les notifications de l'utilisateur connecté (lues + non lues)
    $notifications = Notification::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return inertia('Admin/Notifications/Inbox', [
        'inbox' => $notifications
    ]);
}



    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required'
        ]);

        Notification::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
            'type' => $request->type,
        ]);

        return redirect()->back();
    }

    public function markAsRead(Notification $notification)
    {
        $notification->update(['read_at' => now()]);
        return redirect()->back();
    }

   

    public function destroy(Notification $notification)
{
    $notification->delete();

    // Rediriger vers la page précédente avec un message flash pour Inertia
    return redirect()->back()->with('flash', [
        'success' => 'Notification supprimée avec succès !'
    ]);
}
}
