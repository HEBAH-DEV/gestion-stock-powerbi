<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('cin')->unique(); // Numéro CIN
            $table->enum('role', ['admin', 'gestionnaire', 'magasinier'])->default('gestionnaire');
            $table->enum('status', ['actif', 'inactif'])->default('actif');
            $table->boolean('is_active')->default(true); // pour activer/désactiver l'utilisateur
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

