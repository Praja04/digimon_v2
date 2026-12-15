<?php

namespace App\Http\Controllers;

use App\Models\MasterParameterRm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MasterFisikRmController extends Controller
{
    /**
     * Master Data Fisik dapat dikelola penuh (Tambah, Edit, Aktif/Nonaktif, Hapus)
     * oleh Foreman, Supervisor, dan Head Of Dapartement / Dept Head.
     */
    private function canManageFisik(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        $role = auth()->user()->role;
        $rawRole = auth()->user()->getRawOriginal('role');

        return in_array($role, ['Foreman', 'Supervisor', 'Head Of Dapartement', 'Dept Head'], true)
            || (is_numeric($rawRole) && (int) $rawRole <= 2);
    }

    public function index(Request $request)
    {
        abort_unless($this->canManageFisik(), 403, 'Akses ditolak. Hanya Foreman ke atas yang berhak mengelola Master Data Fisik.');

        if ($request->ajax()) {
            $data = MasterParameterRm::query()
                ->where('kategori', 'fisik')
                ->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('nama_pilihan', function (MasterParameterRm $item) {
                    return '<span class="fw-medium text-dark">' . e($item->nama_pilihan) . '</span>';
                })
                ->editColumn('status', function (MasterParameterRm $item) {
                    if ($item->status) {
                        return '<span class="badge bg-success"><i class="mdi mdi-check-circle-outline me-1"></i>Aktif</span>';
                    }
                    return '<span class="badge bg-secondary"><i class="mdi mdi-close-circle-outline me-1"></i>Tidak Aktif</span>';
                })
                ->addColumn('action', function (MasterParameterRm $item) {
                    $canDelete = $this->canManageFisik();
                    $deleteBtn = '';
                    if ($canDelete) {
                        $deleteBtn = '
                            <button
                                type="button"
                                class="btn btn-danger btn-sm btnDelete"
                                data-id="' . $item->id . '"
                                data-nama="' . e($item->nama_pilihan) . '"
                                title="Hapus"
                            >
                                <i class="mdi mdi-delete"></i>
                            </button>
                        ';
                    }

                    return '
                        <div class="d-flex justify-content-center gap-1">
                            <button
                                type="button"
                                class="btn btn-warning btn-sm btnEdit"
                                data-id="' . $item->id . '"
                                title="Edit"
                            >
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            ' . $deleteBtn . '
                        </div>
                    ';
                })
                ->rawColumns(['nama_pilihan', 'status', 'action'])
                ->make(true);
        }

        return view('master-data-rm.fisik.index');
    }

    public function store(Request $request): JsonResponse
    {
        if (! $this->canManageFisik()) {
            return response()->json([
                'status'  => false,
                'message' => 'Hanya Foreman ke atas yang berhak mengelola data Master Fisik.',
            ], 403);
        }

        $id = $request->input('id');

        $validated = $request->validate([
            'nama_pilihan' => [
                'required',
                'string',
                'max:150',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'nama_pilihan.required' => 'Nama pilihan fisik wajib diisi.',
            'status.required'       => 'Status wajib dipilih.',
        ]);

        $validated['kategori'] = 'fisik';
        $validated['jenis_bahan_id'] = null;
        $validated['is_custom'] = false;
        $validated['urutan'] = 0;

        MasterParameterRm::updateOrCreate(
            ['id' => $id],
            $validated
        );

        return response()->json([
            'status'  => true,
            'message' => $id ? 'Data fisik berhasil diperbarui.' : 'Data fisik berhasil ditambahkan.',
        ]);
    }

    public function edit($id): JsonResponse
    {
        if (! $this->canManageFisik()) {
            return response()->json([
                'status'  => false,
                'message' => 'Hanya Foreman ke atas yang berhak mengelola data Master Fisik.',
            ], 403);
        }

        $data = MasterParameterRm::where('kategori', 'fisik')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        if (! $this->canManageFisik()) {
            return response()->json([
                'status'  => false,
                'message' => 'Hanya Foreman ke atas yang berhak menghapus data Master Fisik.',
            ], 403);
        }

        try {
            $data = MasterParameterRm::where('kategori', 'fisik')->findOrFail($id);
            $data->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Data fisik berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }
}
