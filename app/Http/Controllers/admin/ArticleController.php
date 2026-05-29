<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Unite;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['categorie', 'unite'])->get();
        $categories = Categorie::all();
        $unites = Unite::all();

        
        $role = 'admin'; // ou 'user' selon contexte réel (auth etc.)

        return view('articles', compact('articles', 'categories', 'unites', 'role'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'unite_id' => 'required|exists:unites,id',
        ]);

        Article::create($validated);

        return redirect('/articles')->with('success', 'Article ajouté avec succès.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'quantite' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'unite_id' => 'required|exists:unites,id',
        ]);

        $article = Article::findOrFail($id);
        $article->update($validated);

        return redirect('/articles')->with('success', 'Article modifié avec succès.');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect('/articles')->with('success', 'Article supprimé avec succès.');
    }
    public function getByCategorie(Request $request)
{
    $articles = Article::where('categorie_id', $request->categorie_id)
        ->with('unite') // pour charger la relation
        ->get();

    return response()->json($articles);
}

}
