<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
class NotificationController extends Controller
{
//    public function index()
//     {
//         return inertia('User/Notifications/Index', [
//             'notifications' => Notification::where('user_id', auth()->id())
//                 ->orderBy('created_at', 'desc')
//                 ->get()
//         ]);
//     }

 public function index()
{
    // Récupère toutes les notifications de l'utilisateur connecté (lues + non lues)
    $notifications = Notification::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return inertia('User/Notifications/Inbox', [
        'inbox' => $notifications
    ]);
}



    // Ajouter une notification (ex: signalement ou message à l'admin)
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'type' => 'nullable|string'
        ]);

        Notification::create([
            'user_id' => auth()->id(), // notification créée par l'utilisateur
            'message' => $request->message,
            'type' => $request->type,
        ]);

        return redirect()->back()->with('success', 'Notification envoyée');
    }

    // Marquer une notification comme lue
    // public function markAsRead(Notification $notification)
    // {
    //     abort_unless($notification->user_id === auth()->id(), 403);

    //     $notification->update(['read_at' => now()]);

    //     return redirect()->back();
    // }
     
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
