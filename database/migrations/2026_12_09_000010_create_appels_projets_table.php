<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appels_projets', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description');
            $table->date('date_ouverture');
            $table->date('date_limite');
            $table->string('statut')->default('ouvert'); // ouvert | clos
            $table->foreignId('direction_id')->constrained('directions');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appels_projets');
    }
};
