<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;

class RecalculateStock extends Command
{
    protected $signature = 'stock:recalculate';
    protected $description = 'Recalcule les quantités de tous les articles basés sur leurs entrées';

    public function handle()
    {
        Article::all()->each->recalculerQuantite();
        $this->info('Stock recalculé pour tous les articles avec succès!');
    }
}