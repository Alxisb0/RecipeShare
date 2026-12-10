<?php

// Gère les membres : formulaire d'inscription et création du compte.

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
}
