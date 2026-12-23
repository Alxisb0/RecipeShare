<?php

// Gère les membres : inscription, page profil, modification du profil et suppression par un administrateur.

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        return view('users.create');
    }

    // Crée le compte puis connecte directement le nouveau membre.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => request('name'),
            'email' => request('email'),
            'password' => Hash::make(request('password')),
        ]);

        Auth::attempt([
            'email' => request('email'),
            'password' => request('password'),
        ]);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function show(User $user)
    {
        return view('users.show', ['user' => $user]);
    }

    public function edit(User $user)
    {
        Gate::authorize('update-user', $user);

        return view('users.edit', ['user' => $user]);
    }

    // Met à jour le nom, la bio et, si une image est envoyée, la photo de profil.
    public function update(Request $request, User $user)
    {
        Gate::authorize('update-user', $user);

        $request->validate([
            'name' => 'required|max:255',
            'bio' => 'nullable|max:1000',
            'photo' => 'nullable|image|max:2048',
        ]);

        $user->name = request('name');
        $user->bio = request('bio');

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if ($user->photo && file_exists(public_path('photos/' . $user->photo))) {
                    unlink(public_path('photos/' . $user->photo));
                }

                $fileName = 'user_' . $user->id . '_' . time() . '.' . $extension;
                move_uploaded_file($_FILES['photo']['tmp_name'], public_path('photos/' . $fileName));
                $user->photo = $fileName;
            }
        }

        $user->save();

        return redirect('/users/' . $user->id);
    }

    public function destroy(User $user)
    {
        Gate::authorize('admin');

        if ($user->id == Auth::id()) {
            return redirect('/admin');
        }

        $user->delete();

        return redirect('/admin');
    }
}
