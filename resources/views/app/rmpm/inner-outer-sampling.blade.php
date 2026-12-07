@extends('layouts.component.main')

@section('title')
Pemeriksaan Inner / Outer
@endsection

@section('content')

@php
$jenisIncomingName = strtolower(
$packagingIncoming->jenisIncoming?->nama ?? ''
);

$jenisMaterialName = strtolower(
$packagingIncoming->jenisMaterial?->nama ?? ''
);

$isOuter =
(
str_contains($jenisIncomingName, 'outer')
&& ! str_contains($jenisIncomingName, 'inner')
)
|| str_contains($jenisMaterialName, 'outer');


$existingFotoPengecekan = collect(
$sampling?->foto_pengecekan ?? []
)->filter()->values()->all();

$existingFotoKetidaksesuaian = collect(
$sampling?->foto_ketidaksesuaian ?? []
)->filter()->values()->all();

$samplePertama = collect($sampling?->hasil_sampel ?? [])->first() ?? [];
$barcodeValue = old('barcode', $samplePertama['barcode'] ?? '');
$qrCodeValue = old('qr_code', $samplePertama['qr_code'] ?? '');

$nonconformityOptions = [
'Miss Print',
'Berat Under',
'Dimensi Tidak Standar',
'Pitch Under',
'Delaminasi',
'Salah Design',
'Barcode Tidak Terbaca',
];

$savedJenisKetidaksesuaian = collect(
$sampling?->jenis_ketidaksesuaian ?? []
)->filter()->values()->all();

$customJenisTersimpan = collect(
$savedJenisKetidaksesuaian
)->first(
fn ($value) =>
! in_array(
$value,
$nonconformityOptions,
true
)
);

$selectedJenisKetidaksesuaian = collect(
old(
'jenis_ketidaksesuaian',
$savedJenisKetidaksesuaian
)
)->filter()->values()->all();

$jenisLainnyaValue = old(
'jenis_ketidaksesuaian_lainnya',
$customJenisTersimpan
);

$lainnyaSelected =
in_array(
'Lainnya',
$selectedJenisKetidaksesuaian,
true
)
|| filled($jenisLainnyaValue);

$isForeman =
auth()->check()
&& in_array(auth()->user()?->role, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true);

