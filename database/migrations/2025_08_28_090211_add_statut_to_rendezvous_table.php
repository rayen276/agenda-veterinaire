<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('rendezvous', function (Blueprint $table) {
        $table->string('statut')->default('à venir'); // ou null si tu préfères
    });
}

public function down()
{
    Schema::table('rendezvous', function (Blueprint $table) {
        $table->dropColumn('statut');
    });
}

};
