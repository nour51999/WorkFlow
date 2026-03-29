<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Liste des utilisateurs
    public function index()
    {
        return inertia('Admin/Users/Index', [
            'users' => User::all(),
        ]);
    }

    // Formulaire de création
    public function create()
    {
        return inertia('Admin/Users/Create');
    }

    // Création utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:user,admin',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('admin.users.index') ->with('flash', ['success' => 'Utilisateur modifié avec succès !']);
        ;                                                                                
    }
public function edit(User $user)
{
    return inertia('Admin/Users/Edit', [
        'user' => $user,
        'authUser' => auth()->user(),
        'notifications' => Notification::where('user_id', auth()->id())->get()
       
    ]);
    
}
public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:user,admin',
        'password' => 'nullable|string|min:6',
    ]);

    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
    ];

    // Si un nouveau mot de passe est donné → on l'update
    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    $user->update($data);

    return redirect()->route('admin.users.index')
        ->with('flash', ['success' => 'Utilisateur modifié avec succès !']);


      


}

    // Supprimer utilisateur
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')  
        ->with('flash', ['success' => 'Utilisateur supprimé avec succès !']);
    }

     
}
