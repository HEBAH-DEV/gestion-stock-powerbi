<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::all();
        $role = 'admin';
        return view('fournisseurs', compact('fournisseurs', 'role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
        ]);

        Fournisseur::create($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur ajouté.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
        ]);

        $fournisseur = Fournisseur::findOrFail($id);
        $fournisseur->update($request->all());

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur modifié.');
    }

    public function destroy($id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        $fournisseur->delete();

        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé.');
    }


    public function edit($id)
{
    $fournisseur = Fournisseur::findOrFail($id);
    $fournisseurs = Fournisseur::all();
    $role = 'admin'; // définissez le rôle ici manuellement

    return view('fournisseurs', [
        'fournisseurs' => $fournisseurs,
        'editFournisseur' => $fournisseur,
        'role' => $role
    ]);
}

}
