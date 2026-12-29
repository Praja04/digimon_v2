<?php

use App\Models\IdentitasRM;
use App\Models\User;
use App\Models\UserSignature;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('identitas_rm') || !Schema::hasColumn('identitas_rm', 'spv_approved_at')) {
            return;
        }

        // Prioritaskan akun SPV Mba Hesti jika ada, lalu fallback ke Supervisor yang memiliki TTD digital
        $spvUserIdsWithSig = UserSignature::pluck('user_id')->all();
        $spvUser = User::where('name', 'LIKE', '%Hesti%')->first()
            ?? User::where('role', 1)
                ->whereIn('id', $spvUserIdsWithSig)
                ->first()
            ?? User::where('role', 1)->first();

        if (!$spvUser) {
            return;
        }

        $legacyItems = IdentitasRM::with(['analisaLongTerm', 'transaksiAnalisa'])
            ->whereNull('spv_approved_at')
            ->where('created_at', '<', '2026-12-29 00:00:00')
            ->get();

        foreach ($legacyItems as $identitas) {
            $lt = $identitas->analisaLongTerm
                ->whereNotNull('disposisi')
                ->where('disposisi', '!=', '')
                ->where('status', '!=', 'draft')
                ->last();
            $tx = $identitas->transaksiAnalisa
                ->whereNotNull('disposisi')
                ->where('disposisi', '!=', '')
                ->where('status', '!=', 'draft')
                ->last();

            $disposisiAktif = $identitas->disposisi ?: ($lt?->disposisi ?: $tx?->disposisi);
            if (empty($disposisiAktif)) {
                continue;
            }

            $approvedAt = $lt?->updated_at ?? $tx?->updated_at ?? $identitas->updated_at ?? $identitas->created_at;

            $identitas->update([
                'spv_approved_by' => $spvUser->id,
                'spv_approved_at' => $approvedAt,
            ]);
        }
    }

    public function down(): void
    {
        // Tidak perlu rollback data approval historis
    }
};