$isFinal =
$sampling?->status_proses === 'final';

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
                        <h4 class="mb-sm-0">
                            Pemeriksaan
                            {{ $packagingIncoming->jenisIncoming?->nama ?? 'Inner / Outer' }}
                        </h4>

                        <p class="text-muted mb-0 mt-1">
                            Pemeriksaan sampel Packaging Material berdasarkan nomor SPB.
                        </p>
                    </div>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.pm') }}">
                                    Packaging Material
                                </a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.pm.inner-outer') }}">
                                    Inner / Outer
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                Pemeriksaan
                            </li>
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

        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <div class="back-action-card">
                        <div class="back-action-icon">
                            <i class="mdi mdi-format-list-bulleted"></i>
                        </div>

                        <div class="back-action-content">
                            <strong>Daftar Inner / Outer</strong>
                            <small>Kembali ke daftar SPB</small>
                        </div>

                        <a
                            href="{{ route('rmpm.pm.inner-outer') }}"
                            class="btn btn-primary px-4">
                            <i class="mdi mdi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form
            id="innerOuterSamplingForm"
            method="POST"
            action="{{ route(
                'rmpm.pm.inner-outer.sampling.store',
                $packagingIncoming
            ) }}"
            enctype="multipart/form-data">
            @csrf

            <fieldset
                id="innerOuterSamplingFieldset"
                @disabled($isLocked)>
                <div class="card border-0 shadow-sm sampling-card mb-4">

                    <div class="sampling-header">
                        <div>
                            <span class="sampling-label">
                                PACKAGING MATERIAL
                            </span>

                            <h3 class="mb-1">
                                {{ $isOuter ? 'OUTER' : 'INNER' }}
                            </h3>

                            <p class="mb-0">
                                Pemeriksaan incoming material
                            </p>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            @include('app.rmpm.partials.pm-sampling-trigger')
                            <div class="sampling-header-icon">
                                <i class="mdi mdi-clipboard-check-outline"></i>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        <div class="section-title">
                            <i class="mdi mdi-information-outline"></i>
                            Identitas Incoming
                        </div>

                        <div class="row g-3 mb-4">

                            <div class="col-xl-3 col-md-6">
                                <label class="form-label">Nomor SPB</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $packagingIncoming->no_spb }}"
                                    readonly>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label class="form-label">Jenis Incoming</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $packagingIncoming->jenisIncoming?->nama ?? '-' }}"
                                    readonly>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label class="form-label">Supplier</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{
                                    $packagingIncoming->supplier?->nama
                                    ?? $packagingIncoming->supplier?->nama_supplier
                                    ?? '-'
                                }}"
                                    readonly>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label class="form-label">Nomor Mobil</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $packagingIncoming->no_mobil ?? '-' }}"
                                    readonly>
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <label class="form-label">MID</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $packagingIncoming->mid ?? '-' }}"
                                    readonly>
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <label class="form-label">Jenis Material</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="{{ $packagingIncoming->jenisMaterial?->nama ?? '-' }}"
                                    readonly>
                            </div>

                        </div>

                        <div class="section-title">
                            <i class="mdi mdi-flask-outline"></i>
                            Informasi Sampel
                        </div>

                        @php
                        $isForeman = in_array(auth()->user()?->role, ['Foreman', 'Supervisor', 'Head Of Dapartement'], true);
                        $defaultInnerExpDate = $sampling?->exp_date
                        ? \Carbon\Carbon::parse($sampling->exp_date)->format('Y-m-d')
                        : ($packagingIncoming->exp_date
                        ? \Carbon\Carbon::parse($packagingIncoming->exp_date)->format('Y-m-d')
                        : ($packagingIncoming->tanggal_kedatangan
                        ? \Carbon\Carbon::parse($packagingIncoming->tanggal_kedatangan)->addMonths(6)->format('Y-m-d')
                        : ''));
                        @endphp

                        <div class="row g-3 mb-4">

                            <div class="col-xl-3 col-md-6">
                                <label
                                    for="jumlah_sampel"
                                    class="form-label">
                                    Jumlah Sampel
                                </label>

                                <input
                                    type="number"
                                    name="jumlah_sampel"
                                    id="jumlah_sampel"
                                    class="form-control bg-light"
                                    min="1"
                                    max="275"
                                    value="{{ $packagingIncoming->jumlah_sampel }}"
                                    readonly
                                    required>

                                <small class="text-muted d-block mt-1">
                                    Jumlah sampel mengikuti data Incoming PM dan tidak perlu diisi ulang.
                                </small>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label
                                    for="no_batch"
                                    class="form-label">
                                    Nomor Batch
                                </label>

                                <input
                                    type="text"
                                    name="no_batch"
                                    id="no_batch"
                                    class="form-control"
                                    value="{{ old(
                                    'no_batch',
                                    $sampling?->no_batch
                                ) }}"
                                    placeholder="Masukkan nomor batch">
                            </div>

                            <div class="col-xl-2 col-md-4">
                                <label
                                    for="exp_date"
                                    class="form-label">
                                    Exp Date
                                </label>

                                <input
                                    type="date"
                                    name="exp_date"
                                    id="exp_date"
                                    class="form-control @if(!$isForeman) bg-light @endif"
                                    value="{{ old('exp_date', $defaultInnerExpDate) }}"
                                    @if(!$isForeman) readonly tabindex="-1" style="cursor: not-allowed;" @endif>
                            </div>

                            <div class="col-xl-2 col-md-4">
                                <label
                                    for="lot_sebelum"
                                    class="form-label">
                                    Lot Sebelum
                                </label>

                                <input
                                    type="text"
                                    name="lot_sebelum"
                                    id="lot_sebelum"
                                    class="form-control"
                                    value="{{ old(
                                    'lot_sebelum',
                                    $sampling?->lot_sebelum
                                ) }}"
                                    placeholder="Masukkan lot sebelum">
                            </div>

                            <div class="col-xl-2 col-md-4">
                                <label
                                    for="lot_setelah"
                                    class="form-label">
                                    Lot Setelah
                                </label>

                                <input
                                    type="text"
                                    name="lot_setelah"
                                    id="lot_setelah"
                                    class="form-control"
                                    value="{{ old(
                                    'lot_setelah',
                                    $sampling?->lot_setelah
                                ) }}"
                                    placeholder="Masukkan lot setelah">
                            </div>

                        </div>

                        <div class="section-title mb-2">
                            <i class="mdi mdi-ruler-square"></i>
                            Hasil Pemeriksaan Sampel
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle inspection-table">
                                <thead>
                                    <tr>
                                        <th class="th-col" data-col="all" title="Klik untuk blok seluruh tabel">No. Sampel</th>
                                        <th class="th-col" data-col="0" title="Klik untuk blok kolom Berat Gross">Berat Gross (Kg)</th>
                                        <th class="th-col" data-col="1" title="Klik untuk blok kolom Inside Core">Inside Core (cm)</th>
                                        <th class="th-col" data-col="2" title="Klik untuk blok kolom Lebar">Lebar (mm)</th>
                                        <th class="th-col" data-col="3" title="Klik untuk blok kolom Pitch">Pitch (mm)</th>
                                        <th class="th-col" data-col="4" title="Klik untuk blok kolom Thickness">Thickness (Mikron)</th>
                                        <th class="th-col" data-col="5" title="Klik untuk blok kolom Bonding Strength">Bonding Strength</th>
                                        <th class="th-col" data-col="6" title="Klik untuk blok kolom Sealing Strength">Sealing Strength</th>
                                        <th class="th-col" data-col="7" title="Klik untuk blok kolom Laminasi">Laminasi</th>
                                        <th class="th-col" data-col="8" title="Klik untuk blok kolom Stability Test">Stability Test</th>
                                        <th class="th-col" data-col="9" title="Klik untuk blok kolom Design">Design</th>
                                        <th class="th-col" data-col="10" title="Klik untuk blok kolom Warna">Warna</th>
                                        <th class="th-col" data-col="11" title="Klik untuk blok kolom Tulisan">Tulisan</th>
                                    </tr>
                                </thead>

                                <tbody id="sampleRows"></tbody>
                            </table>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-12">
                                <label class="form-label">
                                    Foto Pengecekan
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-camera-photo"
                                        data-target="foto_pengecekan">
                                        <i class="mdi mdi-camera-outline me-1"></i>
                                        Gunakan Kamera
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-file-photo"
                                        data-target="foto_pengecekan">
                                        <i class="mdi mdi-folder-image me-1"></i>
                                        Pilih File
                                    </button>
                                </div>

                                <input
                                    type="file"
                                    name="foto_pengecekan[]"
                                    id="foto_pengecekan"
                                    class="d-none multi-photo-input"
                                    accept="image/*"
                                    multiple
                                    data-existing-count="{{ count($existingFotoPengecekan) }}">

                                <small class="text-muted d-block">
                                    Maksimal 10 foto. Wajib minimal 1 foto untuk Simpan Final.
                                </small>

                                @if (count($existingFotoPengecekan) > 0)
                                <div class="saved-photo-wrap mt-3">
                                    <div class="fw-semibold mb-2">
                                        Foto Pengecekan Tersimpan
                                    </div>

                                    <div class="photo-preview-grid">
                                        @foreach ($existingFotoPengecekan as $index => $photo)
                                        <a
                                            href="{{ asset('storage/' . $photo) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="photo-preview-item">
                                            <img
                                                src="{{ asset('storage/' . $photo) }}"
                                                alt="Foto Pengecekan {{ $index + 1 }}">
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div
                                    id="foto_pengecekan_preview"
                                    class="d-flex flex-column gap-2 mt-2"></div>
                            </div>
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
                                    class="form-label fw-semibold">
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
                                    placeholder="Scan atau ketik Barcode">
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <label
                                    for="qr_code"
                                    class="form-label fw-semibold">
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
                                    placeholder="Scan atau ketik QR Code">
                            </div>
                        </div>

                        <div class="inspection-note mt-3">
                            <small class="text-muted d-block">
                                Jumlah baris otomatis mengikuti field
                                <strong>Jumlah Sampel</strong>.
                            </small>

                            <small class="text-muted d-block">
                                Field <strong>Pitch</strong> dapat diisi bebas sesuai hasil pemeriksaan.
                            </small>
                        </div>

                        <div class="section-title mt-4">
                            <i class="mdi mdi-clipboard-check-outline"></i>
                            Kesimpulan Pemeriksaan
                        </div>

                        <div class="row g-3">

                            <div class="col-xl-3 col-md-6">
                                <label for="coa" class="form-label">CoA</label>
                                <select name="coa" id="coa" class="form-select">
                                    <option value="">Pilih status CoA</option>
                                    <option value="Ada" @selected($sampling?->coa === 'Ada')>Ada</option>
                                    <option value="Tidak Ada" @selected($sampling?->coa === 'Tidak Ada')>Tidak Ada</option>
                                </select>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label
                                    for="rekomendasi"
                                    class="form-label">
                                    Rekomendasi
                                </label>

                                <select
                                    name="rekomendasi"
                                    id="rekomendasi"
                                    class="form-select"
                                    required>
                                    <option value="">Pilih rekomendasi</option>
                                    @foreach ([
                                    'Diterima',
                                    'Diterima Bersyarat',
                                    'Ditolak',
                                    ] as $option)
                                    <option
                                        value="{{ $option }}"
                                        @selected($sampling?->rekomendasi === $option)
                                        >
                                        {{ $option }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <label
                                    for="konfirmasi_ketidaksesuaian"
                                    class="form-label">
                                    Konfirmasi Ketidaksesuaian
                                </label>

                                <select
                                    name="konfirmasi_ketidaksesuaian"
                                    id="konfirmasi_ketidaksesuaian"
                                    class="form-select">
                                    <option value="">Pilih konfirmasi</option>
                                    <option
                                        value="Ada"
                                        @selected(
                                        $sampling?->konfirmasi_ketidaksesuaian === 'Ada'
                                        )
                                        >
                                        Ada
                                    </option>
                                    <option
                                        value="Tidak Ada"
                                        @selected(
                                        $sampling?->konfirmasi_ketidaksesuaian === 'Tidak Ada'
                                        )
                                        >
                                        Tidak Ada
                                    </option>
                                </select>
                            </div>

                            <div class="col-xl-6 col-12">
                                <label class="form-label">
                                    Jenis Ketidaksesuaian
                                </label>

                                <div
                                    id="jenisKetidaksesuaianGroup"
                                    class="nonconformity-grid">
                                    @foreach ($nonconformityOptions as $option)
                                    <label class="nonconformity-option">
                                        <input
                                            type="checkbox"
                                            name="jenis_ketidaksesuaian[]"
                                            value="{{ $option }}"
                                            class="jenis-ketidaksesuaian-checkbox"
                                            @checked(in_array($option, $selectedJenisKetidaksesuaian, true))>

                                        <span>{{ $option }}</span>
                                    </label>
                                    @endforeach

                                    <label class="nonconformity-option">
                                        <input
                                            type="checkbox"
                                            name="jenis_ketidaksesuaian[]"
                                            value="Lainnya"
                                            id="jenisKetidaksesuaianLainnyaCheckbox"
                                            class="jenis-ketidaksesuaian-checkbox"
                                            @checked($lainnyaSelected)>

                                        <span>Lainnya</span>
                                    </label>
                                </div>

                                <div
                                    id="jenisKetidaksesuaianLainnyaWrap"
                                    class="mt-3 {{ $lainnyaSelected ? '' : 'd-none' }}">
                                    <label
                                        for="jenis_ketidaksesuaian_lainnya"
                                        class="form-label">
                                        Jenis Ketidaksesuaian Lainnya
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="jenis_ketidaksesuaian_lainnya"
                                        id="jenis_ketidaksesuaian_lainnya"
                                        class="form-control"
                                        value="{{ $jenisLainnyaValue }}"
                                        maxlength="255"
                                        placeholder="Tulis jenis ketidaksesuaian lainnya">

                                    <small class="text-muted d-block mt-1">
                                        Isi jenis ketidaksesuaian yang belum tersedia pada pilihan.
                                    </small>
                                </div>

                                <small
                                    id="jenisKetidaksesuaianHelp"
                                    class="text-muted d-block mt-1">
                                    Bisa memilih lebih dari satu.
                                </small>
                            </div>

                            <div class="col-xl-6 col-12">
                                <label class="form-label">
                                    Foto Ketidaksesuaian
                                    <span
                                        id="fotoKetidaksesuaianRequired"
                                        class="text-danger d-none">*</span>
                                </label>

                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-camera-photo"
                                        data-target="foto_ketidaksesuaian">
                                        <i class="mdi mdi-camera-outline me-1"></i>
                                        Gunakan Kamera
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-file-photo"
                                        data-target="foto_ketidaksesuaian">
                                        <i class="mdi mdi-folder-image me-1"></i>
                                        Pilih File
                                    </button>
                                </div>

                                <input
                                    type="file"
                                    name="foto_ketidaksesuaian[]"
                                    id="foto_ketidaksesuaian"
                                    class="d-none multi-photo-input"
                                    accept="image/*"
                                    multiple
                                    data-existing-count="{{ count($existingFotoKetidaksesuaian) }}">

                                <small
                                    id="fotoKetidaksesuaianHelp"
                                    class="text-muted d-block">
                                    Maksimal 10 foto. Tidak wajib apabila tidak terdapat ketidaksesuaian.
                                </small>

                                @if (count($existingFotoKetidaksesuaian) > 0)
                                <div class="saved-photo-wrap mt-3">
                                    <div class="fw-semibold mb-2">
                                        Foto Ketidaksesuaian Tersimpan
                                    </div>

                                    <div class="photo-preview-grid">
                                        @foreach ($existingFotoKetidaksesuaian as $index => $photo)
                                        <a
                                            href="{{ asset('storage/' . $photo) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="photo-preview-item">
                                            <img
                                                src="{{ asset('storage/' . $photo) }}"
                                                alt="Foto Ketidaksesuaian {{ $index + 1 }}">
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div
                                    id="foto_ketidaksesuaian_preview"
                                    class="d-flex flex-column gap-2 mt-2"></div>
                            </div>

                            <div class="col-xl-6 col-12">
                                <label
                                    for="keterangan"
                                    class="form-label">
                                    Keterangan
                                </label>

                                <textarea
                                    name="keterangan"
                                    id="keterangan"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Masukkan keterangan pemeriksaan">{{ old(
                                'keterangan',
                                $sampling?->keterangan
                            ) }}</textarea>
                            </div>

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

                <a
                    href="{{ route('rmpm.pm.inner-outer') }}"
                    class="btn btn-light">
                    <i class="mdi mdi-arrow-left me-1"></i>
                    Kembali
                </a>

                @if (! $isLocked)
                @if (! $isFinal)
                <button
                    type="submit"
                    value="draft"
                    class="btn btn-warning px-4 save-button"
                    formnovalidate>
                    <i class="mdi mdi-content-save-edit-outline me-1"></i>
                    Simpan Sementara
                </button>
                @endif

                <button
                    type="submit"
                    value="final"
                    id="submitButton"
                    class="btn btn-primary px-4 save-button">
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


