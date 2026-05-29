<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    // Affiche la page categories
    public function categoriesPage()
    {
        $categories = Categorie::all();
        $role = 'admin'; // Simuler le rôle admin, tu peux modifier pour tester user
        return view('categories', compact('categories', 'role'));
    }

    // Stocker nouvelle catégorie
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Categorie::create(['nom' => $request->nom]);

        return redirect()->route('categories.page')->with('success', 'Catégorie ajoutée avec succès.');
    }

    // Mettre à jour une catégorie
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->update(['nom' => $request->nom]);

        return redirect()->route('categories.page')->with('success', 'Catégorie mise à jour avec succès.');
    }

    // Supprimer une catégorie
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();

        return redirect()->route('categories.page')->with('success', 'Catégorie supprimée avec succès.');
    }
}
