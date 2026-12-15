@extends('layouts.component.main')

@section('title')
    Sampling Pouch
@endsection

@section('content')
@php
    $samplePertama = is_array($sampling?->hasil_sampel)
        ? ($sampling->hasil_sampel[0] ?? [])
        : [];

    $barcodeValue = old(
        'barcode',
        $samplePertama['barcode'] ?? ''
    );

    $qrCodeValue = old(
        'qr_code',
        $samplePertama['qr_code'] ?? ''
    );

    $isForeman =
        auth()->check()
        && in_array(auth()->user()?->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true);

    $isFinal =
        $sampling?->status_proses === 'final';

    // Jika sudah Final, hanya Foreman yang boleh koreksi.
    $isLocked =
        $isFinal
        && ! $isForeman;
@endphp
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Sampling Pouch</h4>
                        <p class="text-muted mb-0 mt-1">Rincian pemeriksaan Pouch berdasarkan nomor SPB.</p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('rmpm.pm') }}">Packaging Material</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('rmpm.pm.pouch') }}">Pouch</a></li>
                            <li class="breadcrumb-item active">Sampling</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div id="alertContainer" class="mb-3"></div>

        @if ($sampling?->status_proses === 'draft')
            <div class="alert alert-warning">
                <i class="mdi mdi-content-save-edit-outline me-1"></i>
                Data sementara ditemukan. Silakan lanjutkan pengisian lalu pilih
                <strong>Simpan Final</strong>.
            </div>
        @endif

        @if ($isLocked)
            <div class="alert alert-info">
                <i class="mdi mdi-lock-outline me-1"></i>
                Data sampling ini sudah <strong>Final</strong>.
                Data hanya dapat dilihat. Koreksi data final hanya dapat dilakukan oleh
                <strong>Foreman</strong>.
            </div>
        @elseif ($isFinal && $isForeman)
            <div class="alert alert-warning">
                <i class="mdi mdi-account-edit-outline me-1"></i>
                Data sampling ini sudah <strong>Final</strong>.
                Anda login sebagai <strong>Foreman</strong>, sehingga data masih dapat dikoreksi.
            </div>
        @endif

        <form
            id="pouchSamplingForm"
            method="POST"
            action="{{ route(
                'rmpm.pm.pouch.sampling.store',
                $packagingIncoming
            ) }}"
            enctype="multipart/form-data"
        >
            @csrf

            <fieldset
                id="samplingFieldset"
                @disabled($isLocked)
            >
            <div class="card border-0 shadow-sm sampling-card">
                <div class="sampling-header">
                    <div>
                        <span class="sampling-label">PACKAGING ONLINE</span>
                        <h2 class="mb-1">POUCH</h2>
                        <p class="mb-0">Pemeriksaan ukuran, seal, ketebalan, berat, dan visual Pouch.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @include('app.rmpm.partials.pm-sampling-trigger')
                        <div class="sampling-header-icon"><i class="mdi mdi-clipboard-check-outline"></i></div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="section-title"><i class="mdi mdi-information-outline"></i> Identitas Incoming</div>

                    <div class="row g-3 mb-4">
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">Nomor SPB</label>
                            <input type="text" class="form-control bg-light" value="{{ $packagingIncoming->no_spb ?? '-' }}" readonly>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" class="form-control bg-light" value="{{ $packagingIncoming->supplier?->nama ?? $packagingIncoming->supplier?->nama_supplier ?? '-' }}" readonly>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">Nomor Mobil</label>
                            <input type="text" class="form-control bg-light" value="{{ $packagingIncoming->no_mobil ?? '-' }}" readonly>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">Nama Item</label>
                            <input type="text" class="form-control bg-light" value="{{ $packagingIncoming->jenisMaterial?->nama ?? '-' }}" readonly>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">Qty</label>
                            <input
                                type="number"
                                id="qty"
                                name="qty"
                                class="form-control bg-light"
                                min="0"
                                value="{{ $packagingIncoming->jumlah }}"
                                readonly
                            >
                            <small class="text-muted d-block mt-1">
                                Qty mengikuti Quantity Incoming dari Incoming PM dan tidak perlu diisi ulang.
                            </small>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label class="form-label">UOM</label>
                            <input
                                type="text"
                                id="uom"
                                name="uom"
                                class="form-control bg-light"
                                value="{{ $packagingIncoming->uom?->nama ?? $packagingIncoming->uom?->nama_uom ?? $packagingIncoming->uom?->kode ?? old('uom', $sampling?->uom ?? 'Pcs') }}"
                                readonly
                            >
                        </div>
                    </div>

                    <div class="section-title"><i class="mdi mdi-flask-outline"></i> Informasi Sampel</div>

                    @php
                        $isForeman = in_array(auth()->user()?->role, ['Foreman', 'Supervisor', 'Head Of Dapartement'], true);
                        $defaultPouchExpDate = $sampling?->exp_date 
                            ? \Carbon\Carbon::parse($sampling->exp_date)->format('Y-m-d') 
                            : ($packagingIncoming->exp_date 
                                ? \Carbon\Carbon::parse($packagingIncoming->exp_date)->format('Y-m-d') 
                                : ($packagingIncoming->tanggal_kedatangan 
                                    ? \Carbon\Carbon::parse($packagingIncoming->tanggal_kedatangan)->addMonths(6)->format('Y-m-d') 
                                    : ''));
                    @endphp

                    <div class="row g-3 mb-4">
                        <div class="col-xl-4 col-md-6">
                            <label for="jumlah_sampel" class="form-label">Jumlah Sampel</label>
                            <input
                                type="number"
                                id="jumlah_sampel"
                                name="jumlah_sampel"
                                class="form-control bg-light"
                                min="1"
                                max="275"
                                value="{{ $packagingIncoming->jumlah_sampel }}"
                                readonly
                                required
                            >
                            <small class="text-muted d-block mt-1">
                                Jumlah sampel mengikuti data Incoming PM dan tidak perlu diisi ulang.
                            </small>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label for="no_batch" class="form-label">Nomor Batch</label>
                            <input
                                type="text"
                                name="no_batch"
                                id="no_batch"
                                class="form-control"
                                value="{{ old('no_batch', $sampling?->no_batch) }}"
                                placeholder="Masukkan nomor batch"
                            >
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <label for="exp_date" class="form-label">Expired Date</label>
                            <input
                                type="date"
                                name="exp_date"
                                id="exp_date"
                                class="form-control @if(!$isForeman) bg-light @endif"
                                value="{{ old('exp_date', $defaultPouchExpDate) }}"
                                @if(!$isForeman) readonly tabindex="-1" style="cursor: not-allowed;" @endif
                            >
                        </div>
                    </div>

                    <div class="section-title"><i class="mdi mdi-flask-outline"></i> Hasil Pemeriksaan Sampel</div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle inspection-table">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="th-col" data-col="all" title="Klik untuk blok seluruh tabel">No. Sampel</th>
                                    <th rowspan="2" class="th-col" data-col="0" title="Klik untuk blok kolom Panjang">Panjang (mm)</th>
                                    <th rowspan="2" class="th-col" data-col="1" title="Klik untuk blok kolom Lebar">Lebar (mm)</th>
                                    <th rowspan="2" class="th-col" data-col="2" title="Klik untuk blok kolom Side Seal 1">Side Seal 1 (mm)</th>
                                    <th rowspan="2" class="th-col" data-col="3" title="Klik untuk blok kolom Side Seal 2">Side Seal 2 (mm)</th>
                                    <th rowspan="2" class="th-col" data-col="4" title="Klik untuk blok kolom Bottom Seal">Bottom Seal (mm)</th>
                                    <th rowspan="2" class="th-col" data-col="5" title="Klik untuk blok kolom Bottom High">Bottom High (mm)</th>
                                    <th colspan="2" class="th-col" data-col="6-7" title="Klik untuk blok kolom Thickness 1 & 2">Thickness</th>
                                    <th rowspan="2" class="th-col" data-col="8" title="Klik untuk blok kolom Berat">Berat (g)</th>
                                    <th rowspan="2" class="th-col" data-col="9" title="Klik untuk blok kolom Design">Design</th>
                                    <th rowspan="2" class="th-col" data-col="10" title="Klik untuk blok kolom Warna">Warna</th>
                                    <th rowspan="2" class="th-col" data-col="11" title="Klik untuk blok kolom Tulisan">Tulisan</th>
                                    <th rowspan="2" class="th-col" data-col="12" title="Klik untuk blok kolom Press Test">Press Test</th>
                                    <th rowspan="2" class="th-col" data-col="13" title="Klik untuk blok kolom Drop Test">Drop Test</th>
                                </tr>
                                <tr>
                                    <th class="th-col" data-col="6" title="Klik untuk blok kolom Thickness 1">1</th>
                                    <th class="th-col" data-col="7" title="Klik untuk blok kolom Thickness 2">2</th>
                                </tr>
                            </thead>
                            <tbody id="sampleRows"></tbody>
                        </table>
                    </div>

                    <div class="section-title mt-4">
                        <i class="mdi mdi-ruler"></i>
                        Pemeriksaan Thickness Bottom
                    </div>

                    <div class="inspection-note mb-3">
                        <small class="text-muted d-block">
                            Field <strong>Thickness</strong> diisi per sampel dengan <strong>2 titik pengukuran</strong>.
                            Thickness Bottom diperiksa terpisah pada 3 baris tetap dengan 2 titik pengukuran.
                            Jumlah baris Thickness Bottom tidak mengikuti Jumlah Sampel.
                        </small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle thickness-table">
                            <thead>
                                <tr>
                                    <th style="width: 100px;">No.</th>
                                    <th>Thickness Bottom 1 (mikron)</th>
                                    <th>Thickness Bottom 2 (mikron)</th>
                                </tr>
                            </thead>

                            <tbody>
                                @for ($index = 0; $index < 3; $index++)
                                    @php
                                        $thicknessRow =
                                            $sampling?->hasil_thickness[$index]
                                            ?? [];
                                    @endphp

                                    <tr>
                                        <td class="text-center fw-semibold">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                name="thickness[{{ $index }}][nilai_1]"
                                                class="form-control thickness-input"
                                                value="{{ old(
                                                    'thickness.' . $index . '.nilai_1',
                                                    $thicknessRow['nilai_1'] ?? ''
                                                ) }}"
                                            >
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                name="thickness[{{ $index }}][nilai_2]"
                                                class="form-control thickness-input"
                                                value="{{ old(
                                                    'thickness.' . $index . '.nilai_2',
                                                    $thicknessRow['nilai_2'] ?? ''
                                                ) }}"
                                            >
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-xl-6 col-md-8">
                            <label
                                class="form-label"
                            >
                                Foto Pengecekan
                                <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    id="btnCameraPengecekan"
                                >
                                    <i class="mdi mdi-camera-outline me-1"></i>
                                    Gunakan Kamera
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="btnFilePengecekan"
                                >
                                    <i class="mdi mdi-folder-image me-1"></i>
                                    Pilih File
                                </button>
                            </div>

                            <!-- Native camera input fallback for mobile -->
                            <input
                                type="file"
                                id="native_camera_pengecekan"
                                accept="image/*"
                                capture="environment"
                                class="d-none"
                            >

                            <!-- Hidden actual file input -->
                            <input
                                type="file"
                                name="foto_pengecekan"
                                id="foto_pengecekan"
                                class="d-none"
                                accept="image/*"
                                @required(! $sampling?->foto_pengecekan)
                            >

                            <!-- Live preview card for newly chosen photo -->
                            <div id="foto_pengecekan_new_preview" class="mt-2 d-none">
                                <div class="d-flex align-items-center gap-3 p-2 border rounded bg-light" style="max-width: 480px;">
                                    <img id="foto_pengecekan_new_thumb" src="" alt="Preview Foto Pengecekan" style="width: 70px; height: 70px; object-fit: cover; border-radius: 6px;">
                                    <div class="flex-grow-1 min-w-0">
                                        <div id="foto_pengecekan_new_name" class="fw-semibold text-truncate small text-dark"></div>
                                        <small id="foto_pengecekan_new_size" class="text-muted d-block"></small>
                                        <button type="button" class="btn btn-xs btn-outline-danger mt-1 py-0 px-2" id="btnHapusFotoPengecekanBaru">
                                            <i class="mdi mdi-delete-outline me-1"></i> Hapus Foto
                                        </button>
                                    </div>
                                </div>
                            </div>

                            @if ($sampling?->foto_pengecekan)
                                <div class="existing-photo-card mt-3">
                                    <div class="existing-photo-label">
                                        Foto Pengecekan Tersimpan
                                    </div>

                                    <a
                                        href="{{ asset('storage/' . $sampling->foto_pengecekan) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="existing-photo-link"
                                    >
                                        <img
                                            src="{{ asset('storage/' . $sampling->foto_pengecekan) }}"
                                            alt="Foto Pengecekan"
                                            class="existing-photo-thumb"
                                        >
                                    </a>

                                    <small class="text-success d-block mt-2">
                                        Klik foto untuk membuka ukuran penuh.
                                    </small>
                                </div>
                            @else
                                <small class="text-muted d-block mt-1">
                                    Wajib untuk Simpan Final. Tidak wajib untuk Simpan Sementara.
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="inspection-note mt-3">
                        <small class="text-muted d-block">
                            Foto Pengecekan digunakan sebagai bukti proses pemeriksaan Pouch.
                        </small>
                    </div>

                    <div class="section-title mt-4">
                        <i class="mdi mdi-barcode-scan"></i>
                        Pemeriksaan QR Code & Barcode
                    </div>

                    <div class="inspection-note mb-3">
                        <small class="text-muted d-block">
                            QR Code dan Barcode cukup diperiksa pada
                            <strong>1 sampel</strong> untuk setiap SPB.
                            Scanner fisik dapat langsung digunakan pada field di bawah
                            karena terbaca sebagai input keyboard/HID.
                        </small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-xl-6 col-md-6">
                            <label
                                for="barcode"
                                class="form-label fw-semibold"
                            >
                                Barcode
                            </label>

                            <input
                                type="text"
                                name="barcode"
                                id="barcode"
                                class="form-control"
                                maxlength="500"
                                autocomplete="off"
                                value="{{ $barcodeValue }}"
                                placeholder="Scan atau ketik Barcode"
                            >
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <label
                                for="qr_code"
                                class="form-label fw-semibold"
                            >
                                QR Code
                            </label>

                            <input
                                type="text"
                                name="qr_code"
                                id="qr_code"
                                class="form-control"
                                maxlength="500"
                                autocomplete="off"
                                value="{{ $qrCodeValue }}"
                                placeholder="Scan atau ketik QR Code"
                            >
                        </div>
                    </div>

                    <div class="section-title mt-4"><i class="mdi mdi-clipboard-check-outline"></i> Kesimpulan Pemeriksaan</div>
                    <div class="row g-3">
                        <div class="col-xl-3 col-md-6">
                            <label class="form-label">CoA</label>
                            <select id="coa" name="coa" class="form-select">
                                <option value="">Pilih CoA</option>
                                <option value="Ada" @selected($sampling?->coa === 'Ada')>Ada</option>
                                <option value="Tidak Ada" @selected($sampling?->coa === 'Tidak Ada')>Tidak Ada</option>
                            </select>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <label class="form-label">Rekomendasi</label>
                            <select id="rekomendasi" name="rekomendasi" class="form-select" required>
                                <option value="">Pilih rekomendasi</option>
                                <option value="Diterima" @selected($sampling?->rekomendasi === 'Diterima')>Diterima</option>
                                <option value="Diterima Bersyarat" @selected($sampling?->rekomendasi === 'Diterima Bersyarat')>Diterima Bersyarat</option>
                                <option value="Ditolak" @selected($sampling?->rekomendasi === 'Ditolak')>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <label class="form-label">Konfirmasi Ketidaksesuaian</label>
                            <select id="konfirmasi_ketidaksesuaian" name="konfirmasi_ketidaksesuaian" class="form-select">
                                <option value="">Pilih konfirmasi</option>
                                <option value="Ada" @selected($sampling?->konfirmasi_ketidaksesuaian === 'Ada')>Ada</option>
                                <option value="Tidak Ada" @selected($sampling?->konfirmasi_ketidaksesuaian === 'Tidak Ada')>Tidak Ada</option>
                            </select>
                        </div>
                        <div class="col-xl-6 col-md-12">
                            <label class="form-label d-block">
                                Jenis Ketidaksesuaian
                            </label>

                            @php
                                $selectedNonconformities = old(
                                    'jenis_ketidaksesuaian',
                                    $sampling?->jenis_ketidaksesuaian ?? []
                                );

                                $selectedNonconformities = is_array(
                                    $selectedNonconformities
                                )
                                    ? $selectedNonconformities
                                    : [];

                                $nonconformityOptions = [
                                    'Miss Print',
                                    'Ukuran Tidak Standar',
                                    'Seal Tidak Standar',
                                    'Thickness Tidak Standar',
                                    'Barcode Tidak Terbaca',
                                ];

                                $customNonconformities = array_values(
                                    array_diff(
                                        $selectedNonconformities,
                                        $nonconformityOptions
                                    )
                                );

                                $customNonconformityValue = old(
                                    'jenis_ketidaksesuaian_lainnya',
                                    implode(', ', $customNonconformities)
                                );
                            @endphp

                            <div
                                id="jenis_ketidaksesuaian"
                                class="nonconformity-options"
                            >
                                @foreach ($nonconformityOptions as $option)
                                    <label class="nonconformity-option">
                                        <input
                                            type="checkbox"
                                            name="jenis_ketidaksesuaian[]"
                                            value="{{ $option }}"
                                            class="form-check-input nonconformity-checkbox"
                                            @checked(in_array($option, $selectedNonconformities, true))
                                        >

                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach

                                <label class="nonconformity-option">
                                    <input
                                        type="checkbox"
                                        id="jenis_ketidaksesuaian_lainnya_toggle"
                                        class="form-check-input"
                                        @checked($customNonconformityValue !== '')
                                    >

                                    <span>Lainnya</span>
                                </label>
                            </div>

                            <div
                                id="jenisKetidaksesuaianLainnyaWrapper"
                                class="mt-3 {{ $customNonconformityValue !== '' ? '' : 'd-none' }}"
                            >
                                <label
                                    for="jenis_ketidaksesuaian_lainnya"
                                    class="form-label"
                                >
                                    Jenis Ketidaksesuaian Lainnya
                                </label>

                                <input
                                    type="text"
                                    name="jenis_ketidaksesuaian_lainnya"
                                    id="jenis_ketidaksesuaian_lainnya"
                                    class="form-control"
                                    value="{{ $customNonconformityValue }}"
                                    maxlength="255"
                                    placeholder="Tulis jenis ketidaksesuaian lainnya"
                                >
                            </div>

                            <small class="text-muted d-block mt-1">
                                Bisa memilih lebih dari satu. Pilih Lainnya untuk menambahkan jenis ketidaksesuaian baru.
                            </small>
                        </div>
                        <div class="col-xl-6 col-md-12">
                            <label class="form-label">
                                Foto Ketidaksesuaian
                                <span
                                    id="fotoRequiredMark"
                                    class="text-danger d-none"
                                >
                                    *
                                </span>
                            </label>

                            <div class="d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    id="btnCameraFoto"
                                >
                                    <i class="mdi mdi-camera-outline me-1"></i>
                                    Gunakan Kamera
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    id="btnFileFoto"
                                >
                                    <i class="mdi mdi-folder-image me-1"></i>
                                    Pilih File
                                </button>
                            </div>

                            <!-- Native camera fallback for ketidaksesuaian -->
                            <input
                                type="file"
                                id="native_camera_ketidaksesuaian"
                                accept="image/*"
                                capture="environment"
                                class="d-none"
                            >

                            <!-- Modal Kamera Langsung -->
                            <div class="modal fade" id="cameraModal" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="cameraModalTitle">
                                                Foto Ketidaksesuaian
                                            </h5>
                                            <button
                                                type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">
                                            </button>
                                        </div>

                                        <div class="modal-body text-center">
                                            <video
                                                id="cameraPreview"
                                                autoplay
                                                playsinline
                                                class="camera-video">
                                            </video>

                                            <canvas
                                                id="cameraCanvas"
                                                hidden>
                                            </canvas>
                                        </div>

                                        <div class="modal-footer">
                                            <button
                                                type="button"
                                                class="btn btn-primary"
                                                id="takePhoto">
                                                <i class="mdi mdi-camera me-1"></i>
                                                Ambil Foto
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input
                                type="file"
                                id="foto"
                                name="foto[]"
                                class="form-control mt-2"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                            >

                            <small id="fotoHelp" class="text-muted d-block mt-1">
                                Tidak wajib apabila tidak terdapat ketidaksesuaian.
                                Maksimal 10 foto, masing-masing maksimal 2 MB.
                            </small>

                            @php
                                $existingNonconformityPhotos =
                                    $sampling?->foto_ketidaksesuaian ?? [];

                                $existingNonconformityPhotos = is_array(
                                    $existingNonconformityPhotos
                                )
                                    ? array_values(array_filter($existingNonconformityPhotos))
                                    : [];
                            @endphp

                            <div
                                id="existingPhotoInfo"
                                class="mt-3 {{ count($existingNonconformityPhotos) > 0 ? '' : 'd-none' }}"
                                data-existing-count="{{ count($existingNonconformityPhotos) }}"
                            >
                                @if (count($existingNonconformityPhotos) > 0)
                                    <div class="existing-photo-label mb-2">
                                        Foto Ketidaksesuaian Tersimpan
                                        <span class="badge bg-success-subtle text-success ms-1">
                                            {{ count($existingNonconformityPhotos) }} foto
                                        </span>
                                    </div>

                                    <div class="existing-photo-grid">
                                        @foreach ($existingNonconformityPhotos as $photoIndex => $photoPath)
                                            <a
                                                href="{{ asset('storage/' . $photoPath) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="existing-photo-link"
                                                title="Buka foto {{ $photoIndex + 1 }}"
                                            >
                                                <img
                                                    src="{{ asset('storage/' . $photoPath) }}"
                                                    alt="Foto Ketidaksesuaian {{ $photoIndex + 1 }}"
                                                    class="existing-photo-thumb"
                                                >

                                                <span class="existing-photo-number">
                                                    {{ $photoIndex + 1 }}
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        Klik foto untuk membuka ukuran penuh.
                                    </small>
                                @endif
                            </div>

                            <div id="selectedPhotoInfo" class="mt-2"></div>
                        </div>
                        <div class="col-xl-6 col-md-12">
                            <label class="form-label">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" class="form-control" rows="4" placeholder="Masukkan keterangan">{{ old('keterangan', $sampling?->keterangan) }}</textarea>
                    </div>
                </div>
            </div>
            </fieldset>

            <div class="d-flex justify-content-end align-items-center gap-2 mt-4">
                <span id="autoSaveIndicator" class="small text-muted me-2 d-none">
                    <span class="status-saving text-primary d-none"><i class="mdi mdi-cloud-sync-outline me-1"></i>Menyimpan otomatis...</span>
                    <span class="status-saved text-success d-none"><i class="mdi mdi-cloud-check-outline me-1"></i>Tersimpan otomatis</span>
                    <span class="status-offline text-muted d-none"><i class="mdi mdi-cloud-outline me-1"></i>Tersimpan di perangkat lokal</span>
                </span>

                <a href="{{ route('rmpm.pm.pouch') }}" class="btn btn-light">
                    <i class="mdi mdi-arrow-left me-1"></i>
                    Kembali
                </a>

                @if (! $isLocked)
                    @if (! $isFinal)
                        <button
                            type="submit"
                            value="draft"
                            class="btn btn-warning px-4 save-button"
                            formnovalidate
                        >
                            <i class="mdi mdi-content-save-edit-outline me-1"></i>
                            Simpan Sementara
                        </button>
                    @endif

                    <button
                        type="submit"
                        value="final"
                        id="submitButton"
                        class="btn btn-primary px-4 save-button"
                    >
                        <i class="mdi mdi-check-circle-outline me-1"></i>
                        {{ $isFinal && $isForeman
                            ? 'Simpan Koreksi'
                            : 'Simpan Final' }}
                    </button>
                @endif
            </div>
        </form>
    </div>
