<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajout des coordonnées de localisation du chauffeur
            // On suppose que la colonne is_online existe déjà
            $table->decimal('last_lat', 10, 7)->nullable()->after('is_online');
            $table->decimal('last_lng', 10, 7)->nullable()->after('last_lat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_lat', 'last_lng']);
        });
    }
};
