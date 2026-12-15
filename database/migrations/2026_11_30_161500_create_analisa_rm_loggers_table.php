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
        Schema::create('analisa_rm_loggers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_identitas')->constrained('identitas_rm')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_name', 100)->nullable();
            $table->string('user_role', 100)->nullable();
            $table->string('kategori', 50)->default('incoming');
            $table->string('action', 100)->default('Simpan Final Analisis');
            $table->string('disposisi', 50)->nullable();
            $table->string('group', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->json('parameter_summary')->nullable();
            $table->json('raw_details')->nullable();
            $table->timestamps();

            $table->index(['id_identitas', 'kategori']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analisa_rm_loggers');
    }
};
