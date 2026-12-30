<?php

namespace App\Http\Controllers;

use App\Models\MasterFormRm;
use App\Models\MasterJenisBahan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class MasterFormRmController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterFormRm::with('jenisBahan')
                ->orderBy('jenis_bahan_id')
                ->orderByDesc('valid_from')
                ->orderByDesc('id');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('jenis_bahan_nama', function (MasterFormRm $item) {
                    return e($item->jenisBahan?->nama ?? '-');
                })
                ->editColumn('template_form', function (MasterFormRm $item) {
                    $labels = [
                        'gula'      => 'Gula',
                        'garam'     => 'Garam',
                        'skm'       => 'SKM',
                        'karamel'   => 'Karamel',
                        'gula_cair' => 'Gula Cair / HFCS / Glukosa',
                        'minor'     => 'MSG / ND / Premix',
                    ];
                    $t = $item->template_form;
                    return '<span class="badge bg-info-subtle text-info border border-info-subtle">' . e($labels[$t] ?? $t) . '</span>';
                })
                ->editColumn('no_form', function (MasterFormRm $item) {
                    return '<span class="font-monospace fw-semibold">' . e($item->no_form) . '</span>';
                })
                ->editColumn('valid_from', function (MasterFormRm $item) {
                    return $item->valid_from ? $item->valid_from->format('d-M-Y') : '-';
                })
                ->editColumn('terminated_at', function (MasterFormRm $item) {
                    if ($item->terminated_at) {
                        return '<span class="badge bg-warning-subtle text-dark border border-warning-subtle">' . $item->terminated_at->format('d-M-Y') . '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->editColumn('status', function (MasterFormRm $item) {
                    if ($item->status) {
                        return '<span class="badge bg-success"><i class="mdi mdi-check-circle-outline me-1"></i>Aktif</span>';
                    }
                    return '<span class="badge bg-secondary"><i class="mdi mdi-archive-outline me-1"></i>Terminated / Nonaktif</span>';
                })
                ->addColumn('action', function (MasterFormRm $item) {
                    $canDelete = $this->canDeleteMaster();
                    $deleteBtn = '';
                    if ($canDelete) {
                        $deleteBtn = '
                            <button type="button" class="btn btn-danger btn-sm btnDelete" data-id="' . $item->id . '" data-no="' . e($item->no_form) . '" title="Hapus">
                                <i class="mdi mdi-delete"></i>
                            </button>
                        ';
                    }
                    return '
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-warning btn-sm btnEdit" data-id="' . $item->id . '" title="Edit">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            ' . $deleteBtn . '
                        </div>
                    ';
                })
                ->rawColumns(['template_form', 'no_form', 'terminated_at', 'status', 'action'])
                ->make(true);
        }

        $jenisBahans = MasterJenisBahan::where('status', true)->orderBy('nama')->get();
        return view('master-data-rm.form-laporan.index', compact('jenisBahans'));
    }

    public function store(Request $request): JsonResponse
    {
        $id = $request->input('id');

        $validated = $request->validate([
            'jenis_bahan_id' => ['required', 'integer', 'exists:master_jenis_bahans,id'],
            'template_form'  => ['required', 'string', 'max:50'],
            'no_form'        => [
                'required',
                'string',
                'max:100',
                Rule::unique('master_form_rms', 'no_form')
                    ->where('jenis_bahan_id', $request->input('jenis_bahan_id'))
                    ->ignore($id),
            ],
            'header_form'    => ['required', 'string', 'max:255'],
            'valid_from'     => ['required', 'date'],
            'terminated_at'  => ['nullable', 'date', 'after_or_equal:valid_from'],
            'status'         => ['required', 'boolean'],
        ], [
            'jenis_bahan_id.required' => 'Jenis bahan wajib dipilih.',
            'template_form.required'  => 'Template form wajib dipilih.',
            'no_form.required'        => 'Nomor form wajib diisi.',
            'no_form.unique'          => 'Nomor form ini sudah terdaftar untuk jenis bahan tersebut.',
            'header_form.required'    => 'Header / judul form wajib diisi.',
            'valid_from.required'     => 'Tanggal mulai berlaku (Valid From) wajib diisi.',
            'terminated_at.after_or_equal' => 'Tanggal berakhir harus >= tanggal mulai berlaku.',
        ]);

        // Jika menambah revisi baru aktif & opsi auto-terminate dicentang:
        // otomatis akhiri (terminate) form lama milik jenis bahan ini di H-1 dari valid_from
        if (!$id && $request->boolean('auto_terminate_old', true) && $validated['status']) {
            $terminateDate = Carbon::parse($validated['valid_from'])->subDay()->toDateString();
            MasterFormRm::where('jenis_bahan_id', $validated['jenis_bahan_id'])
                ->where('status', true)
                ->update([
                    'terminated_at' => $terminateDate,
                    'status'        => false,
                ]);
        }

        MasterFormRm::updateOrCreate(['id' => $id], $validated);

        return response()->json([
            'status'  => true,
            'message' => $id ? 'Data form laporan berhasil diperbarui.' : 'Revisi form laporan baru berhasil disimpan.',
        ]);
    }

    public function edit($id): JsonResponse
    {
        $data = MasterFormRm::findOrFail($id);
        return response()->json([
            'status' => true,
            'data'   => [
                'id'             => $data->id,
                'jenis_bahan_id' => $data->jenis_bahan_id,
                'template_form'  => $data->template_form,
                'no_form'        => $data->no_form,
                'header_form'    => $data->header_form,
                'valid_from'     => $data->valid_from ? $data->valid_from->format('Y-m-d') : '',
                'terminated_at'  => $data->terminated_at ? $data->terminated_at->format('Y-m-d') : '',
                'status'         => (bool) $data->status,
            ],
        ]);
    }

    public function destroy($id): JsonResponse
    {
        if (!$this->canDeleteMaster()) {
            return response()->json([
                'status'  => false,
                'message' => 'Hanya role Supervisor ke atas yang berhak menghapus data master.',
            ], 403);
        }

        $data = MasterFormRm::findOrFail($id);
        $data->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Data form laporan berhasil dihapus.',
        ]);
    }
}
