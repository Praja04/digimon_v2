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
        if (Schema::hasTable('identitas_rm')) {
            Schema::table('identitas_rm', function (Blueprint $table) {
                if (!Schema::hasColumn('identitas_rm', 'exp_date')) {
                    $table->date('exp_date')->nullable()->after('lot_batch');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('identitas_rm')) {
            Schema::table('identitas_rm', function (Blueprint $table) {
                if (Schema::hasColumn('identitas_rm', 'exp_date')) {
                    $table->dropColumn('exp_date');
                }
            });
        }
    }
};
