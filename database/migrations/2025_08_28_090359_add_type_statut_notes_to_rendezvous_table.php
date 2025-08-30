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
        Schema::table('rendezvous', function (Blueprint $table) {
            if (!Schema::hasColumn('rendezvous', 'type')) {
                $table->string('type')->default('consultation');
            }
            if (!Schema::hasColumn('rendezvous', 'statut')) {
                $table->string('statut')->default('à venir');
            }
            if (!Schema::hasColumn('rendezvous', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rendezvous', function (Blueprint $table) {
            if (Schema::hasColumn('rendezvous', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('rendezvous', 'statut')) {
                $table->dropColumn('statut');
            }
            if (Schema::hasColumn('rendezvous', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }
};
