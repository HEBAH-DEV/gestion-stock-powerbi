<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateArticlesTableAddColumns extends Migration
{
    public function up()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('nom')->after('id'); // après id ou selon ta structure
            $table->string('unite')->after('nom');
            $table->integer('quantite')->default(0)->after('unite');
            $table->unsignedBigInteger('categorie_id')->after('quantite');

            // Si tu veux la clé étrangère, ajoute ça :
            $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['categorie_id']);
            $table->dropColumn(['nom', 'unite', 'quantite', 'categorie_id']);
        });
    }
}
