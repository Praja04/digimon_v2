<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('packaging_incomings', 'waktu_sampling')) {
            Schema::table('packaging_incomings', function (Blueprint $table) {
                $table->timestamp('waktu_sampling')->nullable()->after('jam_kedatangan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('packaging_incomings', 'waktu_sampling')) {
            Schema::table('packaging_incomings', function (Blueprint $table) {
                $table->dropColumn('waktu_sampling');
            });
        }
    }
};
