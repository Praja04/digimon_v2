<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('identitas_rm', function (Blueprint $table) {
            if (!Schema::hasColumn('identitas_rm', 'no_kontainer')) {
                $table->string('no_kontainer', 100)->nullable()->after('no_plat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('identitas_rm', function (Blueprint $table) {
            if (Schema::hasColumn('identitas_rm', 'no_kontainer')) {
                $table->dropColumn('no_kontainer');
            }
        });
    }
};
