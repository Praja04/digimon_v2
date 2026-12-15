<?php

namespace App\Http\Controllers;

use App\Models\PackagingIncoming;
use App\Models\PackagingSamplingCheck;
use Illuminate\Http\Request;

class PackagingSamplingCheckController extends Controller
{
    public function show(PackagingIncoming $packagingIncoming)
    {
        $check = $packagingIncoming->samplingCheck;

        return response()->json([
            'status' => 'success',
            'data'   => $check,
        ]);
    }

    public function storeMobil(Request $request, PackagingIncoming $packagingIncoming)
    {
        $fields = ['bersih', 'kering', 'benda_asing', 'berbau', 'cacat', 'segel'];

        $rules = [];
        foreach ($fields as $f) {
            $rules[$f] = 'required|in:yes,no';
            $rules["keterangan_{$f}"] = 'nullable|string|max:500';
        }
        $validated = $request->validate($rules);

        $payload = [
            'mobil_completed_at' => now(),
            'mobil_by'           => auth()->id(),
        ];

        foreach ($fields as $f) {
            $val = $validated[$f];
            $payload["mobil_{$f}"] = $val;
            $payload["mobil_ket_{$f}"] = ($val === 'no')
                ? trim((string) ($validated["keterangan_{$f}"] ?? '')) ?: null
                : null;
        }

        $check = PackagingSamplingCheck::updateOrCreate(
            ['packaging_incoming_id' => $packagingIncoming->id],
            $payload
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Sampling Kondisi Mobil berhasil disimpan.',
            'data'    => $check,
        ]);
    }

    public function storeDokumen(Request $request, PackagingIncoming $packagingIncoming)
    {
        $validated = $request->validate([
            'dok_coa'               => 'required|in:Ada,Tidak',
            'dok_surat_jalan'       => 'required|in:Ada,Tidak',
            'dok_packing_list'      => 'required|in:Ada,Tidak',
            'dok_identitas_kemasan' => 'required|in:Ada,Tidak',
            'dok_logo_halal'        => 'required|in:Ada,Tidak',
            'dok_matriks_bahan'     => 'required|in:Iya,Tidak',
        ]);

        $payload = array_merge($validated, [
            'dokumen_completed_at' => now(),
            'dokumen_by'           => auth()->id(),
        ]);

        $check = PackagingSamplingCheck::updateOrCreate(
            ['packaging_incoming_id' => $packagingIncoming->id],
            $payload
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Sampling Dokumen berhasil disimpan.',
            'data'    => $check,
        ]);
    }

    public function storeKemasan(Request $request, PackagingIncoming $packagingIncoming)
    {
        $fields = ['rusak', 'kotor', 'aroma', 'basah', 'campuran'];

        $rules = [];
        foreach ($fields as $f) {
            $rules[$f] = 'required|in:yes,no';
            $rules["qty_{$f}"] = 'nullable|numeric|min:0';
            $rules["ket_{$f}"] = 'nullable|string|max:500';
        }
        $validated = $request->validate($rules);

        $payload = [
            'kemasan_completed_at' => now(),
            'kemasan_by'           => auth()->id(),
        ];

        foreach ($fields as $f) {
            $val = $validated[$f];
            $payload["kem_{$f}"] = $val;
            if ($val === 'yes') {
                $qtyRaw = $validated["qty_{$f}"] ?? null;
                $payload["kem_qty_{$f}"] = ($qtyRaw !== null && $qtyRaw !== '') ? (float) $qtyRaw : null;
                $payload["kem_ket_{$f}"] = trim((string) ($validated["ket_{$f}"] ?? '')) ?: null;
            } else {
                $payload["kem_qty_{$f}"] = null;
                $payload["kem_ket_{$f}"] = null;
            }
        }

        $check = PackagingSamplingCheck::updateOrCreate(
            ['packaging_incoming_id' => $packagingIncoming->id],
            $payload
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Sampling Kemasan berhasil disimpan.',
            'data'    => $check,
        ]);
    }
}
