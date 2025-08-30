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
        Schema::create('dossier_medicals', function (Blueprint $table) {
             $table->id();
    $table->foreignId('client_id')->constrained()->onDelete('cascade'); // Client existant
    $table->foreignId('animal_id')->constrained()->onDelete('cascade'); // Animal du client
    $table->text('description')->nullable(); // détails médicaux
    $table->string('traitement')->nullable(); // traitement prescrit
    $table->date('date_consultation');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dossier_medicals');
    }
};
