<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('resume');
            $table->text('texte');
            $table->string('image')->nullable(); // Mieux vaut nullable si pas d'image
            $table->string('media')->nullable();

            // $table->boolean("en_ligne"); // Suppression du doublon
            $table->boolean('est_actif')->default(false); // On garde celui utilisé dans le Controller

            $table->integer('nb_vues')->default(0);

            // Clés étrangères
            $table->foreignIdFor(\App\Models\User::class)->constrained()->onDelete('cascade');

            // Vérifie que ces modèles existent bien, sinon commente ces lignes pour l'instant
            $table->foreignIdFor(\App\Models\Rythme::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(\App\Models\Accessibilite::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(\App\Models\Conclusion::class)->constrained()->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles'); // CORRECTION : 'articles' avec un 's'
    }
};