</div>

@endsection

@section('styles')
<style>
/* Excel-style Multi-cell Selection & Block Highlighting */
.inspection-table td.cell-selected {
    background-color: rgba(13, 110, 253, 0.16) !important;
    user-select: none;
}
.inspection-table td.cell-selected input,
.inspection-table td.cell-selected .option-radio-group {
    background-color: rgba(13, 110, 253, 0.09) !important;
    border-color: #86b7fe !important;
}
.inspection-table td.cell-selected-top {
    border-top: 2px solid #0d6efd !important;
}
.inspection-table td.cell-selected-bottom {
    border-bottom: 2px solid #0d6efd !important;
}
.inspection-table td.cell-selected-left {
    border-left: 2px solid #0d6efd !important;
}
.inspection-table td.cell-selected-right {
    border-right: 2px solid #0d6efd !important;
}
.inspection-table thead th {
    cursor: pointer;
    user-select: none;
    transition: background-color 0.15s ease;
}
.inspection-table thead th:hover {
    background-color: #e2e8f0 !important;
    color: #1e293b;
}
.inspection-table tbody td.sample-number {
    cursor: pointer;
    user-select: none;
    transition: background-color 0.15s ease;
}
.inspection-table tbody td.sample-number:hover {
    background-color: #e2e8f0 !important;
}
.sampling-card{overflow:hidden;border-radius:18px}.sampling-header{display:flex;align-items:center;justify-content:space-between;padding:24px 28px;border-bottom:4px solid #ef4444;background:linear-gradient(135deg,#ecfeff,#f8fafc)}.sampling-label{display:block;margin-bottom:5px;color:#0f766e;font-size:12px;font-weight:700;letter-spacing:1px}.sampling-header-icon{width:74px;height:74px;display:flex;align-items:center;justify-content:center;border-radius:18px;background:#fff;color:#14b8a6;font-size:42px;box-shadow:0 8px 20px rgba(15,23,42,.08)}.section-title{display:flex;align-items:center;gap:8px;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid #e2e8f0;color:#334155;font-weight:700}.inspection-table thead th{min-width:135px;background:#f1f5f9;text-align:center;vertical-align:middle;white-space:nowrap}.inspection-table thead th[rowspan]{vertical-align:middle}.inspection-table tbody td{vertical-align:middle}.inspection-table input,.inspection-table select{min-width:110px}.sample-number{min-width:80px!important;text-align:center;font-weight:700}

.inspection-note{
    padding:12px 14px;
    border:1px solid #e2e8f0;
    border-radius:10px;
    background:#f8fafc;
}

.thickness-table thead th{
    background:#f1f5f9;
    text-align:center;
    vertical-align:middle;
    white-space:nowrap;
}

.thickness-table input{
    min-width:140px;
}



.nonconformity-options{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:10px;
    padding:12px;
    border:1px solid #dbe3ec;
    border-radius:10px;
    background:#f8fafc;
}

.nonconformity-option{
    display:flex;
    align-items:center;
    gap:8px;
    margin:0;
    padding:10px 12px;
    border:1px solid #e2e8f0;
    border-radius:8px;
    background:#fff;
    cursor:pointer;
}

.nonconformity-option:hover{
    border-color:#6366f1;
}

.existing-photo-card{
    padding:12px;
    border:1px solid #dbe3ec;
    border-radius:12px;
    background:#f8fafc;
}

.existing-photo-label{
    color:#334155;
    font-weight:700;
}

.existing-photo-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(110px,1fr));
    gap:10px;
}

