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
        $table->unsignedBigInteger('collaborateur_id')->nullable(); // nullable si pas obligatoire
        $table->foreign('collaborateur_id')->references('id')->on('collaborateurs')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('rendezvous', function (Blueprint $table) {
        $table->dropForeign(['collaborateur_id']);
        $table->dropColumn('collaborateur_id');
    });
}

};
