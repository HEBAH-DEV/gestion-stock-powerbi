<?php

namespace App\Http\Controllers\admin;

use App\Models\Sortie;
use App\Models\Categorie;
use App\Models\Article;
use App\Models\Division;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class SortieController extends Controller
{
   public function index(Request $request)
{
    $query = Sortie::with(['article.unite', 'categorie', 'division'])
              ->orderByDesc('date_sortie');

    // Appliquer les filtres
    if ($request->filled('date_debut')) {
        $query->whereDate('date_sortie', '>=', $request->date_debut);
    }

    if ($request->filled('date_fin')) {
        $query->whereDate('date_sortie', '<=', $request->date_fin);
    }

    if ($request->filled('categorie_id')) {
        $query->whereHas('article', function($q) use ($request) {
            $q->where('categorie_id', $request->categorie_id);
        });
    }

    if ($request->filled('division_id')) {
        $query->where('division_id', $request->division_id);
    }

    $sorties = $query->paginate(10);
    $categories = Categorie::all();
    $articles = Article::with(['unite', 'categorie'])->get();
    $divisions = Division::all();
    $role = 'admin';

    return view('sorties', compact('categories', 'articles', 'divisions', 'sorties', 'role'));
}

    public function store(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantite' => 'required|integer|min:1',
            'division_id' => 'required|exists:divisions,id',
            'date_sortie' => 'required|date',
            'motif' => 'required|string|max:255',
        ]);

        $article = Article::with('categorie')->findOrFail($request->article_id);

        if ($request->quantite > $article->quantite) {
            return redirect()->back()
                           ->withErrors(['quantite' => 'La quantité demandée dépasse le stock disponible.'])
                           ->withInput();
        }

        $article->quantite -= $request->quantite;
        $article->save();

        Sortie::create([
            'categorie_id' => $article->categorie_id,
            'article_id' => $request->article_id,
            'division_id' => $request->division_id,
            'quantite' => $request->quantite,
            'motif' => $request->motif,
            'date_sortie' => Carbon::parse($request->date_sortie)->format('Y-m-d'),
        ]);

        return redirect()->route('sorties.index')
                        ->with('success', 'Sortie enregistrée avec succès.');
    }

    public function show(Sortie $sortie)
    {
        return view('sorties.show', compact('sortie'));
    }


  








public function exportPdf(Request $request)
{
    $query = Sortie::with(['article.categorie', 'article.unite', 'division']);

    if ($request->has('date')) {
        $query->whereDate('date_sortie', $request->date);
    }

    if ($request->has('division_id')) {
        $query->where('division_id', $request->division_id);
    }

    $sorties = $query->orderBy('date_sortie')->get();

    if ($sorties->isEmpty()) {
        return back()->with('error', 'Aucune sortie trouvée avec ces critères');
    }

    $pdf = Pdf::loadView('exports\sorties_pdf', [
        'sorties' => $sorties,
        'date' => $request->date ?? null,
        'division' => $request->has('division_id') 
                     ? Division::find($request->division_id)
                     : null
    ]);

    $filename = 'sorties_';
    $filename .= $request->date ? $request->date : '';
    $filename .= $request->has('division_id') ? '_division_'.$request->division_id : '';
    $filename .= '.pdf';

    return $pdf->download($filename);
}


public function update(Request $request, Sortie $sortie)
{
    $validated = $request->validate([
        'quantite' => 'required|integer|min:1',
        'motif' => 'required|string|max:255',
        'date_sortie' => 'required|date'
    ]);

    // Calcul de la différence de quantité
    $difference = $sortie->quantite - $request->quantite;
    
    // Mise à jour du stock de l'article
    $article = $sortie->article;
    $article->quantite += $difference;
    $article->save();

    // Mise à jour de la sortie
    $sortie->update($validated);

    return redirect()->route('sorties.index')
                   ->with('success', 'Sortie modifiée avec succès');
}

public function destroy(Sortie $sortie)
{
    // Restitution du stock
    $article = $sortie->article;
    $article->quantite += $sortie->quantite;
    $article->save();

    $sortie->delete();

    return redirect()->route('sorties.index')
                   ->with('success', 'Sortie supprimée avec succès');
}
}