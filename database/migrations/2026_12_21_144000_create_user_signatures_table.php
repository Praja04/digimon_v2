<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_signatures')) {
            Schema::create('user_signatures', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
                $table->string('signature_path');
                $table->timestamps();
            });
        }

        // Pindahkan data signature lama di tabel users (jika ada) ke user_signatures
        if (Schema::hasColumn('users', 'signature')) {
            $existing = DB::table('users')
                ->whereNotNull('signature')
                ->where('signature', '!=', '')
                ->select('id', 'signature')
                ->get();

            foreach ($existing as $row) {
                DB::table('user_signatures')->updateOrInsert(
                    ['user_id' => $row->id],
                    ['signature_path' => $row->signature, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_signatures');
    }
};