<div class="modal fade" id="photoCameraModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ambil Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <video
                    id="photoCameraPreview"
                    autoplay
                    playsinline
                    class="camera-video"></video>

                <canvas id="photoCameraCanvas" hidden></canvas>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-primary"
                    id="btnTakePhoto">
                    <i class="mdi mdi-camera me-1"></i>
                    Ambil Foto
                </button>
            </div>
        </div>
    </div>
</div>

<input type="file" id="native_camera_inner_outer" accept="image/*" capture="environment" class="d-none">

@endsection

@section('styles')

<style>
    @keyframes pasteHighlightAnim {
        0% { background-color: #d1fae5; }
        100% { background-color: #ffffff; }
    }
    .paste-highlight {
        animation: pasteHighlightAnim 2.5s ease-out;
    }
    .inspection-table td input:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25) !important;
    }
    .back-action-card {
        width: 100%;
        max-width: 430px;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
    }

    .back-action-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 25px;
    }

    .back-action-content {
        min-width: 0;
        flex-grow: 1;
    }

    .back-action-content strong,
    .back-action-content small {
        display: block;
    }

    .back-action-content small {
        margin-top: 2px;
        color: #64748b;
    }

    .sampling-card {
        overflow: hidden;
        border-radius: 18px;
    }

    .sampling-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 25px 28px;
        border-bottom: 4px solid #ef4444;
        background: linear-gradient(135deg, #eef2ff, #f8fafc);
    }

    .sampling-label {
        display: block;
        margin-bottom: 6px;
        color: #4f46e5;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .sampling-header-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #ffffff;
        color: #f59e0b;
        font-size: 40px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        font-size: 16px;
        font-weight: 700;
    }

    .section-title i {
        color: #4f46e5;
        font-size: 21px;
    }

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

    .inspection-table thead th {
        min-width: 130px;
        background: #f1f5f9;
        white-space: nowrap;
        text-align: center;
        vertical-align: middle;
    }

    .inspection-table thead th:first-child {
        min-width: 70px;
    }

    .inspection-table input,
    .inspection-table select {
        min-width: 100px;
    }

    .option-radio-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 110px;
    }

    .option-radio {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        margin: 0;
        padding: 5px 8px;
        border: 1px solid #dbe3ec;
        border-radius: 8px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .15s ease;
        white-space: nowrap;
    }

    .option-radio:hover {
        border-color: #6366f1;
        background: #eef2ff;
    }

    .option-radio:focus-within {
        border-color: #6366f1;
        background: #eef2ff;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25);
    }

    .option-radio input {
        min-width: auto !important;
        width: 14px;
        height: 14px;
        margin: 0;
        cursor: pointer;
    }

    .option-radio.is-selected {
        border-color: #6366f1;
        background: #eef2ff;
        color: #4338ca;
    }

    .inspection-note {
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
    }


    .nonconformity-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
    }

    .nonconformity-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        cursor: pointer;
    }

    .photo-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 10px;
    }

    .photo-preview-item {
        display: block;
        overflow: hidden;
        border: 1px solid #dbe3ec;
        border-radius: 10px;
        background: #fff;
    }

    .photo-preview-item img {
        width: 100%;
        height: 110px;
        display: block;
        object-fit: cover;
    }

    .saved-photo-wrap {
        padding: 12px;
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        background: #f8fafc;
    }

    @media (max-width: 575.98px) {
        .back-action-card {
            max-width: 100%;
            flex-wrap: wrap;
        }

        .back-action-card .btn {
            width: 100%;
        }

        .sampling-header {
            align-items: flex-start;
            gap: 20px;
        }

        .nonconformity-grid {
            grid-template-columns: 1fr;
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
</style>

@endsection

@section('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isSamplingLocked = @json($isLocked);
        const form = document.getElementById(
            'innerOuterSamplingForm'
        );

        const jumlahSampelInput = document.getElementById(
            'jumlah_sampel'
        );

        const sampleRows = document.getElementById(
            'sampleRows'
        );

        const submitButton = document.getElementById(
            'submitButton'
        );

        const alertContainer = document.getElementById(
            'alertContainer'
        );

        const konfirmasiSelect = document.getElementById('konfirmasi_ketidaksesuaian');
        const jenisKetidaksesuaianGroup = document.getElementById('jenisKetidaksesuaianGroup');
        const jenisKetidaksesuaianHelp = document.getElementById('jenisKetidaksesuaianHelp');
        const lainnyaCheckbox = document.getElementById('jenisKetidaksesuaianLainnyaCheckbox');
        const lainnyaWrap = document.getElementById('jenisKetidaksesuaianLainnyaWrap');
        const lainnyaInput = document.getElementById('jenis_ketidaksesuaian_lainnya');
        const fotoPengecekanInput = document.getElementById('foto_pengecekan');
        const fotoKetidaksesuaianInput = document.getElementById('foto_ketidaksesuaian');
        const fotoKetidaksesuaianHelp = document.getElementById('fotoKetidaksesuaianHelp');
        const fotoKetidaksesuaianRequired = document.getElementById('fotoKetidaksesuaianRequired');
        const hasExistingFotoPengecekan = @json(count($existingFotoPengecekan) > 0);
        const hasExistingFotoKetidaksesuaian = @json(count($existingFotoKetidaksesuaian) > 0);

        const cameraModalElement = document.getElementById('photoCameraModal');
        const cameraModal = new bootstrap.Modal(cameraModalElement);
        const cameraPreview = document.getElementById('photoCameraPreview');
        const cameraCanvas = document.getElementById('photoCameraCanvas');
        const btnTakePhoto = document.getElementById('btnTakePhoto');

        let cameraStream = null;
        let activePhotoInput = null;

        const isOuter = @json($isOuter);

        const savedSamples = @json(
            $sampling?->hasil_sampel ?? []
        );

        let samples = Array.isArray(savedSamples) ?
            savedSamples :
            [];

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function buildOption(value, label, selectedValue) {
            return `
                <option
                    value="${value}"
                    ${selectedValue === value ? 'selected' : ''}
                >
                    ${label}
                </option>
            `;
        }


        function buildStatusRadio(name, value) {
            const idBase = name
                .replaceAll('[', '_')
                .replaceAll(']', '');

            const safeValue = value ? String(value).trim().toUpperCase() : '';

            return `
                <div class="option-radio-group">
                    <label
                        class="option-radio ${safeValue === 'OK' ? 'is-selected' : ''}"
                        for="${idBase}_ok"
                    >
                        <input
                            type="radio"
                            name="${name}"
                            id="${idBase}_ok"
                            value="OK"
                            ${safeValue === 'OK' ? 'checked' : ''}
                        >
                        <span>OK</span>
                    </label>

                    <label
                        class="option-radio ${safeValue === 'NG' ? 'is-selected' : ''}"
                        for="${idBase}_ng"
                    >
                        <input
                            type="radio"
                            name="${name}"
                            id="${idBase}_ng"
                            value="NG"
                            ${safeValue === 'NG' ? 'checked' : ''}
                        >
                        <span>NG</span>
                    </label>
                </div>
            `;
        }

        function buildNumberInput(
            index,
            field,
            value,
            step = '0.01',
            placeholder = ''
        ) {
            const isGross = field === 'berat_gross';
            const isTwoDecimals = field === 'bonding_strength' || field === 'sealing_strength' || field === 'thickness' || field === 'inside_core' || field === 'lebar';
            const actualStep = isGross ? '0.1' : (step || '0.01');
            const actualPlaceholder = placeholder || (isGross ? '0.0' : (isTwoDecimals ? '0.00' : ''));
            const onInputAttr = isGross ?
                `oninput="if(this.value.includes('.')){ const parts = this.value.split('.'); if(parts[1].length > 1){ this.value = parts[0] + '.' + parts[1].slice(0, 1); } }"` :
                (isTwoDecimals ?
                    `oninput="if(this.value.includes('.')){ const parts = this.value.split('.'); if(parts[1].length > 2){ this.value = parts[0] + '.' + parts[1].slice(0, 2); } }"` :
                    '');

            return `
                <input
                    type="number"
                    min="0"
                    step="${actualStep}"
                    name="samples[${index}][${field}]"
                    value="${escapeHtml(value)}"
                    class="form-control form-control-sm"
                    placeholder="${actualPlaceholder}"
                    ${onInputAttr}
                >
            `;
        }

        function buildTextInput(
            index,
            field,
            value,
            placeholder = ''
        ) {
            return `
                <input
                    type="text"
                    name="samples[${index}][${field}]"
                    value="${escapeHtml(value)}"
                    class="form-control form-control-sm"
                    placeholder="${escapeHtml(placeholder)}"
                >
            `;
        }

        function buildSampleRows(total) {
            const safeTotal = Math.max(
                1,
                Math.min(parseInt(total || 1), 50)
            );

            while (samples.length < safeTotal) {
                samples.push({});
            }

            samples = samples.slice(0, safeTotal);
            sampleRows.innerHTML = '';

            for (let index = 0; index < safeTotal; index++) {
                const sample = samples[index] ?? {};

                sampleRows.insertAdjacentHTML(
                    'beforeend',
                    `
                        <tr>
                            <td class="text-center sample-number" title="Klik untuk blok baris ke-${index + 1}">
                                ${index + 1}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'berat_gross',
                                    sample.berat_gross
                                )}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'inside_core',
                                    sample.inside_core
                                )}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'lebar',
                                    sample.lebar
                                )}
                            </td>

                            <td>
                                ${buildTextInput(
                                    index,
                                    'pitch',
                                    sample.pitch,
                                    'Masukkan pitch'
                                )}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'thickness',
                                    sample.thickness
                                )}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'bonding_strength',
                                    sample.bonding_strength,
                                    '0.01',
                                    '0.00'
                                )}
                            </td>

                            <td>
                                ${buildNumberInput(
                                    index,
                                    'sealing_strength',
                                    sample.sealing_strength,
                                    '0.01',
                                    '0.00'
                                )}
                            </td>

                            <td>
                                ${buildStatusRadio(
                                    `samples[${index}][laminasi]`,
                                    sample.laminasi
                                )}
                            </td>

                            <td>
                                ${buildStatusRadio(
                                    `samples[${index}][stability_test]`,
                                    sample.stability_test
                                )}
                            </td>

                            <td>
                                ${buildStatusRadio(
                                    `samples[${index}][design]`,
                                    sample.design
                                )}
                            </td>

                            <td>
                                ${buildStatusRadio(
                                    `samples[${index}][warna]`,
                                    sample.warna
                                )}
                            </td>

                            <td>
                                ${buildStatusRadio(
                                    `samples[${index}][tulisan]`,
                                    sample.tulisan
                                )}
                            </td>
                        </tr>
                    `
                );
            }

            sampleRows
                .querySelectorAll('.option-radio input[type="radio"]')
                .forEach(function(radio) {
                    radio.addEventListener('change', function() {
                        const group =
                            radio.closest('.option-radio-group');

                        if (group) {
                            group
                                .querySelectorAll('.option-radio')
                                .forEach(function(label) {
                                    label.classList.remove('is-selected');
                                });
                        }

                        const currentLabel =
                            radio.closest('.option-radio');

                        if (currentLabel) {
                            currentLabel.classList.add('is-selected');
                        }
                    });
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

            formElement.addEventListener('keydown', function(event) {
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
                <div
                    class="alert alert-${type}
                           alert-dismissible fade show"
                >
                    ${escapeHtml(message)}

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


        function getCheckedKetidaksesuaianCount() {
            return jenisKetidaksesuaianGroup.querySelectorAll(
                'input[type="checkbox"]:checked'
            ).length;
        }

        function updateLainnyaField() {
            const showLainnya =
                konfirmasiSelect.value === 'Ada' &&
                lainnyaCheckbox.checked;

            lainnyaWrap.classList.toggle(
                'd-none',
                !showLainnya
            );

            lainnyaInput.disabled = !showLainnya;

            lainnyaInput.required =
                showLainnya;

            if (!showLainnya) {
                lainnyaInput.value = '';
            }
        }

        function updateKetidaksesuaianFields() {
            const adaKetidaksesuaian =
                konfirmasiSelect.value === 'Ada';

            jenisKetidaksesuaianGroup
                .querySelectorAll('input[type="checkbox"]')
                .forEach(function(checkbox) {
                    checkbox.disabled = !adaKetidaksesuaian;

                    if (!adaKetidaksesuaian) {
                        checkbox.checked = false;
                    }
                });

            fotoKetidaksesuaianRequired.classList.toggle(
                'd-none',
                !adaKetidaksesuaian
            );

            jenisKetidaksesuaianHelp.textContent = adaKetidaksesuaian ?
                'Pilih satu atau lebih jenis ketidaksesuaian.' :
                'Tidak perlu dipilih apabila tidak terdapat ketidaksesuaian.';

            fotoKetidaksesuaianHelp.textContent = adaKetidaksesuaian ?
                'Wajib minimal 1 foto. Maksimal 10 foto.' :
                'Tidak wajib apabila hasil pemeriksaan sesuai.';

            updateLainnyaField();
        }

        function mergeFiles(input, files) {
            const existingCount = Number(
                input.dataset.existingCount ?? 0
            );

            const dataTransfer = new DataTransfer();

            Array.from(input.files ?? []).forEach(function(file) {
                dataTransfer.items.add(file);
            });

            Array.from(files ?? []).forEach(function(file) {
                dataTransfer.items.add(file);
            });

            if (existingCount + dataTransfer.files.length > 10) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Total foto maksimal 10.'
                    });
                } else {
                    alert('Total foto maksimal 10.');
                }
                return false;
            }

            input.files = dataTransfer.files;
            renderSelectedPhotos(input);

            return true;
        }

        function formatFileSize(bytes) {
            if (!bytes || bytes === 0) return '0 KB';
            const sizeInKb = (bytes / 1024).toFixed(1);
            return (bytes >= 1024 * 1024) ?
                (bytes / (1024 * 1024)).toFixed(2) + ' MB' :
                sizeInKb + ' KB';
        }

        function renderSelectedPhotos(input) {
            const preview = document.getElementById(
                `${input.id}_preview`
            );
            if (!preview) return;

            preview.innerHTML = '';

            const files = Array.from(input.files ?? []);
            if (files.length === 0) return;

            files.forEach(function(file, index) {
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
                btnHapus.addEventListener('click', function() {
                    const dt = new DataTransfer();
                    Array.from(input.files ?? []).forEach((f, i) => {
                        if (i !== index) dt.items.add(f);
                    });
                    input.files = dt.files;
                    renderSelectedPhotos(input);
                });

                info.appendChild(name);
                info.appendChild(size);
                info.appendChild(btnHapus);

                card.appendChild(img);
                card.appendChild(info);
                preview.appendChild(card);
            });
        }

        document.querySelectorAll('.btn-file-photo')
            .forEach(function(button) {
                button.addEventListener('click', function() {
                    document.getElementById(
                        this.dataset.target
                    ).click();
                });
            });

        document.querySelectorAll('.multi-photo-input')
            .forEach(function(input) {
                input.addEventListener('change', function() {
                    const selectedFiles = Array.from(this.files ?? []);
                    const existingCount = Number(
                        this.dataset.existingCount ?? 0
                    );

                    if (existingCount + selectedFiles.length > 10) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Peringatan',
                                text: 'Total foto maksimal 10.'
                            });
                        } else {
                            alert('Total foto maksimal 10.');
                        }
                        this.value = '';
                        renderSelectedPhotos(this);
                        return;
                    }

                    renderSelectedPhotos(this);
                });
            });

        const nativeCameraInnerOuter = document.getElementById('native_camera_inner_outer');

        function triggerNativeCameraInnerOuter(targetInput) {
            if (!nativeCameraInnerOuter) return;
            nativeCameraInnerOuter.onchange = function() {
                if (this.files && this.files.length > 0) {
                    if (mergeFiles(targetInput, Array.from(this.files))) {
                        renderSelectedPhotos(targetInput);
                    }
                }
                this.value = '';
            };
            nativeCameraInnerOuter.click();
        }

        document.querySelectorAll('.btn-camera-photo')
            .forEach(function(button) {
                button.addEventListener('click', async function() {
                    activePhotoInput = document.getElementById(
                        this.dataset.target
                    );

                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        triggerNativeCameraInnerOuter(activePhotoInput);
                        return;
                    }

                    cameraModal.show();

                    try {
                        cameraStream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: {
                                    ideal: 'environment'
                                }
                            },
                            audio: false
                        });

                        cameraPreview.srcObject = cameraStream;
                    } catch (error) {
                        cameraModal.hide();
                        triggerNativeCameraInnerOuter(activePhotoInput);
                    }
                });
            });

        btnTakePhoto.addEventListener('click', function() {
            if (!activePhotoInput) {
                return;
            }

            cameraCanvas.width = cameraPreview.videoWidth;
            cameraCanvas.height = cameraPreview.videoHeight;

            cameraCanvas
                .getContext('2d')
                .drawImage(cameraPreview, 0, 0);

            cameraCanvas.toBlob(function(blob) {
                const file = new File(
                    [blob],
                    `foto-${Date.now()}.jpg`, {
                        type: 'image/jpeg'
                    }
                );

                if (mergeFiles(activePhotoInput, [file])) {
                    stopCamera();
                    cameraModal.hide();
                }
            }, 'image/jpeg', 0.9);
        });

        function stopCamera() {
            if (!cameraStream) {
                return;
            }

            cameraStream.getTracks().forEach(function(track) {
                track.stop();
            });

            cameraStream = null;
            cameraPreview.srcObject = null;
        }

        cameraModalElement.addEventListener(
            'hidden.bs.modal',
            stopCamera
        );

        konfirmasiSelect.addEventListener(
            'change',
            updateKetidaksesuaianFields
        );

        jenisKetidaksesuaianGroup
            .querySelectorAll('input[type="checkbox"]')
            .forEach(function(checkbox) {
                checkbox.addEventListener(
                    'change',
                    function() {
                        if (
                            checkbox.checked &&
                            konfirmasiSelect.value !== 'Ada'
                        ) {
                            konfirmasiSelect.value = 'Ada';
                        }

                        updateKetidaksesuaianFields();
                    }
                );
            });

        lainnyaCheckbox.addEventListener(
            'change',
            updateLainnyaField
        );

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

            autoSaveTimer = setTimeout(function() {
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

            // Hindari upload file berulang pada background auto-save
            formData.delete('foto_pengecekan');
            for (const key of Array.from(formData.keys())) {
                if (key.startsWith('foto_ketidaksesuaian[')) {
                    formData.delete(key);
                }
            }

            const csrfToken = form.querySelector('input[name="_token"]')?.value ?? '';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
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

        form.addEventListener('input', function(event) {
            if (event.target.type === 'file' || event.target.type === 'submit') return;
            scheduleAutoSave();
        });

        form.addEventListener('change', function(event) {
            if (event.target.type === 'file' || event.target.type === 'submit') return;
            scheduleAutoSave();
        });

        form.addEventListener(
            'submit',
            async function(event) {
                event.preventDefault();

                if (autoSaveTimer) {
                    clearTimeout(autoSaveTimer);
                }

                if (isSamplingLocked) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Terkunci',
                            text: 'Data sudah final. Koreksi hanya dapat dilakukan oleh Foreman.'
                        });
                    } else {
                        alert(
                            'Data sudah final. Koreksi hanya dapat dilakukan oleh Foreman.'
                        );
                    }
                    return;
                }

                const saveMode =
                    event.submitter?.value ?? 'final';

                const isFinal =
                    saveMode === 'final';

                if (
                    isFinal &&
                    !form.reportValidity()
                ) {
                    return;
                }


                if (isFinal) {
                    const totalFotoPengecekan =
                        Number(fotoPengecekanInput.dataset.existingCount ?? 0) +
                        fotoPengecekanInput.files.length;

                    if (totalFotoPengecekan < 1) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validasi Foto',
                                text: 'Foto pengecekan wajib minimal 1 foto.'
                            });
                        } else {
                            alert('Foto pengecekan wajib minimal 1 foto.');
                        }
                        return;
                    }

                    if (konfirmasiSelect.value === 'Ada') {
                        if (getCheckedKetidaksesuaianCount() < 1) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Validasi Ketidaksesuaian',
                                    text: 'Pilih minimal satu jenis ketidaksesuaian.'
                                });
                            } else {
                                alert('Pilih minimal satu jenis ketidaksesuaian.');
                            }
                            return;
                        }

                        if (
                            lainnyaCheckbox.checked &&
                            lainnyaInput.value.trim() === ''
                        ) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Validasi Ketidaksesuaian',
                                    text: 'Jenis ketidaksesuaian lainnya wajib diisi.'
                                });
                            } else {
                                alert('Jenis ketidaksesuaian lainnya wajib diisi.');
                            }
                            lainnyaInput.focus();
                            return;
                        }

                        const totalFotoKetidaksesuaian =
                            Number(fotoKetidaksesuaianInput.dataset.existingCount ?? 0) +
                            fotoKetidaksesuaianInput.files.length;

                        if (totalFotoKetidaksesuaian < 1) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Validasi Foto',
                                    text: 'Foto ketidaksesuaian wajib minimal 1 foto.'
                                });
                            } else {
                                alert('Foto ketidaksesuaian wajib minimal 1 foto.');
                            }
                            return;
                        }
                    }
                }

                document
                    .querySelectorAll('.save-button')
                    .forEach(function(button) {
                        button.disabled = true;
                    });
                submitButton.innerHTML = `
                    <span
                        class="spinner-border
                               spinner-border-sm me-1"
                    ></span>
                    Menyimpan...
                `;

                const formData =
                    new FormData(form);

                formData.set(
                    'save_mode',
                    saveMode
                );

                try {
                    const csrfToken =
                        form.querySelector(
                            'input[name="_token"]'
                        )?.value ?? '';

                    const response = await fetch(
                        form.action, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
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

                    const result = await response.json();

                    if (!response.ok) {
                        if (response.status === 422) {
                            const firstMessage =
                                Object.values(
                                    result.errors ?? {}
                                ).flat()[0] ??
                                'Validasi gagal.';

                            throw new Error(firstMessage);
                        }

                        throw new Error(
                            result.message ??
                            'Data gagal disimpan.'
                        );
                    }

                    setAutoSaveStatus('saved');
                    showAlert(
                        'success',
                        result.message
                    );

                    setTimeout(function() {
                        window.location.href =
                            result.redirect_url;
                    }, 1000);
                } catch (error) {
                    showAlert(
                        'danger',
                        error.message ??
                        'Terjadi kesalahan.'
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
                        .forEach(function(button) {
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

        buildSampleRows(
            jumlahSampelInput.value
        );

        // --- EXCEL / SAP COPY & PASTE FOR INNER / OUTER ---
        const innerOuterFieldOrder = [
            'berat_gross',
            'inside_core',
            'lebar',
            'pitch',
            'thickness',
            'bonding_strength',
            'sealing_strength',
            'laminasi',
            'stability_test',
            'design',
            'warna',
            'tulisan'
        ];

        function syncSamplesFromDOM() {
            const rows = sampleRows.querySelectorAll('tr');
            rows.forEach((row, idx) => {
                if (!samples[idx]) samples[idx] = {};
                innerOuterFieldOrder.forEach(f => {
                    const inp = row.querySelector(`[name="samples[${idx}][${f}]"]`);
                    if (inp) {
                        if (inp.type === 'radio') {
                            const checked = row.querySelector(`[name="samples[${idx}][${f}]"]:checked`);
                            if (checked) samples[idx][f] = checked.value;
                        } else {
                            samples[idx][f] = inp.value;
                        }
                    }
                });
            });
        }

        function copyInnerOuterToSap() {
            const rows = sampleRows.querySelectorAll('tr');
            if (!rows.length) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'warning',
                        title: 'Tidak ada data sampel untuk disalin.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
                return;
            }

            let lines = [];
            rows.forEach((row, idx) => {
                let rowValues = [];
                innerOuterFieldOrder.forEach(f => {
                    const inp = row.querySelector(`[name="samples[${idx}][${f}]"]`);
                    if (inp) {
                        if (inp.type === 'radio') {
                            const checked = row.querySelector(`[name="samples[${idx}][${f}]"]:checked`);
                            rowValues.push(checked ? checked.value : '');
                        } else {
                            rowValues.push(inp.value !== undefined ? inp.value : '');
                        }
                    } else {
                        rowValues.push('');
                    }
                });
                lines.push(rowValues.join('\t'));
            });

            const textToCopy = lines.join('\n');
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(textToCopy).then(() => {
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
                }).catch(() => fallbackCopyInnerOuter(textToCopy, lines.length));
            } else {
                fallbackCopyInnerOuter(textToCopy, lines.length);
            }
        }

        function fallbackCopyInnerOuter(text, count) {
            const tempTa = document.createElement('textarea');
            tempTa.value = text;
            tempTa.style.position = 'fixed';
            tempTa.style.opacity = '0';
            document.body.appendChild(tempTa);
            tempTa.select();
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
            document.body.removeChild(tempTa);
        }

        // ─────────────────────────────────────────────
        // SAP / EXCEL COPY-PASTE & CELL SELECTION (INNER/OUTER)
        // ─────────────────────────────────────────────
        let tableSelection = null;
        let lastMultiSelection = null;
        let isMouseDragging = false;
        let selectionAnchor = null;

        function getInnerOuterCellCoords(el) {
            if (!el) return null;
            const target = el.nodeType === 3 ? el.parentElement : el;
            const tr = target.closest('tr');
            if (!tr || tr.parentElement !== sampleRows) return null;
            const row = Array.from(sampleRows.children).indexOf(tr);
            if (row === -1) return null;

            const td = target.closest('td');
            if (!td) return null;
            const col = td.cellIndex - 1; // 0 is sample-number, 1 is col 0 (berat_gross), etc.
            return { row, col, td };
        }

        function getInnerOuterCellTd(row, col) {
            const trList = sampleRows.children;
            if (row < 0 || row >= trList.length) return null;
            const tr = trList[row];
            if (!tr) return null;
            return tr.children[col + 1] || null;
        }

        function setInnerOuterSelection(startRow, startCol, endRow, endCol) {
            const totalRows = sampleRows.children.length;
            const totalCols = innerOuterFieldOrder.length;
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
            renderInnerOuterSelection();
        }

        function clearInnerOuterSelection() {
            tableSelection = null;
            lastMultiSelection = null;
            const selected = sampleRows.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right');
            selected.forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));
        }

        function renderInnerOuterSelection() {
            const selected = sampleRows.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right');
            selected.forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));

            if (!tableSelection) return;
            const { minRow, maxRow, minCol, maxCol } = tableSelection;
            const isMulti = (minRow !== maxRow || minCol !== maxCol);
            if (!isMulti) return;

            for (let r = minRow; r <= maxRow; r++) {
                for (let c = minCol; c <= maxCol; c++) {
                    const td = getInnerOuterCellTd(r, c);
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
            const trList = sampleRows.children;

            for (let r = minRow; r <= maxRow; r++) {
                const tr = trList[r];
                if (!tr) continue;
                for (let c = minCol; c <= maxCol; c++) {
                    const fieldName = innerOuterFieldOrder[c];
                    if (!fieldName) continue;

                    if (['laminasi', 'stability_test', 'design', 'warna', 'tulisan'].includes(fieldName)) {
                        const radios = tr.querySelectorAll(`input[name="samples[${r}][${fieldName}]"]`);
                        radios.forEach(radio => { radio.checked = false; });
                        tr.querySelector(`input[name="samples[${r}][${fieldName}]"]`)?.closest('.option-radio-group')?.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                        if (samples[r]) samples[r][fieldName] = '';
                    } else {
                        const input = tr.querySelector(`input[name="samples[${r}][${fieldName}]"]`);
                        if (input) {
                            input.value = '';
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                            if (samples[r]) samples[r][fieldName] = '';
                        }
                    }
                }
            }
            syncSamplesFromDOM();
        }

        function applyPastedInnerOuterData(rawText, explicitStartRow = null, explicitStartCol = null) {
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

            // Strip edge empty cols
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
                const activeCoords = getInnerOuterCellCoords(document.activeElement);
                if (activeCoords && activeCoords.col >= 0) {
                    startRowIdx = activeCoords.row;
                    startColIdx = activeCoords.col;
                }
            }

            // Detect header
            const headerKeywords = ['berat', 'inside', 'core', 'lebar', 'pitch', 'thickness', 'bonding', 'sealing', 'laminasi', 'stability', 'design', 'warna', 'tulisan', 'no', 'sampel'];
            const firstRowText = rawRows[0].join(' ').toLowerCase();
            if (rawRows.length > 1 && headerKeywords.some(kw => firstRowText.includes(kw))) {
                rawRows = rawRows.slice(1);
            }

            // Skip sample no if present in col 0
            if (startColIdx === 0 && rawRows.length > 0) {
                const firstCell = rawRows[0][0];
                if (/^\d+$/.test(firstCell) && (rawRows.length === 1 || /^\d+$/.test(rawRows[1][0]))) {
                    if (rawRows[0].length > innerOuterFieldOrder.length || (parseInt(rawRows[0][0]) === 1 && parseInt(rawRows[1]?.[0] || 2) === 2)) {
                        rawRows = rawRows.map(r => r.slice(1));
                    }
                }
            }

            // Expand table rows if needed
            const neededTotal = startRowIdx + rawRows.length;
            const currentTotal = parseInt(jumlahSampelInput.value || 1);
            if (neededTotal > currentTotal && neededTotal <= 50) {
                jumlahSampelInput.value = neededTotal;
                buildSampleRows(neededTotal);
            }

            const trList = sampleRows.querySelectorAll('tr');
            let appliedCount = 0;
            let maxColsPasted = 1;

            const hasMultiCellSelection = tableSelection && (tableSelection.minRow !== tableSelection.maxRow || tableSelection.minCol !== tableSelection.maxCol);

            if (hasMultiCellSelection && rawRows.length === 1 && rawRows[0].length === 1) {
                // Replicate single value
                const singleVal = rawRows[0][0];
                const { minRow, maxRow, minCol, maxCol } = tableSelection;

                for (let r = minRow; r <= maxRow; r++) {
                    if (r >= trList.length) break;
                    const tr = trList[r];
                    for (let c = minCol; c <= maxCol; c++) {
                        if (c >= innerOuterFieldOrder.length) break;
                        const fieldName = innerOuterFieldOrder[c];
                        applyValueToInnerOuterCell(tr, r, c, fieldName, singleVal);
                        appliedCount++;
                    }
                }
            } else {
                rawRows.forEach((rowVals, rOffset) => {
                    const targetRowIdx = startRowIdx + rOffset;
                    if (targetRowIdx >= trList.length) return;
                    const tr = trList[targetRowIdx];

                    maxColsPasted = Math.max(maxColsPasted, rowVals.length);

                    rowVals.forEach((cellVal, cOffset) => {
                        const targetColIdx = startColIdx + cOffset;
                        if (targetColIdx >= innerOuterFieldOrder.length) return;
                        const fieldName = innerOuterFieldOrder[targetColIdx];

                        applyValueToInnerOuterCell(tr, targetRowIdx, targetColIdx, fieldName, cellVal);
                        appliedCount++;
                    });
                });

                // Set selection on the newly pasted block
                const endRow = Math.min(trList.length - 1, startRowIdx + rawRows.length - 1);
                const endCol = Math.min(innerOuterFieldOrder.length - 1, startColIdx + maxColsPasted - 1);
                setInnerOuterSelection(startRowIdx, startColIdx, endRow, endCol);
            }

            syncSamplesFromDOM();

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
            }
        }

        function applyValueToInnerOuterCell(tr, rowIdx, colIdx, fieldName, cellVal) {
            if (!tr || !fieldName) return;
            let val = (cellVal || '').toString().trim();

            if (!samples[rowIdx]) samples[rowIdx] = {};

            const isRadio = ['laminasi', 'stability_test', 'design', 'warna', 'tulisan'].includes(fieldName);

            if (isRadio) {
                const cleanUpper = val.toUpperCase();
                let targetVal = null;
                if (['OK', 'SESUAI', 'PASS', '1', 'TRUE', 'BAGUS', 'STANDAR', 'YA'].includes(cleanUpper)) {
                    targetVal = 'OK';
                } else if (['NG', 'NOK', 'REJECT', '0', 'FALSE', 'TIDAK'].includes(cleanUpper)) {
                    targetVal = 'NG';
                }
                if (targetVal) {
                    const radio = tr.querySelector(`input[name="samples[${rowIdx}][${fieldName}]"][value="${targetVal}"]`);
                    if (radio) {
                        radio.checked = true;
                        radio.dispatchEvent(new Event('change', { bubbles: true }));
                        const grp = radio.closest('.option-radio-group');
                        if (grp) {
                            grp.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                            radio.closest('.option-radio')?.classList.add('is-selected');
                            grp.classList.remove('paste-highlight');
                            void grp.offsetWidth;
                            grp.classList.add('paste-highlight');
                        }
                        samples[rowIdx][fieldName] = targetVal;
                    }
                }
            } else {
                const input = tr.querySelector(`input[name="samples[${rowIdx}][${fieldName}]"]`);
                if (input) {
                    const isNumeric = ['berat_gross', 'inside_core', 'lebar', 'thickness', 'bonding_strength', 'sealing_strength'].includes(fieldName);
                    const cleanVal = isNumeric ? val.replace(',', '.') : val;
                    input.value = cleanVal;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.classList.remove('paste-highlight');
                    void input.offsetWidth;
                    input.classList.add('paste-highlight');
                    samples[rowIdx][fieldName] = cleanVal;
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
                    const totalRows = sampleRows.children.length;
                    const totalCols = innerOuterFieldOrder.length;

                    if (colAttr === 'all') {
                        selectionAnchor = { type: 'all', col: 0 };
                        setInnerOuterSelection(0, 0, totalRows - 1, totalCols - 1);
                    } else {
                        const col = parseInt(colAttr);
                        if (!isNaN(col)) {
                            selectionAnchor = { type: 'col', col };
                            isMouseDragging = true;
                            setInnerOuterSelection(0, col, totalRows - 1, col);
                        }
                    }
                });

                th.addEventListener('mouseenter', function () {
                    if (!isMouseDragging || !selectionAnchor || selectionAnchor.type !== 'col') return;
                    const colAttr = this.dataset.col;
                    const totalRows = sampleRows.children.length;
                    const col = parseInt(colAttr);
                    if (!isNaN(col)) {
                        setInnerOuterSelection(0, selectionAnchor.col, totalRows - 1, col);
                    }
                });
            });

            // 2. Sample row number click to block row
            sampleRows.addEventListener('mousedown', function (e) {
                if (e.which !== 1) return;
                const td = e.target.closest('td');
                if (!td) return;

                const totalCols = innerOuterFieldOrder.length;

                if (td.classList.contains('sample-number')) {
                    const tr = td.closest('tr');
                    const row = Array.from(sampleRows.children).indexOf(tr);
                    if (row !== -1) {
                        selectionAnchor = { type: 'row', row };
                        isMouseDragging = true;
                        setInnerOuterSelection(row, 0, row, totalCols - 1);
                    }
                    return;
                }

                // Data cell click / drag
                const coords = getInnerOuterCellCoords(td);
                if (!coords || coords.col < 0) return;

                if (e.target.closest('.option-radio, input')) {
                    if (tableSelection && coords.row >= tableSelection.minRow && coords.row <= tableSelection.maxRow && coords.col >= tableSelection.minCol && coords.col <= tableSelection.maxCol) {
                        return;
                    }
                }

                if (e.shiftKey && selectionAnchor && selectionAnchor.type === 'cell') {
                    e.preventDefault();
                    setInnerOuterSelection(selectionAnchor.row, selectionAnchor.col, coords.row, coords.col);
                } else {
                    selectionAnchor = { type: 'cell', ...coords };
                    isMouseDragging = true;
                    setInnerOuterSelection(coords.row, coords.col, coords.row, coords.col);
                }
            });

            sampleRows.addEventListener('mouseenter', function (e) {
                if (!isMouseDragging || !selectionAnchor) return;
                const td = e.target.closest('td');
                if (!td) return;

                const coords = getInnerOuterCellCoords(td);
                if (!coords || coords.col < 0) return;

                if (selectionAnchor.type === 'col') {
                    const totalRows = sampleRows.children.length;
                    setInnerOuterSelection(0, selectionAnchor.col, totalRows - 1, coords.col);
                } else if (selectionAnchor.type === 'row') {
                    const totalCols = innerOuterFieldOrder.length;
                    setInnerOuterSelection(selectionAnchor.row, 0, coords.row, totalCols - 1);
                } else if (selectionAnchor.type === 'cell') {
                    setInnerOuterSelection(selectionAnchor.row, selectionAnchor.col, coords.row, coords.col);
                }
            }, true);
        }

        document.addEventListener('mouseup', function () {
            isMouseDragging = false;
        });

        // Deselect if clicking outside table
        document.addEventListener('mousedown', function (e) {
            if (e.target.closest('.inspection-table, .swal2-container')) return;
            clearInnerOuterSelection();
        });

        // Keyboard navigation (Ctrl+A, Delete, Backspace, Escape, Shift+Arrows)
        document.addEventListener('keydown', function (e) {
            const insideTable = e.target.closest && e.target.closest('.inspection-table');
            const hasSelection = tableSelection !== null;
            if (!insideTable && !hasSelection) return;

            const totalRows = sampleRows.children.length;
            const totalCols = innerOuterFieldOrder.length;

            if ((e.ctrlKey || e.metaKey) && (e.key === 'a' || e.key === 'A') && insideTable) {
                e.preventDefault();
                selectionAnchor = { type: 'cell', row: 0, col: 0 };
                setInnerOuterSelection(0, 0, totalRows - 1, totalCols - 1);
                return;
            }

            if ((e.key === 'Delete' || e.key === 'Backspace') && tableSelection && (tableSelection.minRow !== tableSelection.maxRow || tableSelection.minCol !== tableSelection.maxCol)) {
                if (e.target.tagName !== 'INPUT' || (e.target.selectionStart === 0 && e.target.selectionEnd === e.target.value.length)) {
                    e.preventDefault();
                    clearSelectedCellsContent();
                    return;
                }
            }

            if (e.key === 'Escape' && tableSelection) {
                clearInnerOuterSelection();
                return;
            }

            if (e.shiftKey && ['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                e.preventDefault();
                const coords = getInnerOuterCellCoords(e.target) || (tableSelection ? { row: tableSelection.startRow, col: tableSelection.startCol } : { row: 0, col: 0 });
                if (!selectionAnchor || selectionAnchor.type !== 'cell') {
                    selectionAnchor = { type: 'cell', row: coords.row, col: coords.col };
                }
                let endRow = tableSelection ? tableSelection.endRow : coords.row;
                let endCol = tableSelection ? tableSelection.endCol : coords.col;

                if (e.key === 'ArrowDown') endRow = Math.min(totalRows - 1, endRow + 1);
                if (e.key === 'ArrowUp') endRow = Math.max(0, endRow - 1);
                if (e.key === 'ArrowRight') endCol = Math.min(totalCols - 1, endCol + 1);
                if (e.key === 'ArrowLeft') endCol = Math.max(0, endCol - 1);

                setInnerOuterSelection(selectionAnchor.row, selectionAnchor.col, endRow, endCol);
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

            applyPastedInnerOuterData(text);
        }, true);

        updateKetidaksesuaianFields();

        setupKeyboardNavigation(form);
    });
</script>

@include('app.rmpm.partials.pm-table-block-fill', ['isLocked' => $isLocked])
@include('app.rmpm.partials.pm-sampling-modals', ['isLocked' => $isLocked])

@endsection