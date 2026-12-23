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
        foreach (['analisa_garam_gulas', 'analisa_short_terms', 'analisa_long_terms'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'keterangan')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->text('keterangan')->nullable()->change();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['analisa_garam_gulas', 'analisa_short_terms', 'analisa_long_terms'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'keterangan')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('keterangan')->nullable()->change();
                });
            }
        }
    }
};
