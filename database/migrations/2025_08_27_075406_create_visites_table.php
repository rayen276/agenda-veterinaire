<?php
// database/migrations/XXXX_XX_XX_XXXXXX_create_visites_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type_soin', [
                'consultation générale', 'vaccination', 'chirurgie', 
                'urgence', 'analyse', 'dentisterie', 'dermatologie'
            ]);
            $table->text('notes')->nullable();
            $table->decimal('prix', 8, 2)->nullable();
            
            $table->foreignId('animal_id')->constrained()->onDelete('cascade');
            $table->foreignId('collaborateur_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};