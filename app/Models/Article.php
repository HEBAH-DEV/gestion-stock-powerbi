<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'quantite', 'categorie_id', 'unite_id'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function unite()
    {
        return $this->belongsTo(Unite::class);
    }

    public function entrees()
    {
        return $this->hasMany(Entree::class);
    }

    public function recalculerQuantite()
    {
        $this->quantite = $this->entrees()->sum('quantite');
        $this->save();
        return $this;
    }
}