.existing-photo-link{
    position:relative;
    display:block;
    overflow:hidden;
    border:1px solid #dbe3ec;
    border-radius:10px;
    background:#fff;
}

.existing-photo-thumb{
    width:100%;
    height:110px;
    display:block;
    object-fit:cover;
    transition:transform .2s ease;
}

.existing-photo-link:hover .existing-photo-thumb{
    transform:scale(1.04);
}

.existing-photo-number{
    position:absolute;
    right:7px;
    bottom:7px;
    min-width:24px;
    height:24px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:999px;
    background:rgba(15,23,42,.78);
    color:#fff;
    font-size:12px;
    font-weight:700;
}


.option-radio-group{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    min-width:145px;
}

.option-radio{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:5px;
    margin:0;
    padding:6px 9px;
    border:1px solid #dbe3ec;
    border-radius:8px;
    background:#fff;
    color:#475569;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
    transition:.15s ease;
    white-space:nowrap;
}

.option-radio:hover{
    border-color:#6366f1;
    background:#eef2ff;
}

.option-radio:focus-within{
    border-color:#6366f1;
    background:#eef2ff;
    box-shadow:0 0 0 2px rgba(99, 102, 241, 0.25);
}

.option-radio input{
    min-width:auto!important;
    width:14px;
    height:14px;
    margin:0;
    cursor:pointer;
}

.option-radio.is-selected{
    border-color:#6366f1;
    background:#eef2ff;
    color:#4338ca;
}

