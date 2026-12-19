<?php

namespace App\Http\Controllers\Sampling;

use App\Http\Controllers\Controller;
use App\Models\SamplingFisikKemasan;
use Illuminate\Http\Request;

class KemasanController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_identitas' => 'required|exists:identitas_rm,id',
            'kotor' => 'required',
            'rusak' => 'required',
            'sesuai_std' => 'required',
            'lain_lain' => 'nullable',
            'berair' => 'nullable',
            'basah' => 'nullable',
            'campuran' => 'nullable',
        ]);

        $validated['created_by'] = auth()->user()->id;

        $fields = ['kotor', 'rusak', 'sesuai_std', 'berair', 'basah', 'campuran', 'lain-lain'];
        foreach ($fields as $field) {
            if (!empty($validated[$field])) {
                if (preg_match('/^no,\s*karena\s+(.+)$/i', $validated[$field], $matches)) {
                    $validated[$field] = 'no';
                    $validated['keterangan_' . $field] = $matches[1];
                } else {
                    $validated['keterangan_' . $field] = null;
                }
            }
        }

        $existing = SamplingFisikKemasan::where('id_identitas', $validated['id_identitas'])->first();

        if ($existing) {
            $existing->update([
                'kotor'                 => $request->kotor,
                'keterangan_kotor'      => $request->keterangan_kotor,
                'berair'                => $request->berair,
                'keterangan_berair'     => $request->keterangan_berair,
                'basah'                 => $request->basah,
                'keterangan_basah'      => $request->keterangan_basah,
                'campuran'              => $request->campuran,
                'keterangan_campuran'   => $request->keterangan_campuran,
                'rusak'                 => $request->rusak,
                'keterangan_rusak'      => $request->keterangan_rusak,
                'sesuai_std'            => $request->sesuai_std,
                'keterangan_sesuai_std' => $request->keterangan_sesuai_std,
                'lain_lain'             => $request->lain_lain,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Sampling Kondisi Kemasan berhasil disimpan.'
            ], 200);
        }

        SamplingFisikKemasan::create([
            'id_identitas'          => $request->id_identitas,
            'kotor'                 => $request->kotor,
            'keterangan_kotor'      => $request->keterangan_kotor,
            'berair'                => $request->berair,
            'keterangan_berair'     => $request->keterangan_berair,
            'basah'                 => $request->basah,
            'keterangan_basah'      => $request->keterangan_basah,
            'campuran'              => $request->campuran,
            'keterangan_campuran'   => $request->keterangan_campuran,
            'rusak'                 => $request->rusak,
            'keterangan_rusak'      => $request->keterangan_rusak,
            'sesuai_std'            => $request->sesuai_std,
            'keterangan_sesuai_std' => $request->keterangan_sesuai_std,
            'lain_lain'             => $request->lain_lain,
            'created_by'            => auth()->id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Sampling Kondisi Kemasan berhasil disimpan.'
        ], 201);
    }

    public function update(Request $request)
    {
        $kemasan = SamplingFisikKemasan::with('identitas')->findOrFail($request->id);
        if ($kemasan->identitas->jenis_gula == 'Garam') {
            $request->validate([
                'kotor' => 'required',
                'berair' => 'required',
                'rusak' => 'required',
                'sesuai_std' => 'required',
                'lain_lain' => 'nullable',
                'basah' => 'required',
                'campuran' => 'required',
            ]);
        } else {
            $request->validate([
                'kotor' => 'required',
                'rusak' => 'required',
                'sesuai_std' => 'required',
                'lain_lain' => 'nullable',
                'berair' => 'nullable',
                'basah' => 'nullable',
                'campuran' => 'nullable',
            ]);
        }

        $kemasan->kotor = $request->kotor;
        $kemasan->keterangan_kotor = $request->kotor === 'yes' ? $request->keterangan_kotor : null;
        $kemasan->rusak = $request->rusak;
        $kemasan->keterangan_rusak = $request->rusak === 'yes' ? $request->keterangan_rusak : null;
        $kemasan->sesuai_std = $request->sesuai_std;
        $kemasan->keterangan_sesuai_std = $request->sesuai_std === 'no' ? $request->keterangan_sesuai_std : null;
        $kemasan->lain_lain = $request->lain_lain;
        $kemasan->berair = $request->berair;
        $kemasan->keterangan_berair = $request->berair === 'yes' ? $request->keterangan_berair : null;
        $kemasan->basah = $request->basah;
        $kemasan->keterangan_basah = $request->basah === 'yes' ? $request->keterangan_basah : null;
        $kemasan->campuran = $request->campuran;
        $kemasan->keterangan_campuran = $request->campuran === 'yes' ? $request->keterangan_campuran : null;
        $kemasan->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Sampling Kondisi Kemasan berhasil disimpan.'
        ], 201);
    }
}
