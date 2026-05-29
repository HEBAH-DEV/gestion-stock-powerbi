<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    use HasFactory;

    protected $fillable = ['nom']; // nom de l’unité

    public function articles()
    {
        return $this->hasMany(Article::class);
    }



}
