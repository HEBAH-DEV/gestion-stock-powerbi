<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ⚠️ Ne pas recréer la table si elle existe déjà, on l'utilise seulement pour documenter
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('nom');
                $table->timestamps(); // created_at & updated_at
            });
        }
    }

    public function down(): void
    {
        // Attention : ne l'exécute que si tu es certain de vouloir supprimer la table
        Schema::dropIfExists('categories');
    }
};
