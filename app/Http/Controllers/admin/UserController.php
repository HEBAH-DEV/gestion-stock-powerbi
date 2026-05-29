<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users', compact('users')); // ton blade est users.blade.php
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = $user->is_active == 1 ? 0 : 1;
        $user->save();

        return redirect()->route('users.index')->with('success', 'Statut modifié avec succès.');
    }
}
