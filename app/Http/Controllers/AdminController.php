<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    $users = User::where('status', 0)->get(); // seulement ceux à activer
    return view('admin.users', compact('users'));
}

public function activate($id)
{
    $user = User::findOrFail($id);
    $user->status = 1;
    $user->save();

    return redirect()->back()->with('success', 'Utilisateur activé avec succès.');
}
}
