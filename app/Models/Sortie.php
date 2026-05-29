<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sortie extends Model
{
    protected $fillable = [
        'division_id',
        'article_id',
        'categorie_id',
        'quantite',
        'motif',
        'date_sortie'
    ];
    protected $casts = [
    'date_sortie' => 'date'
];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class)->with('unite');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }
}