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
        Schema::table('tenants', function (Blueprint $table) {
            $table->foreignId('db_node_id')->nullable()->constrained('db_nodes')->onDelete('set null');
            $table->boolean('is_existing_db')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('tenants', function (Blueprint $table) {
            // 1. Eliminar la llave foránea primero (Nombre de tabla + columna + 'foreign')
            $table->dropForeign(['db_node_id']);
            
            // 2. Eliminar las columnas
            $table->dropColumn(['db_node_id', 'is_existing_db']);
        });
    }
};
