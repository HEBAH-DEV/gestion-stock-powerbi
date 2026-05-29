<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entree extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'fournisseur_id',
        'date_reception',
        'prix_unitaire',
        'quantite',
        'bon_commande',
        'bon_marche',
        'bon_inventaire',
        'motif',
    ];
    protected $casts = [
        'date_reception' => 'datetime',
    ];
    
    public function article() {
        return $this->belongsTo(Article::class);
    }

    public function fournisseur() {
        return $this->belongsTo(Fournisseur::class);
    }
}
