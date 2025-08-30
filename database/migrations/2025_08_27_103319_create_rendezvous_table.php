<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('rendezvous', function (Blueprint $table) {
    $table->id();
    $table->foreignId('client_id')->constrained()->onDelete('cascade');
    $table->foreignId('animal_id')->nullable()->constrained('animaux')->onDelete('set null');
    $table->foreignId('veterinaire_id')->constrained('users')->onDelete('cascade');
    $table->dateTime('date');
    $table->string('status')->default('prévu');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};
