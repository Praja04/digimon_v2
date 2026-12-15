<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $options = [
            'OK',
            'Normal',
            'Sesuai Standar',
            'Serbuk, Bersih, Kering',
            'Bersih',
            'Kering',
            'Lembab',
            'Gumpal',
            'Bongkahan',
            'Cair',
            'Kental',
            'Tidak Sesuai',
        ];

        foreach ($options as $idx => $opt) {
            DB::table('master_parameter_rms')->updateOrInsert(
                [
                    'kategori'     => 'fisik',
                    'nama_pilihan' => $opt,
                ],
                [
                    'jenis_bahan_id' => null,
                    'is_custom'      => false,
                    'urutan'         => $idx + 1,
                    'status'         => true,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('master_parameter_rms')->where('kategori', 'fisik')->delete();
    }
};
