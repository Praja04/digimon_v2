@extends('layouts.component.main')
@section('title', 'Detail Identitas')
@section('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #demo,
        #demo * {
            visibility: visible;
        }

        #demo {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
@php
$matCategory = $identitas->material_category;
$isKelapaTebu = ($matCategory === 'kelapa-tebu');
$isGaram = ($matCategory === 'garam');
$isBahanKering = ($matCategory === 'kering');
$isBahanCair = ($matCategory === 'cair');
$isGulaKristal = $isKelapaTebu;

$userRole = auth()->user()->role ?? '';
$userRoleNorm = strtolower(trim($userRole));
$isQcField = in_array($userRoleNorm, ['analis field', 'qc field'], true);
$isAnalisField = $isQcField;
$isAnalisLab = in_array($userRoleNorm, ['analis rm', 'analis kimia', 'analis mikro', 'foreman'], true);
$isSupervisor = in_array($userRoleNorm, ['supervisor', 'head of dapartement', 'head of department', 'dept head'], true);
@endphp
<div class="page-content">
    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">@yield('title')</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Menu</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('rmpm.index') }}">RMPM</a></li>
                            <li class="breadcrumb-item active">@yield('title')</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <a href="{{ route('rmpm.rm', ['open' => 'data']) }}" class="btn btn-light">
                                <i class="ri-arrow-left-line align-bottom me-1"></i> Kembali
                            </a>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#samplingModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Sampling
                                </button>

                                {{-- Tombol Konfirmasi Berdasarkan Otoritas Role (Terpisah 1 & ke-2 Opsional) --}}
                                @if (($isQcField || $isSupervisor) && empty($konfirmasi?->waktu_kedatangan))
                                <button type="button" class="btn btn-warning" id="btnBukaModalKonfirmasiSampling" title="Konfirmasi Jam Sampling 1 / Awal (QC Field)">
                                    <i class="ri-time-line align-bottom me-1"></i> Konfirmasi Sampling 1
                                </button>
                                @endif

                                @if (($isQcField || $isSupervisor) && empty($konfirmasi?->waktu_sampling_2))
                                <button type="button" class="btn btn-outline-warning" id="btnBukaModalKonfirmasiSampling2" title="Konfirmasi Jam Sampling ke-2: STA / Valve Akhir / Resampling (Opsional)">
                                    <i class="ri-time-line align-bottom me-1"></i> Konfirmasi Sampling ke-2
                                </button>
                                @endif

                                @if (($isAnalisLab || $isSupervisor) && empty($konfirmasi?->waktu_analisa))
                                <button type="button" class="btn btn-info text-white" id="btnBukaModalKonfirmasiAnalisa" title="Konfirmasi Jam Selesai Analisa 1 (Analis Lab)">
                                    <i class="ri-flask-line align-bottom me-1"></i> Konfirmasi Selesai Analisa 1
                                </button>
                                @endif

                                @if (($isAnalisLab || $isSupervisor) && empty($konfirmasi?->waktu_analisa_2))
                                <button type="button" class="btn btn-outline-info" id="btnBukaModalKonfirmasiAnalisa2" title="Konfirmasi Jam Selesai Analisa ke-2: STA / Akhir / Resampling (Opsional)">
                                    <i class="ri-flask-line align-bottom me-1"></i> Konfirmasi Selesai Analisa ke-2
                                </button>
                                @endif

                                @if ($isQcField)
                                    @if ($hasGrossWeightParam ?? false)
                                    <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-info" title="Akses Analis Field: Hanya input Gross Weight, parameter analisa lab read-only">
                                        <i class="ri-scales-3-line align-bottom me-1"></i> Update Analisa (Gross Weight)
                                    </a>
                                    @else
                                    <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-secondary" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu (Read-Only)">
                                        <i class="ri-eye-line align-bottom me-1"></i> Lihat Analisa (Read-Only)
                                    </a>
                                    @endif
                                @else
                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-info">
                                    <i class="ri-edit-line align-bottom me-1"></i> Update Analisa
                                </a>
                                @endif
                                @if ($isSupervisor)
                                <button type="button" class="btn btn-warning" id="btnOpenEditIdentitas" data-bs-toggle="modal" data-bs-target="#editIdentitasModal" title="Edit Data Identitas RM (No SPB, Tanggal & Jam Kedatangan, Plat, Jenis, Supplier, dll)">
                                    <i class="ri-edit-2-line align-bottom me-1"></i> Edit Identitas
                                </button>
                                @endif
                                <a href="{{ route('doc-rm.index', ['id' => $identitas->id, 'from' => 'show']) }}" class="btn btn-success" title="Buka Dokumen Laporan Kalkulasi RM">
                                    <i class="ri-file-excel-2-line align-bottom me-1"></i> Export Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Konfirmasi Jam Sampling & Jam Selesai Analisa --}}
        @php $konfirmasi = $konfirmasi ?? null; @endphp
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body py-3">
                        <div class="d-flex flex-wrap gap-4 align-items-center">
                            <strong class="text-muted"><i class="ri-time-line me-1"></i> Konfirmasi Waktu:</strong>

                            {{-- Status Jam Sampling 1 (Awal - QC Field) --}}
                            @if ($konfirmasi && $konfirmasi->waktu_kedatangan)
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success-subtle text-success fs-6">
                                    <i class="ri-time-line me-1"></i>
                                    Sampling 1 (Awal): {{ \Carbon\Carbon::parse($konfirmasi->waktu_kedatangan)->format('d M Y, H:i') }} WIB
                                </span>
                                @if ($konfirmasi->diterimaBy)
                                <small class="text-muted">
                                    <i class="ri-user-follow-line me-1"></i> QC Field: {{ $konfirmasi->diterimaBy->name }}
                                </small>
                                @endif
                            </div>
                            @else
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle fs-6">
                                    <i class="ri-time-line me-1"></i>
                                    Sampling 1 (Awal): Belum Dikonfirmasi
                                </span>
                                @if ($isQcField || $isSupervisor)
                                <a href="javascript:void(0)" class="text-warning small fw-semibold text-decoration-underline ms-1 btn-trigger-sampling" title="Konfirmasi Jam Sampling">
                                    <i class="ri-checkbox-circle-line"></i> Konfirmasi Sekarang
                                </a>
                                @endif
                            </div>
                            @endif

                            {{-- Status Jam Sampling ke-2 (STA / Akhir / Resampling - Opsional) --}}
                            @if ($konfirmasi && $konfirmasi->waktu_sampling_2)
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-teal-subtle text-success border border-success-subtle fs-6" style="background-color:#e6f9f3 !important; color:#0f766e !important;">
                                    <i class="ri-time-line me-1"></i>
                                    Sampling ke-2: {{ \Carbon\Carbon::parse($konfirmasi->waktu_sampling_2)->format('d M Y, H:i') }} WIB
                                </span>
                                @if ($konfirmasi->sampling2By)
                                <small class="text-muted">
                                    <i class="ri-user-follow-line me-1"></i> {{ $konfirmasi->sampling2By->name }}
                                </small>
                                @endif
                            </div>
                            @elseif ($konfirmasi && $konfirmasi->waktu_kedatangan && ($isQcField || $isSupervisor))
                            <div class="d-flex align-items-center gap-1">
                                <a href="javascript:void(0)" class="badge bg-light text-dark border text-decoration-none py-1.5 px-2 btn-trigger-sampling-2" title="Isi Jam Sampling ke-2 (STA / Valve Akhir / Resampling - Opsional)">
                                    <i class="ri-add-circle-line text-warning me-1"></i> Sampling ke-2 <span class="text-muted fw-normal">(Opsional)</span>
                                </a>
                            </div>
                            @endif

                            {{-- Status Jam Selesai Analisa 1 (Analis) --}}
                            @if ($konfirmasi && $konfirmasi->waktu_analisa)
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-info-subtle text-info fs-6">
                                    <i class="ri-flask-line me-1"></i>
                                    Selesai Analisa 1: {{ \Carbon\Carbon::parse($konfirmasi->waktu_analisa)->format('d M Y, H:i') }} WIB
                                </span>
                                @if ($konfirmasi->dianalisaBy)
                                <small class="text-muted">
                                    <i class="ri-user-star-line me-1"></i> Analis: {{ $konfirmasi->dianalisaBy->name }}
                                </small>
                                @endif
                            </div>
                            @else
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-secondary-subtle text-secondary border fs-6">
                                    <i class="ri-flask-line me-1"></i>
                                    Selesai Analisa 1: Belum Dikonfirmasi
                                </span>
                                @if ($isAnalisLab || $isSupervisor)
                                <a href="javascript:void(0)" class="text-info small fw-semibold text-decoration-underline ms-1 btn-trigger-analisa" title="Konfirmasi Jam Selesai Analisa">
                                    <i class="ri-checkbox-circle-line"></i> Konfirmasi Sekarang
                                </a>
                                @endif
                            </div>
                            @endif

                            {{-- Status Jam Selesai Analisa ke-2 (Opsional) --}}
                            @if ($konfirmasi && $konfirmasi->waktu_analisa_2)
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6">
                                    <i class="ri-flask-line me-1"></i>
                                    Selesai Analisa ke-2: {{ \Carbon\Carbon::parse($konfirmasi->waktu_analisa_2)->format('d M Y, H:i') }} WIB
                                </span>
                                @if ($konfirmasi->analisa2By)
                                <small class="text-muted">
                                    <i class="ri-user-star-line me-1"></i> {{ $konfirmasi->analisa2By->name }}
                                </small>
                                @endif
                            </div>
                            @elseif ($konfirmasi && $konfirmasi->waktu_analisa && ($isAnalisLab || $isSupervisor))
                            <div class="d-flex align-items-center gap-1">
                                <a href="javascript:void(0)" class="badge bg-light text-dark border text-decoration-none py-1.5 px-2 btn-trigger-analisa-2" title="Isi Jam Selesai Analisa ke-2 (Opsional)">
                                    <i class="ri-add-circle-line text-info me-1"></i> Selesai Analisa ke-2 <span class="text-muted fw-normal">(Opsional)</span>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Detail Card --}}
        <div class="row justify-content-center">
            <div class="col-xxl-12">
                <div class="card" id="demo">
                    <div class="row">

                        {{-- Header --}}
                        <div class="col-lg-12">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center gap-4">
                                        <img src="{{ asset('assets/images/icon-utility/kecap.png') }}" alt="Logo"
                                            height="100" class="rounded-2">
                                        <div>
                                            <h4 class="mb-0 fw-bold text-dark">{{ $identitas->jenis }}</h4>
                                            <small class="text-muted">{{ $identitas->asal_bahan }} ·
                                                {{ $identitas->no_spb }}</small>
                                        </div>
                                    </div>
                                    <div
                                        class="d-flex flex-column flex-sm-row justify-content-sm-end align-items-sm-center text-sm-end text-center mt-2">
                                        <div>
                                            <span class="badge bg-primary fs-6 fw-semibold mb-1 mb-sm-0">
                                                {{ \Carbon\Carbon::parse($identitas->tanggal_kedatangan)->format('d M Y') }}
                                            </span>
                                            <div class="text-muted fs-6 mt-1">
                                                {{ \Carbon\Carbon::parse($identitas->tanggal_kedatangan)->format('H:i') }}
                                                WIB
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-2 text-center">
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">Supplier</div>
                                            <div class="fw-semibold">{{ $identitas->supplier }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">Truck</div>
                                            <div class="fw-semibold">{{ $identitas->no_plat }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">Nomor Kontainer</div>
                                            <div class="fw-semibold">{{ $identitas->no_kontainer ?: '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">SPB</div>
                                            <div class="fw-semibold">{{ $identitas->no_spb }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">Jenis</div>
                                            <div class="fw-semibold">{{ $identitas->jenis }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg">
                                        <div class="border rounded p-2 bg-light">
                                            <div class="text-muted small">Exp. Date</div>
                                            <div class="fw-semibold">{{ $identitas->exp_date ? \Carbon\Carbon::parse($identitas->exp_date)->format('d/m/Y') : '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Info Tambahan & Disposisi --}}
                        <div class="col-lg-12">
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-lg-3 col-6">
                                        <p class="text-muted mb-2 text-uppercase fw-semibold">Nama Bahan</p>
                                        <h5 class="fs-14 mb-0">{{ $identitas->jenis }}</h5>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <p class="text-muted mb-2 text-uppercase fw-semibold">Jumlah Kedatangan</p>
                                        <h5 class="fs-14 mb-0">{{ $identitas->jumlah_kedatangan }} kg</h5>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <p class="text-muted mb-2 text-uppercase fw-semibold">Lot / Batch</p>
                                        <h5 class="fs-14 mb-0">{{ $identitas->lot_batch }}</h5>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <p class="text-muted mb-2 text-uppercase fw-semibold">Disposisi</p>
                                        @if ($isKelapaTebu)
                                        @php
                                        $incomingRecord = $analisa_sampel->firstWhere('kategori', 'incoming') ?? ($analisa_sampel->whereNull('kategori')->first());
                                        $disposisi_incoming = $incomingRecord->disposisi ?? null;
                                        $group_incoming = $incomingRecord->group ?? null;
                                        $staRecord = $analisa_sampel->firstWhere('kategori', 'sta');
                                        $disposisi_sta = $staRecord->disposisi ?? null;
                                        $group_sta = $staRecord->group ?? null;
                                        $latest_long = $analisa_long_term->first();
                                        $disposisi_long_term = $latest_long->disposisi ?? null;
                                        $group_long_term = $latest_long->group ?? null;
                                        @endphp
                                        <h6>
                                            Incoming : {{ $disposisi_incoming ?? 'Belum input' }}
                                            @if (!empty($group_incoming))
                                            <span class="badge bg-primary fs-7 ms-1">{{ $group_incoming }}</span>
                                            @endif
                                        </h6>
                                        <h6>
                                            STA : {{ $disposisi_sta ?? 'Belum input' }}
                                            @if (!empty($group_sta))
                                            <span class="badge bg-primary fs-7 ms-1">{{ $group_sta }}</span>
                                            @endif
                                        </h6>
                                        <h6>
                                            Long Term : {{ $disposisi_long_term ?? 'Belum input' }}
                                            @if (!empty($group_long_term))
                                            <span class="badge bg-primary fs-7 ms-1">{{ $group_long_term }}</span>
                                            @endif
                                        </h6>
                                        @else
                                        @php
                                        $firstSampel = $analisa_sampel->first();
                                        $disposisi_sampel = $firstSampel->disposisi ?? null;
                                        $group_sampel = $firstSampel->group ?? null;
                                        @endphp
                                        <h6>
                                            Disposisi : {{ $disposisi_sampel ?? 'Belum input' }}
                                            @if (!empty($group_sampel))
                                            <span class="badge bg-primary fs-7 ms-1">{{ $group_sampel }}</span>
                                            @endif
                                        </h6>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Keterangan Status --}}
                        <div class="col-12 mb-3">
                            <div class="alert alert-light border-0 shadow-sm">
                                <div class="d-flex flex-wrap align-items-center gap-4">
                                    <strong class="text-muted">Keterangan Status:</strong>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="ri-checkbox-circle-fill text-success fs-4 fw-bold"></i>
                                        <span class="text-muted fw-semibold">Baik / Tersedia / Sesuai</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="ri-close-circle-fill text-danger fs-4 fw-bold"></i>
                                        <span class="text-muted fw-semibold">Tidak Baik / Tidak Tersedia</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="ri-alert-fill text-warning fs-4 fw-bold"></i>
                                        <span class="text-muted fw-semibold">Bermasalah / Tidak Sesuai</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-semibold text-muted">Sample Kondisi Mobil</h5>
                                    @if ($data_mobil && in_array(auth()->user()->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true))
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModalMobil">
                                        <i class="ri-edit-box-line me-1"></i>Update
                                    </button>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    @if ($data_mobil)
                                    @php
                                    $mobilFields = [
                                    'bersih' => ['label_good' => 'Bersih', 'label_bad' => 'Tidak Bersih'],
                                    'kering' => ['label_good' => 'Kering', 'label_bad' => 'Tidak Kering'],
                                    'benda_asing' => ['label_good' => 'Tidak Ada Benda Asing', 'label_bad' => 'Ada Benda Asing'],
                                    'cacat' => ['label_good' => 'Tidak Cacat', 'label_bad' => 'Cacat / Bolong'],
                                    'segel' => ['label_good' => 'Segel', 'label_bad' => 'Tidak Disegel'],
                                    'berbau' => ['label_good' => 'Tidak Berbau', 'label_bad' => 'Berbau'],
                                    ];
                                    @endphp
                                    <div class="row g-2">
                                        @foreach ($mobilFields as $key => $cfg)
                                        @php
                                        $val = optional($data_mobil)->$key;
                                        $keterangan_key = 'keterangan_' . $key;
                                        $ketVal = optional($data_mobil)->$keterangan_key;
                                        @endphp
                                        <div class="col-6 col-md-4">
                                            <div class="d-flex {{ !empty($ketVal) ? 'align-items-start' : 'align-items-center' }} gap-2">
                                                @if ($val === null)
                                                <i class="ri-indeterminate-circle-fill text-secondary fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @elseif ($val === 'yes')
                                                <i class="ri-checkbox-circle-fill text-success fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @else
                                                <i class="ri-alert-fill text-warning fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-warning fw-semibold">{{ $cfg['label_bad'] }}</span>
                                                    @if (!empty($ketVal))
                                                    <div class="text-danger small fst-italic mt-1">
                                                        <i class="ri-error-warning-line"></i>
                                                        ({{ $ketVal }})
                                                    </div>
                                                    @endif
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">Belum ada data</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-semibold text-muted">Dokumen Pendukung</h5>
                                    @if ($data_dokumen && in_array(auth()->user()->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true))
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModalDokumen">
                                        <i class="ri-edit-box-line me-1"></i>Update
                                    </button>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    @if ($data_dokumen)
                                    <div class="row g-2">
                                        @foreach ([
                                        'coa' => 'CoA',
                                        'surat_jalan' => 'Surat Jalan Vendor',
                                        'packing_list' => 'Packing List',
                                        'identitas_kemasan' => 'Identitas Kemasan',
                                        'logo_halal' => 'Logo Halal',
                                        'kesesuaian_matriks_bahan' => 'Kesesuaian Matriks Bahan Baku',
                                        ] as $key => $label)
                                        @php $val = optional($data_dokumen)->$key; @endphp
                                        <div class="col-6 col-md-4">
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($val === 'yes')
                                                <i
                                                    class="ri-checkbox-circle-fill text-success fs-4 fw-bold"></i>
                                                @elseif ($val === 'no')
                                                <i
                                                    class="ri-close-circle-fill text-danger fs-4 fw-bold"></i>
                                                @else
                                                <i
                                                    class="ri-indeterminate-circle-fill text-secondary fs-4 fw-bold"></i>
                                                @endif
                                                <span
                                                    class="text-muted fw-semibold">{{ $label }}</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">Belum ada data</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-semibold text-muted">Sample Fisik Kemasan</h5>
                                    @if ($data_kemasan && in_array(auth()->user()->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true))
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModalKemasan">
                                        <i class="ri-edit-box-line me-1"></i>Update
                                    </button>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    @if ($data_kemasan)
                                    @php
                                    $kemasanFields =
                                    $isGaram
                                    ? [
                                    'kotor' => ['label_good' => 'Tidak Kotor', 'label_bad' => 'Kotor', 'type' => 'yes_bad'],
                                    'berair' => ['label_good' => 'Tidak Berair', 'label_bad' => 'Berair', 'type' => 'yes_bad'],
                                    'basah' => ['label_good' => 'Tidak Basah', 'label_bad' => 'Basah', 'type' => 'yes_bad'],
                                    'campuran' => ['label_good' => 'Tidak Ada Campuran', 'label_bad' => 'Campuran', 'type' => 'yes_bad'],
                                    'rusak' => ['label_good' => 'Tidak Rusak / Robek', 'label_bad' => 'Rusak / Robek', 'type' => 'yes_bad'],
                                    'sesuai_std' => ['label_good' => 'Sesuai STD', 'label_bad' => 'Tidak Sesuai STD', 'type' => 'yes_good'],
                                    ]
                                    : [
                                    'kotor' => ['label_good' => 'Tidak Kotor', 'label_bad' => 'Kotor', 'type' => 'yes_bad'],
                                    'rusak' => ['label_good' => 'Tidak Rusak / Sobek', 'label_bad' => 'Rusak / Sobek', 'type' => 'yes_bad'],
                                    'sesuai_std' => ['label_good' => 'Sesuai STD', 'label_bad' => 'Tidak Sesuai STD', 'type' => 'yes_good'],
                                    ];
                                    @endphp
                                    <div class="row g-2">
                                        @foreach ($kemasanFields as $key => $cfg)
                                        @php
                                        $val = optional($data_kemasan)->$key;
                                        $keterangan_key = 'keterangan_' . $key;
                                        @endphp
                                        <div class="col-6 col-md-4">
                                            <div
                                                class="d-flex {{ !empty(optional($data_kemasan)->$keterangan_key) ? 'align-items-start' : 'align-items-center' }} gap-2">
                                                @if ($val === null)
                                                <i class="ri-indeterminate-circle-fill text-secondary fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @elseif ($cfg['type'] === 'yes_good')
                                                @if ($val === 'yes')
                                                <i class="ri-checkbox-circle-fill text-success fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @else
                                                <i class="ri-close-circle-fill text-danger fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-danger fw-semibold">{{ $cfg['label_bad'] }}</span>
                                                    @if (!empty(optional($data_kemasan)->$keterangan_key))
                                                    @php $ketValKemasan = optional($data_kemasan)->$keterangan_key; @endphp
                                                    <div class="text-danger small fst-italic mt-1">
                                                        <i class="ri-error-warning-line"></i>
                                                        ({{ is_numeric($ketValKemasan) ? $ketValKemasan . ' Zak' : $ketValKemasan }})
                                                    </div>
                                                    @endif
                                                </div>
                                                @endif
                                                @else
                                                @if ($val === 'yes')
                                                <i class="ri-alert-fill text-warning fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-warning fw-semibold">{{ $cfg['label_bad'] }}</span>
                                                    @if (!empty(optional($data_kemasan)->$keterangan_key))
                                                    @php $ketValKemasan = optional($data_kemasan)->$keterangan_key; @endphp
                                                    <div class="text-warning small fst-italic mt-1">
                                                        <i class="ri-error-warning-line"></i>
                                                        ({{ is_numeric($ketValKemasan) ? $ketValKemasan . ' Zak' : $ketValKemasan }})
                                                    </div>
                                                    @endif
                                                </div>
                                                @else
                                                <i class="ri-checkbox-circle-fill text-success fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @endif
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach

                                        @if (!empty($data_kemasan->lain_lain))
                                        <div class="col-12 mt-2">
                                            <div
                                                class="d-flex {{ !empty(optional($data_kemasan)->$keterangan_key) ? 'align-items-start' : 'align-items-center' }} gap-2">
                                                <i class="ri-information-line text-info fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">Lain-lain</span>
                                                    <div class="text-muted small fst-italic mt-1">
                                                        {{ $data_kemasan->lain_lain }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">Belum ada data</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-semibold text-muted">Sample Fisik Raw</h5>
                                    @if ($data_raw && in_array(auth()->user()->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true))
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModalRaw">
                                        <i class="ri-edit-box-line me-1"></i>Update
                                    </button>
                                    @endif
                                </div>
                                <div class="card-body p-3">
                                    @if ($data_raw)
                                    @php
                                    $rawFields = [
                                    'sesuai_std' => ['label_good' => 'Fisik Sesuai Standar', 'label_bad' => 'Fisik Tidak Sesuai Standar'],
                                    'warna' => ['label_good' => 'Warna Sesuai Standar', 'label_bad' => 'Warna Tidak Sesuai Standar'],
                                    'aroma' => ['label_good' => 'Aroma Sesuai Standar', 'label_bad' => 'Aroma Tidak Sesuai Standar'],
                                    ];
                                    @endphp
                                    <div class="row g-2">
                                        @foreach ($rawFields as $key => $cfg)
                                        @php
                                        $val = optional($data_raw)->$key;
                                        $keterangan_key = 'keterangan_' . $key;
                                        $ketValRaw = optional($data_raw)->$keterangan_key;
                                        @endphp
                                        <div class="col-6 col-md-4">
                                            <div
                                                class="d-flex {{ !empty($ketValRaw) ? 'align-items-start' : 'align-items-center' }} gap-2">
                                                @if ($val === null)
                                                <i class="ri-indeterminate-circle-fill text-secondary fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @elseif ($val === 'yes')
                                                <i class="ri-checkbox-circle-fill text-success fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $cfg['label_good'] }}</span>
                                                </div>
                                                @else
                                                <i class="ri-alert-fill text-warning fs-4 fw-bold mt-1"></i>
                                                <div>
                                                    <span class="text-warning fw-semibold">{{ $cfg['label_bad'] }}</span>
                                                    @if (!empty($ketValRaw))
                                                    <div class="text-warning small fst-italic mt-1">
                                                        <i class="ri-error-warning-line"></i>
                                                        ({{ is_numeric($ketValRaw) ? $ketValRaw . ' Zak' : $ketValRaw }})
                                                    </div>
                                                    @endif
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-center text-muted mb-0">Belum ada data</p>
                                    @endif
                                </div>
                            </div>

                            {{-- ── TABEL ANALISA ── --}}
                            @php
                            $displayFields = !empty($dynamicFields) ? $dynamicFields : [
                            ['name' => 'brix', 'label' => 'Brix', 'type' => 'number', 'unit' => ''],
                            ['name' => 'ph', 'label' => 'pH', 'type' => 'number', 'unit' => ''],
                            ['name' => 'kotoran', 'label' => 'Kotoran', 'type' => 'number', 'unit' => '%'],
                            ['name' => 'ka', 'label' => 'KA (%)', 'type' => 'number', 'unit' => '%'],
                            ['name' => 'organo', 'label' => 'Organo', 'type' => 'organo-select', 'unit' => ''],
                            ['name' => 'warna', 'label' => 'Warna', 'type' => 'dropdown', 'unit' => ''],
                            ['name' => 'aroma', 'label' => 'Aroma', 'type' => 'dropdown', 'unit' => ''],
                            ];
                            @endphp

                            @if ($isGulaKristal)

                            {{-- Unified Short Term Analysis: Incoming, STA, Monitoring --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    @php
                                    $groupedShort = $analisa_short_term->groupBy(function($item) {
                                    return $item->kategori ?: 'incoming';
                                    });
                                    @endphp
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-flask-line text-primary me-1"></i> Hasil Analisa (Incoming, STA & Monitoring)
                                        </h5>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            @if ($groupedShort->has('incoming'))
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-7 py-1 px-2">
                                                <i class="ri-inbox-archive-line me-1"></i> Incoming: {{ $groupedShort['incoming']->count() }} Sampel
                                            </span>
                                            @endif
                                            @if ($groupedShort->has('sta'))
                                            <span class="badge bg-info-subtle text-info border border-info-subtle fs-7 py-1 px-2">
                                                <i class="ri-flashlight-line me-1"></i> STA: {{ $groupedShort['sta']->count() }} Sampel
                                            </span>
                                            @endif
                                            @if ($groupedShort->has('monitoring'))
                                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-7 py-1 px-2">
                                                <i class="ri-line-chart-line me-1"></i> Monitoring: {{ $groupedShort['monitoring']->count() }} Sampel
                                            </span>
                                            @endif
                                            @if ($groupedShort->isEmpty())
                                            <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2">
                                                0 Sampel
                                            </span>
                                            @endif
                                            @if ($isAnalisField)
                                                @if ($hasGrossWeightParam ?? false)
                                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Akses Analis Field: Input Gross Weight">
                                                    <i class="ri-scales-3-line me-1"></i> Update Gross Weight
                                                </a>
                                                @else
                                                <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu">
                                                    <i class="ri-eye-line me-1"></i> Read-Only
                                                </span>
                                                @endif
                                            @else
                                            <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="ri-edit-box-line me-1"></i> Update Analisa
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="4%" class="text-center">#</th>
                                                        <th width="10%">Kategori</th>
                                                        @foreach ($displayFields as $f)
                                                        <th>{{ $f['label'] }}</th>
                                                        @endforeach
                                                        <th>Disposisi</th>
                                                        <th>Group</th>
                                                        <th>Status</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_short_term as $short)
                                                    @php
                                                    $kat = $short->kategori ?: 'incoming';
                                                    $katBadgeClass = match($kat) {
                                                    'sta' => 'bg-info text-white',
                                                    'monitoring' => 'bg-success text-white',
                                                    default => 'bg-primary text-white',
                                                    };
                                                    $katIcon = match($kat) {
                                                    'sta' => 'ri-flashlight-line',
                                                    'monitoring' => 'ri-line-chart-line',
                                                    default => 'ri-inbox-archive-line',
                                                    };
                                                    $katLabel = match($kat) {
                                                    'sta' => 'STA',
                                                    'monitoring' => 'Monitoring',
                                                    default => 'Incoming',
                                                    };
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                                        <td>
                                                            <span class="badge {{ $katBadgeClass }} px-2 py-1">
                                                                <i class="{{ $katIcon }} me-1"></i>{{ $katLabel }}
                                                            </span>
                                                        </td>
                                                        @foreach ($displayFields as $f)
                                                        @php $colVal = $short->{$f['name']} ?? null; @endphp
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            @if (!empty($colVal))
                                                            <span class="badge {{ in_array(strtoupper($colVal), ['OK', 'SESUAI', 'NORMAL']) ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $colVal }}
                                                            </span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        <td class="{{ in_array($f['name'], ['brix', 'ph', 'kotoran', 'ka', '%ka', '%nacl', 'gross_weight']) ? 'text-primary' : '' }}">
                                                            @if ($colVal !== null && is_numeric($colVal))
                                                            {{ number_format((float)$colVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            {{ $colVal ?? '-' }}
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td>{{ $colVal ?? '-' }}</td>
                                                        @endif
                                                        @endforeach
                                                        <td>
                                                            @if ($short->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $short->disposisi }}</span>
                                                            @elseif ($short->disposisi === 'Release Bersyarat' || $short->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $short->disposisi }}</span>
                                                            @elseif ($short->disposisi === 'Reject')
                                                            <span class="badge bg-danger">{{ $short->disposisi }}</span>
                                                            @else
                                                            <span class="badge bg-secondary">{{ $short->disposisi ?? '-' }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($short->group))
                                                            <span class="badge bg-primary fs-7">{{ $short->group }}</span>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                            $isRowDraft = (($short->status ?? '') === 'draft' || empty($short->disposisi) || $short->disposisi === '-');
                                                            @endphp
                                                            @if ($isRowDraft)
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-content-save-edit-outline me-1"></i> Draft
                                                            </span>
                                                            @if (!empty($short->created_by_name))
                                                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                                                oleh <strong>{{ $short->created_by_name }}</strong>{{ !empty($short->created_by_role) ? ' (' . $short->created_by_role . ')' : '' }}
                                                            </div>
                                                            @endif
                                                            @else
                                                            <span class="badge bg-success-subtle text-success">
                                                                <i class="ri-checkbox-circle-line me-1"></i> Final
                                                            </span>
                                                            @endif
                                                        </td>
                                                        <td><small class="text-muted">{{ $short->keterangan ?? '-' }}</small></td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="{{ count($displayFields) + 6 }}" class="text-center text-muted py-4">
                                                            <i class="ri-inbox-line fs-3 d-block mb-1 text-muted"></i>
                                                            Belum ada data analisa (Incoming, STA, atau Monitoring)
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                    @if ($analisa_short_term->isNotEmpty())
                                                    @php
                                                    $monitoringSamples = $analisa_short_term->filter(fn($item) => strtolower($item->kategori ?? '') === 'monitoring');
                                                    $shortTermSamples = $analisa_short_term->filter(fn($item) => strtolower($item->kategori ?? '') !== 'monitoring');

                                                    $hasMonitoring = $monitoringSamples->isNotEmpty();
                                                    $hasShortTerm = $shortTermSamples->isNotEmpty();

                                                    // Jika sudah ada monitoring (long term) dan short term: kalkulasi gabungan seluruh sampel
                                                    // Jika baru short term saja: kalkulasi sampel short term
                                                    // Jika hanya monitoring: kalkulasi monitoring
                                                    if ($hasMonitoring && $hasShortTerm) {
                                                    $calcItems = $analisa_short_term;
                                                    $avgLabel = 'AVERAGE (STR & LONG TERM)';
                                                    $avgTooltip = 'Rata-rata Gabungan Short Term & Long Term (Monitoring) - Total: ' . $calcItems->count() . ' Sampel';
                                                    } elseif ($hasMonitoring) {
                                                    $calcItems = $monitoringSamples;
                                                    $avgLabel = 'AVERAGE (LONG TERM)';
                                                    $avgTooltip = 'Rata-rata Long Term (Monitoring) - ' . $calcItems->count() . ' Sampel';
                                                    } else {
                                                    $calcItems = $shortTermSamples->isNotEmpty() ? $shortTermSamples : $analisa_short_term;
                                                    $avgLabel = 'AVERAGE (STR)';
                                                    $avgTooltip = 'Rata-rata Short Term - ' . $calcItems->count() . ' Sampel';
                                                    }

                                                    $avgBrix = $calcItems->pluck('brix')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                    $avgPh = $calcItems->pluck('ph')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                    $avgKotoran = $calcItems->pluck('kotoran')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                    $avgKa = $calcItems->pluck('ka')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                    $totalOrgano = $calcItems->whereNotNull('organo')->count();
                                                    $organoCounts = [];
                                                    foreach ($calcItems as $cItem) {
                                                    $val = trim($cItem->organo ?? '');
                                                    if ($val !== '') {
                                                    $cat = $val;
                                                    if (stripos($val, 'Lain-lain') === 0) $cat = 'Lain-lain';
                                                    elseif (stripos($val, 'Campuran') === 0) $cat = 'Campuran';
                                                    elseif (in_array(strtoupper($val), ['OK', 'SESUAI', 'NORMAL'])) $cat = 'OK';
                                                    $organoCounts[$cat] = ($organoCounts[$cat] ?? 0) + 1;
                                                    }
                                                    }
                                                    @endphp
                                                <tfoot class="table-light border-top">
                                                    <tr class="fw-bold bg-light">
                                                        <td class="text-center">-</td>
                                                        <td>
                                                            <span class="badge bg-primary px-2 py-1" title="{{ $avgTooltip }}">
                                                                {{ $avgLabel }}
                                                            </span>
                                                        </td>
                                                        @foreach ($displayFields as $f)
                                                        @if ($f['name'] === 'brix')
                                                        <td class="text-primary">{{ $avgBrix !== null ? number_format($avgBrix, 2, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'ph')
                                                        <td class="text-primary">{{ $avgPh !== null ? number_format($avgPh, 2, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'kotoran')
                                                        <td class="text-primary">{{ $avgKotoran !== null ? number_format($avgKotoran, 3, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'ka' || $f['name'] === '%ka')
                                                        <td class="text-primary">{{ $avgKa !== null ? number_format($avgKa, 2, ',', '.') . '%' : '-' }}</td>
                                                        @elseif ($f['name'] === 'organo')
                                                        <td>
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @forelse ($organoCounts as $cName => $cCnt)
                                                                @php
                                                                $pct = $totalOrgano > 0 ? round(($cCnt / $totalOrgano) * 100) : 0;
                                                                $isOk = ($cName === 'OK');
                                                                @endphp
                                                                <span class="badge {{ $isOk ? 'bg-success' : 'bg-warning text-dark' }} fs-8" title="{{ $cCnt }}/{{ $totalOrgano }} sampel">
                                                                    {{ $cName }}: {{ $pct }}%
                                                                </span>
                                                                @empty
                                                                <span class="text-muted small">-</span>
                                                                @endforelse
                                                            </div>
                                                        </td>
                                                        @elseif ($f['name'] === '%nacl')
                                                        @php $avgNaclVal = $calcItems->pluck('%nacl')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg(); @endphp
                                                        <td class="text-primary">{{ $avgNaclVal !== null ? number_format($avgNaclVal, 2, ',', '.') . '%' : '-' }}</td>
                                                        @elseif ($f['name'] === 'gross_weight')
                                                        @php $avgGwVal = $calcItems->pluck('gross_weight')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg(); @endphp
                                                        <td class="text-primary">{{ $avgGwVal !== null ? number_format($avgGwVal, 2, ',', '.') . ' kg' : '-' }}</td>
                                                        @elseif ($f['type'] === 'number')
                                                        @php
                                                        $numColVals = $calcItems->pluck($f['name'])->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v);
                                                        $avgCol = $numColVals->isNotEmpty() ? $numColVals->avg() : null;
                                                        @endphp
                                                        <td class="text-primary">
                                                            @if ($avgCol !== null)
                                                            {{ number_format((float)$avgCol, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td class="text-muted small">-</td>
                                                        @endif
                                                        @endforeach
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Long Term --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-microscope-line text-primary me-1"></i> Hasil Analisa Long Term
                                        </h5>
                                        <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-dark shadow-sm">
                                            <i class="ri-edit-box-line me-1"></i> Update Long Term
                                        </a>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th>Uji Kristal</th>
                                                        <th>Disposisi</th>
                                                        <th>Group</th>
                                                        <th>Lampiran Foto</th>
                                                        <th>Status</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_long_term as $long)
                                                    @php $photos = $long->photos; @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            @if ($long->uji_kristal === 'positif')
                                                            <span class="badge bg-danger-subtle text-danger fw-semibold">Positif</span>
                                                            @elseif ($long->uji_kristal === 'negatif')
                                                            <span class="badge bg-success-subtle text-success fw-semibold">Negatif</span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($long->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $long->disposisi }}</span>
                                                            @elseif ($long->disposisi === 'Release Bersyarat' || $long->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $long->disposisi }}</span>
                                                            @elseif ($long->disposisi === 'Reject')
                                                            <span class="badge bg-danger">{{ $long->disposisi }}</span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($long->group))
                                                            <span class="badge bg-primary fs-7">{{ $long->group }}</span>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($photos))
                                                            @php
                                                            $pUrls = array_map(function($p) { return asset('storage/uploads/attachment_analisa/' . $p); }, $photos);
                                                            @endphp
                                                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 btn-preview-photo"
                                                                data-photos='@json($pUrls)'
                                                                data-index="0"
                                                                data-title="Lampiran Kristal — Long Term">
                                                                <i class="mdi mdi-image-multiple-outline me-1"></i>
                                                                Lihat ({{ count($photos) }} Foto)
                                                            </button>
                                                            @else
                                                            <span class="text-muted small">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($long->status === 'draft')
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-content-save-edit-outline me-1"></i> Draft
                                                            </span>
                                                            @if ($long->user)
                                                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                                                oleh <strong>{{ $long->user->name }}</strong>{{ !empty($long->user->role) ? ' (' . $long->user->role . ')' : '' }}
                                                            </div>
                                                            @endif
                                                            @else
                                                            <span class="badge bg-success-subtle text-success">
                                                                <i class="ri-checkbox-circle-line me-1"></i> Final
                                                            </span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $long->keterangan ?? '-' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            Belum ada data long term
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- DATA LOGGER SISTEM: Riwayat Input Per Data Analisis --}}
                            @if ((isset($analisa_rm_loggers) && $analisa_rm_loggers->isNotEmpty()) || (isset($analisa_long_term_histories) && $analisa_long_term_histories->isNotEmpty()))
                            <div class="col-lg-12">
                                <div class="card shadow-sm border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h5 class="mb-0 fw-semibold text-dark">
                                                <i class="mdi mdi-database-eye-outline text-primary me-1"></i> Data Logger Sistem — Riwayat Input Analisis
                                            </h5>
                                            <small class="text-muted">
                                                Rekam historis seluruh akun yang melakukan input data analisis, waktu submit, dan rincian parameter.
                                            </small>
                                        </div>
                                        <span class="badge bg-primary fs-7">
                                            {{ isset($analisa_rm_loggers) && $analisa_rm_loggers->isNotEmpty() ? $analisa_rm_loggers->count() : $analisa_long_term_histories->count() }} Aktivitas
                                        </span>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light text-muted small text-uppercase">
                                                    <tr>
                                                        <th width="4%">#</th>
                                                        <th>Waktu Input</th>
                                                        <th>Akun / User</th>
                                                        <th>Kategori</th>
                                                        <th>Aksi Sistem</th>
                                                        <th>Disposisi & Group</th>
                                                        <th>Rincian Data yang Diinput</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (isset($analisa_rm_loggers) && $analisa_rm_loggers->isNotEmpty())
                                                    @foreach ($analisa_rm_loggers as $log)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            <div class="fw-semibold text-dark">
                                                                {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}
                                                            </div>
                                                            <small class="text-muted">
                                                                {{ \Carbon\Carbon::parse($log->created_at)->format('H:i') }} WIB
                                                            </small>
                                                        </td>
                                                        <td>
                                                            @php
                                                            $uName = $log->user_name ?? ($log->user?->name ?? 'User');
                                                            $uRole = $log->user_role ?? ($log->user?->role ?? '-');
                                                            $roleBadge = match(strtolower($uRole)) {
                                                            'foreman' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                                            'supervisor', 'head of dapartement' => 'bg-purple-subtle text-purple border border-purple-subtle',
                                                            'analis field' => 'bg-info-subtle text-info border border-info-subtle',
                                                            'analis rm', 'analis kimia', 'analis mikro' => 'bg-success-subtle text-success border border-success-subtle',
                                                            default => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                                            };
                                                            @endphp
                                                            <span class="fw-medium text-dark">{{ $uName }}</span>
                                                            <div>
                                                                <span class="badge {{ $roleBadge }}" style="font-size: 11px;">{{ $uRole }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @php
                                                            $kat = strtolower($log->kategori ?? 'incoming');
                                                            $katBadge = match($kat) {
                                                            'sta' => 'bg-info text-white',
                                                            'monitoring' => 'bg-success text-white',
                                                            'long-term' => 'bg-dark text-white',
                                                            default => 'bg-primary text-white',
                                                            };
                                                            $katLabel = match($kat) {
                                                            'sta' => 'STA',
                                                            'monitoring' => 'Monitoring',
                                                            'long-term' => 'Long Term',
                                                            default => 'Incoming',
                                                            };
                                                            @endphp
                                                            <span class="badge {{ $katBadge }} px-2 py-1">
                                                                {{ $katLabel }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if (stripos($log->action, 'final') !== false)
                                                            <span class="badge bg-success">
                                                                <i class="ri-checkbox-circle-line me-1"></i> {{ $log->action }}
                                                            </span>
                                                            @elseif (stripos($log->action, 'gross') !== false)
                                                            <span class="badge bg-info">
                                                                <i class="ri-scales-3-line me-1"></i> {{ $log->action }}
                                                            </span>
                                                            @elseif (stripos($log->action, 'disposisi') !== false)
                                                            <span class="badge bg-primary">
                                                                <i class="ri-edit-2-line me-1"></i> {{ $log->action }}
                                                            </span>
                                                            @else
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-content-save-edit-outline me-1"></i> {{ $log->action }}
                                                            </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($log->disposisi))
                                                            @php
                                                            $dispBadge = match($log->disposisi) {
                                                            'Release' => 'bg-success',
                                                            'Release Bersyarat', 'Diterima Bersyarat' => 'bg-warning text-dark',
                                                            'Reject' => 'bg-danger',
                                                            default => 'bg-secondary',
                                                            };
                                                            @endphp
                                                            <span class="badge {{ $dispBadge }}">{{ $log->disposisi }}</span>
                                                            @if (!empty($log->group))
                                                            <span class="badge bg-primary fs-8 ms-1">{{ $log->group }}</span>
                                                            @endif
                                                            @else
                                                            <span class="text-muted small">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php $pSummary = $log->parameter_summary; @endphp
                                                            @if (!empty($pSummary) && is_array($pSummary))
                                                            <div class="d-flex flex-wrap gap-1" style="max-width: 320px;">
                                                                @foreach ($pSummary as $paramName => $paramVal)
                                                                <span class="badge bg-light text-dark border small" title="{{ $paramName }}: {{ is_array($paramVal) ? implode(', ', $paramVal) : $paramVal }}">
                                                                    <strong>{{ $paramName }}:</strong> {{ is_array($paramVal) ? implode(', ', array_slice($paramVal, 0, 3)) : $paramVal }}
                                                                </span>
                                                                @endforeach
                                                            </div>
                                                            @else
                                                            <span class="text-muted small">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="small text-muted">{{ $log->keterangan ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @elseif (isset($analisa_long_term_histories) && $analisa_long_term_histories->isNotEmpty())
                                                    @foreach ($analisa_long_term_histories as $hist)
                                                    @php $hPhotos = $hist->photos; @endphp
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>
                                                            <div class="fw-semibold text-dark">
                                                                {{ \Carbon\Carbon::parse($hist->created_at)->format('d M Y') }}
                                                            </div>
                                                            <small class="text-muted">
                                                                {{ \Carbon\Carbon::parse($hist->created_at)->format('H:i') }} WIB
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <span class="fw-medium text-dark">{{ $hist->user->name ?? 'User' }}</span>
                                                            <div class="small text-muted">{{ $hist->user->role ?? '-' }}</div>
                                                        </td>
                                                        <td><span class="badge bg-dark px-2 py-1">Long Term</span></td>
                                                        <td>
                                                            @if ($hist->action === 'Simpan Sementara')
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-content-save-edit-outline me-1"></i> Draft
                                                            </span>
                                                            @elseif ($hist->action === 'Update Disposisi')
                                                            <span class="badge bg-info">
                                                                <i class="ri-edit-2-line me-1"></i> Update Disposisi
                                                            </span>
                                                            @else
                                                            <span class="badge bg-success">
                                                                <i class="ri-checkbox-circle-line me-1"></i> Simpan Final
                                                            </span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($hist->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $hist->disposisi }}</span>
                                                            @elseif ($hist->disposisi === 'Release Bersyarat' || $hist->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $hist->disposisi }}</span>
                                                            @elseif ($hist->disposisi === 'Reject')
                                                            <span class="badge bg-danger">{{ $hist->disposisi }}</span>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                            @if (!empty($hist->group))
                                                            <span class="badge bg-primary fs-8 ms-1">{{ $hist->group }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                                                <span class="badge bg-light text-dark border small">
                                                                    <strong>Uji Kristal:</strong> {{ $hist->uji_kristal ?? '-' }}
                                                                </span>
                                                                @if (!empty($hPhotos))
                                                                @php
                                                                $hUrls = array_map(function($p) { return asset('storage/uploads/attachment_analisa/' . $p); }, $hPhotos);
                                                                @endphp
                                                                <button type="button" class="btn btn-xs btn-outline-secondary ms-1 py-1 px-2 btn-preview-photo"
                                                                    style="font-size: 0.75rem;"
                                                                    data-photos='@json($hUrls)'
                                                                    data-index="0"
                                                                    data-title="Lampiran Kristal — Riwayat Analisa"
                                                                    title="Lihat Semua Foto">
                                                                    {{ count($hPhotos) }} Foto
                                                                </button>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="small text-muted">{{ $hist->keterangan ?? '-' }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @elseif ($isGaram)
                            {{-- Garam --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-flask-line text-primary me-1"></i> Hasil Analisa (Garam)
                                        </h5>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-7 py-1 px-2">
                                                Total: {{ $analisa_garam_gula->count() }} Sampel
                                            </span>
                                            @if ($analisa_garam_gula->first() && ($analisa_garam_gula->first()->status ?? '') === 'draft')
                                            <span class="badge bg-warning text-dark border border-warning-subtle fs-7 py-1 px-2">
                                                <i class="mdi mdi-file-document-edit-outline me-1"></i> Draft
                                            </span>
                                            @endif
                                            @if ($isAnalisField)
                                                @if ($hasGrossWeightParam ?? false)
                                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Akses Analis Field: Input Gross Weight">
                                                    <i class="ri-scales-3-line me-1"></i> Update Gross Weight
                                                </a>
                                                @else
                                                <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu">
                                                    <i class="ri-eye-line me-1"></i> Read-Only
                                                </span>
                                                @endif
                                            @else
                                            <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="ri-edit-box-line me-1"></i> Update Analisa
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="4%" class="text-center">#</th>
                                                        @foreach ($displayFields as $f)
                                                        <th>{{ $f['label'] }}</th>
                                                        @endforeach
                                                        <th>Disposisi</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_garam_gula as $gg)
                                                    <tr>
                                                        <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                                        @foreach ($displayFields as $f)
                                                        @php $colVal = $gg->{$f['name']} ?? null; @endphp
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            @if (!empty($colVal))
                                                            <span class="badge {{ in_array(strtoupper($colVal), ['OK', 'SESUAI', 'NORMAL']) ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $colVal }}
                                                            </span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        <td class="text-primary">
                                                            @if ($colVal !== null && is_numeric($colVal))
                                                            {{ number_format((float)$colVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            {{ $colVal ?? '-' }}
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td>{{ $colVal ?? '-' }}</td>
                                                        @endif
                                                        @endforeach
                                                        <td>
                                                            @if (($gg->status ?? '') === 'draft' || empty($gg->disposisi) || $gg->disposisi === '-')
                                                            <span class="badge bg-warning text-dark"><i class="mdi mdi-content-save-edit-outline me-1"></i>Draft</span>
                                                            @elseif ($gg->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $gg->disposisi }}</span>
                                                            @elseif ($gg->disposisi === 'Release Bersyarat' || $gg->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $gg->disposisi }}</span>
                                                            @else
                                                            <span class="badge bg-danger">{{ $gg->disposisi }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $gg->keterangan ?? '-' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="{{ count($displayFields) + 3 }}" class="text-center text-muted py-4">
                                                            Belum ada data analisa
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                                @if ($analisa_garam_gula->isNotEmpty())
                                                @php
                                                $avgKaGG = $analisa_garam_gula->pluck('%ka')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                $avgKotoranGG = $analisa_garam_gula->pluck('kotoran')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                $avgNaclGG = $analisa_garam_gula->pluck('%nacl')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                $avgWeightGG = $analisa_garam_gula->pluck('gross_weight')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg();
                                                $totalOrganoGG = $analisa_garam_gula->count();
                                                $organoCountsGG = [];
                                                foreach ($analisa_garam_gula as $item) {
                                                $val = trim($item->organo ?? '');
                                                if ($val !== '') {
                                                $cat = $val;
                                                if (stripos($val, 'Lain-lain') === 0) $cat = 'Lain-lain';
                                                elseif (stripos($val, 'Campuran') === 0) $cat = 'Campuran';
                                                elseif (in_array(strtoupper($val), ['OK', 'SESUAI', 'NORMAL'])) $cat = 'OK';
                                                $organoCountsGG[$cat] = ($organoCountsGG[$cat] ?? 0) + 1;
                                                }
                                                }
                                                @endphp
                                                <tfoot class="table-light">
                                                    <tr class="fw-bold">
                                                        <td class="text-center"><span class="badge bg-primary px-2 py-1">AVERAGE</span></td>
                                                        @foreach ($displayFields as $f)
                                                        @if ($f['name'] === 'brix')
                                                        @php $avgBrixGG = $analisa_garam_gula->pluck('brix')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg(); @endphp
                                                        <td class="text-primary">{{ $avgBrixGG !== null ? number_format($avgBrixGG, 2, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'ph')
                                                        @php $avgPhGG = $analisa_garam_gula->pluck('ph')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->avg(); @endphp
                                                        <td class="text-primary">{{ $avgPhGG !== null ? number_format($avgPhGG, 2, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'kotoran')
                                                        <td class="text-primary">{{ $avgKotoranGG !== null ? number_format($avgKotoranGG, 3, ',', '.') : '-' }}</td>
                                                        @elseif ($f['name'] === 'ka' || $f['name'] === '%ka')
                                                        <td class="text-primary">{{ $avgKaGG !== null ? number_format($avgKaGG, 2, ',', '.') . '%' : '-' }}</td>
                                                        @elseif ($f['name'] === 'organo')
                                                        <td>
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @forelse ($organoCountsGG as $cat => $cnt)
                                                                @php
                                                                $pct = $totalOrganoGG > 0 ? round(($cnt / $totalOrganoGG) * 100) : 0;
                                                                $isOk = ($cat === 'OK');
                                                                @endphp
                                                                <span class="badge {{ $isOk ? 'bg-success' : 'bg-warning text-dark' }} fs-8" title="{{ $cnt }}/{{ $totalOrganoGG }} sampel">
                                                                    {{ $cat }}: {{ $pct }}%
                                                                </span>
                                                                @empty
                                                                <span class="text-muted small">-</span>
                                                                @endforelse
                                                            </div>
                                                        </td>
                                                        @elseif ($f['name'] === '%nacl')
                                                        <td class="text-primary">{{ $avgNaclGG !== null ? number_format($avgNaclGG, 2, ',', '.') . '%' : '-' }}</td>
                                                        @elseif ($f['name'] === 'gross_weight')
                                                        <td class="text-primary">{{ $avgWeightGG !== null ? number_format($avgWeightGG, 2, ',', '.') . ' kg' : '-' }}</td>
                                                        @else
                                                        <td class="text-muted small">-</td>
                                                        @endif
                                                        @endforeach
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @elseif ($isBahanKering)
                            {{-- Bahan Kering (MSG, ND, Rafinasi) --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-archive-line text-primary me-1"></i> Hasil Analisa (Bahan Kering / {{ $identitas->jenis }})
                                        </h5>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-7 py-1 px-2">
                                                Total: {{ $analisa_bahan_kering->count() }} Sampel
                                            </span>
                                            @if ($analisa_bahan_kering->first() && ($analisa_bahan_kering->first()->status ?? '') === 'draft')
                                            <span class="badge bg-warning text-dark border border-warning-subtle fs-7 py-1 px-2">
                                                <i class="mdi mdi-file-document-edit-outline me-1"></i> Draft
                                            </span>
                                            @endif
                                            @if ($isAnalisField)
                                                @if ($hasGrossWeightParam ?? false)
                                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Akses Analis Field: Input Gross Weight">
                                                    <i class="ri-scales-3-line me-1"></i> Update Gross Weight
                                                </a>
                                                @else
                                                <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu">
                                                    <i class="ri-eye-line me-1"></i> Read-Only
                                                </span>
                                                @endif
                                            @else
                                            <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="ri-edit-box-line me-1"></i> Update Analisa
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="4%" class="text-center">#</th>
                                                        @foreach ($displayFields as $f)
                                                        <th>{{ $f['label'] }}</th>
                                                        @endforeach
                                                        <th>Disposisi</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_bahan_kering as $bk)
                                                    <tr>
                                                        <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                                        @foreach ($displayFields as $f)
                                                        @php $colVal = $bk->{$f['name']} ?? null; @endphp
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            @if (!empty($colVal))
                                                            <span class="badge {{ in_array(strtoupper($colVal), ['OK', 'SESUAI', 'NORMAL']) ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $colVal }}
                                                            </span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        <td class="text-primary">
                                                            @if ($colVal !== null && is_numeric($colVal))
                                                            {{ number_format((float)$colVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            {{ $colVal ?? '-' }}
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td>{{ $colVal ?? '-' }}</td>
                                                        @endif
                                                        @endforeach
                                                        <td>
                                                            @if (($bk->status ?? '') === 'draft' || empty($bk->disposisi) || $bk->disposisi === '-')
                                                            <span class="badge bg-warning text-dark"><i class="mdi mdi-content-save-edit-outline me-1"></i>Draft</span>
                                                            @elseif ($bk->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $bk->disposisi }}</span>
                                                            @elseif ($bk->disposisi === 'Release Bersyarat' || $bk->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $bk->disposisi }}</span>
                                                            @else
                                                            <span class="badge bg-danger">{{ $bk->disposisi }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $bk->keterangan ?? '-' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="{{ count($displayFields) + 3 }}" class="text-center text-muted py-4">
                                                            Belum ada data analisa
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                                @if ($analisa_bahan_kering->isNotEmpty())
                                                <tfoot class="table-light fw-bold">
                                                    <tr>
                                                        <td class="text-center"><span class="badge bg-primary px-2 py-1">AVERAGE</span></td>
                                                        @foreach ($displayFields as $f)
                                                        @if ($f['type'] === 'number')
                                                        @php
                                                        $numValsBK = $analisa_bahan_kering->pluck($f['name'])->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v);
                                                        $avgVal = $numValsBK->isNotEmpty() ? $numValsBK->avg() : null;
                                                        @endphp
                                                        <td class="text-primary">{{ $avgVal !== null ? number_format($avgVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') : '-' }}</td>
                                                        @elseif ($f['name'] === 'organo')
                                                        <td>
                                                            @php
                                                            $totalOrg = $analisa_bahan_kering->whereNotNull('organo')->count();
                                                            $okOrg = $analisa_bahan_kering->filter(fn($i) => in_array(strtoupper(trim($i->organo ?? '')), ['OK', 'SESUAI', 'NORMAL']))->count();
                                                            $pctOrg = $totalOrg > 0 ? round(($okOrg / $totalOrg) * 100) : 0;
                                                            @endphp
                                                            <span class="badge {{ $pctOrg >= 90 ? 'bg-success' : 'bg-warning text-dark' }}">{{ $pctOrg }}% OK</span>
                                                        </td>
                                                        @else
                                                        <td class="text-muted small">-</td>
                                                        @endif
                                                        @endforeach
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @elseif ($isBahanCair)
                            {{-- Bahan Cair (Glukosa, HFCS, Sari Kecap, Karamel) --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-drop-line text-primary me-1"></i> Hasil Analisa (Bahan Cair / {{ $identitas->jenis }})
                                        </h5>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-7 py-1 px-2">
                                                Total: {{ $analisa_bahan_cair->count() }} Sampel
                                            </span>
                                            @if ($analisa_bahan_cair->first() && ($analisa_bahan_cair->first()->status ?? '') === 'draft')
                                            <span class="badge bg-warning text-dark border border-warning-subtle fs-7 py-1 px-2">
                                                <i class="mdi mdi-file-document-edit-outline me-1"></i> Draft
                                            </span>
                                            @endif
                                            @if ($isAnalisField)
                                                @if ($hasGrossWeightParam ?? false)
                                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Akses Analis Field: Input Gross Weight">
                                                    <i class="ri-scales-3-line me-1"></i> Update Gross Weight
                                                </a>
                                                @else
                                                <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu">
                                                    <i class="ri-eye-line me-1"></i> Read-Only
                                                </span>
                                                @endif
                                            @else
                                            <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="ri-edit-box-line me-1"></i> Update Analisa
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-striped align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="4%" class="text-center">#</th>
                                                        @foreach ($displayFields as $f)
                                                        <th>{{ $f['label'] }}</th>
                                                        @endforeach
                                                        <th>Disposisi</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_bahan_cair as $bc)
                                                    <tr>
                                                        <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                                        @foreach ($displayFields as $f)
                                                        @php $colVal = $bc->{$f['name']} ?? null; @endphp
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            @if (!empty($colVal))
                                                            <span class="badge {{ in_array(strtoupper($colVal), ['OK', 'SESUAI', 'NORMAL']) ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $colVal }}
                                                            </span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        <td class="text-primary">
                                                            @if ($colVal !== null && is_numeric($colVal))
                                                            {{ number_format((float)$colVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            {{ $colVal ?? '-' }}
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td>{{ $colVal ?? '-' }}</td>
                                                        @endif
                                                        @endforeach
                                                        <td>
                                                            @if (($bc->status ?? '') === 'draft' || empty($bc->disposisi) || $bc->disposisi === '-')
                                                            <span class="badge bg-warning text-dark"><i class="mdi mdi-content-save-edit-outline me-1"></i>Draft</span>
                                                            @elseif ($bc->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $bc->disposisi }}</span>
                                                            @elseif ($bc->disposisi === 'Release Bersyarat' || $bc->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $bc->disposisi }}</span>
                                                            @else
                                                            <span class="badge bg-danger">{{ $bc->disposisi }}</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $bc->keterangan ?? '-' }}</td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="{{ count($displayFields) + 3 }}" class="text-center text-muted py-4">
                                                            Belum ada data analisa
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                                @if ($analisa_bahan_cair->isNotEmpty())
                                                <tfoot class="table-light fw-bold">
                                                    <tr>
                                                        <td class="text-center"><span class="badge bg-primary px-2 py-1">AVERAGE</span></td>
                                                        @foreach ($displayFields as $f)
                                                        @if ($f['type'] === 'number')
                                                        @php
                                                        $numValsBC = $analisa_bahan_cair->pluck($f['name'])->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v);
                                                        $avgVal = $numValsBC->isNotEmpty() ? $numValsBC->avg() : null;
                                                        @endphp
                                                        <td class="text-primary">{{ $avgVal !== null ? number_format($avgVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') : '-' }}</td>
                                                        @elseif ($f['name'] === 'organo')
                                                        <td>
                                                            @php
                                                            $totalOrg = $analisa_bahan_cair->whereNotNull('organo')->count();
                                                            $okOrg = $analisa_bahan_cair->filter(fn($i) => in_array(strtoupper(trim($i->organo ?? '')), ['OK', 'SESUAI', 'NORMAL']))->count();
                                                            $pctOrg = $totalOrg > 0 ? round(($okOrg / $totalOrg) * 100) : 0;
                                                            @endphp
                                                            <span class="badge {{ $pctOrg >= 90 ? 'bg-success' : 'bg-warning text-dark' }}">{{ $pctOrg }}% OK</span>
                                                        </td>
                                                        @else
                                                        <td class="text-muted small">-</td>
                                                        @endif
                                                        @endforeach
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            {{-- Sisanya: Short Term (e.g. GULA, MSG) --}}
                            <div class="col-lg-12">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <h5 class="mb-0 fw-semibold text-dark">
                                            <i class="ri-flask-line text-primary me-1"></i> Hasil Analisa Short Term
                                        </h5>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-7 py-1 px-2">
                                                Short Term: {{ $analisa_short_term->count() }} Sampel
                                            </span>
                                            @if ($isAnalisField)
                                                @if ($hasGrossWeightParam ?? false)
                                                <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Akses Analis Field: Input Gross Weight">
                                                    <i class="ri-scales-3-line me-1"></i> Update Gross Weight
                                                </a>
                                                @else
                                                <span class="badge bg-secondary-subtle text-secondary border fs-7 py-1 px-2" title="Material ini tidak memiliki parameter Gross Weight di Standar Mutu">
                                                    <i class="ri-eye-line me-1"></i> Read-Only
                                                </span>
                                                @endif
                                            @else
                                            <a href="{{ route('rmpm.analisa', $identitas->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                <i class="ri-edit-box-line me-1"></i> Update Analisa
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light text-muted text-uppercase small">
                                                    <tr>
                                                        <th width="4%" class="text-center">#</th>
                                                        @foreach ($displayFields as $f)
                                                        <th>{{ $f['label'] }}</th>
                                                        @endforeach
                                                        <th>Disposisi</th>
                                                        <th>Group</th>
                                                        <th>Status</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($analisa_short_term as $short)
                                                    <tr>
                                                        <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                                        @foreach ($displayFields as $f)
                                                        @php $colVal = $short->{$f['name']} ?? null; @endphp
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            @if (!empty($colVal))
                                                            <span class="badge {{ in_array(strtoupper($colVal), ['OK', 'SESUAI', 'NORMAL']) ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $colVal }}
                                                            </span>
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        <td class="text-primary">
                                                            @if ($colVal !== null && is_numeric($colVal))
                                                            {{ number_format((float)$colVal, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            {{ $colVal ?? '-' }}
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td>{{ $colVal ?? '-' }}</td>
                                                        @endif
                                                        @endforeach
                                                        <td>
                                                            @if ($short->disposisi === 'Release')
                                                            <span class="badge bg-success">{{ $short->disposisi }}</span>
                                                            @elseif ($short->disposisi === 'Release Bersyarat' || $short->disposisi === 'Diterima Bersyarat')
                                                            <span class="badge bg-warning text-dark">{{ $short->disposisi }}</span>
                                                            @elseif ($short->disposisi === 'Reject')
                                                            <span class="badge bg-danger">{{ $short->disposisi }}</span>
                                                            @else
                                                            <span class="badge bg-secondary">{{ $short->disposisi ?? '-' }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!empty($short->group))
                                                            <span class="badge bg-primary fs-7">{{ $short->group }}</span>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @php
                                                            $isRowDraft = (($short->status ?? '') === 'draft' || empty($short->disposisi) || $short->disposisi === '-');
                                                            @endphp
                                                            @if ($isRowDraft)
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="mdi mdi-content-save-edit-outline me-1"></i> Draft
                                                            </span>
                                                            @if (!empty($short->created_by_name))
                                                            <div class="small text-muted mt-1" style="font-size: 11px;">
                                                                oleh <strong>{{ $short->created_by_name }}</strong>{{ !empty($short->created_by_role) ? ' (' . $short->created_by_role . ')' : '' }}
                                                            </div>
                                                            @endif
                                                            @else
                                                            <span class="badge bg-success-subtle text-success">
                                                                <i class="ri-checkbox-circle-line me-1"></i> Final
                                                            </span>
                                                            @endif
                                                        </td>
                                                        <td><small class="text-muted">{{ $short->keterangan ?? '-' }}</small></td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="{{ count($displayFields) + 5 }}" class="text-center text-muted py-4">
                                                            Belum ada data analisa Short Term
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                                @if ($analisa_short_term->isNotEmpty())
                                                @php
                                                $monitoringSamplesST = $analisa_short_term->filter(fn($item) => strtolower($item->kategori ?? '') === 'monitoring');
                                                $shortTermSamplesST = $analisa_short_term->filter(fn($item) => strtolower($item->kategori ?? '') !== 'monitoring');

                                                $hasMonitoringST = $monitoringSamplesST->isNotEmpty();
                                                $hasShortTermST = $shortTermSamplesST->isNotEmpty();

                                                if ($hasMonitoringST && $hasShortTermST) {
                                                $calcItemsST = $analisa_short_term;
                                                $avgLabelST = 'AVERAGE (STR & LONG TERM)';
                                                $avgTooltipST = 'Rata-rata Gabungan Short Term & Long Term (Monitoring) - Total: ' . $calcItemsST->count() . ' Sampel';
                                                } elseif ($hasMonitoringST) {
                                                $calcItemsST = $monitoringSamplesST;
                                                $avgLabelST = 'AVERAGE (LONG TERM)';
                                                $avgTooltipST = 'Rata-rata Long Term (Monitoring) - ' . $calcItemsST->count() . ' Sampel';
                                                } else {
                                                $calcItemsST = $shortTermSamplesST->isNotEmpty() ? $shortTermSamplesST : $analisa_short_term;
                                                $avgLabelST = 'AVERAGE (STR)';
                                                $avgTooltipST = 'Rata-rata Short Term - ' . $calcItemsST->count() . ' Sampel';
                                                }

                                                $totalOrganoST = $calcItemsST->count();
                                                $organoCountsST = [];
                                                foreach ($calcItemsST as $item) {
                                                $val = trim($item->organo ?? '');
                                                if ($val !== '') {
                                                $cat = $val;
                                                if (stripos($val, 'Lain-lain') === 0) $cat = 'Lain-lain';
                                                elseif (stripos($val, 'Campuran') === 0) $cat = 'Campuran';
                                                elseif (in_array(strtoupper($val), ['OK', 'SESUAI', 'NORMAL'])) $cat = 'OK';
                                                $organoCountsST[$cat] = ($organoCountsST[$cat] ?? 0) + 1;
                                                }
                                                }
                                                @endphp
                                                <tfoot class="table-light">
                                                    <tr class="fw-bold">
                                                        <td class="text-center"><span class="badge bg-primary px-2 py-1" title="{{ $avgTooltipST }}">{{ $avgLabelST }}</span></td>
                                                        @foreach ($displayFields as $f)
                                                        @if ($f['name'] === 'organo')
                                                        <td>
                                                            <div class="d-flex flex-wrap gap-1">
                                                                @forelse ($organoCountsST as $cat => $cnt)
                                                                @php
                                                                $pct = $totalOrganoST > 0 ? round(($cnt / $totalOrganoST) * 100) : 0;
                                                                $isOk = ($cat === 'OK');
                                                                @endphp
                                                                <span class="badge {{ $isOk ? 'bg-success' : 'bg-warning text-dark' }} fs-8" title="{{ $cnt }}/{{ $totalOrganoST }} sampel">
                                                                    {{ $cat }}: {{ $pct }}%
                                                                </span>
                                                                @empty
                                                                <span class="text-muted small">-</span>
                                                                @endforelse
                                                            </div>
                                                        </td>
                                                        @elseif ($f['type'] === 'number')
                                                        @php
                                                        $numColValsST = $calcItemsST->pluck($f['name'])->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v);
                                                        $avgCol = $numColValsST->isNotEmpty() ? $numColValsST->avg() : null;
                                                        @endphp
                                                        <td class="text-primary">
                                                            @if ($avgCol !== null)
                                                            {{ number_format((float)$avgCol, ($f['name'] === 'kotoran' ? 3 : 2), ',', '.') . (!empty($f['unit']) ? ($f['unit'] === '%' ? '%' : ' ' . $f['unit']) : '') }}
                                                            @else
                                                            -
                                                            @endif
                                                        </td>
                                                        @else
                                                        <td class="text-muted small">-</td>
                                                        @endif
                                                        @endforeach
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                        <td class="text-muted small">-</td>
                                                    </tr>
                                                </tfoot>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>{{-- end .row --}}
                    </div>{{-- end #demo --}}
                </div>
            </div>

        </div>
    </div>

    {{-- Pilihan Sampling --}}
    <div class="modal fade" id="samplingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Kategori Sampling</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @php
                    $samplingComplete =
                    !is_null($data_mobil) &&
                    !is_null($data_dokumen) &&
                    !is_null($data_kemasan) &&
                    !is_null($data_raw);
                    @endphp
                    @if ($samplingComplete)
                    <div class="alert alert-info text-center">Anda sudah mengisi semua sampling.</div>
                    @else
                    <p>Silakan pilih kategori sampling yang ingin Anda isi.</p>
                    <div class="list-group">
                        @if (is_null($data_mobil))
                        <button type="button" class="list-group-item list-group-item-action btn-open-sampling-modal"
                            data-target-modal="#modalKondisiMobil" data-bs-target="#modalKondisiMobil">
                            <i class="ri-truck-line me-2 text-primary"></i> Sampling Kondisi Mobil
                        </button>
                        @endif
                        @if (is_null($data_dokumen))
                        <button type="button" class="list-group-item list-group-item-action btn-open-sampling-modal"
                            data-target-modal="#modalDokumen" data-bs-target="#modalDokumen">
                            <i class="ri-file-text-line me-2 text-success"></i> Sampling Dokumen
                        </button>
                        @endif
                        @if (is_null($data_kemasan))
                        <button type="button" class="list-group-item list-group-item-action btn-open-sampling-modal"
                            data-target-modal="#modalKemasan" data-bs-target="#modalKemasan">
                            <i class="ri-inbox-line me-2 text-warning"></i> Sampling Kemasan
                        </button>
                        @endif
                        @if (is_null($data_raw))
                        <button type="button" class="list-group-item list-group-item-action btn-open-sampling-modal"
                            data-target-modal="#modalRaw" data-bs-target="#modalRaw">
                            <i class="ri-flask-line me-2 text-danger"></i> Sampling Raw
                        </button>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Sampling Kondisi Mobil --}}
    <div class="modal fade" id="modalKondisiMobil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sampling Kondisi Mobil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="form-sampling" id="form-kondisi-mobil">
                        @csrf
                        <input type="hidden" name="id_identitas" value="{{ $identitas->id }}">
                        @foreach (['bersih' => 'a. Bersih', 'kering' => 'b. Kering', 'benda_asing' => 'c. Tidak Ada Benda Asing', 'cacat' => 'd. Tidak Cacat / Bolong', 'segel' => 'e. Segel', 'berbau' => 'f. Tidak Berbau'] as $field => $label)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}-yes" value="yes">
                                        <label class="form-check-label" for="{{ $field }}-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}-no" value="no">
                                        <label class="form-check-label" for="{{ $field }}-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mobil-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / alasan tidak sesuai:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_{{ $field }}"
                                    placeholder="Keterangan temuan / alasan...">
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Simpan Kondisi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Kondisi Mobil --}}
    <div class="modal fade" id="editModalMobil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Kondisi Mobil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editMobilForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $data_mobil->id ?? null }}">
                        <input type="hidden" name="id_mobil" value="{{ $data_mobil->id ?? null }}">
                        @foreach (['bersih' => 'a. Bersih', 'kering' => 'b. Kering', 'benda_asing' => 'c. Tidak Ada Benda Asing', 'cacat' => 'd. Tidak Cacat', 'segel' => 'e. Segel', 'berbau' => 'f. Tidak Berbau'] as $field => $label)
                        @php
                        $curVal = optional($data_mobil)->$field;
                        $curKet = optional($data_mobil)->{'keterangan_' . $field};
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}_yes_edit" value="yes"
                                            {{ $curVal === 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $field }}_yes_edit">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}_no_edit" value="no"
                                            {{ $curVal === 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $field }}_no_edit">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mobil-input-wrapper-edit mt-2" style="{{ $curVal === 'no' ? '' : 'display:none;' }}">
                                <label class="form-label small text-muted">Keterangan temuan / alasan tidak sesuai:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_{{ $field }}"
                                    value="{{ $curKet }}" placeholder="Keterangan temuan / alasan...">
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Kondisi Mobil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Sampling Dokumen --}}
    <div class="modal fade" id="modalDokumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sampling Dokumen — {{ $identitas->jenis }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="form-sampling" id="form-dokumen">
                        @csrf
                        <input type="hidden" name="id_identitas" value="{{ $identitas->id }}">
                        @foreach (['coa' => 'a. CoA', 'surat_jalan' => 'b. Surat Jalan Vendor', 'packing_list' => 'c. Packing List', 'identitas_kemasan' => 'd. Identitas di Kemasan', 'logo_halal' => 'e. Logo Halal di Kemasan', 'kesesuaian_matriks_bahan' => 'f. Kesesuaian dengan Matriks Bahan Baku'] as $field => $label)
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_yes" value="yes">
                                    <label class="form-check-label" for="{{ $field }}_yes">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_no" value="no">
                                    <label class="form-check-label" for="{{ $field }}_no">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Sampling</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Dokumen --}}
    <div class="modal fade" id="editModalDokumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Dokumen Pendukung</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editDokumenForm">
                        @csrf
                        <input type="hidden" name="id_dokumen" value="{{ $data_dokumen->id ?? '' }}">
                        @foreach (['coa' => 'a. CoA', 'surat_jalan' => 'b. Surat Jalan Vendor', 'packing_list' => 'c. Packing List', 'identitas_kemasan' => 'd. Identitas di Kemasan', 'logo_halal' => 'e. Logo Halal di Kemasan', 'kesesuaian_matriks_bahan' => 'f. Kesesuaian dengan Matriks Bahan Baku'] as $field => $label)
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_yes_edit" value="yes"
                                        {{ optional($data_dokumen)->$field === 'yes' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $field }}_yes_edit">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_no_edit" value="no"
                                        {{ optional($data_dokumen)->$field === 'no' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $field }}_no_edit">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Sampling</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Sampling Kemasan --}}
    <div class="modal fade" id="modalKemasan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sampling Kemasan — {{ $identitas->jenis }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="form-sampling" id="form-kemasan">
                        @csrf
                        <input type="hidden" name="id_identitas" value="{{ $identitas->id }}">
                        @if ($isGaram)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">a. Kotor</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kotor" id="kotor-yes"
                                            value="yes">
                                        <label class="form-check-label" for="kotor-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kotor" id="kotor-no"
                                            value="no">
                                        <label class="form-check-label" for="kotor-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_kotor"
                                    placeholder="Contoh: 5 zak kotor terkena noda / kotoran">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">b. Berair</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="berair" id="berair-yes"
                                        value="yes">
                                    <label class="form-check-label" for="berair-yes">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="berair" id="berair-no"
                                        value="no">
                                    <label class="form-check-label" for="berair-no">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">c. Basah</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="basah" id="basah-yes"
                                        value="yes">
                                    <label class="form-check-label" for="basah-yes">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="basah" id="basah-no"
                                        value="no">
                                    <label class="form-check-label" for="basah-no">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">d. Campuran</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="campuran" id="campuran-yes"
                                        value="yes">
                                    <label class="form-check-label" for="campuran-yes">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="campuran" id="campuran-no"
                                        value="no">
                                    <label class="form-check-label" for="campuran-no">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">e. Rusak / Sobek</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rusak" id="rusak-yes"
                                            value="yes">
                                        <label class="form-check-label" for="rusak-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rusak" id="rusak-no"
                                            value="no">
                                        <label class="form-check-label" for="rusak-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_rusak"
                                    placeholder="Contoh: 3 zak sobek samping / bocor halus">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">f. Sesuai STD</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sesuai_std"
                                            id="sesuai_std-yes" value="yes">
                                        <label class="form-check-label" for="sesuai_std-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sesuai_std"
                                            id="sesuai_std-no" value="no">
                                        <label class="form-check-label" for="sesuai_std-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm"
                                    name="keterangan_sesuai_std" placeholder="Contoh: 5 zak kemasan basah / tidak rapi">
                            </div>
                        </div>
                        @else
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">a. Kotor</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kotor" id="kotor-yes"
                                            value="yes">
                                        <label class="form-check-label" for="kotor-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="kotor" id="kotor-no"
                                            value="no">
                                        <label class="form-check-label" for="kotor-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_kotor"
                                    placeholder="Contoh: 5 zak kotor terkena noda / kotoran">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">b. Rusak / Sobek</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rusak" id="rusak-yes"
                                            value="yes">
                                        <label class="form-check-label" for="rusak-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rusak" id="rusak-no"
                                            value="no">
                                        <label class="form-check-label" for="rusak-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm" name="keterangan_rusak"
                                    placeholder="Contoh: 3 zak sobek samping / bocor halus">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">c. Sesuai STD</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sesuai_std"
                                            id="sesuai_std-yes" value="yes">
                                        <label class="form-check-label" for="sesuai_std-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="sesuai_std"
                                            id="sesuai_std-no" value="no">
                                        <label class="form-check-label" for="sesuai_std-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / jumlah zak:</label>
                                <input type="text" class="form-control form-control-sm"
                                    name="keterangan_sesuai_std" placeholder="Contoh: 5 zak kemasan basah / tidak rapi">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">d. Lain-lain</label>
                            <input class="form-control w-50" type="text" name="lain_lain">
                        </div>
                        @endif
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Simpan Sampling</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Kemasan --}}
    <div class="modal fade" id="editModalKemasan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Sample Fisik Kemasan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editKemasanForm">
                        @csrf
                        <input type="hidden" name="id_kemasan" value="{{ $data_kemasan->id ?? null }}">
                        @php
                        $modalFields =
                        $isGaram
                        ? [
                        'kotor' => 'a. Kotor',
                        'berair' => 'b. Berair',
                        'basah' => 'c. Basah',
                        'campuran' => 'd. Campuran',
                        'rusak' => 'e. Rusak / Robek',
                        'sesuai_std' => 'f. Sesuai STD',
                        ]
                        : [
                        'kotor' => 'a. Kotor',
                        'rusak' => 'b. Rusak / Sobek',
                        'sesuai_std' => 'c. Sesuai STD',
                        ];
                        @endphp
                        @foreach ($modalFields as $field => $label)
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_yes_edit" value="yes"
                                        {{ optional($data_kemasan)->$field === 'yes' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $field }}_yes_edit">Iya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="{{ $field }}"
                                        id="{{ $field }}_no_edit" value="no"
                                        {{ optional($data_kemasan)->$field === 'no' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $field }}_no_edit">Tidak</label>
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="mb-3">
                            <label
                                class="form-label fw-semibold">{{ $isGaram ? 'g. Lain-lain' : 'd. Lain-lain' }}</label>
                            <input type="text" class="form-control" name="lain_lain"
                                value="{{ $data_kemasan->lain_lain ?? '' }}" placeholder="Tuliskan keterangan lain...">
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Sample Fisik</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Sampling Raw --}}
    <div class="modal fade" id="modalRaw" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sampling Raw Material — {{ $identitas->jenis }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="form-sampling" id="form-raw">
                        @csrf
                        <input type="hidden" name="id_identitas" value="{{ $identitas->id }}">
                        @foreach ([
                        'sesuai_std' => 'a. Fisik Sesuai Standar',
                        'warna' => 'b. Warna Sesuai Standar',
                        'aroma' => 'c. Aroma Sesuai Standar'
                        ] as $field => $label)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}-yes" value="yes">
                                        <label class="form-check-label" for="{{ $field }}-yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}-no" value="no">
                                        <label class="form-check-label" for="{{ $field }}-no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper mt-2" style="display:none;">
                                <label class="form-label small text-muted">Keterangan temuan / alasan tidak sesuai:</label>
                                <input type="text" class="form-control form-control-sm"
                                    name="keterangan_{{ $field }}" placeholder="Contoh: 5 zak leleh / warna kecoklatan / aroma apek">
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Simpan Sampling</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Raw --}}
    <div class="modal fade" id="editModalRaw" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Sample Fisik Raw</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editRawForm">
                        @csrf
                        <input type="hidden" name="id_raw" value="{{ $data_raw->id ?? null }}">
                        @foreach ([
                        'sesuai_std' => 'a. Fisik Sesuai Standar',
                        'warna' => 'b. Warna Sesuai Standar',
                        'aroma' => 'c. Aroma Sesuai Standar'
                        ] as $field => $label)
                        @php
                        $value = optional($data_raw)->$field;
                        $ketField = 'keterangan_' . $field;
                        $ketValue = optional($data_raw)->$ketField;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}_yes_edit" value="yes"
                                            {{ $value === 'yes' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $field }}_yes_edit">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="{{ $field }}"
                                            id="{{ $field }}_no_edit" value="no"
                                            {{ $value === 'no' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $field }}_no_edit">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="zak-input-wrapper-edit mt-2" style="{{ $value === 'no' ? '' : 'display:none;' }}">
                                <label class="form-label small text-muted">Keterangan temuan / alasan tidak sesuai:</label>
                                <input type="text" class="form-control form-control-sm"
                                    name="keterangan_{{ $field }}" value="{{ $ketValue }}" placeholder="Contoh: 5 zak leleh / warna kecoklatan / aroma apek">
                            </div>
                        </div>
                        <hr class="my-2">
                        @endforeach
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">Simpan Sample Fisik Raw</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Identitas RM (Khusus Supervisor ke atas) --}}
    @if ($isSupervisor)
    <div class="modal fade" id="editIdentitasModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning-subtle py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="ri-edit-2-line text-warning me-1"></i> Edit Identitas Raw Material
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="editIdentitasForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_identitas_no_spb" class="form-label fw-semibold">
                                    No SPB <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_identitas_no_spb" name="no_spb"
                                    value="{{ $identitas->no_spb }}" required>
                                <div class="invalid-feedback" id="err_edit_no_spb"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_no_plat" class="form-label fw-semibold">
                                    No Plat <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_identitas_no_plat" name="no_plat"
                                    value="{{ $identitas->no_plat }}" required>
                                <div class="invalid-feedback" id="err_edit_no_plat"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_tanggal_kedatangan" class="form-label fw-semibold">
                                    Tanggal & Jam Kedatangan <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" class="form-control" id="edit_identitas_tanggal_kedatangan"
                                    name="tanggal_kedatangan"
                                    value="{{ $identitas->tanggal_kedatangan ? \Carbon\Carbon::parse($identitas->tanggal_kedatangan)->format('Y-m-d\TH:i') : '' }}"
                                    required>
                                <div class="invalid-feedback" id="err_edit_tanggal_kedatangan"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_no_kontainer" class="form-label fw-semibold">
                                    Nomor Kontainer
                                </label>
                                <input type="text" class="form-control" id="edit_identitas_no_kontainer"
                                    name="no_kontainer"
                                    value="{{ $identitas->no_kontainer }}"
                                    placeholder="Contoh: MSKU1234567">
                                <div class="invalid-feedback" id="err_edit_no_kontainer"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_jenis" class="form-label fw-semibold">
                                    Jenis Bahan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="edit_identitas_jenis" name="jenis" required>
                                    <option value="">-- Pilih Jenis Bahan --</option>
                                    @php $hasCurJenis = false; @endphp
                                    @foreach($masterJenisBahans ?? [] as $jb)
                                        @php
                                            $isSelectedJenis = strcasecmp(trim((string)$jb->nama), trim((string)$identitas->jenis)) === 0;
                                            if ($isSelectedJenis) $hasCurJenis = true;
                                        @endphp
                                        <option value="{{ $jb->nama }}" data-id="{{ $jb->id }}" {{ $isSelectedJenis ? 'selected' : '' }}>
                                            {{ $jb->nama }}
                                        </option>
                                    @endforeach
                                    @if(!$hasCurJenis && !empty($identitas->jenis))
                                        <option value="{{ $identitas->jenis }}" selected>{{ $identitas->jenis }}</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback" id="err_edit_jenis"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_supplier" class="form-label fw-semibold">
                                    Supplier / Manufactur <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="edit_identitas_supplier" name="supplier" required>
                                    <option value="">-- Pilih Supplier --</option>
                                    @php $hasCurSup = false; @endphp
                                    @foreach($masterSuppliers ?? [] as $sup)
                                        @php
                                            $isSelectedSup = strcasecmp(trim((string)$sup->nama_supplier), trim((string)$identitas->supplier)) === 0;
                                            if ($isSelectedSup) $hasCurSup = true;
                                        @endphp
                                        <option value="{{ $sup->nama_supplier }}" data-id="{{ $sup->id }}" {{ $isSelectedSup ? 'selected' : '' }}>
                                            {{ $sup->nama_supplier }}
                                        </option>
                                    @endforeach
                                    @if(!$hasCurSup && !empty($identitas->supplier))
                                        <option value="{{ $identitas->supplier }}" selected>{{ $identitas->supplier }}</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback" id="err_edit_supplier"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_identitas_asal_bahan" class="form-label fw-semibold">
                                    Asal Bahan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="edit_identitas_asal_bahan" name="asal_bahan" required>
                                    <option value="">-- Pilih Asal Bahan --</option>
                                    @php $hasCurAsal = false; @endphp
                                    @foreach($masterAsalBahans ?? [] as $ab)
                                        @php
                                            $isSelectedAsal = strcasecmp(trim((string)$ab->asal_bahan), trim((string)$identitas->asal_bahan)) === 0;
                                            if ($isSelectedAsal) $hasCurAsal = true;
                                        @endphp
                                        <option value="{{ $ab->asal_bahan }}" {{ $isSelectedAsal ? 'selected' : '' }}>
                                            {{ $ab->asal_bahan }}
                                        </option>
                                    @endforeach
                                    @if(!$hasCurAsal && !empty($identitas->asal_bahan))
                                        <option value="{{ $identitas->asal_bahan }}" selected>{{ $identitas->asal_bahan }}</option>
                                    @endif
                                </select>
                                <div class="invalid-feedback" id="err_edit_asal_bahan"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_identitas_jumlah_kedatangan" class="form-label fw-semibold">
                                    Jumlah Kedatangan (kg) <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="any" class="form-control" id="edit_identitas_jumlah_kedatangan"
                                    name="jumlah_kedatangan" value="{{ $identitas->jumlah_kedatangan }}" required>
                                <div class="invalid-feedback" id="err_edit_jumlah_kedatangan"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_identitas_lot_batch" class="form-label fw-semibold">
                                    Lot / Batch <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_identitas_lot_batch"
                                    name="lot_batch" value="{{ $identitas->lot_batch }}" required>
                                <div class="invalid-feedback" id="err_edit_lot_batch"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_identitas_exp_date" class="form-label fw-semibold">
                                    Exp. Date
                                </label>
                                <input type="date" class="form-control" id="edit_identitas_exp_date" name="exp_date"
                                    value="{{ $identitas->exp_date ? \Carbon\Carbon::parse($identitas->exp_date)->format('Y-m-d') : '' }}">
                                <div class="invalid-feedback" id="err_edit_exp_date"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning px-4 fw-semibold" id="btnSaveEditIdentitas">
                                <i class="ri-save-3-line me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ============================================================== --}}
    {{-- MODAL KONFIRMASI PER ROLE --}}
    {{-- ============================================================== --}}

    {{-- 1. Modal Konfirmasi Jam Sampling (Khusus QC Field & Supervisor) --}}
    @if ($isQcField || $isSupervisor)
    <div class="modal fade" id="modalKonfirmasiSampling" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning-subtle py-2">
                    <h5 class="modal-title fw-bold text-dark fs-6">
                        <i class="ri-time-line text-warning me-1"></i> Konfirmasi Jam Sampling
                    </h5>
                    <span class="badge bg-warning text-dark ms-2">QC Field</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="card border border-warning-subtle shadow-none mb-3 bg-light bg-opacity-50">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted small">Nama Bahan:</span>
                                <strong class="text-dark">{{ $identitas->nama_bahan ?: ($identitas->jenis ?? '-') }}</strong>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted small">No LOT / Batch:</span>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $identitas->lot_batch ?: ($identitas->no_lot ?? '-') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small">Tanggal Kedatangan:</span>
                                <span class="text-muted small">{{ $identitas->tanggal_kedatangan ? \Carbon\Carbon::parse($identitas->tanggal_kedatangan)->format('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 1: Sampling 1 (Sampling Awal) --}}
                    <div id="sectionSampling1" class="border rounded p-3 mb-0 bg-white">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="jamSamplingInput" class="form-label fw-bold small text-dark mb-0">
                                <i class="ri-number-1 text-warning me-1"></i> Sampling 1 (Sampling Awal)
                            </label>
                            <span class="badge bg-warning-subtle text-warning">Utama</span>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="datetime-local" class="form-control" id="jamSamplingInput">
                            <button type="button" class="btn btn-warning fw-semibold" id="btnSimpanSampling">
                                <i class="ri-save-line me-1"></i> Simpan Sampling 1
                            </button>
                        </div>
                        <div class="mt-2 small" id="jamSamplingStatus"></div>
                    </div>

                    {{-- Bagian 2: Sampling ke-2 (STA / Valve Akhir / Resampling - Opsional) --}}
                    <div id="sectionSampling2" class="border rounded p-3 mb-0 bg-light bg-opacity-50" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="jamSampling2Input" class="form-label fw-bold small text-dark mb-0">
                                <i class="ri-number-2 text-success me-1"></i> Sampling ke-2 (STA / Akhir / Resampling)
                            </label>
                            <span class="badge bg-light text-muted border">Opsional</span>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="datetime-local" class="form-control" id="jamSampling2Input">
                            <button type="button" class="btn btn-outline-secondary btn-set-now" data-target="#jamSampling2Input" title="Isi waktu saat ini">
                                <i class="ri-time-line"></i>
                            </button>
                            <button type="button" class="btn btn-success fw-semibold" id="btnSimpanSampling2">
                                <i class="ri-save-line me-1"></i> Simpan Sampling ke-2
                            </button>
                        </div>
                        <div class="mt-2 small" id="jamSampling2Status"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- 2. Modal Konfirmasi Jam Selesai Analisa (Khusus Analis Lab & Supervisor) --}}
    @if ($isAnalisLab || $isSupervisor)
    <div class="modal fade" id="modalKonfirmasiAnalisa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-info-subtle py-2">
                    <h5 class="modal-title fw-bold text-dark fs-6">
                        <i class="ri-flask-line text-info me-1"></i> Konfirmasi Jam Selesai Analisa
                    </h5>
                    <span class="badge bg-info text-white ms-2">Analis Lab</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="card border border-info-subtle shadow-none mb-3 bg-light bg-opacity-50">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted small">Nama Bahan:</span>
                                <strong class="text-dark">{{ $identitas->nama_bahan ?: ($identitas->jenis ?? '-') }}</strong>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted small">No LOT / Batch:</span>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $identitas->lot_batch ?: ($identitas->no_lot ?? '-') }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small">Waktu Sampling (QC Field):</span>
                                <span id="infoSamplingQCReference" class="small fw-semibold text-muted">Memuat...</span>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 1: Selesai Analisa 1 --}}
                    <div id="sectionAnalisa1" class="border rounded p-3 mb-0 bg-white">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="jamAnalisaInput" class="form-label fw-bold small text-dark mb-0">
                                <i class="ri-number-1 text-info me-1"></i> Selesai Analisa 1 (Sampling Awal)
                            </label>
                            <span class="badge bg-info-subtle text-info">Utama</span>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="datetime-local" class="form-control" id="jamAnalisaInput">
                            <button type="button" class="btn btn-info text-white fw-semibold" id="btnSimpanAnalisa">
                                <i class="ri-save-line me-1"></i> Simpan Analisa 1
                            </button>
                        </div>
                        <div class="mt-2 small" id="jamAnalisaStatus"></div>
                    </div>

                    {{-- Bagian 2: Selesai Analisa ke-2 (Opsional) --}}
                    <div id="sectionAnalisa2" class="border rounded p-3 mb-0 bg-light bg-opacity-50" style="display:none;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="jamAnalisa2Input" class="form-label fw-bold small text-dark mb-0">
                                <i class="ri-number-2 text-primary me-1"></i> Selesai Analisa ke-2 (STA / Akhir / Resampling)
                            </label>
                            <span class="badge bg-light text-muted border">Opsional</span>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="datetime-local" class="form-control" id="jamAnalisa2Input">
                            <button type="button" class="btn btn-outline-secondary btn-set-now" data-target="#jamAnalisa2Input" title="Isi waktu saat ini">
                                <i class="ri-time-line"></i>
                            </button>
                            <button type="button" class="btn btn-primary fw-semibold" id="btnSimpanAnalisa2">
                                <i class="ri-save-line me-1"></i> Simpan Analisa ke-2
                            </button>
                        </div>
                        <div class="mt-2 small" id="jamAnalisa2Status"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal Universal Lightbox Preview Foto --}}
    <div class="modal fade" id="modalUniversalImagePreview" tabindex="-1" aria-hidden="true" style="background-color: rgba(0, 0, 0, 0.85); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 920px;">
            <div class="modal-content bg-dark text-white border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header border-bottom border-secondary py-2 px-3 bg-black bg-opacity-50 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ri-image-line fs-5 text-info"></i>
                        <h6 class="modal-title mb-0 text-white fw-bold" id="universalImageModalTitle">Pratinjau Foto Lampiran</h6>
                        <span class="badge bg-secondary ms-2" id="universalImageModalCounter">1 / 1</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" id="universalImageDownloadBtn" target="_blank" download class="btn btn-sm btn-outline-light py-1 px-2" title="Unduh Foto">
                            <i class="ri-download-2-line me-1"></i> Unduh
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0 position-relative text-center d-flex align-items-center justify-content-center" style="min-height: 400px; max-height: 72vh; background-color: #0b0f19;">
                    <!-- Nav Prev -->
                    <button type="button" id="universalImagePrevBtn" class="btn btn-dark bg-opacity-75 text-white position-absolute start-0 top-50 translate-middle-y ms-3 border border-secondary rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 44px; height: 44px; z-index: 10;" title="Foto Sebelumnya (Panah Kiri)">
                        <i class="ri-arrow-left-s-line fs-2"></i>
                    </button>

                    <!-- Main Image -->
                    <img id="universalMainImage" src="" alt="Pratinjau Foto" class="img-fluid" style="max-height: 70vh; max-width: 95%; object-fit: contain; transition: transform 0.2s ease;">

                    <!-- Nav Next -->
                    <button type="button" id="universalImageNextBtn" class="btn btn-dark bg-opacity-75 text-white position-absolute end-0 top-50 translate-middle-y me-3 border border-secondary rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 44px; height: 44px; z-index: 10;" title="Foto Berikutnya (Panah Kanan)">
                        <i class="ri-arrow-right-s-line fs-2"></i>
                    </button>
                </div>
                <!-- Bottom Thumbnail Strip -->
                <div class="modal-footer border-top border-secondary py-2 px-3 bg-black bg-opacity-50 justify-content-center gap-2 overflow-auto" id="universalThumbnailsContainer" style="max-height: 80px;">
                    <!-- Dynamically populated thumbnails -->
                </div>
            </div>
        </div>
    </div>



    @endsection

    @section('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ── Smooth modal transition from #samplingModal to specific sampling modals (prevents focus trap & blinking) ──
            $(document).on('click', '.btn-open-sampling-modal', function(e) {
                e.preventDefault();
                const targetSelector = $(this).attr('data-target-modal') || $(this).data('target-modal') || $(this).attr('data-bs-target');
                if (!targetSelector) return;

                const targetModalEl = document.querySelector(targetSelector);
                if (!targetModalEl) return;

                const targetBsModal = bootstrap.Modal.getOrCreateInstance(targetModalEl);
                const samplingModalEl = document.getElementById('samplingModal');

                if (samplingModalEl && samplingModalEl.classList.contains('show')) {
                    const samplingBsModal = bootstrap.Modal.getInstance(samplingModalEl) || bootstrap.Modal.getOrCreateInstance(samplingModalEl);

                    let targetOpened = false;
                    const openTarget = function() {
                        if (targetOpened) return;
                        targetOpened = true;
                        samplingModalEl.removeEventListener('hidden.bs.modal', openTarget);
                        targetBsModal.show();
                    };

                    // Register listener before hiding to guarantee catching hidden event
                    samplingModalEl.addEventListener('hidden.bs.modal', openTarget, {
                        once: true
                    });
                    samplingBsModal.hide();

                    // Fallback in case hidden.bs.modal event is missed or transition delayed
                    setTimeout(openTarget, 300);
                } else {
                    targetBsModal.show();
                }
            });



            // ── Mobil input toggle ──
            $('#form-kondisi-mobil input[type=radio]').on('change', function() {
                const $parent = $(this).closest('.mb-3');
                const $wrapper = $parent.find('.mobil-input-wrapper');
                if ($(this).val() === 'no') {
                    $wrapper.slideDown(150);
                } else {
                    $wrapper.slideUp(150).find('input').val('');
                }
            });

            $('#editMobilForm input[type=radio]').on('change', function() {
                const $parent = $(this).closest('.mb-3');
                const $wrapper = $parent.find('.mobil-input-wrapper-edit');
                if ($(this).val() === 'no') {
                    $wrapper.slideDown(150);
                } else {
                    $wrapper.slideUp(150).find('input').val('');
                }
            });

            // ── Zak input toggle ──
            $('form.form-sampling input[type=radio]').on('change', function() {
                const $parent = $(this).closest('.mb-3');
                const $wrapper = $parent.find('.zak-input-wrapper');
                $wrapper.hide().find('input').val('');
                const name = $(this).attr('name');
                if (name === 'sesuai_std' || name === 'warna' || name === 'aroma') {
                    if ($(this).val() === 'no') $wrapper.show();
                } else {
                    if ($(this).val() === 'yes') $wrapper.show();
                }
            });

            $('#editRawForm input[type=radio]').on('change', function() {
                const $parent = $(this).closest('.mb-3');
                const $wrapper = $parent.find('.zak-input-wrapper-edit');
                if ($(this).val() === 'no') {
                    $wrapper.show();
                } else {
                    $wrapper.hide().find('input').val('');
                }
            });

            // ── Generic sampling submit ──
            const samplingUrls = {
                'form-kondisi-mobil': "{{ route('sampling-kondisi-mobil.store') }}",
                'form-dokumen': "{{ route('sampling-dokumen.store') }}",
                'form-kemasan': "{{ route('sampling-kemasan.store') }}",
                'form-raw': "{{ route('sampling-raw.store') }}",
            };

            $('.form-sampling').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = form.find('button[type="submit"], input[type="submit"]');

                if (form.data('submitting')) return false;
                form.data('submitting', true);

                const origHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...');

                const url = samplingUrls[this.id];
                if (!url) {
                    form.data('submitting', false);
                    btn.prop('disabled', false).html(origHtml);
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url,
                    data: $(this).serialize(),
                    success: r => {
                        $(this).closest('.modal').modal('hide');
                        Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: r.message || 'Data berhasil disimpan!'
                            })
                            .then(() => location.reload());
                    },
                    error: xhr => {
                        form.data('submitting', false);
                        btn.prop('disabled', false).html(origHtml);
                        if (xhr.status === 422) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validasi Gagal',
                                html: Object.values(xhr.responseJSON.errors).map(m =>
                                    `• ${m.join('<br>')}`).join('\n')
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan!'
                            });
                        }
                    },
                });
            });

            // ── Edit Mobil ──
            $('#editMobilForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = form.find('button[type="submit"], input[type="submit"]');

                if (form.data('submitting')) return false;
                form.data('submitting', true);

                const origHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memperbarui...');

                $.ajax({
                    url: "{{ route('sampling-kondisi-mobil.update') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: () => {
                        $('#editModalMobil').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data mobil berhasil diperbarui'
                        }).then(() => location.reload());
                    },
                    error: xhr => {
                        form.data('submitting', false);
                        btn.prop('disabled', false).html(origHtml);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan!'
                        });
                    },
                });
            });

            // ── Edit Dokumen ──
            $('#editDokumenForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = form.find('button[type="submit"], input[type="submit"]');

                if (form.data('submitting')) return false;
                form.data('submitting', true);

                const origHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memperbarui...');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sampling-dokumen.update') }}",
                    data: {
                        id: $('[name="id_dokumen"]').val(),
                        coa: $('[name="coa"]:checked').val(),
                        surat_jalan: $('[name="surat_jalan"]:checked').val(),
                        packing_list: $('[name="packing_list"]:checked').val(),
                        identitas_kemasan: $('[name="identitas_kemasan"]:checked').val(),
                        logo_halal: $('[name="logo_halal"]:checked').val(),
                        kesesuaian_matriks_bahan: $('[name="kesesuaian_matriks_bahan"]:checked')
                            .val(),
                    },
                    success: r => {
                        $('#editModalDokumen').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: r.message || 'Data berhasil disimpan!'
                        }).then(() => location.reload());
                    },
                    error: xhr => {
                        form.data('submitting', false);
                        btn.prop('disabled', false).html(origHtml);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan!'
                        });
                    },
                });
            });

            // ── Edit Kemasan ──
            $('#editKemasanForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = form.find('button[type="submit"], input[type="submit"]');

                if (form.data('submitting')) return false;
                form.data('submitting', true);

                const origHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memperbarui...');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sampling-kemasan.update') }}",
                    data: {
                        id: $('[name="id_kemasan"]').val(),
                        kotor: $('[name="kotor"]:checked').val(),
                        rusak: $('[name="rusak"]:checked').val(),
                        sesuai_std: $('[name="sesuai_std"]:checked').val(),
                        lain_lain: $('[name="lain_lain"]').val(),
                        berair: $('[name="berair"]:checked').val(),
                        basah: $('[name="basah"]:checked').val(),
                        campuran: $('[name="campuran"]:checked').val(),
                    },
                    success: r => {
                        $('#editModalKemasan').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: r.message || 'Data berhasil disimpan!'
                        }).then(() => location.reload());
                    },
                    error: xhr => {
                        form.data('submitting', false);
                        btn.prop('disabled', false).html(origHtml);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan!'
                        });
                    },
                });
            });

            // ── Edit Raw ──
            $('#editRawForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const btn = form.find('button[type="submit"], input[type="submit"]');

                if (form.data('submitting')) return false;
                form.data('submitting', true);

                const origHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Memperbarui...');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sampling-raw.update') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: $('[name="id_raw"]').val(),
                        sesuai_std: $('#editRawForm [name="sesuai_std"]:checked').val(),
                        keterangan_sesuai_std: $('#editRawForm [name="keterangan_sesuai_std"]').val(),
                        warna: $('#editRawForm [name="warna"]:checked').val(),
                        keterangan_warna: $('#editRawForm [name="keterangan_warna"]').val(),
                        aroma: $('#editRawForm [name="aroma"]:checked').val(),
                        keterangan_aroma: $('#editRawForm [name="keterangan_aroma"]').val(),
                    },
                    success: r => {
                        $('#editModalRaw').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: r.message || 'Data berhasil disimpan!'
                        }).then(() => location.reload());
                    },
                    error: xhr => {
                        form.data('submitting', false);
                        btn.prop('disabled', false).html(origHtml);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan!'
                        });
                    },
                });
            });

            // ── Helper format datetime-local ──
            function getCurrentDateTimeLocal() {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                return `${year}-${month}-${day}T${hours}:${minutes}`;
            }

            // ── Konfirmasi Waktu Terpisah Per Role (QC Field vs Analis Lab vs Supervisor) ──
            function fetchKonfirmasiData(callback) {
                const defaultNow = getCurrentDateTimeLocal();

                $.ajax({
                    url: "{{ url('rmpm/konfirmasi/' . $identitas->id) }}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(r) {
                        // Populate Jam Sampling 1 (Awal)
                        if ($('#jamSamplingInput').length) {
                            $('#jamSamplingInput').val(r.jam_sampling || defaultNow);
                            if (r.jam_sampling_exists) {
                                $('#jamSamplingInput').prop('disabled', true);
                                $('#btnSimpanSampling').hide();
                            } else {
                                $('#jamSamplingInput').prop('disabled', false);
                                $('#btnSimpanSampling').show();
                            }
                        }
                        if ($('#jamSamplingStatus').length) {
                            if (r.sampling_by) {
                                $('#jamSamplingStatus').html(`<span class="text-success"><i class="ri-checkbox-circle-fill me-1"></i> Dikonfirmasi oleh: <strong>${r.sampling_by}</strong> (${r.jam_sampling_formatted || r.jam_sampling})</span> <span class="badge bg-secondary-subtle text-secondary ms-1">Terkunci</span>`);
                            } else {
                                $('#jamSamplingStatus').html(`<span class="text-warning"><i class="ri-time-line me-1"></i> Belum dikonfirmasi (QC Field)</span>`);
                            }
                        }

                        // Populate Jam Sampling ke-2 (Opsional: STA / Akhir / Resampling)
                        if ($('#jamSampling2Input').length) {
                            $('#jamSampling2Input').val(r.jam_sampling_2 || '');
                            if (r.jam_sampling_2_exists) {
                                $('#jamSampling2Input').prop('disabled', true);
                                $('#btnSimpanSampling2').hide();
                                $('.btn-set-now[data-target="#jamSampling2Input"]').hide();
                            } else {
                                $('#jamSampling2Input').prop('disabled', false);
                                $('#btnSimpanSampling2').show();
                                $('.btn-set-now[data-target="#jamSampling2Input"]').show();
                            }
                        }
                        if ($('#jamSampling2Status').length) {
                            if (r.jam_sampling_2_exists) {
                                $('#jamSampling2Status').html(`<span class="text-success"><i class="ri-checkbox-circle-fill me-1"></i> Dikonfirmasi oleh: <strong>${r.sampling_2_by || 'QC Field'}</strong> (${r.jam_sampling_2_formatted || r.jam_sampling_2})</span> <span class="badge bg-secondary-subtle text-secondary ms-1">Terkunci</span>`);
                            } else {
                                $('#jamSampling2Status').html(`<span class="text-muted"><i class="ri-information-line me-1"></i> Opsional — isi jika ada sampling STA / valve akhir / resampling.</span>`);
                            }
                        }

                        // Populate Jam Selesai Analisa 1
                        if ($('#jamAnalisaInput').length) {
                            $('#jamAnalisaInput').val(r.jam_analisa || defaultNow);
                            if (r.jam_analisa_exists) {
                                $('#jamAnalisaInput').prop('disabled', true);
                                $('#btnSimpanAnalisa').hide();
                            } else {
                                $('#jamAnalisaInput').prop('disabled', false);
                                $('#btnSimpanAnalisa').show();
                            }
                        }
                        if ($('#jamAnalisaStatus').length) {
                            if (r.analisa_by) {
                                $('#jamAnalisaStatus').html(`<span class="text-success"><i class="ri-checkbox-circle-fill me-1"></i> Dikonfirmasi oleh: <strong>${r.analisa_by}</strong> (${r.jam_analisa_formatted || r.jam_analisa})</span> <span class="badge bg-secondary-subtle text-secondary ms-1">Terkunci</span>`);
                            } else {
                                $('#jamAnalisaStatus').html(`<span class="text-info"><i class="ri-flask-line me-1"></i> Belum dikonfirmasi (Analis Lab)</span>`);
                            }
                        }

                        // Populate Jam Selesai Analisa ke-2 (Opsional)
                        if ($('#jamAnalisa2Input').length) {
                            $('#jamAnalisa2Input').val(r.jam_analisa_2 || '');
                            if (r.jam_analisa_2_exists) {
                                $('#jamAnalisa2Input').prop('disabled', true);
                                $('#btnSimpanAnalisa2').hide();
                                $('.btn-set-now[data-target="#jamAnalisa2Input"]').hide();
                            } else {
                                $('#jamAnalisa2Input').prop('disabled', false);
                                $('#btnSimpanAnalisa2').show();
                                $('.btn-set-now[data-target="#jamAnalisa2Input"]').show();
                            }
                        }
                        if ($('#jamAnalisa2Status').length) {
                            if (r.jam_analisa_2_exists) {
                                $('#jamAnalisa2Status').html(`<span class="text-success"><i class="ri-checkbox-circle-fill me-1"></i> Dikonfirmasi oleh: <strong>${r.analisa_2_by || 'Analis Lab'}</strong> (${r.jam_analisa_2_formatted || r.jam_analisa_2})</span> <span class="badge bg-secondary-subtle text-secondary ms-1">Terkunci</span>`);
                            } else {
                                $('#jamAnalisa2Status').html(`<span class="text-muted"><i class="ri-information-line me-1"></i> Opsional — isi jika ada selesai analisa tahap ke-2.</span>`);
                            }
                        }

                        // Info Referensi Jam Sampling QC di Modal Analisa
                        if ($('#infoSamplingQCReference').length) {
                            if (r.jam_sampling) {
                                let refHtml = `<span class="text-success"><i class="ri-checkbox-circle-fill me-1"></i> ${r.jam_sampling_formatted || r.jam_sampling} WIB ${r.sampling_by ? '(' + r.sampling_by + ')' : ''}</span>`;
                                if (r.jam_sampling_2) {
                                    refHtml += `<br><span class="text-primary small">Sampling 2: ${r.jam_sampling_2_formatted || r.jam_sampling_2} WIB</span>`;
                                }
                                $('#infoSamplingQCReference').html(refHtml);
                            } else {
                                $('#infoSamplingQCReference').html(`<span class="text-warning"><i class="ri-time-line me-1"></i> Belum dikonfirmasi oleh QC Field</span>`);
                            }
                        }

                        if (typeof callback === 'function') {
                            callback(r);
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Gagal memuat status konfirmasi.'
                        });
                    }
                });
            }

            // Helper tombol cepat "Set Waktu Sekarang"
            $(document).on('click', '.btn-set-now', function() {
                const targetSel = $(this).data('target');
                if (targetSel) {
                    $(targetSel).val(getCurrentDateTimeLocal());
                }
            });

            // Buka Modal Konfirmasi Jam Sampling 1 (Awal)
            $(document).on('click', '#btnBukaModalKonfirmasiSampling, .btn-trigger-sampling', function() {
                const btn = $(this);
                btn.prop('disabled', true);
                fetchKonfirmasiData(function(r) {
                    btn.prop('disabled', false);
                    if (r && r.jam_sampling_exists) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Terkunci',
                            text: 'Jam Sampling 1 (Awal) sudah dikonfirmasi.'
                        });
                        return;
                    }
                    $('#sectionSampling1').show();
                    $('#sectionSampling2').hide();
                    $('#modalKonfirmasiSampling').modal('show');
                });
            });

            // Buka Modal Konfirmasi Jam Sampling ke-2 (STA / Akhir / Resampling - Opsional)
            $(document).on('click', '#btnBukaModalKonfirmasiSampling2, .btn-trigger-sampling-2', function() {
                const btn = $(this);
                btn.prop('disabled', true);
                fetchKonfirmasiData(function(r) {
                    btn.prop('disabled', false);
                    if (r && r.jam_sampling_2_exists) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Terkunci',
                            text: 'Jam Sampling ke-2 sudah dikonfirmasi.'
                        });
                        return;
                    }
                    if (!$('#jamSampling2Input').val()) {
                        $('#jamSampling2Input').val(getCurrentDateTimeLocal());
                    }
                    $('#sectionSampling1').hide();
                    $('#sectionSampling2').show();
                    $('#modalKonfirmasiSampling').modal('show');
                });
            });

            // Buka Modal Konfirmasi Jam Selesai Analisa 1
            $(document).on('click', '#btnBukaModalKonfirmasiAnalisa, .btn-trigger-analisa', function() {
                const btn = $(this);
                btn.prop('disabled', true);
                fetchKonfirmasiData(function(r) {
                    btn.prop('disabled', false);
                    if (r && r.jam_analisa_exists) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Terkunci',
                            text: 'Jam Selesai Analisa 1 sudah dikonfirmasi.'
                        });
                        return;
                    }
                    $('#sectionAnalisa1').show();
                    $('#sectionAnalisa2').hide();
                    $('#modalKonfirmasiAnalisa').modal('show');
                });
            });

            // Buka Modal Konfirmasi Jam Selesai Analisa ke-2 (Opsional)
            $(document).on('click', '#btnBukaModalKonfirmasiAnalisa2, .btn-trigger-analisa-2', function() {
                const btn = $(this);
                btn.prop('disabled', true);
                fetchKonfirmasiData(function(r) {
                    btn.prop('disabled', false);
                    if (r && r.jam_analisa_2_exists) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Terkunci',
                            text: 'Jam Selesai Analisa ke-2 sudah dikonfirmasi.'
                        });
                        return;
                    }
                    if (!$('#jamAnalisa2Input').val()) {
                        $('#jamAnalisa2Input').val(getCurrentDateTimeLocal());
                    }
                    $('#sectionAnalisa1').hide();
                    $('#sectionAnalisa2').show();
                    $('#modalKonfirmasiAnalisa').modal('show');
                });
            });

            function submitKonfirmasiWaktu(btn, tipe, inputSelector, modalSelector, labelText) {
                if (btn.prop('disabled')) return false;
                const jamVal = $(inputSelector).val();
                if (!jamVal) {
                    return Swal.fire({
                        icon: 'warning',
                        text: `Silakan isi tanggal & jam ${labelText} terlebih dahulu.`
                    });
                }

                btn.prop('disabled', true);
                Swal.fire({
                    title: `Menyimpan ${labelText}...`,
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ route('rmpm.konfirmasi.update') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: "{{ $identitas->id }}",
                        tipe: tipe,
                        jam: jamVal,
                    },
                    success: function(r) {
                        $(modalSelector).modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: r.message || `${labelText} berhasil dikonfirmasi!`
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || `Gagal menyimpan konfirmasi ${labelText}.`
                        });
                    }
                });
            }

            // Simpan Jam Sampling 1 & 2 (QC Field & Supervisor)
            $(document).on('click', '#btnSimpanSampling', function() {
                submitKonfirmasiWaktu($(this), 'sampling', '#jamSamplingInput', '#modalKonfirmasiSampling', 'Sampling 1 (Awal)');
            });
            $(document).on('click', '#btnSimpanSampling2', function() {
                submitKonfirmasiWaktu($(this), 'sampling_2', '#jamSampling2Input', '#modalKonfirmasiSampling', 'Sampling ke-2 (STA / Akhir)');
            });

            // Simpan Jam Selesai Analisa 1 & 2 (Analis Lab & Supervisor)
            $(document).on('click', '#btnSimpanAnalisa', function() {
                submitKonfirmasiWaktu($(this), 'analisa', '#jamAnalisaInput', '#modalKonfirmasiAnalisa', 'Selesai Analisa 1');
            });
            $(document).on('click', '#btnSimpanAnalisa2', function() {
                submitKonfirmasiWaktu($(this), 'analisa_2', '#jamAnalisa2Input', '#modalKonfirmasiAnalisa', 'Selesai Analisa ke-2');
            });

            // ── Universal Image Lightbox Preview ──
            let activeGalleryPhotos = [];
            let activeGalleryIndex = 0;

            function showGalleryImage(index) {
                if (!activeGalleryPhotos.length) return;
                if (index < 0) index = activeGalleryPhotos.length - 1;
                if (index >= activeGalleryPhotos.length) index = 0;
                activeGalleryIndex = index;

                const currentUrl = activeGalleryPhotos[activeGalleryIndex];
                $('#universalMainImage').attr('src', currentUrl);
                $('#universalImageDownloadBtn').attr('href', currentUrl);
                $('#universalImageModalCounter').text(`${activeGalleryIndex + 1} / ${activeGalleryPhotos.length}`).show();

                // Toggle nav buttons
                if (activeGalleryPhotos.length <= 1) {
                    $('#universalImagePrevBtn, #universalImageNextBtn').hide();
                    $('#universalThumbnailsContainer').hide();
                } else {
                    $('#universalImagePrevBtn, #universalImageNextBtn').show();
                    $('#universalThumbnailsContainer').show();
                }

                // Highlight thumbnail
                $('#universalThumbnailsContainer .thumb-item')
                    .css({
                        'opacity': '0.5',
                        'border': '2px solid transparent',
                        'transform': 'scale(1)'
                    });
                $(`#universalThumbnailsContainer .thumb-item[data-thumb-idx="${activeGalleryIndex}"]`)
                    .css({
                        'opacity': '1',
                        'border': '2px solid #0dcaf0',
                        'transform': 'scale(1.08)'
                    });
            }

            $(document).on('click', '.btn-preview-photo', function(e) {
                e.preventDefault();
                const photosData = $(this).attr('data-photos');
                const title = $(this).attr('data-title') || 'Pratinjau Foto Lampiran';
                const startIndex = parseInt($(this).attr('data-index') || 0);

                try {
                    activeGalleryPhotos = JSON.parse(photosData);
                } catch (err) {
                    activeGalleryPhotos = [];
                }

                if (!Array.isArray(activeGalleryPhotos) || activeGalleryPhotos.length === 0) {
                    const singleSrc = $(this).attr('data-src') || $(this).find('img').attr('src');
                    if (singleSrc) {
                        activeGalleryPhotos = [singleSrc];
                    } else {
                        return;
                    }
                }

                $('#universalImageModalTitle').text(title);

                // Populate thumbnails
                const thumbContainer = $('#universalThumbnailsContainer');
                thumbContainer.empty();
                if (activeGalleryPhotos.length > 1) {
                    activeGalleryPhotos.forEach((url, i) => {
                        const thumb = $(`
                        <div class="thumb-item rounded overflow-hidden shadow-sm" 
                             data-thumb-idx="${i}" 
                             style="width: 48px; height: 48px; cursor: pointer; transition: all 0.2s ease; flex-shrink: 0; opacity: 0.5;">
                            <img src="${url}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    `);
                        thumb.on('click', function() {
                            showGalleryImage(i);
                        });
                        thumbContainer.append(thumb);
                    });
                }

                showGalleryImage(startIndex);
                $('#modalUniversalImagePreview').modal('show');
            });

            $('#universalImagePrevBtn').on('click', function(e) {
                e.preventDefault();
                showGalleryImage(activeGalleryIndex - 1);
            });

            $('#universalImageNextBtn').on('click', function(e) {
                e.preventDefault();
                showGalleryImage(activeGalleryIndex + 1);
            });

            $(document).on('keydown', function(e) {
                if ($('#modalUniversalImagePreview').is(':visible')) {
                    if (e.key === 'ArrowLeft') {
                        showGalleryImage(activeGalleryIndex - 1);
                    } else if (e.key === 'ArrowRight') {
                        showGalleryImage(activeGalleryIndex + 1);
                    }
                }
            });

            // Edit Identitas RM (Detail Page Modal)
            $('#edit_identitas_jenis').on('change', function() {
                const jenisId = $(this).find('option:selected').data('id');
                const currentSup = ($('#edit_identitas_supplier').val() || '').trim();
                const currentAsal = ($('#edit_identitas_asal_bahan').val() || '').trim();
                const $supSelect = $('#edit_identitas_supplier');
                const $asalSelect = $('#edit_identitas_asal_bahan');

                if (!jenisId) return;

                $.get("{{ url('/master-data-rm/supplier/get-by-jenis-bahan') }}/" + jenisId, function(res) {
                    let opts = '<option value="">-- Pilih Supplier --</option>';
                    let matched = false;
                    if (res.status && Array.isArray(res.data)) {
                        res.data.forEach(function(s) {
                            const isSel = currentSup && String(s.nama_supplier).trim().toUpperCase() === currentSup.toUpperCase();
                            if (isSel) matched = true;
                            opts += `<option value="${s.nama_supplier}" data-id="${s.id}" ${isSel ? 'selected' : ''}>${s.nama_supplier}</option>`;
                        });
                    }
                    $supSelect.html(opts);
                    if (!matched && currentSup) {
                        $supSelect.append(new Option(currentSup, currentSup, true, true));
                    }
                });

                $.get("{{ url('/master-data-rm/asal-bahan/get-by-jenis-bahan') }}/" + jenisId, function(res) {
                    let opts = '<option value="">-- Pilih Asal Bahan --</option>';
                    let matched = false;
                    if (res.status && Array.isArray(res.data)) {
                        res.data.forEach(function(a) {
                            const isSel = currentAsal && String(a.asal_bahan).trim().toUpperCase() === currentAsal.toUpperCase();
                            if (isSel) matched = true;
                            opts += `<option value="${a.asal_bahan}" ${isSel ? 'selected' : ''}>${a.asal_bahan}</option>`;
                        });
                    }
                    $asalSelect.html(opts);
                    if (!matched && currentAsal) {
                        $asalSelect.append(new Option(currentAsal, currentAsal, true, true));
                    }
                });
            });

            $('#edit_identitas_supplier').on('change', function() {
                const supplierId = $(this).find('option:selected').data('id');
                if (!supplierId) return;
                const currentAsal = ($('#edit_identitas_asal_bahan').val() || '').trim();
                const $asalSelect = $('#edit_identitas_asal_bahan');

                $.get("{{ url('/master-data-rm/asal-bahan/get-by-supplier') }}/" + supplierId, function(res) {
                    let opts = '<option value="">-- Pilih Asal Bahan --</option>';
                    let matched = false;
                    if (res.status && Array.isArray(res.data)) {
                        res.data.forEach(function(a) {
                            const isSel = currentAsal && String(a.asal_bahan).trim().toUpperCase() === currentAsal.toUpperCase();
                            if (isSel) matched = true;
                            opts += `<option value="${a.asal_bahan}" ${isSel ? 'selected' : ''}>${a.asal_bahan}</option>`;
                        });
                    }
                    $asalSelect.html(opts);
                    if (res.data && res.data.length === 1 && !matched) {
                        $asalSelect.val(res.data[0].asal_bahan);
                    } else if (!matched && currentAsal) {
                        $asalSelect.append(new Option(currentAsal, currentAsal, true, true));
                    }
                });
            });

            $('#editIdentitasForm').on('submit', function(e) {
                e.preventDefault();
                const $form = $(this);
                if ($form.data('submitting')) return false;
                $form.data('submitting', true);

                const $btn = $('#btnSaveEditIdentitas');
                const origHtml = $btn.html();
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');
                $form.find('.form-control, .form-select').removeClass('is-invalid');
                $form.find('.invalid-feedback').text('');

                $.ajax({
                    type: 'POST',
                    url: "{{ route('rmpm.update', $identitas->id) }}",
                    data: $form.serialize() + '&_method=PUT',
                    dataType: 'json',
                    success: function(res) {
                        $('#editIdentitasModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Data identitas RM berhasil diperbarui.'
                        }).then(() => location.reload());
                    },
                    error: function(xhr) {
                        $form.data('submitting', false);
                        $btn.prop('disabled', false).html(origHtml);
                        if (xhr.status === 422 && xhr.responseJSON) {
                            const errors = xhr.responseJSON.errors || {};
                            Object.entries(errors).forEach(function([field, msgs]) {
                                $form.find(`[name="${field}"]`).addClass('is-invalid');
                                $(`#err_edit_${field}`).text(Array.isArray(msgs) ? msgs[0] : msgs);
                            });
                            const firstErr = Object.values(errors).flat()[0] || xhr.responseJSON.message || 'Validasi gagal.';
                            Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: firstErr });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan perubahan.'
                            });
                        }
                    }
                });
            });
        });
    </script>
    @endsection