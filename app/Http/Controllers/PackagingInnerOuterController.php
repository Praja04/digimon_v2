<?php

namespace App\Http\Controllers;

use App\Models\PackagingIncoming;
use App\Models\PackagingInnerOuterSampling;
use App\Models\PackagingInnerOuterSamplingDraft;
use App\Models\SamplingStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Milon\Barcode\Facades\DNS2DFacade;

class PackagingInnerOuterController extends Controller
{
    public function index(Request $request): View
    {
        $query = PackagingIncoming::query()
            ->with([
                'jenisIncoming',
                'jenisMaterial',
                'supplier',
                'samplingStatus',
            ])
            ->whereHas(
                'jenisIncoming',
                function ($jenisQuery) {
                    $jenisQuery->whereIn(
                        'nama',
                        [
                            'Inner',
                            'Outer',
                            'Inner / Outer',
                            'Outers',
                        ]
                    );
                }
            )
            ->latest('tanggal_kedatangan')
            ->latest('id');

        if ($request->filled('search')) {
            $search = trim(
                $request->input('search')
            );

            $query->where(
                function ($incomingQuery) use ($search) {
                    $incomingQuery
                        ->where(
                            'no_spb',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'mid',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereHas(
                            'jenisMaterial',
                            function ($materialQuery) use (
                                $search
                            ) {
                                $materialQuery->where(
                                    'nama',
                                    'like',
                                    "%{$search}%"
                                );
                            }
                        );
                }
            );
        }

        if ($request->filled('jenis_incoming')) {
            $jenisIncoming =
                $request->input('jenis_incoming');

            $query->whereHas(
                'jenisIncoming',
                function ($jenisQuery) use (
                    $jenisIncoming
                ) {
                    if (
                        $jenisIncoming === 'Inner'
                    ) {
                        $jenisQuery->whereIn(
                            'nama',
                            [
                                'Inner',
                                'Inner / Outer',
                            ]
                        );

                        return;
                    }

                    if (
                        $jenisIncoming === 'Outer'
                    ) {
                        $jenisQuery->whereIn(
                            'nama',
                            [
                                'Outer',
                                'Outers',
                            ]
                        );
                    }
                }
            );
        }

        if ($request->filled('status')) {
            $status = $request->input('status');

            if (
                $status === 'Belum Sampling'
            ) {
                $query->where(
                    function ($statusQuery) {
                        $statusQuery
                            ->whereNull(
                                'sampling_status_id'
                            )
                            ->orWhereHas(
                                'samplingStatus',
                                function (
                                    $samplingQuery
                                ) {
                                    $samplingQuery
                                        ->where(
                                            'nama',
                                            'like',
                                            '%Belum%'
                                        );
                                }
                            );
                    }
                );
            } elseif ($status === 'Draft') {
                $query->whereHas(
                    'packagingInnerOuterSampling',
                    function ($samplingQuery) {
                        $samplingQuery->where(
                            'status_proses',
                            'draft'
                        );
                    }
                );
            } elseif (
                in_array(
                    $status,
                    [
                        'Diterima',
                        'Diterima Bersyarat',
                        'Ditolak',
                        'WIP',
                        'Release',
                        'Reject',
                        'Release Bersyarat',
                    ],
                    true
                )
            ) {
                $normalizedRekomendasi = match ($status) {
                    'Release' => 'Diterima',
                    'Release Bersyarat' => 'Diterima Bersyarat',
                    'Reject' => 'Ditolak',
                    default => $status,
                };

                $query->whereHas(
                    'packagingInnerOuterSampling',
                    function ($samplingQuery) use ($normalizedRekomendasi) {
                        $samplingQuery
                            ->where(
                                'rekomendasi',
                                $normalizedRekomendasi
                            )
                            ->where(
                                'status_proses',
                                '!=',
                                'draft'
                            );
                    }
                );
            } elseif (
                $status === 'Sudah Sampling'
            ) {
                $query->whereHas(
                    'samplingStatus',
                    function ($samplingQuery) {
                        $samplingQuery->where(
                            function ($nameQuery) {
                                $nameQuery
                                    ->where(
                                        'nama',
                                        'like',
                                        '%Sudah%'
                                    )
                                    ->orWhere(
                                        'nama',
                                        'like',
                                        '%Selesai%'
                                    );
                            }
                        );
                    }
                );
            }
        }

        $incomings = $query
            ->paginate(10)
            ->withQueryString();

        $samplingByIncoming =
            PackagingInnerOuterSampling::query()
                ->whereIn(
                    'packaging_incoming_id',
                    $incomings->pluck('id')
                )
                ->get()
                ->keyBy(
                    'packaging_incoming_id'
                );

        return view(
            'app.rmpm.inner-outer',
            compact(
                'incomings',
                'samplingByIncoming'
            )
        );
    }

    public function sampling(
        PackagingIncoming $packagingIncoming
    ): View {
        $packagingIncoming->load([
            'jenisIncoming',
            'jenisMaterial',
            'supplier',
            'uom',
            'samplingStatus',
        ]);

        $allowedJenis = [
            'Inner',
            'Outer',
            'Inner / Outer',
            'Outers',
        ];

        abort_unless(
            in_array(
                $packagingIncoming
                    ->jenisIncoming
                    ?->nama,
                $allowedJenis,
                true
            ),
            404,
            'Data incoming bukan kategori Inner atau Outer.'
        );

        $sampling =
            PackagingInnerOuterSampling::query()
                ->where(
                    'packaging_incoming_id',
                    $packagingIncoming->id
                )
                ->first();

        return view(
            'app.rmpm.inner-outer-sampling',
            compact(
                'packagingIncoming',
                'sampling'
            )
        );
    }

    public function storeSampling(
        Request $request,
        PackagingIncoming $packagingIncoming
    ): JsonResponse {
        $packagingIncoming->loadMissing([
            'jenisIncoming',
            'jenisMaterial',
        ]);

        $allowedJenis = [
            'Inner',
            'Outer',
            'Inner / Outer',
            'Outers',
        ];

        abort_unless(
            in_array(
                $packagingIncoming
                    ->jenisIncoming
                    ?->nama,
                $allowedJenis,
                true
            ),
            404,
            'Data incoming bukan kategori Inner atau Outer.'
        );

        $jenisIncomingName = strtolower(
            $packagingIncoming
                ->jenisIncoming
                ?->nama
            ?? ''
        );

        $jenisMaterialName = strtolower(
            $packagingIncoming
                ->jenisMaterial
                ?->nama
            ?? ''
        );

        $isOuter =
            (
                str_contains(
                    $jenisIncomingName,
                    'outer'
                )
                &&
                ! str_contains(
                    $jenisIncomingName,
                    'inner'
                )
            )
            ||
            str_contains(
                $jenisMaterialName,
                'outer'
            );

        $saveMode = $request->input(
            'save_mode',
            'final'
        );

        if (! in_array(
            $saveMode,
            ['draft', 'final'],
            true
        )) {
            $saveMode = 'final';
        }

        $isFinal =
            $saveMode === 'final';

        $request->merge([
            'jumlah_sampel' =>
                $packagingIncoming->jumlah_sampel,
        ]);

        if ($request->has('samples') && is_array($request->samples)) {
            $normalizedSamples = $request->samples;
            foreach ($normalizedSamples as &$s) {
                if (is_array($s)) {
                    foreach (['berat_gross', 'inside_core', 'lebar', 'thickness', 'bonding_strength', 'sealing_strength'] as $f) {
                        if (isset($s[$f]) && is_string($s[$f])) {
                            $s[$f] = str_replace(',', '.', trim($s[$f]));
                        }
                    }
                }
            }
            unset($s);
            $request->merge(['samples' => $normalizedSamples]);
        }

        $rules = [
            'save_mode' => [
                'required',
                'in:draft,final',
            ],

            'jumlah_sampel' => [
                $isFinal ? 'required' : 'nullable',
                'required',
                'integer',
                'min:1',
                'max:275',
            ],

            'no_batch' => [
                'nullable',
                'string',
                'max:100',
            ],

            'exp_date' => [
                'nullable',
                'date',
            ],

            'lot_sebelum' => [
                'nullable',
                'string',
                'max:100',
            ],

            'lot_setelah' => [
                'nullable',
                'string',
                'max:100',
            ],

            'samples' => [
                'nullable',
                'array',
            ],

            'samples.*.berat_gross' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.inside_core' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.lebar' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.pitch' => [
                'nullable',
                'string',
                'max:100',
            ],

            'samples.*.thickness' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.bonding_strength' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.sealing_strength' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'samples.*.laminasi' => [
                'nullable',
                'in:OK,NG',
            ],

            'samples.*.stability_test' => [
                'nullable',
                'in:OK,NG',
            ],

            'samples.*.barcode' => [
                'nullable',
                'string',
                'max:100',
            ],

            'barcode' => [
                'nullable',
                'string',
                'max:500',
            ],

            'qr_code' => [
                'nullable',
                'string',
                'max:500',
            ],

            'samples.*.design' => [
                'nullable',
                'in:OK,NG',
            ],

            'samples.*.warna' => [
                'nullable',
                'in:OK,NG',
            ],

            'samples.*.tulisan' => [
                'nullable',
                'in:OK,NG',
            ],

            'coa' => [
                'nullable',
                'in:Ada,Tidak Ada',
            ],

            'rekomendasi' => [
                $isFinal ? 'required' : 'nullable',
                'in:Diterima,Diterima Bersyarat,Ditolak',
            ],

            'konfirmasi_ketidaksesuaian' => [
                'nullable',
                'in:Ada,Tidak Ada',
            ],

            'jenis_ketidaksesuaian' => [
                'nullable',
                'array',
                'max:10',
            ],

            'jenis_ketidaksesuaian.*' => [
                'string',
                'distinct',
                'max:255',
            ],

            'jenis_ketidaksesuaian_lainnya' => [
                'nullable',
                'string',
                'max:255',
            ],

            'foto_pengecekan' => [
                'nullable',
                'array',
                'max:10',
            ],

            'foto_pengecekan.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],

            'foto_ketidaksesuaian' => [
                'nullable',
                'array',
                'max:10',
            ],

            'foto_ketidaksesuaian.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];

        $existingSampling = PackagingInnerOuterSampling::query()
            ->where('packaging_incoming_id', $packagingIncoming->id)
            ->first();

        /*
         * Data FINAL hanya boleh dikoreksi oleh Foreman.
         * Role lain tetap boleh membuat Draft/Final selama datanya belum Final.
         */
        $this->ensureFinalCanBeChanged(
            $existingSampling
        );

        $existingFotoPengecekan = collect(
            $existingSampling?->foto_pengecekan ?? []
        )->filter()->values()->all();

        $existingFotoKetidaksesuaian = collect(
            $existingSampling?->foto_ketidaksesuaian ?? []
        )->filter()->values()->all();

        $adaKetidaksesuaian =
            $request->input('konfirmasi_ketidaksesuaian') === 'Ada';

        if (! $adaKetidaksesuaian) {
            $request->merge([
                'konfirmasi_ketidaksesuaian' => 'Tidak Ada',
                'jenis_ketidaksesuaian' => [],
                'jenis_ketidaksesuaian_lainnya' => null,
            ]);
        }

        $validator = Validator::make(
            $request->all(),
            $rules,
            [
                'jumlah_sampel.required' =>
                    'Jumlah sampel wajib diisi.',

                'rekomendasi.required' =>
                    'Rekomendasi wajib dipilih.',

                'jenis_ketidaksesuaian.array' =>
                    'Jenis ketidaksesuaian harus berupa pilihan.',

                'foto_pengecekan.max' =>
                    'Foto pengecekan maksimal 10 foto.',

                'foto_ketidaksesuaian.max' =>
                    'Foto ketidaksesuaian maksimal 10 foto.',
            ]
        );

        $validator->after(
            function ($validator) use (
                $request,
                $isFinal,
                $adaKetidaksesuaian,
                $existingFotoPengecekan,
                $existingFotoKetidaksesuaian
            ) {
                $newFotoPengecekan = count(
                    $request->file('foto_pengecekan', [])
                );

                $newFotoKetidaksesuaian = count(
                    $request->file('foto_ketidaksesuaian', [])
                );

                if (
                    count($existingFotoPengecekan)
                    + $newFotoPengecekan
                    > 10
                ) {
                    $validator->errors()->add(
                        'foto_pengecekan',
                        'Total foto pengecekan maksimal 10 foto.'
                    );
                }

                if (
                    count($existingFotoKetidaksesuaian)
                    + $newFotoKetidaksesuaian
                    > 10
                ) {
                    $validator->errors()->add(
                        'foto_ketidaksesuaian',
                        'Total foto ketidaksesuaian maksimal 10 foto.'
                    );
                }

                if (! $isFinal) {
                    return;
                }

                if (
                    count($existingFotoPengecekan)
                    + $newFotoPengecekan
                    < 1
                ) {
                    $validator->errors()->add(
                        'foto_pengecekan',
                        'Foto pengecekan wajib minimal 1 foto.'
                    );
                }

                if (! $adaKetidaksesuaian) {
                    return;
                }

                $selectedJenis =
                    $request->input(
                        'jenis_ketidaksesuaian',
                        []
                    );

                $customJenis = trim(
                    (string) $request->input(
                        'jenis_ketidaksesuaian_lainnya',
                        ''
                    )
                );

                if (
                    count($selectedJenis) < 1
                    && $customJenis === ''
                ) {
                    $validator->errors()->add(
                        'jenis_ketidaksesuaian',
                        'Pilih minimal satu jenis ketidaksesuaian atau isi jenis lainnya.'
                    );
                }

                if (
                    in_array(
                        'Lainnya',
                        $selectedJenis,
                        true
                    )
                    && $customJenis === ''
                ) {
                    $validator->errors()->add(
                        'jenis_ketidaksesuaian_lainnya',
                        'Jenis ketidaksesuaian lainnya wajib diisi.'
                    );
                }

                if (
                    count($existingFotoKetidaksesuaian)
                    + $newFotoKetidaksesuaian
                    < 1
                ) {
                    $validator->errors()->add(
                        'foto_ketidaksesuaian',
                        'Foto ketidaksesuaian wajib minimal 1 foto.'
                    );
                }
            }
        );

        $validated = $validator->validate();

        $jenisKetidaksesuaian =
            array_values(
                array_filter(
                    $validated[
                        'jenis_ketidaksesuaian'
                    ] ?? [],
                    fn ($value) =>
                        $value !== 'Lainnya'
                )
            );

        $jenisKetidaksesuaianLainnya =
            trim(
                (string) (
                    $validated[
                        'jenis_ketidaksesuaian_lainnya'
                    ] ?? ''
                )
            );

        if (
            $jenisKetidaksesuaianLainnya !== ''
            && ! in_array(
                $jenisKetidaksesuaianLainnya,
                $jenisKetidaksesuaian,
                true
            )
        ) {
            $jenisKetidaksesuaian[] =
                $jenisKetidaksesuaianLainnya;
        }

        $sampling = DB::transaction(
            function () use (
                $request,
                $validated,
                $packagingIncoming,
                $isFinal,
                $jenisKetidaksesuaian
            ) {
                $sampling =
                    PackagingInnerOuterSampling::query()
                        ->firstOrNew([
                            'packaging_incoming_id' =>
                                $packagingIncoming->id,
                        ]);

                $fotoPengecekanPaths = collect(
                    $sampling->foto_pengecekan ?? []
                )->filter()->values()->all();

                $fotoKetidaksesuaianPaths = collect(
                    $sampling->foto_ketidaksesuaian ?? []
                )->filter()->values()->all();

                foreach (
                    $request->file('foto_pengecekan', [])
                    as $photo
                ) {
                    $fotoPengecekanPaths[] = $photo->store(
                        'packaging-inner-outer/pengecekan',
                        'public'
                    );
                }

                foreach (
                    $request->file('foto_ketidaksesuaian', [])
                    as $photo
                ) {
                    $fotoKetidaksesuaianPaths[] = $photo->store(
                        'packaging-inner-outer/ketidaksesuaian',
                        'public'
                    );
                }

                if (
                    ($validated['konfirmasi_ketidaksesuaian'] ?? 'Tidak Ada')
                    !== 'Ada'
                ) {
                    foreach ($fotoKetidaksesuaianPaths as $path) {
                        if (Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }
                    }

                    $fotoKetidaksesuaianPaths = [];
                }

                $barcode = $validated['barcode'] ?? null;
                $qrCode = $validated['qr_code'] ?? null;

                $hasilSampel = collect(
                    $validated['samples'] ?? []
                )
                    ->map(function ($sample, $index) use ($barcode, $qrCode) {
                        if ($index === 0) {
                            if (filled($barcode)) {
                                $sample['barcode'] = trim($barcode);
                            }
                            if (filled($qrCode)) {
                                $sample['qr_code'] = trim($qrCode);
                            }
                        }

                        return $sample;
                    })
                    ->values()
                    ->all();

                $sampling->fill([
                    'status_proses' =>
                        $isFinal
                            ? 'final'
                            : 'draft',

                    'jumlah_sampel' =>
                        $validated[
                            'jumlah_sampel'
                        ],

                    'no_batch' =>
                        $validated[
                            'no_batch'
                        ]
                        ?? null,

                    'exp_date' =>
                        $validated[
                            'exp_date'
                        ]
                        ?? null,

                    'lot_sebelum' =>
                        $validated[
                            'lot_sebelum'
                        ]
                        ?? null,

                    'lot_setelah' =>
                        $validated[
                            'lot_setelah'
                        ]
                        ?? null,

                    'hasil_sampel' =>
                        $hasilSampel,

                    'coa' =>
                        $validated['coa']
                        ?? null,

                    'rekomendasi' =>
                        $validated[
                            'rekomendasi'
                        ] ?? null,

                    'konfirmasi_ketidaksesuaian' =>
                        $validated[
                            'konfirmasi_ketidaksesuaian'
                        ]
                        ?? null,

                    'jenis_ketidaksesuaian' =>
                        $jenisKetidaksesuaian,

                    'foto_pengecekan' =>
                        $fotoPengecekanPaths,

                    'foto_ketidaksesuaian' =>
                        $fotoKetidaksesuaianPaths,

                    'keterangan' =>
                        $validated[
                            'keterangan'
                        ]
                        ?? null,

                    'updated_by' =>
                        auth()->id(),
                ]);

                if (! $sampling->exists) {
                    $sampling->created_by =
                        auth()->id();
                }

                $sampling->save();

                if (! $isFinal) {
                    if (! $request->boolean('is_auto_save')) {
                        $packagingIncoming->update(['waktu_sampling' => now()]);
                    }
                    return $sampling;
                }

                if (empty($packagingIncoming->waktu_sampling)) {
                    $packagingIncoming->update(['waktu_sampling' => now()]);
                }

                $sudahSamplingId =
                    SamplingStatus::query()
                        ->where(
                            function ($query) {
                                $query
                                    ->where(
                                        'nama',
                                        'like',
                                        '%Sudah Sampling%'
                                    )
                                    ->orWhere(
                                        'nama',
                                        'like',
                                        '%Selesai%'
                                    );
                            }
                        )
                        ->value('id');

                if ($sudahSamplingId) {
                    $packagingIncoming->update([
                        'sampling_status_id' =>
                            $sudahSamplingId,
                    ]);
                }

                PackagingInnerOuterSamplingDraft::query()
                    ->where(
                        'packaging_incoming_id',
                        $packagingIncoming->id
                    )
                    ->delete();

                return $sampling;
            }
        );

        return response()->json([
            'success' => true,

            'message' =>
                $isFinal
                    ? 'Data pemeriksaan Inner / Outer berhasil disimpan final.'
                    : 'Data pemeriksaan Inner / Outer berhasil disimpan sementara.',

            'data' => [
                'id' =>
                    $sampling->id,

                'packaging_incoming_id' =>
                    $sampling
                        ->packaging_incoming_id,
            ],

            'redirect_url' =>
                $isFinal
                    ? route(
                        'doc-pm.index',
                        ['id' => $packagingIncoming->id, 'type' => 'inner']
                    )
                    : route(
                        'rmpm.pm.inner-outer.sampling',
                        $packagingIncoming
                    ),
        ]);
    }


    public function resume(
        PackagingIncoming $packagingIncoming
    ) {
        return redirect()->route('doc-pm.index', [
            'id' => $packagingIncoming->id,
            'type' => 'inner',
        ]);
    }

    public function getQRCode(
        int $id
    ): JsonResponse {
        $packagingIncoming = PackagingIncoming::query()
            ->with([
                'jenisIncoming',
                'jenisMaterial',
                'supplier',
                'samplingStatus',
            ])
            ->findOrFail($id);

        $allowedJenis = [
            'Inner',
            'Outer',
            'Inner / Outer',
            'Outers',
        ];

        abort_unless(
            in_array(
                $packagingIncoming->jenisIncoming?->nama,
                $allowedJenis,
                true
            ),
            404,
            'Data incoming bukan kategori Inner atau Outer.'
        );

        $sampling = PackagingInnerOuterSampling::query()
            ->where(
                'packaging_incoming_id',
                $packagingIncoming->id
            )
            ->where(
                'status_proses',
                'final'
            )
            ->first();

        $qrText = $sampling
            ? route(
                'doc-pm.index',
                ['id' => $packagingIncoming->id, 'type' => 'inner']
            )
            : route(
                'rmpm.pm.inner-outer.sampling',
                $packagingIncoming
            );

        $qrCode = DNS2DFacade::getBarcodePNG(
            $qrText,
            'QRCODE'
        );

        $tanggal = optional(
            $sampling?->updated_at
                ?? $sampling?->created_at
                ?? $packagingIncoming->created_at
        )->format('Y-m-d')
            ?? now()->format('Y-m-d');

        $label =
            strtoupper(
                $packagingIncoming->jenisIncoming?->nama
                ?? 'INNER-OUTER'
            )
            . '/'
            . ($packagingIncoming->no_spb ?? '-')
            . '/'
            . $tanggal
            . '/'
            . $packagingIncoming->id;

        return response()->json([
            'status' => 'success',
            'qrCode' => $qrCode,
            'label' => $label,
            'url' => $qrText,
        ]);
    }

    private function isForeman(): bool
    {
        return auth()->check()
            && in_array(auth()->user()?->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true);
    }

    private function ensureFinalCanBeChanged(
        ?PackagingInnerOuterSampling $sampling
    ): void {
        if (
            $sampling?->status_proses === 'final'
            && ! $this->isForeman()
        ) {
            abort(
                403,
                'Data sampling yang sudah final hanya dapat dikoreksi oleh Foreman, Supervisor, atau Head Of Dapartement.'
            );
        }
    }

}