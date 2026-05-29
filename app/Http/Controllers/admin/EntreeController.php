<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Fournisseur;
use App\Models\Entree;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class EntreeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Categorie::all();
        $fournisseurs = Fournisseur::all();
        $articles = Article::all();
        $role = 'admin';
        $query = Entree::query();
    
        if ($request->filled('categorie_id')) {
            $query->whereHas('article', function ($q) use ($request) {
                $q->where('categorie_id', $request->categorie_id);
            });
        }
    
        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }
    
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }
    
        $entrees = $query->latest('date_reception')->paginate(5);
    
        return view('Entrees', compact('categories', 'fournisseurs','articles', 'entrees','role'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_reception' => 'required|date',
            'prix_unitaire' => 'required|numeric',
            'quantite' => 'required|integer|min:1',
            'bon_commande' => 'nullable|string',
            'bon_marche' => 'nullable|string',
            'bon_inventaire' => 'nullable|string',
            'motif' => 'nullable|string',
        ]);
    
        try {
            $entree = Entree::create($validated);
            $entree->article->recalculerQuantite();
    
            return redirect()->route('entrees.index')->with('success', 'Entrée ajoutée avec succès et stock mis à jour.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()]);
        }
    }
    
    public function getArticles($categorieId)
    {
        $articles = Article::where('categorie_id', $categorieId)->with('unite')->get();
        return response()->json($articles);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'date_reception' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'bon_commande' => 'nullable|string|max:255',
            'bon_marche' => 'nullable|string|max:255',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'motif' => 'nullable|string',
        ]);

        $entree = Entree::findOrFail($id);
        $ancienArticleId = $entree->article_id;

        $entree->update($validated);

        // Recalculer l'ancien article si l'article a changé
        if ($ancienArticleId != $entree->article_id) {
            Article::find($ancienArticleId)?->recalculerQuantite();
        }

        // Recalculer le nouvel article
        Article::find($entree->article_id)?->recalculerQuantite();

        return redirect()->route('entrees.index')->with('success', 'Entrée mise à jour et stock ajusté.');
    }

    public function destroy($id)
    {
        $entree = Entree::findOrFail($id);
        $articleId = $entree->article_id;
        
        $entree->delete();
        
        Article::find($articleId)?->recalculerQuantite();

        return redirect()->route('entrees.index')->with('success', 'Entrée supprimée et stock ajusté.');
    }


    


public function exportPDF($date)
{
    $entrees = Entree::with(['article.categorie', 'fournisseur'])
                ->whereDate('date_reception', $date)
                ->get();


    if ($entrees->isEmpty()) {
        return back()->with('error', "Aucune entrée trouvée pour la date $date.");
    }

    $pdf = Pdf::loadView('exports.entrees_pdf', compact('entrees', 'date'));

    return $pdf->download("entrees_{$date}.pdf");
}



}