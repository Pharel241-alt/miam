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
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // crée une colonne "id"
            $table->string('nom_produit');
            $table->text('description')->nullable();
            $table->decimal('prix', 8, 2);

            // ✅ Lien vers la table "menu"
            $table->unsignedBigInteger('id_menu')->nullable();
            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu')
                ->onDelete('set null');

            // ✅ Lien vers la table "categories"
            $table->unsignedBigInteger('id_categorie')->nullable();
            $table->foreign('id_categorie')
                ->references('id_categorie')
                ->on('categories')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
