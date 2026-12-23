<?php

namespace App\Http\Controllers;

use App\Models\MasterBagian;
use App\Models\MasterDepartemen;
use App\Models\MasterJabatan;
use Database\Seeders\MasterOrganisasiSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MasterOrganisasiController extends Controller
{
    public function index()
    {
        if (MasterDepartemen::count() === 0 && MasterJabatan::count() === 0) {
            (new MasterOrganisasiSeeder())->run();
        }

        $departemens = MasterDepartemen::withCount('bagians')->orderBy('nama')->get();
        $bagians = MasterBagian::with('departemen')->orderBy('nama')->get();
        $jabatans = MasterJabatan::orderBy('legacy_role_id')->orderBy('nama')->get();

        return view('app.master_organisasi.index', compact('departemens', 'bagians', 'jabatans'));
    }

    public function storeDepartemen(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $kode = strtoupper(trim((string) $request->input('kode')));
        $request->merge(['kode' => $kode]);

        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:master_departemens,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_departemens', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'kode.required' => 'Kode singkatan wajib diisi.',
            'kode.unique' => 'Kode departemen sudah digunakan.',
            'nama.required' => 'Nama departemen wajib diisi.',
        ]);

        $data = [
            'kode' => $validated['kode'],
            'nama' => trim($validated['nama']),
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'is_active' => $request->boolean('is_active', true),
        ];

        $item = $id
            ? tap(MasterDepartemen::findOrFail($id))->update($data)
            : MasterDepartemen::create($data);

        return response()->json([
            'status' => 'success',
            'message' => $id ? 'Departemen berhasil diperbarui.' : 'Departemen berhasil ditambahkan.',
            'data' => $item,
        ]);
    }

    public function destroyDepartemen(int $id): JsonResponse
    {
        $item = MasterDepartemen::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Departemen berhasil dihapus.',
        ]);
    }

    public function storeBagian(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $kode = strtoupper(trim((string) $request->input('kode')));
        $request->merge(['kode' => $kode]);

        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:master_bagians,id'],
            'departemen_id' => ['required', 'integer', 'exists:master_departemens,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_bagians', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'departemen_id.required' => 'Departemen induk wajib dipilih.',
            'kode.required' => 'Kode bagian wajib diisi.',
            'kode.unique' => 'Kode bagian sudah digunakan.',
            'nama.required' => 'Nama bagian wajib diisi.',
        ]);

        $data = [
            'departemen_id' => $validated['departemen_id'],
            'kode' => $validated['kode'],
            'nama' => trim($validated['nama']),
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'is_active' => $request->boolean('is_active', true),
        ];

        $item = $id
            ? tap(MasterBagian::findOrFail($id))->update($data)
            : MasterBagian::create($data);

        return response()->json([
            'status' => 'success',
            'message' => $id ? 'Bagian berhasil diperbarui.' : 'Bagian berhasil ditambahkan.',
            'data' => $item,
        ]);
    }

    public function destroyBagian(int $id): JsonResponse
    {
        $item = MasterBagian::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bagian berhasil dihapus.',
        ]);
    }

    public function storeJabatan(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $kode = strtoupper(trim((string) $request->input('kode')));
        $request->merge(['kode' => $kode]);

        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:master_jabatans,id'],
            'kode' => ['required', 'string', 'max:20', Rule::unique('master_jabatans', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'legacy_role_id' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'kode.required' => 'Kode jabatan wajib diisi.',
            'kode.unique' => 'Kode jabatan sudah digunakan.',
            'nama.required' => 'Nama jabatan wajib diisi.',
        ]);

        $data = [
            'kode' => $validated['kode'],
            'nama' => trim($validated['nama']),
            'legacy_role_id' => isset($validated['legacy_role_id']) && $validated['legacy_role_id'] !== '' ? trim($validated['legacy_role_id']) : null,
            'deskripsi' => isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'is_active' => $request->boolean('is_active', true),
        ];

        $item = $id
            ? tap(MasterJabatan::findOrFail($id))->update($data)
            : MasterJabatan::create($data);

        return response()->json([
            'status' => 'success',
            'message' => $id ? 'Jabatan berhasil diperbarui.' : 'Jabatan berhasil ditambahkan.',
            'data' => $item,
        ]);
    }

    public function destroyJabatan(int $id): JsonResponse
    {
        $item = MasterJabatan::findOrFail($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Jabatan berhasil dihapus.',
        ]);
    }
}
