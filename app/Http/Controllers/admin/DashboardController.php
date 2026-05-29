<?php

namespace App\Http\Controllers\admin;
use App\Models\Article;
use App\Models\Division;
use App\Models\Categorie;
use App\Http\Controllers\Controller;
class DashboardController extends Controller
{
public function index()
{
    return view('dashboard', [
        'articlesCount' => Article::count(),
        'divisionsCount' => Division::count(),
        'categoriesCount' => Categorie::count(),
    ]);
}
}