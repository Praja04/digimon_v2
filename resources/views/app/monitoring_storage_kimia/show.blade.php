@extends('layouts.component.main')
@section('title', 'Detail Monitoring Storage')
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">@yield('title')</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Menu</a></li>
                                <li class="breadcrumb-item"><a
                                        href="{{ route('monitoring-storage-kimia.index') }}">Monitoring Storage</a>
                                </li>
                                <li class="breadcrumb-item active">@yield('title')</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row gx-lg-5">
                                <div class="col-xl-12">
                                    <div class="mt-xl-0 mt-5">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <h4>{{ $productionBatch->po_number }} (Nomor PO)</h4>
                                                <div class="hstack gap-3 flex-wrap">
                                                    <div><a href="#"
                                                            class="text-primary d-block">{{ Session::get('username') }}</a>
                                                    </div>
                                                    <div class="vr"></div>

                                                    <div class="text-muted">Tanggal Produksi : <span
                                                            class="text-body fw-medium">{{ $productionBatch->date }}</span>
                                                    </div>
                                                    <div class="text-end">
                                                        <button class="btn btn-primary" data-bs-toggle="modal"
                                                            data-bs-target="#inputModal">
                                                            Input Monitoring Storage
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-lg-6 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-success fs-24">
                                                                <i class="ri-drop-fill"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Variant :</p>
                                                            <h5 class="mb-0">{{ $productionBatch->variant }}</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                            <div class="col-lg-6 col-sm-6">
                                                <div class="p-2 border border-dashed rounded">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div
                                                                class="avatar-title rounded bg-transparent text-success fs-24">
                                                                <i class="ri-arrow-left-right-line"></i>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <p class="text-muted mb-1">Batch Range :</p>
                                                            <h5 class="mb-0">{{ $productionBatch->batch_range }}</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end row -->

                                        <div class="mt-4 text-muted">
                                            <h5 class="fs-14">Description :</h5>
                                            <p>{{ $productionBatch->description ?? '-' }}</p>
                                        </div>

                                        <div class="product-content mt-5">
                                            <h5 class="fs-14 mb-3">Generate Barcode :</h5>
                                            <nav>
                                                <ul class="nav nav-tabs nav-tabs-custom nav-success" id="nav-tab"
                                                    role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" id="nav-monitoring-storage-kimia-tab"
                                                            data-bs-toggle="tab" href="#nav-monitoring-storage-kimia"
                                                            role="tab" aria-controls="nav-monitoring-storage-kimia"
                                                            aria-selected="true">Monitoring Storage Kimia</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="nav-monitoring-storage-mikro-tab"
                                                            data-bs-toggle="tab" href="#nav-monitoring-storage-mikro"
                                                            role="tab" aria-controls="nav-monitoring-storage-mikro"
                                                            aria-selected="true">Monitoring Storage Mikro</a>
                                                    </li>
                                                </ul>
                                            </nav>
                                            <div class="tab-content border border-top-0 p-4"
                                                id="nav-monitoring-storage-kimia-content">
                                                <div class="tab-pane fade show active" id="nav-monitoring-storage-kimia"
                                                    role="tabpanel" aria-labelledby="nav-monitoring-storage-kimia-tab">
                                                    <div class="table-responsive">
                                                        <table class="table mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>Master Batch / Sampel</th>
                                                                    <th>Jenis Sampel</th>
                                                                    <th>QR Code (URL)</th>
                                                                    <th>Storage</th>
                                                                    <th>Status</th>
                                                                    <th>Disposisi</th>
                                                                    <th>Revisi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($productionBatch->monitoringStorageMasters as $master)
                                                                    @php
                                                                        $po = $productionBatch->po_number;
                                                                        $poCompact =
                                                                            strlen($po) === 7
                                                                                ? substr($po, 0, 4) . sprintf('%02d', (int) substr($po, 4))
                                                                                : $po;
                                                                        $masterOptKey = $masterOptionKeyMap[$master->id] ?? null;
                                                                        $hasSplitSibling = $productionBatch->monitoringStorageMasters->where('batch_range', $master->batch_range)->count() > 1 || ((int) ($master->split_ke ?? 1)) > 1;
                                                                    @endphp
                                                                    <tr class="table-light border-top border-2">
                                                                        <td colspan="7" class="py-2">
                                                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                                                    <span class="fw-bold text-primary">
                                                                                        <i class="ri-stack-line me-1"></i>Batch {{ $master->batch_range }}
                                                                                    </span>
                                                                                    @if ($hasSplitSibling)
                                                                                        <span class="badge {{ (int) ($master->split_ke ?? 1) === 2 ? 'bg-info' : 'bg-primary' }}">
                                                                                            STK {{ (int) ($master->split_ke ?? 1) }}
                                                                                        </span>
                                                                                    @endif
                                                                                    <span class="badge bg-dark-subtle text-dark">
                                                                                        Storage: {{ $master->storage ?? '-' }}
                                                                                    </span>
                                                                                    <span class="badge bg-secondary-subtle text-secondary">
                                                                                        Blending: {{ $master->nomor_blending ?? '-' }}
                                                                                    </span>
                                                                                    @if (!is_null($master->volume))
                                                                                        <span class="badge bg-success-subtle text-success">
                                                                                            Vol: {{ number_format((float) $master->volume, 0, ',', '.') }} L
                                                                                        </span>
                                                                                    @endif
                                                                                    <span class="badge bg-info-subtle text-info">
                                                                                        {{ $master->samples->count() }} Sampel
                                                                                    </span>
                                                                                </div>
                                                                                @if ($masterOptKey && isset($batchDetailsMap[$masterOptKey]))
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-outline-primary btnAddSampleForMaster"
                                                                                        data-option-key="{{ $masterOptKey }}">
                                                                                        <i class="ri-add-line"></i> Tambah Sampel
                                                                                    </button>
                                                                                @endif
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    @foreach ($master->samples as $sample)
                                                                        @php
                                                                            $kimia = $sample->kimiaAnalysis;
                                                                            $dispositionUpper = strtoupper($kimia->status ?? '');
                                                                            $rowClass = match ($dispositionUpper) {
                                                                                'NOT OK' => 'table-danger',
                                                                                'ADJUSTMENT' => 'table-warning',
                                                                                default => '',
                                                                            };
                                                                            $badgeClass = match ($dispositionUpper) {
                                                                                'NOT OK' => 'bg-danger',
                                                                                'ADJUSTMENT' => 'bg-warning text-dark',
                                                                                'OK' => 'bg-success',
                                                                                default => 'bg-secondary',
                                                                            };
                                                                            $qrStringSK = 'MONITORING-STORAGE-KIMIA/' . $po . '/' . $productionBatch->date . '/' . $sample->id;
                                                                            $barcodeStringSK = 'SK' . $poCompact . $sample->id;
                                                                        @endphp
                                                                        <tr class="{{ $rowClass }}">
                                                                            <td class="ps-4">
                                                                                <span class="text-muted me-1">&lfloor;</span>
                                                                                #{{ $sample->id }}
                                                                                @if ($sample->revisi != null)
                                                                                    <span class="badge {{ $badgeClass }} ms-1" title="Revisi ke-{{ $sample->revisi }}">
                                                                                        Rev. {{ $sample->revisi }}
                                                                                    </span>
                                                                                @endif
                                                                                @if ($sample->additionalBatches && $sample->additionalBatches->isNotEmpty())
                                                                                    @foreach ($sample->additionalBatches as $relasi)
                                                                                        <span class="badge bg-info">{{ $relasi->batch }}</span>
                                                                                    @endforeach
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                <span class="badge bg-info">{{ $sample->jenis_sampel ?? '-' }}</span>
                                                                            </td>
                                                                            <td>
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#qrModalKimia{{ $sample->id }}">
                                                                                    <i class="ri-printer-line"></i> Cetak Kode
                                                                                </button>

                                                                                <div class="modal fade" id="qrModalKimia{{ $sample->id }}" tabindex="-1" aria-hidden="true">
                                                                                    <div class="modal-dialog modal-dialog-centered">
                                                                                        <div class="modal-content shadow-sm">
                                                                                            <div class="modal-header bg-light py-2">
                                                                                                <h6 class="modal-title">Storage Kimia #{{ $sample->id }} ({{ $sample->jenis_sampel ?? '-' }})</h6>
                                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                                            </div>
                                                                                            <div class="px-3 pt-3">
                                                                                                <div class="btn-group w-100" role="group">
                                                                                                    <button type="button" class="btn btn-sm btn-primary aidc-toggle" data-target="qr-sk-{{ $sample->id }}">
                                                                                                        <i class="ri-qr-code-line me-1"></i> QR Code
                                                                                                    </button>
                                                                                                    <button type="button" class="btn btn-sm btn-outline-primary aidc-toggle" data-target="barcode-sk-{{ $sample->id }}">
                                                                                                        <i class="ri-barcode-line me-1"></i> Barcode
                                                                                                    </button>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-body text-center p-3">
                                                                                                <div id="qr-sk-{{ $sample->id }}" class="aidc-panel">
                                                                                                    <div id="qrPrintKimiaArea{{ $sample->id }}">
                                                                                                        <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($qrStringSK, 'QRCODE') }}" class="img-fluid mb-2" style="max-width:180px;">
                                                                                                        <div class="small text-muted">{{ $qrStringSK }}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div id="barcode-sk-{{ $sample->id }}" class="aidc-panel" style="display:none;">
                                                                                                    <div id="barcodePrintKimiaArea{{ $sample->id }}">
                                                                                                        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($barcodeStringSK, 'C128') }}" class="img-fluid mb-2" style="max-width:280px; height:80px;">
                                                                                                        <div class="small text-muted">{{ $barcodeStringSK }}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-footer bg-light py-2">
                                                                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
                                                                                                <button class="btn btn-sm btn-primary" onclick="printActiveAidc('sk-{{ $sample->id }}')">Cetak</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td>{{ $master->storage ?? '-' }}</td>
                                                                            <td>{{ $kimia->status ?? '-' }}</td>
                                                                            <td>
                                                                                {{ $kimia->disposition ?? '-' }}
                                                                                @if (($kimia->disposition ?? null) === 'Drain')
                                                                                    @if ($sample->not_standard == true)
                                                                                        <div class="mt-1">
                                                                                            <span class="badge bg-warning text-dark">
                                                                                                <i class="ri-time-line"></i> Menunggu Input Volume Drain oleh OP PRD
                                                                                            </span>
                                                                                        </div>
                                                                                    @else
                                                                                        <div class="mt-1">
                                                                                            <span class="badge bg-info">
                                                                                                <i class="ri-check-line"></i> Sudah Drain
                                                                                                @if (!is_null($sample->volume_drain))
                                                                                                    ({{ number_format($sample->volume_drain, 0, ',', '.') }} L)
                                                                                                @endif
                                                                                                &mdash; Siap Kirim Sampel After Drain
                                                                                            </span>
                                                                                        </div>
                                                                                    @endif
                                                                                @elseif (in_array($kimia->disposition ?? null, ['Adjustment', 'Resampling', 'Leveling', 'Jalan Bareng']) && $sample->not_standard == true)
                                                                                    <button class="btn btn-sm btn-warning btnRevisi"
                                                                                        id="btnRevisi"
                                                                                        data-id="{{ $sample->id }}"
                                                                                        data-batch="{{ $master->batch_range }}"
                                                                                        data-po="{{ $master->production_batch_id }}"
                                                                                        data-disposition="{{ $kimia->disposition }}">
                                                                                        ❗
                                                                                    </button>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                @if ($sample->revisi != null)
                                                                                    Revisi Ke-{{ $sample->revisi }}
                                                                                @else
                                                                                    -
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @empty
                                                                    <tr class="text-center">
                                                                        <td colspan="7">Tidak ada data tersedia.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade show " id="nav-monitoring-storage-mikro"
                                                    role="tabpanel" aria-labelledby="nav-monitoring-storage-mikro-tab">
                                                    <div class="table-responsive">
                                                        <table class="table mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>Master Batch / Sampel</th>
                                                                    <th>Jenis Sampel</th>
                                                                    <th>QR Code (URL)</th>
                                                                    <th>Storage</th>
                                                                    <th>Hasil</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse ($productionBatch->monitoringStorageMasters as $master)
                                                                    @php
                                                                        $po = $productionBatch->po_number;
                                                                        $poCompact =
                                                                            strlen($po) === 7
                                                                                ? substr($po, 0, 4) . sprintf('%02d', (int) substr($po, 4))
                                                                                : $po;
                                                                        $hasSplitSibling = $productionBatch->monitoringStorageMasters->where('batch_range', $master->batch_range)->count() > 1 || ((int) ($master->split_ke ?? 1)) > 1;
                                                                    @endphp
                                                                    <tr class="table-light border-top border-2">
                                                                        <td colspan="5" class="py-2">
                                                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                                                <span class="fw-bold text-primary">
                                                                                    <i class="ri-stack-line me-1"></i>Batch {{ $master->batch_range }}
                                                                                </span>
                                                                                @if ($hasSplitSibling)
                                                                                    <span class="badge {{ (int) ($master->split_ke ?? 1) === 2 ? 'bg-info' : 'bg-primary' }}">
                                                                                        STK {{ (int) ($master->split_ke ?? 1) }}
                                                                                    </span>
                                                                                @endif
                                                                                <span class="badge bg-dark-subtle text-dark">
                                                                                    Storage: {{ $master->storage ?? '-' }}
                                                                                </span>
                                                                                <span class="badge bg-info-subtle text-info">
                                                                                    {{ $master->samples->count() }} Sampel
                                                                                </span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    @foreach ($master->samples as $sample)
                                                                        @php
                                                                            $mikro = $sample->mikroAnalysis;
                                                                            $qrStringSM = 'MONITORING-STORAGE-MIKRO/' . $po . '/' . $productionBatch->date . '/' . $sample->id;
                                                                            $barcodeStringSM = 'SM' . $poCompact . $sample->id;
                                                                        @endphp
                                                                        <tr>
                                                                            <td class="ps-4">
                                                                                <span class="text-muted me-1">&lfloor;</span>
                                                                                #{{ $sample->id }}
                                                                                @if ($sample->revisi != null)
                                                                                    <span class="badge bg-secondary ms-1">Rev. {{ $sample->revisi }}</span>
                                                                                @endif
                                                                            </td>
                                                                            <td>
                                                                                <span class="badge bg-info">{{ $sample->jenis_sampel ?? '-' }}</span>
                                                                            </td>
                                                                            <td>
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#qrModalMikro{{ $sample->id }}">
                                                                                    <i class="ri-printer-line"></i> Cetak Kode
                                                                                </button>

                                                                                <div class="modal fade" id="qrModalMikro{{ $sample->id }}" tabindex="-1" aria-hidden="true">
                                                                                    <div class="modal-dialog modal-dialog-centered">
                                                                                        <div class="modal-content shadow-sm">
                                                                                            <div class="modal-header bg-light py-2">
                                                                                                <h6 class="modal-title">Storage Mikro #{{ $sample->id }} ({{ $sample->jenis_sampel ?? '-' }})</h6>
                                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                                            </div>
                                                                                            <div class="px-3 pt-3">
                                                                                                <div class="btn-group w-100" role="group">
                                                                                                    <button type="button" class="btn btn-sm btn-primary aidc-toggle" data-target="qr-sm-{{ $sample->id }}">
                                                                                                        <i class="ri-qr-code-line me-1"></i> QR Code
                                                                                                    </button>
                                                                                                    <button type="button" class="btn btn-sm btn-outline-primary aidc-toggle" data-target="barcode-sm-{{ $sample->id }}">
                                                                                                        <i class="ri-barcode-line me-1"></i> Barcode
                                                                                                    </button>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-body text-center p-3">
                                                                                                <div id="qr-sm-{{ $sample->id }}" class="aidc-panel">
                                                                                                    <div id="qrPrintMikroArea{{ $sample->id }}">
                                                                                                        <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($qrStringSM, 'QRCODE') }}" class="img-fluid mb-2" style="max-width:180px;">
                                                                                                        <div class="small text-muted">{{ $qrStringSM }}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div id="barcode-sm-{{ $sample->id }}" class="aidc-panel" style="display:none;">
                                                                                                    <div id="barcodePrintMikroArea{{ $sample->id }}">
                                                                                                        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($barcodeStringSM, 'C128') }}" class="img-fluid mb-2" style="max-width:280px; height:80px;">
                                                                                                        <div class="small text-muted">{{ $barcodeStringSM }}</div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-footer bg-light py-2">
                                                                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
                                                                                                <button class="btn btn-sm btn-primary" onclick="printActiveAidc('sm-{{ $sample->id }}')">Cetak</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td>{{ $master->storage ?? '-' }}</td>
                                                                            <td>{{ $mikro->hasil ?? '-' }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                @empty
                                                                    <tr class="text-center">
                                                                        <td colspan="5">Tidak ada data tersedia.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="inputModal" tabindex="-1" aria-labelledby="inputModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Input Monitoring Storage Kimia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="production_batch_id" value="{{ $productionBatch->id }}">
                        <input type="hidden" name="batch_range" id="batch_range">
                        <input type="hidden" name="monitoring_pasteurisasi_id" id="monitoring_pasteurisasi_id">

                        <div class="mb-3">
                            <label for="batch_selector" class="form-label">Batch <span style="color: red">*</span></label>
                            <select class="form-control" id="batch_selector"></select>
                            <small class="text-danger errorBatchRange"></small>
                        </div>

                        <div class="mb-3">
                            <label for="nomor_blending" class="form-label">Nomor Blending <span
                                    style="color: red">*</span></label>
                            <input type="text" name="nomor_blending" id="nomor_blending" class="form-control" readonly style="background-color: #f3f3f9; cursor: not-allowed;" placeholder="Otomatis dari Batch PO">
                            <small class="text-danger errorNomorBlending"></small>
                        </div>

                        <input type="hidden" name="volume" id="volume">
                        <div class="mb-3">
                            <label for="storage" class="form-label">Storage</label>
                            <input type="text" name="storage" id="storage" class="form-control" readonly style="background-color: #f3f3f9; cursor: not-allowed;" placeholder="Otomatis dari Batch PO">
                            <small class="text-danger errorStorage"></small>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_sampel" class="form-label">Jenis Sampel <span style="color: red">*</span></label>
                            <select name="jenis_sampel" id="jenis_sampel" class="form-control">
                                <option value="">-- Pilih Jenis Sampel --</option>
                                <option value="Awal">Awal</option>
                                <option value="Outlet">Outlet</option>
                                <option value="Tengah">Tengah</option>
                                <option value="Akhir">Akhir</option>
                                <option value="Inlet">Inlet</option>
                                <option value="After Drain">After Drain</option>
                            </select>
                            <small class="text-danger errorJenisSampel"></small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="save">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Generate Ulang -->
    <div class="modal fade" id="modalRevisi" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="formRevisi">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Generate Revisi Batch</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_revisi_blending" id="id_revisi_blending">
                        <input type="hidden" name="id_productbatch_revisi_blending"
                            id="id_productbatch_revisi_blending">
                        <input type="hidden" name="disposition_revisi_blending" id="disposition_revisi_blending">
                        <input type="hidden" id="revisi_additional_batch_po_id" name="revisi_additional_batch_po_id">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="batch_number">Nomor Batch</label>
                                <input type="text" name="batch_number_blending" id="batch_number_blending"
                                    class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="revisi">Revisi Ke- </label>
                                <input type="text" name="revisi_blending" id="revisi_blending" class="form-control"
                                    readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3" id="group_no_blending_revisi">
                                <label class="form-label">Nomor Blending <span style="color: red;">*</span></label>
                                <input type="text" class="form-control" name="no_blending_revisi"
                                    id="no_blending_revisi">
                                <small class="text-danger errorNoBlendingRevisi"></small>
                            </div>
                            <div class="col-md-6 mb-3" id="group_volume_revisi">
                                <label class="form-label" id="label_volume_revisi">Volume After <span style="color: red;">*</span></label>
                                <input type="text" class="form-control comma-input" placeholder="Contoh: 0,00"
                                    name="volume_revisi" id="volume_revisi">
                                <small class="text-danger errorVolumeRevisi"></small>
                            </div>
                        </div>

                        <!-- Info Real-Time Drain (Clean Full Width) -->
                        <div id="drain_calc_info" class="d-none mb-3 py-2 px-3 rounded d-flex justify-content-between align-items-center" style="background-color: #f3f6f9; border: 1px solid #e9ebec;">
                            <span class="text-muted small">
                                <i class="ri-information-line me-1 text-primary"></i> Volume Saat Ini: <strong id="drain_prev_vol" class="text-dark">0</strong>
                            </span>
                            <span class="text-muted small">
                                Setelah Drain: <strong id="drain_after_vol" class="text-primary fw-bold">0</strong>
                            </span>
                        </div>

                        <!-- Storage (full width) -->
                        <div class="mb-3">
                            <label for="storage_revisi" class="form-label">Storage (Optional)</label>
                            <select name="storage_revisi" id="storage_revisi" class="form-control">
                                <option value="">-- Pilih Storage --</option>
                                <optgroup label="A">
                                    <option value="A1">A1</option>
                                    <option value="A2">A2</option>
                                    <option value="A3">A3</option>
                                    <option value="A4">A4</option>
                                    <option value="A5">A5</option>
                                </optgroup>
                                <optgroup label="B">
                                    <option value="B1">B1</option>
                                    <option value="B2">B2</option>
                                    <option value="B3">B3</option>
                                    <option value="B4">B4</option>
                                    <option value="B5">B5</option>
                                </optgroup>
                                <optgroup label="C">
                                    <option value="C1">C1</option>
                                    <option value="C2">C2</option>
                                    <option value="C3">C3</option>
                                    <option value="C4">C4</option>
                                    <option value="C5">C5</option>
                                </optgroup>
                                <optgroup label="D">
                                    <option value="D1">D1</option>
                                    <option value="D2">D2</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="D5">D5</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="additional_batch_group">
                            <label class="form-label">Pilih Batch Tambahan</label>
                            <select name="additional_batch" id="additional_batch" class="form-control">
                                <option value="">-- Pilih Batch --</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button id="save_revisi_blending" type="submit" class="btn btn-primary">Generate Ulang</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.comma-input').forEach(function(el) {
            el.addEventListener('input', function() {
                const value = this.value;
                if (value.includes('.')) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Format Salah!',
                        text: 'Gunakan tanda koma (,) untuk desimal, bukan titik (.)',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });
                    this.value = value.replace(/\./g, ',');
                }
            });
        });

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.aidc-toggle');
            if (!btn) return;

            const modal = btn.closest('.modal-content');
            modal.querySelectorAll('.aidc-panel').forEach(p => p.style.display = 'none');
            document.getElementById(btn.dataset.target).style.display = 'block';

            modal.querySelectorAll('.aidc-toggle').forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
        });

        // Cetak Struk Thermal Direct ke Server Printer (Auto Direct dengan fallback ke Browser Print)
        window.cetakThermalDirect = function(sampleId, sampleKind, codeType, fallbackPrintAreaId) {
            Swal.fire({
                title: 'Mengirim Ke Printer Server...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: "POST",
                url: "{{ route('monitoring-storage-kimia.cetak-code', '') }}/" + sampleId,
                data: {
                    type: sampleKind || 'kimia',
                    code_type: codeType || 'qr'
                },
                dataType: "json",
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dicetak',
                        text: response.message,
                        timer: 1800,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.close();
                    if (fallbackPrintAreaId) {
                        console.warn('Direct Thermal Print gagal, memicu browser print fallback:', xhr.responseJSON?.message || xhr.statusText);
                        printQR(fallbackPrintAreaId);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Cetak Printer',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat mengirim perintah cetak ke printer.'
                        });
                    }
                }
            });
        };

        function printActiveAidc(aidcKey) {
            const qrPanel = document.getElementById('qr-' + aidcKey);
            const isQR = qrPanel && qrPanel.style.display !== 'none';
            const modal = (qrPanel || document.getElementById('barcode-' + aidcKey)).closest('.modal-body');
            const printEl = modal.querySelector(isQR ? '[id^="qrPrint"]' : '[id^="barcodePrint"]');

            // aidcKey format: "sk-{sampleId}" (Kimia) atau "sm-{sampleId}" (Mikro)
            const parts = String(aidcKey).split('-');
            const prefix = parts[0];
            const sampleId = parts[1];
            const sampleKind = (prefix === 'sm') ? 'mikro' : 'kimia';
            const codeType = isQR ? 'qr' : 'barcode';

            if (sampleId) {
                cetakThermalDirect(sampleId, sampleKind, codeType, printEl ? printEl.id : null);
            } else if (printEl) {
                printQR(printEl.id);
            }
        }

        const allBatches = @json($filteredBatchGroups);
        const validBatches = @json($newMasterBatchGroups ?? []);
        const batchDetailsMap = @json($batchDetailsMap ?? []);

        function populateBatchOptions(lockedOptionKey = null) {
            const $start = $('#batch_selector');
            $start.empty();

            // Mode Tambah Sampel dari baris Master: kunci khusus ke Master tersebut
            if (lockedOptionKey && batchDetailsMap[lockedOptionKey]) {
                const detail = batchDetailsMap[lockedOptionKey];
                const label = detail.label || detail.batch_range || lockedOptionKey;
                $start.append(`<option value="${lockedOptionKey}" selected>${label}</option>`);
                $start.prop('disabled', true).css({ 'background-color': '#f3f3f9', 'cursor': 'not-allowed' });
                $('#inputModal .modal-title').text(`Tambah Sampel — Batch ${label}`);
                $('#save').prop('disabled', false);
                return;
            }

            // Mode Input Master Baru (dari tombol atas "Input Monitoring Storage")
            $start.prop('disabled', false).css({ 'background-color': '', 'cursor': '' });
            $('#inputModal .modal-title').text('Input Monitoring Storage Kimia (Batch Baru)');

            if (!validBatches || validBatches.length === 0) {
                const emptyMsg = (allBatches && allBatches.length > 0)
                    ? 'Semua batch sudah dibuat Master-nya — gunakan tombol "+ Tambah Sampel" pada baris Master di tabel'
                    : 'Belum ada Batch yang diinput di Monitoring Pasteurisasi (PRD)';
                $start.append(`<option value="" disabled selected>${emptyMsg}</option>`);
                $('#batch_range').val('');
                $('#monitoring_pasteurisasi_id').val('');
                $('#nomor_blending').val('');
                $('#volume').val('');
                $('#storage').val('');
                $('#save').prop('disabled', true);
                return;
            }

            $('#save').prop('disabled', false);
            validBatches.forEach(optKey => {
                const detail = (typeof batchDetailsMap !== 'undefined' && batchDetailsMap[optKey]) ? batchDetailsMap[optKey] : null;
                const label = detail && detail.label ? detail.label : optKey;
                $start.append(`<option value="${optKey}">${label}</option>`);
            });
        }

        $('body').on('click', '.btnRevisi, #btnRevisi', function() {
            $('#formRevisi')[0].reset();
            $('.form-control').removeClass('is-invalid');
            $('.text-danger').html('');

            let poId = $(this).data('po');
            let id_blending = $(this).data('id');
            let batch = $(this).data('batch');
            let disposition = $(this).data('disposition');

            $('#id_revisi_blending').val(id_blending);
            $('#id_productbatch_revisi_blending').val(poId);
            $('#batch_range_revisi_blending').val(batch);
            $('#disposition_revisi_blending').val(disposition);
            $('#revisi_additional_batch_po_id').val('');

            // Reset semua field batch tambahan
            $('#additional_batch_group').addClass('d-none');
            $('#additional_batch_group_2').addClass('d-none');
            $('#additional_batch').empty();

            // Handle field volume berdasarkan disposisi:
            // - Resampling: sembunyikan Volume After
            // - Drain: tampilkan dan ubah label menjadi "Volume Drain"
            // - Lainnya: tampilkan dengan label default "Volume After"
            if (disposition === 'Resampling') {
                $('#group_volume_revisi').addClass('d-none');
                $('#group_no_blending_revisi').removeClass('col-md-6').addClass('col-md-12');
                $('#drain_calc_info').addClass('d-none');
            } else if (disposition === 'Drain') {
                $('#group_volume_revisi').removeClass('d-none');
                $('#group_no_blending_revisi').removeClass('col-md-12').addClass('col-md-6');
                $('#label_volume_revisi').html('Volume Drain <span style="color: red;">*</span>');
                $('#volume_revisi').attr('placeholder', 'Contoh: 1000');
                $('#drain_calc_info').removeClass('d-none');
            } else {
                $('#group_volume_revisi').removeClass('d-none');
                $('#group_no_blending_revisi').removeClass('col-md-12').addClass('col-md-6');
                $('#label_volume_revisi').html('Volume After <span style="color: red;">*</span>');
                $('#volume_revisi').attr('placeholder', 'Contoh: 0,00');
                $('#drain_calc_info').addClass('d-none');
            }

            // Ambil nomor revisi terakhir
            $.ajax({
                type: "GET",
                url: "{{ route('monitoring-storage-kimia.getLastRevisi') }}",
                data: {
                    id: id_blending,
                    production_batch_id: poId,
                    batch_range: batch
                },
                dataType: "json",
                success: function(res) {
                    // Tampilkan nomor batch dan revisi
                    $('#batch_number_blending').val(batch);
                    $('#revisi_blending').val(res.revisi);
                    $('#no_blending_revisi').val(res.nomor_blending);
                    $('#storage_revisi').val(res.storage);

                    let prevVol = parseFloat(res.volume) || 0;
                    $('#volume_revisi').data('prev-volume', prevVol);

                    if (disposition === 'Drain') {
                        $('#volume_revisi').val('');
                        $('#drain_prev_vol').text(prevVol.toLocaleString('id-ID'));
                        $('#drain_after_vol').text(prevVol.toLocaleString('id-ID'));
                    } else {
                        $('#volume_revisi').val(res.volume);
                    }


                    // Handle berdasarkan disposition
                    if (disposition === 'Leveling') {
                        // Tampilkan batch tambahan 1 dan 2
                        $('#additional_batch_group').removeClass('d-none');
                        $('#additional_batch_group_2').removeClass('d-none');

                        $('#additional_batch').append(
                            '<option value="">-- Pilih Batch --</option>');

                        // Load available batches
                        $.ajax({
                            type: "GET",
                            url: "{{ route('monitoring-storage-kimia.getAvailableAdditionalBatch') }}",
                            data: {
                                production_batch_id: poId,
                                exclude_batch: batch
                            },
                            dataType: "json",
                            success: function(batchRes) {
                                batchRes.data.forEach(function(batchItem) {
                                    let option =
                                        `<option data-id_additional_po="${batchItem.po_id}" value="${batchItem.batch_range}">Batch ${batchItem.batch_range} (PO ${batchItem.po_number})</option>`;
                                    $('#additional_batch').append(option);
                                    $('#additional_batch_2').append(option);
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan',
                                    text: 'Gagal memuat data batch tambahan.'
                                });
                            }
                        });

                    } else if (disposition === 'Jalan Bareng') {
                        // Tampilkan batch tambahan 1 dan 2
                        $('#additional_batch_group').removeClass('d-none');
                        $('#additional_batch_group_2').removeClass('d-none');

                        $('#additional_batch').append(
                            '<option value="">-- Pilih Batch --</option>');

                        // Load jalan bareng batches
                        $.ajax({
                            type: "GET",
                            url: "{{ route('monitoring-storage-kimia.getJalanBareng') }}",
                            data: {
                                production_batch_id: poId
                            },
                            dataType: "json",
                            success: function(batchRes) {
                                let seen = new Set();
                                batchRes.data.forEach(function(batchItem) {
                                    let value =
                                        `${batchItem.batch_range}-${batchItem.po_number}`;
                                    if (!seen.has(value)) {
                                        seen.add(value);
                                        let option =
                                            `<option data-id_additional_po="${batchItem.po_id}" value="${batchItem.batch_range}">Batch ${batchItem.batch_range} (PO ${batchItem.po_number})</option>`;
                                        $('#additional_batch').append(option);
                                        $('#additional_batch_2').append(option);
                                    }
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan',
                                    text: 'Gagal memuat data batch jalan bareng.'
                                });
                            }
                        });

                    } else {
                        // Disposition lain: sembunyikan batch tambahan
                        $('#additional_batch_group').addClass('d-none');
                        $('#additional_batch_group_2').addClass('d-none');
                        $('#id_productbatch_revisi_blending').val(poId);
                    }

                    $('#modalRevisi').modal('show');
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: 'Gagal mengambil data revisi.'
                    });
                }
            });
        });

        $('#volume_revisi').on('input', function() {
            let disposition = $('#disposition_revisi_blending').val();
            if (disposition === 'Drain') {
                let prevVol = parseFloat($(this).data('prev-volume')) || 0;
                let valStr = $(this).val().replace(/\s/g, '').replace(',', '.');
                let drainVol = parseFloat(valStr) || 0;
                let afterVol = Math.max(0, prevVol - drainVol);

                $('#drain_prev_vol').text(prevVol.toLocaleString('id-ID'));
                if (drainVol > prevVol) {
                    $('#drain_after_vol').html(`<span class="text-danger">${afterVol.toLocaleString('id-ID')} (Drain melebihi volume saat ini!)</span>`);
                } else {
                    $('#drain_after_vol').html(`<span class="text-primary">${afterVol.toLocaleString('id-ID')}</span>`);
                }
            }
        });

        function printQR(id) {
            const printArea = document.getElementById(id);

            if (!printArea) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Area print tidak ditemukan'
                });
                return;
            }

            const qrImage = printArea.querySelector('img');
            const qrLabel = printArea.querySelector('.small.text-muted');

            if (!qrImage) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'QR Code tidak ditemukan'
                });
                return;
            }

            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);

            if (isMobile) {
                printQRMobile(qrImage, qrLabel);
            } else {
                printQRDesktop(qrImage, qrLabel);
            }
        }

        function printQRDesktop(qrImage, qrLabel) {
            const printWindow = window.open('', '_blank', 'width=320,height=400');

            if (!printWindow) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pop-up Diblokir',
                    text: 'Mohon izinkan pop-up untuk print.'
                });
                return;
            }

            printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Print QR</title>
                <style>
                    @page {
                        /* size: 75mm 100mm; */
                        size: 58mm 80mm;
                        margin: 0;
                    }
                    
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    
                    html, body {
                        /* width: 75mm; */
                        /* height: 100mm; */
                        width: 58mm;
                        /* height: 80mm; */
                        margin: 0 auto;
                        font-family: Arial, sans-serif;
                        background: white;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    
                    .container {
                        /* width: 75mm; */
                        /* height: 100mm; */
                        width: 58mm;
                        /* height: 80mm; */
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        text-align: center;
                        padding: 4mm;
                        page-break-after: avoid;
                        page-break-inside: avoid;
                        break-after: avoid;
                        break-inside: avoid;
                    }

                    .qr-image {
                        /* width: 58mm; */
                        /* height: 58mm; */
                        width: 44mm;
                        height: 44mm;
                        display: block;
                        flex-shrink: 0;
                    }
                        
                    .barcode-image {
                        width: 44mm;
                        height: 18mm;
                        display: block;
                        flex-shrink: 0;
                    }

                    .qr-label {
                        font-size: 8pt;
                        color: #000;
                        word-wrap: break-word;
                        line-height: 1.4;
                        margin-top: 3mm;
                        width: 100%;
                        overflow: hidden; 
                    }
                    
                    @media print {
                        html, body {
                            /* width: 75mm; */
                            /* height: 100mm; */
                            width: 58mm;
                            height: 80mm;
                            overflow: hidden;
                        }
                        .container {
                            page-break-after: avoid;
                            break-after: avoid;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <img src="${qrImage.src}" alt="QR" class="${qrImage.naturalWidth === qrImage.naturalHeight ? 'qr-image' : 'barcode-image'}">
                    <div class="qr-label"><strong>${qrLabel ? qrLabel.textContent.trim() : ''}</strong></div>
                </div>
            </body>
            </html>
            `);

            printWindow.document.close();

            printWindow.onload = function() {
                setTimeout(function() {
                    printWindow.focus();
                    printWindow.print();
                    setTimeout(function() {
                        printWindow.close();
                    }, 500);
                }, 250);
            };
        }

        function printQRMobile(qrImage, qrLabel) {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            const isBarcode = qrImage.naturalWidth > qrImage.naturalHeight;

            if (isBarcode) {
                canvas.width = 1200;
                canvas.height = 600;
            } else {
                canvas.width = 600;
                canvas.height = 750;
            }

            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function() {
                let imgW, imgH, imgX, imgY;

                if (isBarcode) {
                    imgW = 1100;
                    imgH = 320;
                    imgX = (canvas.width - imgW) / 2;
                    imgY = 60;
                } else {
                    const qrSize = 500;
                    imgW = qrSize;
                    imgH = qrSize;
                    imgX = (canvas.width - qrSize) / 2;
                    imgY = (canvas.height - qrSize) / 2 - 30;
                }

                ctx.drawImage(img, imgX, imgY, imgW, imgH);

                ctx.fillStyle = 'black';
                ctx.font = `bold ${isBarcode ? '56px' : '36px'} Arial`;
                ctx.textAlign = 'center';
                const labelText = qrLabel ? qrLabel.textContent.trim() : '';
                const maxWidth = isBarcode ? 1100 : 560;
                const lineHeight = isBarcode ? 65 : 40;
                const words = labelText.split('/');
                let line = '';
                let y = imgY + imgH + (isBarcode ? 70 : 50);

                words.forEach((word, index) => {
                    if (index > 0) line += '/';
                    const testLine = line + word;
                    const metrics = ctx.measureText(testLine);
                    if (metrics.width > maxWidth && index > 0) {
                        ctx.fillText(line, canvas.width / 2, y);
                        line = word;
                        y += lineHeight;
                    } else {
                        line = testLine;
                    }
                });
                ctx.fillText(line, canvas.width / 2, y);

                canvas.toBlob(function(blob) {
                    if (navigator.share && navigator.canShare && navigator.canShare({
                            files: [new File([blob], 'code.png', {
                                type: 'image/png'
                            })]
                        })) {
                        navigator.share({
                            files: [new File([blob], 'barcode.png', {
                                type: 'image/png'
                            })],
                            title: 'Print Kode Pelarutan'
                        }).catch(() => fallbackPrint(blob));
                    } else {
                        fallbackPrint(blob);
                    }
                }, 'image/png');
            };

            img.onerror = function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal memuat kode'
                });
            };
            img.src = qrImage.src;
        }

        function fallbackPrint(blob) {
            const url = URL.createObjectURL(blob);
            const printWindow = window.open(url, '_blank');

            if (!printWindow) {
                Swal.fire({
                    icon: 'error',
                    title: 'Pop-up Diblokir',
                    text: 'Mohon izinkan pop-up untuk print.'
                });
                return;
            }

            printWindow.onload = function() {
                setTimeout(function() {
                    printWindow.print();
                }, 500);
            };
        }

        function isMobileDevice() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        }

        const masterSampleTypes = ['Awal', 'Outlet', 'Tengah', 'Akhir', 'Inlet', 'After Drain'];

        function resetJenisSampel(usedSamples = []) {
            let optionsHtml = '<option value="">-- Pilih Jenis Sampel --</option>';
            masterSampleTypes.forEach(function(sample) {
                if (usedSamples.includes(sample)) {
                    optionsHtml += `<option value="${sample}" disabled style="color: #999;">${sample} (Sudah diinput)</option>`;
                } else {
                    optionsHtml += `<option value="${sample}">${sample}</option>`;
                }
            });
            $('#jenis_sampel').html(optionsHtml);
        }

        $('#batch_selector').on('change', function() {
            const selectedKey = $(this).val();

            if (!selectedKey) {
                $('#batch_range').val('');
                $('#monitoring_pasteurisasi_id').val('');
                $('#nomor_blending').val('');
                $('#volume').val('');
                $('#storage').val('');
                resetJenisSampel([]);
                return;
            }

            // Langsung update seketika dari batchDetailsMap (0 ms, cepat tanpa delay)
            if (typeof batchDetailsMap !== 'undefined' && batchDetailsMap[selectedKey]) {
                const instantData = batchDetailsMap[selectedKey];
                $('#batch_range').val(instantData.batch_range || selectedKey);
                $('#monitoring_pasteurisasi_id').val(instantData.monitoring_pasteurisasi_id || '');
                $('#nomor_blending').val(instantData.nomor_blending || '');
                $('#volume').val(instantData.volume || '');
                $('#storage').val(instantData.storage || '');
                resetJenisSampel(instantData.used_samples || []);
                if (instantData.needs_after_drain) {
                    $('#jenis_sampel').val('After Drain');
                }
                return;
            }

            const selectedBatch = selectedKey.split('|')[0];
            $('#batch_range').val(selectedBatch);
            $('#monitoring_pasteurisasi_id').val('');

            $.ajax({
                type: "GET",
                url: "{{ route('monitoring-storage-kimia.getBatchData') }}",
                data: {
                    production_batch_id: "{{ $productionBatch->id }}",
                    batch_range: selectedBatch
                },
                dataType: "json",
                success: function(response) {
                    Swal.close();

                    if (response.status === 'success' && response.data) {
                        const data = response.data;

                        $('#nomor_blending').val(data.nomor_blending || '');

                        if (data.volume_after_cooling) {
                            const formattedVolume = parseFloat(data.volume_after_cooling)
                                .toFixed(2)
                                .replace('.', ',');
                            $('#volume').val(formattedVolume);
                        } else {
                            $('#volume').val('');
                        }

                        if (data.storage) {
                            $('#storage').val(data.storage);
                        } else {
                            $('#storage').val('');
                        }

                        resetJenisSampel(data.used_samples || []);
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Tidak Lengkap',
                            text: 'Beberapa data mungkin perlu diisi manual',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();

                    let errorMessage = 'Gagal memuat data batch dari Portal Produksi';
                    let errorTitle = 'Kesalahan';

                    if (xhr.status === 404) {
                        errorTitle = 'Data Tidak Ditemukan';
                        errorMessage = 'Data monitoring pasteurisasi tidak ditemukan untuk batch ini.';
                    } else if (xhr.status === 401) {
                        errorTitle = 'Autentikasi Gagal';
                        errorMessage = 'Koneksi ke Portal Produksi gagal. Hubungi administrator.';
                    } else if (xhr.status === 0 || xhr.statusText === 'timeout') {
                        errorTitle = 'Timeout';
                        errorMessage = 'Koneksi ke Portal Produksi timeout. Coba lagi.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: errorTitle,
                        html: `<p>${errorMessage}</p><small>Silakan isi form secara manual atau coba lagi.</small>`,
                        confirmButtonText: 'OK'
                    });

                    $('#nomor_blending').val('');
                    $('#volume').val('');
                    $('#storage').val('');
                    resetJenisSampel([]);
                }
            });
        });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            populateBatchOptions();
            resetJenisSampel([]);

            if ($('#batch_selector').val()) {
                $('#batch_selector').trigger('change');
            }

            $('#inputModal').on('show.bs.modal', function() {
                $('#form')[0].reset();
                $('.form-control').removeClass('is-invalid');
                $('.text-danger').html('');
                const preselect = $(this).data('preselect-option') || null;
                $(this).removeData('preselect-option');
                populateBatchOptions(preselect);
                resetJenisSampel([]);
                if ($('#batch_selector').val()) {
                    $('#batch_selector').trigger('change');
                }
            });

            $('body').on('click', '.btnAddSampleForMaster', function() {
                const optKey = $(this).data('option-key');
                $('#inputModal').data('preselect-option', optKey);
                $('#inputModal').modal('show');
            });

            $('#form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    data: $(this).serialize(),
                    url: "{{ route('monitoring-storage-kimia.store') }}",
                    type: "POST",
                    dataType: 'json',
                    beforeSend: function() {
                        $('#save').prop('disabled', true).html(
                            '<i class="mdi mdi-loading mdi-spin me-2"></i> Proses...'
                        );

                        $('.form-control').removeClass('is-invalid');
                        $('.text-danger').html('');
                    },
                    complete: function() {
                        $('#save').prop('disabled', false).text('Simpan');
                    },
                    success: function(response) {
                        $('#inputModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: response.message,
                        }).then(() => {
                            window.location.reload()
                        });
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;

                        if (xhr.status === 409 && response && response.message) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Gagal Disimpan',
                                text: response.message,
                            });
                            $('#save').prop('disabled', false).text('Simpan');
                            return;
                        }

                        if (xhr.status === 422) {
                            let errors = response.errors;
                            if (errors.batch_start) {
                                $('#batch_start').addClass('is-invalid');
                                $('.errorBatchStart').html(errors.batch_start.join(
                                    '<br>'));
                            }
                            if (errors.batch_end) {
                                $('#batch_end').addClass('is-invalid');
                                $('.errorBatchEnd').html(errors.batch_end.join(
                                    '<br>'));
                            }
                            if (errors.nomor_blending) {
                                $('#nomor_blending').addClass('is-invalid');
                                $('.errorNomorBlending').html(errors.nomor_blending
                                    .join(
                                        '<br>'));
                            }

                            if (errors.volume) {
                                $('#volume').addClass('is-invalid');
                                $('.errorVolume').html(errors.volume.join('<br>'));
                            }

                            if (errors.jenis_sampel) {
                                $('#jenis_sampel').addClass('is-invalid');
                                $('.errorJenisSampel').html(errors.jenis_sampel.join('<br>'));
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan',
                                text: 'Terjadi kesalahan, silakan coba lagi.',
                            });
                        }
                    }
                })
            })

            $('#formRevisi').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    data: $(this).serialize(),
                    url: "{{ route('monitoring-storage-kimia.storeRevisi') }}",
                    type: "POST",
                    dataType: 'json',
                    beforeSend: function() {
                        $('#save_revisi_blending').prop('disabled', true).html(
                            '<i class="mdi mdi-loading mdi-spin me-2"></i> Proses...'
                        );

                        $('.form-control').removeClass('is-invalid');
                        $('.text-danger').html('');
                    },
                    complete: function() {
                        $('#save_revisi_blending').prop('disabled', false).text(
                            'Generate Ulang');
                    },
                    success: function(response) {
                        $('#modalRevisi').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: response.message,
                        }).then(() => {
                            window.location.reload()
                        });
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;

                        if (xhr.status === 409 && response && response.message) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Gagal Disimpan',
                                text: response.message,
                            });
                            $('#save_revisi_blending').prop('disabled', false).text(
                                'Generate Ulang');
                            return;
                        }

                        if (xhr.status === 422) {
                            let errors = response.errors;
                            if (errors.no_blending_revisi) {
                                $('#no_blending_revisi').addClass('is-invalid');
                                $('.errorNoBlendingRevisi').html(errors
                                    .no_blending_revisi.join(
                                        '<br>'));
                            }

                            if (errors.volume_revisi) {
                                $('#volume_revisi').addClass('is-invalid');
                                $('.errorVolumeRevisi').html(errors.volume_revisi
                                    .join('<br>'));
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan',
                                text: 'Terjadi kesalahan, silakan coba lagi.',
                            });
                        }
                    }
                })
            })
        });
    </script>
@endsection
