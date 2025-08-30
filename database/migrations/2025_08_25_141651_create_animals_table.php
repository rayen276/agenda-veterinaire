<?php
// database/migrations/XXXX_XX_XX_XXXXXX_create_animals_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('espece', ['chien', 'chat', 'rongeur', 'oiseau', 'reptile', 'autre']);
            $table->string('race')->nullable();
            $table->date('date_naissance')->nullable();
            $table->enum('sexe', ['mâle', 'femelle', 'inconnu']);
            $table->text('informations_medicales')->nullable();
            
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};