@media (max-width:575.98px){
    .nonconformity-options{
        grid-template-columns:1fr;
    }

    .existing-photo-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

.camera-video {
    width: 100%;
    min-height: 280px;
    max-height: 65vh;
    border-radius: 12px;
    background: #111827;
    object-fit: cover;
}

@keyframes pasteCellPulse {
    0% { background-color: #d1e7dd; border-color: #198754; box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25); }
    50% { background-color: #badbcc; }
    100% { background-color: inherit; border-color: #dee2e6; box-shadow: none; }
}
.paste-highlight {
    animation: pasteCellPulse 1.2s ease-out !important;
}
.inspection-table td:focus-within {
    background-color: #f0f7ff;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isSamplingLocked = @json($isLocked);
    const form = document.getElementById('pouchSamplingForm');
    const jumlahInput = document.getElementById('jumlah_sampel');
    const rowsContainer = document.getElementById('sampleRows');
    const alertContainer = document.getElementById('alertContainer');
    const konfirmasiSelect = document.getElementById('konfirmasi_ketidaksesuaian');
    const jenisCheckboxes = Array.from(
        document.querySelectorAll('.nonconformity-checkbox')
    );
    const lainnyaToggle = document.getElementById(
        'jenis_ketidaksesuaian_lainnya_toggle'
    );
    const lainnyaWrapper = document.getElementById(
        'jenisKetidaksesuaianLainnyaWrapper'
    );
    const lainnyaInput = document.getElementById(
        'jenis_ketidaksesuaian_lainnya'
    );
    const fotoInput = document.getElementById('foto');
    const fotoRequiredMark = document.getElementById('fotoRequiredMark');
    const fotoHelp = document.getElementById('fotoHelp');
    const existingPhotoInfo = document.getElementById('existingPhotoInfo');
    const selectedPhotoInfo = document.getElementById('selectedPhotoInfo');

    const barcodeInput = document.getElementById('barcode');
    const qrCodeInput = document.getElementById('qr_code');

    let samples = @json($sampling?->hasil_sampel ?? []);
    samples = Array.isArray(samples) ? samples : [];

    function esc(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function radioHtml(name, value) {
        const idBase = name
            .replaceAll('[', '_')
            .replaceAll(']', '');

        return `
            <div class="option-radio-group">
                <label
                    class="option-radio ${value === 'OK' ? 'is-selected' : ''}"
                    for="${idBase}_ok"
                >
                    <input
                        type="radio"
                        name="${name}"
                        id="${idBase}_ok"
                        value="OK"
                        ${value === 'OK' ? 'checked' : ''}
                    >
                    <span>OK</span>
                </label>

                <label
                    class="option-radio ${value === 'NOK' ? 'is-selected' : ''}"
                    for="${idBase}_nok"
                >
                    <input
                        type="radio"
                        name="${name}"
                        id="${idBase}_nok"
                        value="NOK"
                        ${value === 'NOK' ? 'checked' : ''}
                    >
                    <span>NOK</span>
                </label>
            </div>
        `;
    }

    function inputHtml(index, field, value) {
        const isBerat = field === 'berat';
        const placeholder = isBerat ? '0.00' : '';
        const onInputAttr = isBerat
            ? `oninput="if(this.value.includes('.')){ const parts = this.value.split('.'); if(parts[1].length > 2){ this.value = parts[0] + '.' + parts[1].slice(0, 2); } }"`
            : '';

        return `
            <input
                type="number"
                step="0.01"
                min="0"
                name="samples[${index}][${field}]"
                value="${esc(value)}"
                class="form-control form-control-sm"
                placeholder="${placeholder}"
                ${onInputAttr}
            >
        `;
    }

    function renderRows(total) {
        const safeTotal = Math.max(
            1,
            Math.min(parseInt(total || 1), 275)
        );

        while (samples.length < safeTotal) {
            samples.push({});
        }

        samples = samples.slice(0, safeTotal);
        rowsContainer.innerHTML = '';

        for (let index = 0; index < safeTotal; index++) {
            const sample = samples[index] ?? {};

            rowsContainer.insertAdjacentHTML(
                'beforeend',
                `<tr>
                    <td class="sample-number text-center fw-bold text-muted" title="Klik untuk blok baris ke-${index + 1}">
                        ${index + 1}
                    </td>
                    <td>${inputHtml(index, 'panjang', sample.panjang)}</td>
                    <td>${inputHtml(index, 'lebar', sample.lebar)}</td>
                    <td>${inputHtml(index, 'side_seal_1', sample.side_seal_1)}</td>
                    <td>${inputHtml(index, 'side_seal_2', sample.side_seal_2)}</td>
                    <td>${inputHtml(index, 'bottom_seal', sample.bottom_seal)}</td>
                    <td>${inputHtml(index, 'bottom_high', sample.bottom_high)}</td>
                    <td>${inputHtml(index, 'thickness_1', sample.thickness_1 ?? sample.thickness)}</td>
                    <td>${inputHtml(index, 'thickness_2', sample.thickness_2)}</td>
                    <td>${inputHtml(index, 'berat', sample.berat)}</td>
                    <td>${radioHtml(`samples[${index}][design]`, sample.design)}</td>
                    <td>${radioHtml(`samples[${index}][warna]`, sample.warna)}</td>
                    <td>${radioHtml(`samples[${index}][tulisan]`, sample.tulisan)}</td>
                    <td>${radioHtml(`samples[${index}][pretest]`, sample.pretest)}</td>
                    <td>${radioHtml(`samples[${index}][drop_test]`, sample.drop_test)}</td>
                </tr>`
            );
        }

        rowsContainer
            .querySelectorAll('.option-radio input[type="radio"]')
            .forEach(function (radio) {
                radio.addEventListener(
                    'change',
                    function () {
                        const group =
                            radio.closest(
                                '.option-radio-group'
                            );

                        group
                            ?.querySelectorAll(
                                '.option-radio'
                            )
                            .forEach(function (label) {
                                label.classList.remove(
                                    'is-selected'
                                );
                            });

                        radio.closest(
                            '.option-radio'
                        )?.classList.add(
                            'is-selected'
                        );
                    }
                );
            });

    }

    function setupKeyboardNavigation(formElement) {
        if (!formElement) return;

        function isVisibleAndEditable(el) {
            if (!el) return false;
            if (el.disabled || el.readOnly || el.type === 'hidden') return false;
            if (el.offsetParent === null && getComputedStyle(el).display === 'none' && !el.closest('.option-radio')) return false;
            return true;
        }

        function findFocusableInCell(cell) {
            if (!cell) return null;
            const checkedRadio = cell.querySelector('input[type="radio"]:checked');
            if (checkedRadio && isVisibleAndEditable(checkedRadio)) return checkedRadio;

            const firstRadio = cell.querySelector('.option-radio input[type="radio"]');
            if (firstRadio && isVisibleAndEditable(firstRadio)) return firstRadio;

            const input = cell.querySelector('input:not([type="hidden"]), select, textarea');
            if (input && isVisibleAndEditable(input)) return input;

            return null;
        }

        function focusControl(el) {
            if (!el) return;
            el.focus();
            if (typeof el.select === 'function' && el.type !== 'radio' && el.type !== 'checkbox' && el.type !== 'file') {
                el.select();
            }
        }

        function findNextColumnFirstInput(rows, currentColIndex) {
            if (!rows.length) return null;
            const maxCols = rows[0].cells.length;
            for (let c = currentColIndex + 1; c < maxCols; c++) {
                for (let r = 0; r < rows.length; r++) {
                    const cell = rows[r].cells[c];
                    if (cell) {
                        const ctrl = findFocusableInCell(cell);
                        if (ctrl) return ctrl;
                    }
                }
            }
            return null;
        }

        function findPrevColumnLastInput(rows, currentColIndex) {
            if (!rows.length) return null;
            for (let c = currentColIndex - 1; c >= 0; c--) {
                for (let r = rows.length - 1; r >= 0; r--) {
                    const cell = rows[r].cells[c];
                    if (cell) {
                        const ctrl = findFocusableInCell(cell);
                        if (ctrl) return ctrl;
                    }
                }
            }
            return null;
        }

        function getFocusableElements(container) {
            const selector = 'input:not([type="hidden"]):not([disabled]):not([readonly]), select:not([disabled]), textarea:not([disabled])';
            const elements = Array.from(container.querySelectorAll(selector));
            return elements.filter(el => isVisibleAndEditable(el));
        }

        formElement.addEventListener('keydown', function (event) {
            const target = event.target;
            if (!target) return;

            if (target.tagName === 'TEXTAREA' && !event.ctrlKey) {
                if (event.key === 'Tab') {
                    event.preventDefault();
                    const focusables = getFocusableElements(formElement);
                    const currentIndex = focusables.indexOf(target);
                    if (currentIndex !== -1) {
                        const nextIndex = event.shiftKey ? currentIndex - 1 : currentIndex + 1;
                        if (nextIndex >= 0 && nextIndex < focusables.length) {
                            focusControl(focusables[nextIndex]);
                        }
                    }
                }
                return;
            }

            if (target.tagName === 'BUTTON' || (target.tagName === 'INPUT' && target.type === 'submit')) {
                return;
            }

            const isEnter = event.key === 'Enter';
            const isTab = event.key === 'Tab';
            const isArrowDown = event.key === 'ArrowDown';
            const isArrowUp = event.key === 'ArrowUp';

            if (!isEnter && !isTab && !isArrowDown && !isArrowUp) {
                return;
            }

            const isInTable = target.closest('table') !== null;
            if ((isArrowDown || isArrowUp) && !isInTable) {
                return;
            }

            if (target.tagName === 'SELECT' && (isArrowDown || isArrowUp)) {
                return;
            }

            const isBackwards = event.shiftKey || isArrowUp;

            if (isEnter || isTab || isArrowDown || isArrowUp) {
                event.preventDefault();
            }

            const currentCell = target.closest('td, th');
            const currentRow = target.closest('tr');
            const currentTable = target.closest('table');

            if (currentCell && currentRow && currentTable) {
                const tbody = currentRow.closest('tbody') || currentTable;
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const rowIndex = rows.indexOf(currentRow);
                const colIndex = currentCell.cellIndex;

                if (rowIndex !== -1) {
                    const step = isBackwards ? -1 : 1;
                    const targetRowIndex = rowIndex + step;

                    if (targetRowIndex >= 0 && targetRowIndex < rows.length) {
                        const targetRow = rows[targetRowIndex];
                        const targetCell = targetRow.cells[colIndex];
                        if (targetCell) {
                            const targetInput = findFocusableInCell(targetCell);
                            if (targetInput) {
                                focusControl(targetInput);
                                return;
                            }
                        }
                    } else if (!isBackwards && targetRowIndex >= rows.length) {
                        const nextInput = findNextColumnFirstInput(rows, colIndex);
                        if (nextInput) {
                            focusControl(nextInput);
                            return;
                        }
                    } else if (isBackwards && targetRowIndex < 0) {
                        const prevInput = findPrevColumnLastInput(rows, colIndex);
                        if (prevInput) {
                            focusControl(prevInput);
                            return;
                        }
                    }
                }
            }

            const focusables = getFocusableElements(formElement);
            let currentIndex = -1;

            for (let i = 0; i < focusables.length; i++) {
                if (focusables[i] === target || (target.type === 'radio' && focusables[i].name === target.name)) {
                    currentIndex = i;
                    break;
                }
            }
            if (currentIndex === -1) {
                currentIndex = focusables.indexOf(target);
            }

            if (currentIndex !== -1) {
                const nextIndex = isBackwards ? currentIndex - 1 : currentIndex + 1;
                if (nextIndex >= 0 && nextIndex < focusables.length) {
                    focusControl(focusables[nextIndex]);
                    return;
                }
            }
        });
    }

    function showAlert(type, message) {
        alertContainer.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show">
                ${esc(message)}
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>
            </div>
        `;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function getExistingPhotoCount() {
        return Number(
            existingPhotoInfo?.dataset.existingCount
            ?? 0
        );
    }

    function formatFileSize(bytes) {
        if (!bytes || bytes === 0) return '0 KB';
        const sizeInKb = (bytes / 1024).toFixed(1);
        return (bytes >= 1024 * 1024)
            ? (bytes / (1024 * 1024)).toFixed(2) + ' MB'
            : sizeInKb + ' KB';
    }

    function updateSelectedPhotoInfo() {
        const files = Array.from(fotoInput.files ?? []);
        const selectedCount = files.length;
        const totalCount = getExistingPhotoCount() + selectedCount;

        if (selectedCount === 0) {
            selectedPhotoInfo.innerHTML = '';
            return;
        }

        if (totalCount > 10) {
            fotoInput.value = '';
            selectedPhotoInfo.innerHTML = `
                <span class="badge bg-danger-subtle text-danger">
                    Total foto tidak boleh lebih dari 10.
                </span>
            `;
            return;
        }

        selectedPhotoInfo.innerHTML = `
            <div class="mb-2">
                <span class="badge bg-primary-subtle text-primary">
                    ${selectedCount} foto baru dipilih — total ${totalCount}/10
                </span>
            </div>
            <div id="foto_ketidaksesuaian_new_cards" class="d-flex flex-column gap-2"></div>
        `;

        const container = document.getElementById('foto_ketidaksesuaian_new_cards');
        files.forEach(function (file, idx) {
            const card = document.createElement('div');
            card.className = 'd-flex align-items-center gap-3 p-2 border rounded bg-light';
            card.style.maxWidth = '480px';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.style.width = '70px';
            img.style.height = '70px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '6px';
            img.style.flexShrink = '0';

            const info = document.createElement('div');
            info.className = 'flex-grow-1 min-w-0';

            const name = document.createElement('div');
            name.className = 'fw-semibold text-truncate small text-dark';
            name.textContent = file.name;
            name.title = file.name;

            const size = document.createElement('small');
            size.className = 'text-muted d-block';
            size.textContent = formatFileSize(file.size);

            const btnHapus = document.createElement('button');
            btnHapus.type = 'button';
            btnHapus.className = 'btn btn-xs btn-outline-danger mt-1 py-0 px-2';
            btnHapus.innerHTML = '<i class="mdi mdi-delete-outline me-1"></i> Hapus Foto';
            btnHapus.addEventListener('click', function () {
                const dt = new DataTransfer();
                Array.from(fotoInput.files ?? []).forEach((f, i) => {
                    if (i !== idx) dt.items.add(f);
                });
                fotoInput.files = dt.files;
                updateSelectedPhotoInfo();
            });

            info.appendChild(name);
            info.appendChild(size);
            info.appendChild(btnHapus);

            card.appendChild(img);
            card.appendChild(info);
            container.appendChild(card);
        });
    }

    function updateKetidaksesuaianFields() {
        const ada =
            konfirmasiSelect.value === 'Ada';

        fotoRequiredMark.classList.toggle(
            'd-none',
            !ada
        );

        const tidakAda =
            konfirmasiSelect.value === 'Tidak Ada';

        jenisCheckboxes.forEach(
            function (checkbox) {
                checkbox.required = false;
                checkbox.disabled = tidakAda;

                if (tidakAda) {
                    checkbox.checked = false;
                }
            }
        );

        lainnyaToggle.disabled = tidakAda;

        if (tidakAda) {
            lainnyaToggle.checked = false;
            lainnyaInput.value = '';
        }

        const tampilkanLainnya =
            ada && lainnyaToggle.checked;

        lainnyaWrapper.classList.toggle(
            'd-none',
            !tampilkanLainnya
        );

        lainnyaInput.disabled = !tampilkanLainnya;
        lainnyaInput.required = tampilkanLainnya;

        if (ada) {
            fotoInput.required =
                getExistingPhotoCount() === 0;

            fotoHelp.textContent =
                'Pilih maksimal 10 foto termasuk foto yang sudah tersimpan. Maksimal 2 MB per foto.';

            return;
        }

        fotoInput.required = false;
        fotoInput.value = '';
        selectedPhotoInfo.innerHTML = '';

        fotoHelp.textContent =
            'Tidak wajib apabila tidak terdapat ketidaksesuaian. Maksimal 10 foto.';
    }

    const btnCameraFoto = document.getElementById('btnCameraFoto');
    const btnFileFoto = document.getElementById('btnFileFoto');
    const btnCameraPengecekan = document.getElementById('btnCameraPengecekan');
    const btnFilePengecekan = document.getElementById('btnFilePengecekan');
    const fotoPengecekanInput = document.getElementById('foto_pengecekan');
    const nativeCameraPengecekan = document.getElementById('native_camera_pengecekan');
    const nativeCameraKetidaksesuaian = document.getElementById('native_camera_ketidaksesuaian');
    const previewPengecekan = document.getElementById('foto_pengecekan_new_preview');
    const thumbPengecekan = document.getElementById('foto_pengecekan_new_thumb');
    const namePengecekan = document.getElementById('foto_pengecekan_new_name');
    const sizePengecekan = document.getElementById('foto_pengecekan_new_size');
    const btnHapusPengecekan = document.getElementById('btnHapusFotoPengecekanBaru');
    const cameraModalTitle = document.getElementById('cameraModalTitle');

    let currentCameraTarget = 'ketidaksesuaian';

    // ── Foto Pengecekan Handler ──
    if (btnFilePengecekan && fotoPengecekanInput) {
        btnFilePengecekan.addEventListener('click', function () {
            fotoPengecekanInput.click();
        });
    }

    function renderPengecekanPreview() {
        if (!fotoPengecekanInput || !fotoPengecekanInput.files || !fotoPengecekanInput.files[0]) {
            if (previewPengecekan) previewPengecekan.classList.add('d-none');
            return;
        }
        const file = fotoPengecekanInput.files[0];
        if (thumbPengecekan) thumbPengecekan.src = URL.createObjectURL(file);
        if (namePengecekan) {
            namePengecekan.textContent = file.name;
            namePengecekan.title = file.name;
        }
        if (sizePengecekan) {
            sizePengecekan.textContent = formatFileSize(file.size);
        }
        if (previewPengecekan) previewPengecekan.classList.remove('d-none');
    }

    if (fotoPengecekanInput) {
        fotoPengecekanInput.addEventListener('change', renderPengecekanPreview);
    }

    if (btnHapusPengecekan && fotoPengecekanInput) {
        btnHapusPengecekan.addEventListener('click', function () {
            fotoPengecekanInput.value = '';
            if (previewPengecekan) previewPengecekan.classList.add('d-none');
            if (thumbPengecekan) thumbPengecekan.src = '';
        });
    }

    if (nativeCameraPengecekan && fotoPengecekanInput) {
        nativeCameraPengecekan.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const dt = new DataTransfer();
                dt.items.add(this.files[0]);
                fotoPengecekanInput.files = dt.files;
                renderPengecekanPreview();
            }
        });
    }

    if (nativeCameraKetidaksesuaian && fotoInput) {
        nativeCameraKetidaksesuaian.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const dt = new DataTransfer();
                Array.from(fotoInput.files ?? []).forEach(f => dt.items.add(f));
                dt.items.add(this.files[0]);
                fotoInput.files = dt.files;
                updateSelectedPhotoInfo();
            }
        });
    }

    if (btnCameraPengecekan) {
        btnCameraPengecekan.addEventListener('click', async function () {
            currentCameraTarget = 'pengecekan';
            if (cameraModalTitle) cameraModalTitle.textContent = 'Foto Pengecekan Pouch';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                if (nativeCameraPengecekan) nativeCameraPengecekan.click();
                return;
            }

            cameraModal.show();

            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' }
                    },
                    audio: false
                });

                cameraPreview.srcObject = cameraStream;
            } catch (error) {
                cameraModal.hide();
                if (nativeCameraPengecekan) nativeCameraPengecekan.click();
            }
        });
    }

    const cameraModalElement =
        document.getElementById('cameraModal');

    const cameraModal =
        new bootstrap.Modal(cameraModalElement);

    const cameraPreview =
        document.getElementById('cameraPreview');

    const cameraCanvas =
        document.getElementById('cameraCanvas');

    const takePhoto =
        document.getElementById('takePhoto');

    let cameraStream = null;

    btnFileFoto.addEventListener('click', function () {
        fotoInput.click();
    });

    btnCameraFoto.addEventListener(
        'click',
        async function () {
            currentCameraTarget = 'ketidaksesuaian';
            if (cameraModalTitle) cameraModalTitle.textContent = 'Foto Ketidaksesuaian';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                if (nativeCameraKetidaksesuaian) nativeCameraKetidaksesuaian.click();
                return;
            }

            cameraModal.show();

            try {
                cameraStream =
                    await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: {
                                ideal: 'environment'
                            }
                        },
                        audio: false
                    });

                cameraPreview.srcObject =
                    cameraStream;
            } catch(error) {
                cameraModal.hide();
                if (nativeCameraKetidaksesuaian) nativeCameraKetidaksesuaian.click();
            }
        }
    );

    takePhoto.addEventListener(
        'click',
        function () {
            cameraCanvas.width =
                cameraPreview.videoWidth;

            cameraCanvas.height =
                cameraPreview.videoHeight;

            cameraCanvas
                .getContext('2d')
                .drawImage(
                    cameraPreview,
                    0,
                    0
                );

            cameraCanvas.toBlob(
                function(blob){
                    if (currentCameraTarget === 'pengecekan') {
                        const file = new File(
                            [blob],
                            `foto-pengecekan-${Date.now()}.jpg`,
                            { type: 'image/jpeg' }
                        );
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        fotoPengecekanInput.files = dt.files;
                        renderPengecekanPreview();
                        stopCamera();
                        cameraModal.hide();
                        return;
                    }

                    const file =
                        new File(
                            [
                                blob
                            ],
                            `foto-ketidaksesuaian-${Date.now()}.jpg`,
                            {
                                type:'image/jpeg'
                            }
                        );

                    const dataTransfer =
                        new DataTransfer();

                    Array.from(
                        fotoInput.files ?? []
                    )
                    .forEach(
                        file =>
                            dataTransfer.items.add(file)
                    );

                    dataTransfer.items.add(file);

                    fotoInput.files =
                        dataTransfer.files;

                    updateSelectedPhotoInfo();

                    stopCamera();

                    cameraModal.hide();
                },
                'image/jpeg',
                0.9
            );
        }
    );


    cameraModalElement.addEventListener(
        'hidden.bs.modal',
        function () {
            stopCamera();
        }
    );


    function stopCamera(){

        if(cameraStream){

            cameraStream
                .getTracks()
                .forEach(
                    track => track.stop()
                );

            cameraStream = null;
        }
    }

    fotoInput.addEventListener(
        'change',
        updateSelectedPhotoInfo
    );

    jumlahInput.addEventListener(
        'input',
        function () {
            renderRows(this.value);
        }
    );

    konfirmasiSelect.addEventListener(
        'change',
        updateKetidaksesuaianFields
    );

    jenisCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (
                checkbox.checked
                && konfirmasiSelect.value !== 'Ada'
            ) {
                konfirmasiSelect.value = 'Ada';
                updateKetidaksesuaianFields();
            }
        });
    });

    lainnyaToggle.addEventListener(
        'change',
        function () {
            if (
                this.checked
                && konfirmasiSelect.value !== 'Ada'
            ) {
                konfirmasiSelect.value = 'Ada';
            }

            if (!this.checked) {
                lainnyaInput.value = '';
            }

            updateKetidaksesuaianFields();

            if (this.checked) {
                lainnyaInput.focus();
            }
        }
    );

    lainnyaInput.addEventListener(
        'input',
        function () {
            if (this.value.trim() !== '') {
                lainnyaToggle.checked = true;

                if (
                    konfirmasiSelect.value !== 'Ada'
                ) {
                    konfirmasiSelect.value = 'Ada';
                }

                updateKetidaksesuaianFields();
            }
        }
    );

    function collectSamplesData() {
        const collectedSamples = [];
        const trList = rowsContainer.querySelectorAll('tr');
        trList.forEach(function (tr) {
            const sampleObj = {};
            tr.querySelectorAll('input').forEach(function (input) {
                const match = input.name && input.name.match(/^samples\[\d+\]\[([^\]]+)\]$/);
                if (match) {
                    const field = match[1];
                    if (input.type === 'radio') {
                        if (input.checked) {
                            sampleObj[field] = input.value;
                        }
                    } else {
                        let val = input.value;
                        if (val && typeof val === 'string' && val.includes(',')) {
                            val = val.replace(',', '.');
                        }
                        sampleObj[field] = val;
                    }
                }
            });
            collectedSamples.push(sampleObj);
        });
        return collectedSamples;
    }

    // ─────────────────────────────────────────────
    // SAP / EXCEL COPY-PASTE & CELL SELECTION (POUCH)
    // ─────────────────────────────────────────────
    const pouchFieldOrder = [
        'panjang',
        'lebar',
        'side_seal_1',
        'side_seal_2',
        'bottom_seal',
        'bottom_high',
        'thickness_1',
        'thickness_2',
        'berat',
        'design',
        'warna',
        'tulisan',
        'pretest',
        'drop_test'
    ];

    let tableSelection = null;
    let lastMultiSelection = null;
    let isMouseDragging = false;
    let selectionAnchor = null;

    function getPouchCellCoords(el) {
        if (!el) return null;
        const target = el.nodeType === 3 ? el.parentElement : el;
        const tr = target.closest('tr');
        if (!tr || tr.parentElement !== rowsContainer) return null;
        const row = Array.from(rowsContainer.children).indexOf(tr);
        if (row === -1) return null;

        const td = target.closest('td');
        if (!td) return null;
        const col = td.cellIndex - 1; // 0 is td.sample-number, 1 is col 0 (panjang), etc.
        return { row, col, td };
    }

    function getPouchCellTd(row, col) {
        const trList = rowsContainer.children;
        if (row < 0 || row >= trList.length) return null;
        const tr = trList[row];
        if (!tr) return null;
        return tr.children[col + 1] || null;
    }

    function setPouchSelection(startRow, startCol, endRow, endCol) {
        const totalRows = rowsContainer.children.length;
        const totalCols = pouchFieldOrder.length;
        if (totalRows === 0 || totalCols === 0) return;

        const sRow = Math.max(0, Math.min(startRow, totalRows - 1));
        const eRow = Math.max(0, Math.min(endRow, totalRows - 1));
        const sCol = Math.max(0, Math.min(startCol, totalCols - 1));
        const eCol = Math.max(0, Math.min(endCol, totalCols - 1));

        tableSelection = {
            startRow: sRow,
            startCol: sCol,
            endRow: eRow,
            endCol: eCol,
            minRow: Math.min(sRow, eRow),
            maxRow: Math.max(sRow, eRow),
            minCol: Math.min(sCol, eCol),
            maxCol: Math.max(sCol, eCol)
        };

        if (tableSelection.minRow !== tableSelection.maxRow || tableSelection.minCol !== tableSelection.maxCol) {
            lastMultiSelection = { ...tableSelection };
        }
        renderPouchSelection();
    }

    function clearPouchSelection() {
        tableSelection = null;
        lastMultiSelection = null;
        const selected = rowsContainer.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right');
        selected.forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));
    }

    function renderPouchSelection() {
        const selected = rowsContainer.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right');
        selected.forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));

        if (!tableSelection) return;
        const { minRow, maxRow, minCol, maxCol } = tableSelection;
        const isMulti = (minRow !== maxRow || minCol !== maxCol);
        if (!isMulti) return;

        for (let r = minRow; r <= maxRow; r++) {
            for (let c = minCol; c <= maxCol; c++) {
                const td = getPouchCellTd(r, c);
                if (td) {
                    td.classList.add('cell-selected');
                    if (r === minRow) td.classList.add('cell-selected-top');
                    if (r === maxRow) td.classList.add('cell-selected-bottom');
                    if (c === minCol) td.classList.add('cell-selected-left');
                    if (c === maxCol) td.classList.add('cell-selected-right');
                }
            }
        }
    }

    function clearSelectedCellsContent() {
        if (!tableSelection) return;
        const { minRow, maxRow, minCol, maxCol } = tableSelection;
        const trList = rowsContainer.children;

        for (let r = minRow; r <= maxRow; r++) {
            const tr = trList[r];
            if (!tr) continue;
            for (let c = minCol; c <= maxCol; c++) {
                const fieldName = pouchFieldOrder[c];
                if (!fieldName) continue;

                if (['design', 'warna', 'tulisan', 'pretest', 'drop_test'].includes(fieldName)) {
                    const radios = tr.querySelectorAll(`input[name="samples[${r}][${fieldName}]"]`);
                    radios.forEach(radio => {
                        radio.checked = false;
                    });
                    tr.querySelector(`input[name="samples[${r}][${fieldName}]"]`)?.closest('.option-radio-group')?.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                    if (samples[r]) samples[r][fieldName] = '';
                } else {
                    const input = tr.querySelector(`input[name="samples[${r}][${fieldName}]"]`);
                    if (input) {
                        input.value = '';
                        if (samples[r]) samples[r][fieldName] = '';
                    }
                }
            }
        }
        if (typeof scheduleAutoSave === 'function') scheduleAutoSave();
    }

    function highlightPouchInput(el) {
        if (!el) return;
        el.classList.add('paste-highlight');
        setTimeout(() => {
            el.classList.remove('paste-highlight');
        }, 1200);
    }

    function copyPouchToSap() {
        const trList = rowsContainer.querySelectorAll('tr');
        if (!trList.length) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'Tidak ada baris sampel untuk disalin.',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
            return;
        }

        const lines = [];
        trList.forEach(tr => {
            const rowVals = [];
            pouchFieldOrder.forEach(field => {
                if (['design', 'warna', 'tulisan', 'pretest', 'drop_test'].includes(field)) {
                    const checkedRadio = tr.querySelector(`input[name$="[${field}]"]:checked`);
                    rowVals.push(checkedRadio ? checkedRadio.value : '');
                } else {
                    const input = tr.querySelector(`input[name$="[${field}]"]`);
                    rowVals.push(input ? input.value.trim() : '');
                }
            });
            lines.push(rowVals.join('\t'));
        });

        const copyString = lines.join('\r\n');
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(copyString).then(() => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `Berhasil menyalin ${lines.length} baris data ke clipboard!`,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            }).catch(() => {
                fallbackCopyPouch(copyString, lines.length);
            });
        } else {
            fallbackCopyPouch(copyString, lines.length);
        }
    }

    function fallbackCopyPouch(text, count) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: `Berhasil menyalin ${count} baris data ke clipboard!`,
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        } catch (e) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Gagal menyalin data.',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        }
        document.body.removeChild(ta);
    }

    function applyPastedPouchData(rawText, explicitStartRow = null, explicitStartCol = null) {
        if (!rawText || !rawText.trim()) return;

        let lines = rawText.split(/\r?\n/).filter(l => l.trim().length > 0);
        if (!lines.length) return;

        let rawRows = lines.map(line => {
            if (line.includes('\t')) {
                return line.split('\t').map(c => c.replace(/^["']|["']$/g, '').trim());
            }
            if (line.includes(';')) {
                return line.split(';').map(c => c.replace(/^["']|["']$/g, '').trim());
            }
            if (/\s{2,}/.test(line.trim())) {
                return line.trim().split(/\s{2,}/).map(c => c.replace(/^["']|["']$/g, '').trim());
            }
            return [line.trim()];
        });

        // Strip edge empty cols (Excel / SAP copy artifact)
        if (rawRows.every(r => r.length > 1 && r[0] === '')) rawRows = rawRows.map(r => r.slice(1));
        if (rawRows.every(r => r.length > 1 && r[r.length - 1] === '')) rawRows = rawRows.map(r => r.slice(0, -1));

        // Determine starting coords
        let startRowIdx = 0;
        let startColIdx = 0;

        if (explicitStartRow !== null) {
            startRowIdx = Math.max(0, explicitStartRow);
            startColIdx = explicitStartCol !== null ? Math.max(0, explicitStartCol) : 0;
        } else if (tableSelection) {
            startRowIdx = tableSelection.minRow;
            startColIdx = tableSelection.minCol;
        } else {
            const activeCoords = getPouchCellCoords(document.activeElement);
            if (activeCoords && activeCoords.col >= 0) {
                startRowIdx = activeCoords.row;
                startColIdx = activeCoords.col;
            }
        }

        // Detect header
        const headerKeywords = ['panjang', 'lebar', 'side', 'seal', 'bottom', 'thick', 'berat', 'design', 'warna', 'tulisan', 'no', 'sampel'];
        const firstRowText = rawRows[0].join(' ').toLowerCase();
        if (rawRows.length > 1 && headerKeywords.some(kw => firstRowText.includes(kw))) {
            rawRows = rawRows.slice(1);
        }

        // Skip sample number column if user is pasting full table starting from col 0
        if (startColIdx === 0 && rawRows.length > 0) {
            const firstCell = rawRows[0][0];
            if (/^\d+$/.test(firstCell) && (rawRows.length === 1 || /^\d+$/.test(rawRows[1][0]))) {
                if (rawRows[0].length > pouchFieldOrder.length || (parseInt(rawRows[0][0]) === 1 && parseInt(rawRows[1]?.[0] || 2) === 2)) {
                    rawRows = rawRows.map(r => r.slice(1));
                }
            }
        }

        // Expand table rows if pasted rows exceed current jumlah_sampel
        const neededTotal = startRowIdx + rawRows.length;
        const currentTotal = parseInt(jumlahInput.value || 1);
        if (neededTotal > currentTotal && neededTotal <= 275) {
            jumlahInput.value = neededTotal;
            renderRows(neededTotal);
        }

        const trList = rowsContainer.querySelectorAll('tr');
        let appliedCount = 0;
        let maxColsPasted = 1;

        // Check if user has an active multi-cell block
        const hasMultiCellSelection = tableSelection && (tableSelection.minRow !== tableSelection.maxRow || tableSelection.minCol !== tableSelection.maxCol);

        if (hasMultiCellSelection && rawRows.length === 1 && rawRows[0].length === 1) {
            // SINGLE VALUE REPLICATED TO ALL SELECTED CELLS
            const singleVal = rawRows[0][0];
            const { minRow, maxRow, minCol, maxCol } = tableSelection;

            for (let r = minRow; r <= maxRow; r++) {
                if (r >= trList.length) break;
                const tr = trList[r];
                for (let c = minCol; c <= maxCol; c++) {
                    if (c >= pouchFieldOrder.length) break;
                    const fieldName = pouchFieldOrder[c];
                    applyValueToPouchCell(tr, r, c, fieldName, singleVal);
                    appliedCount++;
                }
            }
        } else {
            // NORMAL RECTANGULAR PASTE (either into selection or starting from target cell/column)
            rawRows.forEach((rowVals, rOffset) => {
                const targetRowIdx = startRowIdx + rOffset;
                if (targetRowIdx >= trList.length) return;
                const tr = trList[targetRowIdx];

                maxColsPasted = Math.max(maxColsPasted, rowVals.length);

                rowVals.forEach((cellVal, cOffset) => {
                    const targetColIdx = startColIdx + cOffset;
                    if (targetColIdx >= pouchFieldOrder.length) return;
                    const fieldName = pouchFieldOrder[targetColIdx];

                    applyValueToPouchCell(tr, targetRowIdx, targetColIdx, fieldName, cellVal);
                    appliedCount++;
                });
            });

            // Set selection on the newly pasted block
            const endRow = Math.min(trList.length - 1, startRowIdx + rawRows.length - 1);
            const endCol = Math.min(pouchFieldOrder.length - 1, startColIdx + maxColsPasted - 1);
            setPouchSelection(startRowIdx, startColIdx, endRow, endCol);
        }

        if (appliedCount > 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: `Berhasil menempelkan ${appliedCount} nilai dari Excel / SAP`,
                    showConfirmButton: false,
                    timer: 2000
                });
            }
            if (typeof scheduleAutoSave === 'function') {
                scheduleAutoSave();
            }
        }
    }

    function applyValueToPouchCell(tr, rowIdx, colIdx, fieldName, cellVal) {
        if (!tr || !fieldName) return;
        let val = (cellVal || '').toString().trim();

        if (!samples[rowIdx]) samples[rowIdx] = {};

        if (['design', 'warna', 'tulisan', 'pretest', 'drop_test'].includes(fieldName)) {
            const upper = val.toUpperCase();
            let targetVal = null;
            if (['OK', '1', 'SESUAI', 'BAIK', 'S', 'PASS', 'TRUE', 'YA'].includes(upper)) targetVal = 'OK';
            else if (['NOK', 'NOT OK', '0', 'TIDAK', 'REJECT', 'R', 'FAIL', 'FALSE', 'NG'].includes(upper)) targetVal = 'NOK';

            if (targetVal) {
                const radio = tr.querySelector(`input[name="samples[${rowIdx}][${fieldName}]"][value="${targetVal}"]`);
                if (radio) {
                    radio.checked = true;
                    radio.closest('.option-radio-group')?.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                    radio.closest('.option-radio')?.classList.add('is-selected');
                    highlightPouchInput(radio.parentElement);
                    samples[rowIdx][fieldName] = targetVal;
                }
            }
        } else {
            const input = tr.querySelector(`input[name="samples[${rowIdx}][${fieldName}]"]`);
            if (input) {
                val = val.replace(',', '.').replace(/[^0-9.-]/g, '');
                input.value = val;
                highlightPouchInput(input);
                samples[rowIdx][fieldName] = val;
            }
        }
    }

    // ─────────────────────────────────────────────
    // MOUSE DRAG & HEADER COLUMN SELECTION EVENTS
    // ─────────────────────────────────────────────
    const inspectionTable = document.querySelector('.inspection-table');

    if (inspectionTable) {
        // 1. Column header click or drag to block columns
        inspectionTable.querySelectorAll('thead th.th-col').forEach(th => {
            th.addEventListener('mousedown', function (e) {
                if (e.which !== 1) return;
                const colAttr = this.dataset.col;
                const totalRows = rowsContainer.children.length;
                const totalCols = pouchFieldOrder.length;

                if (colAttr === 'all') {
                    // Blok seluruh tabel
                    selectionAnchor = { type: 'all', col: 0 };
                    setPouchSelection(0, 0, totalRows - 1, totalCols - 1);
                } else if (colAttr === '6-7') {
                    // Thickness 1 & 2
                    selectionAnchor = { type: 'col', col: 6 };
                    isMouseDragging = true;
                    setPouchSelection(0, 6, totalRows - 1, 7);
                } else {
                    const col = parseInt(colAttr);
                    if (!isNaN(col)) {
                        selectionAnchor = { type: 'col', col };
                        isMouseDragging = true;
                        setPouchSelection(0, col, totalRows - 1, col);
                    }
                }
            });

            th.addEventListener('mouseenter', function () {
                if (!isMouseDragging || !selectionAnchor || selectionAnchor.type !== 'col') return;
                const colAttr = this.dataset.col;
                const totalRows = rowsContainer.children.length;
                const col = parseInt(colAttr);
                if (!isNaN(col)) {
                    setPouchSelection(0, selectionAnchor.col, totalRows - 1, col);
                }
            });
        });

        // 2. Sample row number click to block row
        rowsContainer.addEventListener('mousedown', function (e) {
            if (e.which !== 1) return;
            const td = e.target.closest('td');
            if (!td) return;

            const totalCols = pouchFieldOrder.length;

            if (td.classList.contains('sample-number')) {
                const tr = td.closest('tr');
                const row = Array.from(rowsContainer.children).indexOf(tr);
                if (row !== -1) {
                    selectionAnchor = { type: 'row', row };
                    isMouseDragging = true;
                    setPouchSelection(row, 0, row, totalCols - 1);
                }
                return;
            }

            // Data cell click / drag
            const coords = getPouchCellCoords(td);
            if (!coords || coords.col < 0) return;

            // If clicking radio button label or input inside selection, don't clear selection prematurely
            if (e.target.closest('.option-radio, input')) {
                if (tableSelection && coords.row >= tableSelection.minRow && coords.row <= tableSelection.maxRow && coords.col >= tableSelection.minCol && coords.col <= tableSelection.maxCol) {
                    return;
                }
            }

            if (e.shiftKey && selectionAnchor && selectionAnchor.type === 'cell') {
                e.preventDefault();
                setPouchSelection(selectionAnchor.row, selectionAnchor.col, coords.row, coords.col);
            } else {
                selectionAnchor = { type: 'cell', ...coords };
                isMouseDragging = true;
                setPouchSelection(coords.row, coords.col, coords.row, coords.col);
            }
        });

        rowsContainer.addEventListener('mouseenter', function (e) {
            if (!isMouseDragging || !selectionAnchor) return;
            const td = e.target.closest('td');
            if (!td) return;

            const coords = getPouchCellCoords(td);
            if (!coords || coords.col < 0) return;

            if (selectionAnchor.type === 'col') {
                const totalRows = rowsContainer.children.length;
                setPouchSelection(0, selectionAnchor.col, totalRows - 1, coords.col);
            } else if (selectionAnchor.type === 'row') {
                const totalCols = pouchFieldOrder.length;
                setPouchSelection(selectionAnchor.row, 0, coords.row, totalCols - 1);
            } else if (selectionAnchor.type === 'cell') {
                setPouchSelection(selectionAnchor.row, selectionAnchor.col, coords.row, coords.col);
            }
        }, true);
    }

    document.addEventListener('mouseup', function () {
        isMouseDragging = false;
    });

    // Deselect if clicking outside table
    document.addEventListener('mousedown', function (e) {
        if (e.target.closest('.inspection-table, .swal2-container')) return;
        clearPouchSelection();
    });

    // Keyboard navigation (Ctrl+A, Delete, Backspace, Escape, Shift+Arrows)
    document.addEventListener('keydown', function (e) {
        const insideTable = e.target.closest && e.target.closest('.inspection-table');
        const hasSelection = tableSelection !== null;
        if (!insideTable && !hasSelection) return;

        const totalRows = rowsContainer.children.length;
        const totalCols = pouchFieldOrder.length;

        // CTRL + A: Select All Table Cells
        if ((e.ctrlKey || e.metaKey) && (e.key === 'a' || e.key === 'A') && insideTable) {
            e.preventDefault();
            selectionAnchor = { type: 'cell', row: 0, col: 0 };
            setPouchSelection(0, 0, totalRows - 1, totalCols - 1);
            return;
        }

        // DELETE / BACKSPACE: Clear Selected Block
        if ((e.key === 'Delete' || e.key === 'Backspace') && tableSelection && (tableSelection.minRow !== tableSelection.maxRow || tableSelection.minCol !== tableSelection.maxCol)) {
            // Only if not editing text in an input
            if (e.target.tagName !== 'INPUT' || (e.target.selectionStart === 0 && e.target.selectionEnd === e.target.value.length)) {
                e.preventDefault();
                clearSelectedCellsContent();
                return;
            }
        }

        // ESCAPE: Clear selection
        if (e.key === 'Escape' && tableSelection) {
            clearPouchSelection();
            return;
        }

        // SHIFT + ARROWS: Expand/Contract selection
        if (e.shiftKey && ['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
            e.preventDefault();
            const coords = getPouchCellCoords(e.target) || (tableSelection ? { row: tableSelection.startRow, col: tableSelection.startCol } : { row: 0, col: 0 });
            if (!selectionAnchor || selectionAnchor.type !== 'cell') {
                selectionAnchor = { type: 'cell', row: coords.row, col: coords.col };
            }
            let endRow = tableSelection ? tableSelection.endRow : coords.row;
            let endCol = tableSelection ? tableSelection.endCol : coords.col;

            if (e.key === 'ArrowDown') endRow = Math.min(totalRows - 1, endRow + 1);
            if (e.key === 'ArrowUp') endRow = Math.max(0, endRow - 1);
            if (e.key === 'ArrowRight') endCol = Math.min(totalCols - 1, endCol + 1);
            if (e.key === 'ArrowLeft') endCol = Math.max(0, endCol - 1);

            setPouchSelection(selectionAnchor.row, selectionAnchor.col, endRow, endCol);
            return;
        }
    });

    // ─────────────────────────────────────────────
    // GLOBAL CAPTURING PASTE LISTENER (Ctrl+V)
    // ─────────────────────────────────────────────
    window.addEventListener('paste', function (e) {
        if (isSamplingLocked) return;

        if (e.target && e.target.closest && e.target.closest('.modal')) return;

        const insideTable = e.target && e.target.closest && e.target.closest('.inspection-table');
        const hasSelection = (tableSelection !== null);

        if (!insideTable && !hasSelection) return;

        const clipboardData = (e.clipboardData || window.clipboardData);
        if (!clipboardData) return;
        const text = clipboardData.getData('text/plain') || clipboardData.getData('text') || '';
        if (!text || !text.trim()) return;

        e.preventDefault();
        e.stopPropagation();

        applyPastedPouchData(text);
    }, true);

    // ─────────────────────────────────────────────
    // AUTO-SAVE DRAFT IN BACKGROUND
    // ─────────────────────────────────────────────
    let autoSaveTimer = null;
    let isAutoSaving = false;
    let pendingAutoSave = false;

    const autoSaveIndicator = document.getElementById('autoSaveIndicator');
    function setAutoSaveStatus(status) {
        if (!autoSaveIndicator) return;
        autoSaveIndicator.classList.remove('d-none');
        const saving = autoSaveIndicator.querySelector('.status-saving');
        const saved = autoSaveIndicator.querySelector('.status-saved');
        const offline = autoSaveIndicator.querySelector('.status-offline');
        if (saving) saving.classList.toggle('d-none', status !== 'saving');
        if (saved) saved.classList.toggle('d-none', status !== 'saved');
        if (offline) offline.classList.toggle('d-none', status !== 'offline');
    }

    function scheduleAutoSave() {
        if (isSamplingLocked) return;

        if (autoSaveTimer) {
            clearTimeout(autoSaveTimer);
        }

        autoSaveTimer = setTimeout(function () {
            executeAutoSave();
        }, 1800);
    }

    async function executeAutoSave() {
        if (isSamplingLocked) return;
        if (isAutoSaving) {
            pendingAutoSave = true;
            return;
        }

        isAutoSaving = true;
        setAutoSaveStatus('saving');

        const formData = new FormData(form);
        formData.set('save_mode', 'draft');
        formData.set('is_auto_save', '1');

        const collectedSamples = collectSamplesData();
        for (const key of Array.from(formData.keys())) {
            if (key.startsWith('samples[')) {
                formData.delete(key);
            }
        }
        formData.set('samples_json', JSON.stringify(collectedSamples));

        // Hindari re-upload foto berulang pada background auto-save teks
        formData.delete('foto_pengecekan');
        for (const key of Array.from(formData.keys())) {
            if (key.startsWith('foto[')) {
                formData.delete(key);
            }
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            if (response.ok) {
                setAutoSaveStatus('saved');
            } else {
                setAutoSaveStatus('offline');
            }
        } catch (err) {
            setAutoSaveStatus('offline');
        } finally {
            isAutoSaving = false;
            if (pendingAutoSave) {
                pendingAutoSave = false;
                scheduleAutoSave();
            }
        }
    }

    // Trigger auto-save on user typing or select change
    form.addEventListener('input', function (event) {
        if (event.target.type === 'file' || event.target.type === 'submit') return;
        scheduleAutoSave();
    });

    form.addEventListener('change', function (event) {
        if (event.target.type === 'file' || event.target.type === 'submit') return;
        scheduleAutoSave();
    });

    form.addEventListener(
        'submit',
        async function (event) {
            event.preventDefault();

            if (autoSaveTimer) {
                clearTimeout(autoSaveTimer);
            }

            if (isSamplingLocked) {
                showAlert(
                    'warning',
                    'Data sudah final. Koreksi hanya dapat dilakukan oleh Foreman.'
                );
                return;
            }

            const saveMode =
                event.submitter?.value ?? 'final';

            const isFinal =
                saveMode === 'final';

            const hasSelectedNonconformity =
                jenisCheckboxes.some(
                    checkbox => checkbox.checked
                )
                || (
                    lainnyaToggle.checked
                    && lainnyaInput.value.trim() !== ''
                );

            if (
                isFinal
                && konfirmasiSelect.value === 'Ada'
                && !hasSelectedNonconformity
            ) {
                showAlert(
                    'danger',
                    'Pilih jenis ketidaksesuaian atau isi field Lainnya.'
                );

                document
                    .getElementById('jenis_ketidaksesuaian')
                    ?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                return;
            }

            if (isFinal && !form.reportValidity()) {
                return;
            }

            const clickedButton =
                event.submitter;

            document
                .querySelectorAll('.save-button')
                .forEach(function (button) {
                    button.disabled = true;
                });

            if (clickedButton) {
                clickedButton.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-1"></span>
                    Menyimpan...
                `;
            }

            const formData =
                new FormData(form);

            formData.set(
                'save_mode',
                saveMode
            );

            // Kumpulkan data sample ke JSON untuk mencegah batas PHP max_input_vars (default 1000)
            const collectedSamples = collectSamplesData();

            for (const key of Array.from(formData.keys())) {
                if (key.startsWith('samples[')) {
                    formData.delete(key);
                }
            }

            formData.set('samples_json', JSON.stringify(collectedSamples));

            try {
                const response = await fetch(
                    form.action,
                    {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With':
                                'XMLHttpRequest'
                        },
                        body: formData
                    }
                );

                const contentType =
                    response.headers.get('content-type') ?? '';

                if (!contentType.includes('application/json')) {
                    const body = await response.text();

                    throw new Error(
                        'Server tidak mengembalikan JSON. ' +
                        body.slice(0, 150)
                    );
                }

                const result =
                    await response.json();

                if (!response.ok) {
                    const errors =
                        Object.values(
                            result.errors ?? {}
                        ).flat();

                    throw new Error(
                        errors[0]
                        ?? result.message
                        ?? 'Data sampling gagal disimpan.'
                    );
                }

                setAutoSaveStatus('saved');
                showAlert(
                    'success',
                    result.message
                );

                setTimeout(
                    function () {
                        window.location.href =
                            result.redirect_url;
                    },
                    700
                );
            } catch (error) {
                showAlert(
                    'danger',
                    error.message
                    ?? 'Terjadi kesalahan.'
                );
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak dapat disimpan',
                        text: error.message ?? 'Terjadi kesalahan saat menyimpan data.'
                    });
                }
            } finally {
                document
                    .querySelectorAll('.save-button')
                    .forEach(function (button) {
                        button.disabled = false;
                    });

                const draftButton =
                    document.querySelector(
                        '.save-button[value="draft"]'
                    );

                const finalButton =
                    document.querySelector(
                        '.save-button[value="final"]'
                    );

                if (draftButton) {
                    draftButton.innerHTML = `
                        <i class="mdi mdi-content-save-edit-outline me-1"></i>
                        Simpan Sementara
                    `;
                }

                if (finalButton) {
                    finalButton.innerHTML = `
                        <i class="mdi mdi-check-circle-outline me-1"></i>
                        Simpan Final
                    `;
                }
            }
        }
    );

    renderRows(jumlahInput.value);
    updateKetidaksesuaianFields();
    setupKeyboardNavigation(form);
});
</script>

@include('app.rmpm.partials.pm-table-block-fill', ['isLocked' => $isLocked])
@include('app.rmpm.partials.pm-sampling-modals', ['isLocked' => $isLocked])
@endsection
