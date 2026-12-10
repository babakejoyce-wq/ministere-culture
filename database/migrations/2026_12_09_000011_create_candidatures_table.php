<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->string('nom_candidat');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('titre_projet');
            $table->text('description');
            $table->string('fichier')->nullable();
            $table->timestamp('date_depot')->useCurrent();
            $table->string('statut')->default('en_attente'); // en_attente | acceptee | refusee
            $table->foreignId('appel_projet_id')->constrained('appels_projets')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
