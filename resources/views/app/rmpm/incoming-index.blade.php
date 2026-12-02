@extends('layouts.component.main')

@section('title')
Input Incoming PM
@endsection

@section('content')
@php
$isForeman = in_array(auth()->user()?->role, ['Foreman', 'Supervisor', 'Head Of Dapartement'], true);
@endphp
<div class="page-content">
    <div class="container-fluid">

        {{-- PAGE TITLE --}}
        <div class="row">
            <div class="col-12">

                <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                    <div>
                        <h4 class="mb-sm-0">
                            Input Incoming Packaging Material
                        </h4>

                        <p class="text-muted mb-0 mt-1">
                            Buat incoming, lalu lanjutkan langsung ke proses sampling dari daftar yang sama.
                        </p>
                    </div>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">

                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.index') }}">
                                    RMPM
                                </a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.pm') }}">
                                    Packaging Material
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                Input Incoming
                            </li>

                        </ol>
                    </div>

                </div>

            </div>
        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <div class="back-action-card">
                        <div class="back-action-icon">
                            <i class="mdi mdi-package-variant-closed"></i>
                        </div>

                        <div class="back-action-content">
                            <span class="back-action-label">
                                Packaging Material
                            </span>

                            <small>
                                Kembali ke menu proses PM
                            </small>
                        </div>

                        <a href="{{ route('rmpm.pm') }}" class="btn btn-primary px-4">
                            <i class="mdi mdi-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ALERT --}}
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="mdi mdi-check-circle-outline me-1"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="mdi mdi-alert-circle-outline me-1"></i>

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- AJAX ALERT --}}
        <div id="ajaxAlertContainer"></div>

        <div id="editModeBanner" class="alert alert-warning border-0 shadow-sm d-none">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <strong>
                        <i class="mdi mdi-pencil-outline me-1"></i>
                        Mode Edit Incoming
                    </strong>

                    <div class="small mt-1">
                        Anda sedang mengubah data SPB
                        <span id="editModeSpb" class="fw-bold">-</span>.
                    </div>
                </div>

                <button type="button" id="btnCancelEdit" class="btn btn-sm btn-outline-dark">
                    <i class="mdi mdi-close me-1"></i>
                    Batal Edit
                </button>
            </div>
        </div>

        {{-- FORM --}}
        <div class="row">
            <div class="col-12">

                <div class="card border-0 shadow-sm incoming-form-card">

                    <div class="card-header bg-transparent border-bottom">

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="form-header-icon">
                                    <i class="mdi mdi-cloud-upload-outline"></i>
                                </div>

                                <div>
                                    <h4 class="card-title mb-1" id="formTitle">
                                        Buat Data Incoming PM
                                    </h4>

                                    <p class="text-muted mb-0">
                                        Lengkapi data incoming PM secara terstruktur.
                                    </p>
                                </div>

                            </div>

                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                Field bertanda * wajib diisi
                            </span>

                        </div>

                    </div>

                    <div class="card-body p-4">

                        <form id="incomingForm" method="POST" action="{{ route('rmpm.pm.incoming.store') }}">
                            @csrf

                            <div id="methodContainer"></div>

                            <div class="row g-3">

                                <div class="col-12">
                                    <div class="form-section-heading">
                                        <div>
                                            <strong>Data Kedatangan</strong>
                                            <small>
                                                Informasi utama incoming material (terintegrasi VMS Area WPM).
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="no_spb" class="form-label d-flex justify-content-between align-items-center">
                                        <span>
                                            Nomor SPB
                                            <span class="text-danger">*</span>
                                        </span>
                                        <span id="vmsListStatusBadgePm" class="badge bg-secondary-subtle text-secondary fs-11">
                                            Memuat VMS...
                                        </span>
                                    </label>

                                    <div class="wpm-autosuggest" id="vmsSpbAutosuggestPm">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="mdi mdi-file-document-outline"></i>
                                            </span>

                                            <input type="text" name="no_spb" id="no_spb"
                                                class="form-control @error('no_spb') is-invalid @enderror"
                                                value="{{ old('no_spb') }}" placeholder="Klik pilih SPB VMS atau ketik manual..."
                                                maxlength="100" autocomplete="off" required role="combobox"
                                                aria-autocomplete="list" aria-expanded="false"
                                                aria-controls="vmsSpbSuggestionListPm">
                                            <button class="btn btn-outline-secondary" type="button" id="btnRefreshVmsListPm" title="Muat ulang daftar kendaraan VMS (WPM)">
                                                <i class="mdi mdi-refresh"></i>
                                            </button>
                                            <button class="btn btn-outline-primary" type="button" id="btnTarikVmsPm" title="Tarik data kendaraan dari VMS">
                                                <i class="mdi mdi-cloud-sync-outline me-1"></i> Tarik VMS
                                            </button>
                                        </div>

                                        <div id="vmsSpbSuggestionListPm" class="wpm-suggestion-panel d-none" role="listbox"></div>
                                    </div>
                                    <div id="vmsInfoFeedbackPm" class="small mt-1" style="display:none;"></div>

                                    @error('no_spb')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="tanggal_kedatangan" class="form-label">
                                        Tanggal Kedatangan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="date" name="tanggal_kedatangan" id="tanggal_kedatangan"
                                        class="form-control @error('tanggal_kedatangan') is-invalid @enderror"
                                        value="{{ old('tanggal_kedatangan', now()->format('Y-m-d')) }}" required>

                                    @error('tanggal_kedatangan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="exp_date" class="form-label">
                                        Expired Date
                                    </label>

                                    <input type="date" name="exp_date" id="exp_date"
                                        class="form-control @if(!$isForeman) bg-light @endif @error('exp_date') is-invalid @enderror"
                                        value="{{ old('exp_date', now()->addMonths(6)->format('Y-m-d')) }}"
                                        @if(!$isForeman) readonly tabindex="-1" style="cursor: not-allowed;" @endif>

                                    @error('exp_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <label for="jam_kedatangan" class="form-label">
                                        Jam Kedatangan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="time" name="jam_kedatangan" id="jam_kedatangan"
                                        class="form-control @error('jam_kedatangan') is-invalid @enderror"
                                        value="{{ old('jam_kedatangan', now()->format('H:i')) }}" required>

                                    @error('jam_kedatangan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-6 col-md-6">
                                    <label for="no_mobil" class="form-label">
                                        Nomor Mobil
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="no_mobil" id="no_mobil"
                                        class="form-control @error('no_mobil') is-invalid @enderror"
                                        value="{{ old('no_mobil') }}" placeholder="Contoh: B 9697 FCI"
                                        maxlength="100" required>

                                    @error('no_mobil')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-12 mt-2">
                                    <div class="form-section-heading">
                                        <div>
                                            <strong>Data Material & Proses</strong>
                                            <small>
                                                Jenis, supplier, quantity, dan status sampling.
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="jenis_incoming_id" class="form-label">
                                        Jenis Incoming
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="jenis_incoming_id" id="jenis_incoming_id"
                                        class="form-select @error('jenis_incoming_id') is-invalid @enderror">
                                        <option value="">
                                            Pilih jenis incoming
                                        </option>

                                        @foreach ($jenisIncomings as $item)
                                        <option value="{{ $item->id }}" @selected(old('jenis_incoming_id')==$item->id)>
                                            {{ $item->nama }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('jenis_incoming_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                    <div id="jenisIncomingLainnyaWrapper" class="other-inline-field d-none">
                                        <label for="jenis_incoming_lainnya" class="form-label mb-1">
                                            Jenis Incoming Lainnya
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" name="jenis_incoming_lainnya"
                                            id="jenis_incoming_lainnya"
                                            class="form-control @error('jenis_incoming_lainnya') is-invalid @enderror"
                                            value="{{ old('jenis_incoming_lainnya') }}"
                                            placeholder="Contoh: Paper Bag, Label Sticker, dll." maxlength="255">

                                        <small class="text-muted d-block mt-1">
                                            Isi manual karena memilih Others.
                                        </small>

                                        @error('jenis_incoming_lainnya')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="jenis_material_id" class="form-label">
                                        Jenis Material
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="jenis_material_id" id="jenis_material_id"
                                        class="form-select @error('jenis_material_id') is-invalid @enderror">
                                        <option value="">
                                            Pilih jenis material
                                        </option>

                                        @foreach ($jenisMaterials as $material)
                                        <option value="{{ $material->id }}" @selected(old('jenis_material_id')==$material->id)>
                                            {{ $material->nama }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('jenis_material_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="supplier_id" class="form-label">
                                        Supplier
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select name="supplier_id" id="supplier_id"
                                        class="form-select @error('supplier_id') is-invalid @enderror">
                                        <option value="">
                                            Pilih supplier
                                        </option>

                                        @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected(old('supplier_id')==$supplier->id)>
                                            {{ $supplier->nama ?? $supplier->nama_supplier }}
                                        </option>
                                        @endforeach
                                    </select>

                                    @error('supplier_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                    <div id="supplierLainnyaWrapper" class="other-inline-field d-none">
                                        <label for="supplier_lainnya" class="form-label mb-1">
                                            Supplier Lainnya
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" name="supplier_lainnya" id="supplier_lainnya"
                                            class="form-control @error('supplier_lainnya') is-invalid @enderror"
                                            value="{{ old('supplier_lainnya') }}"
                                            placeholder="Contoh: PT ABC Packaging" maxlength="255">

                                        <small class="text-muted d-block mt-1">
                                            Isi manual karena memilih Others.
                                        </small>

                                        @error('supplier_lainnya')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="mid"
                                        class="form-label d-flex justify-content-between align-items-center">
                                        <span>
                                            MID dari WPM
                                            <span class="text-danger">*</span>
                                        </span>
                                        <span id="wpmApiBadge" class="badge bg-secondary-subtle text-secondary fs-11">
                                            <i class="mdi mdi-loading mdi-spin me-1"></i>Memuat WPM via AJAX...
                                        </span>
                                    </label>

                                    <div class="wpm-autosuggest" id="wpmAutosuggest">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="mdi mdi-magnify"></i>
                                            </span>

                                            <input type="text" name="mid" id="mid"
                                                class="form-control @error('mid') is-invalid @enderror"
                                                value="{{ old('mid') }}"
                                                placeholder="Ketik MID atau nama barang..." maxlength="100"
                                                autocomplete="off" spellcheck="false" required role="combobox"
                                                aria-autocomplete="list" aria-expanded="false"
                                                aria-controls="wpmSuggestionList">

                                            <button type="button" class="btn btn-outline-secondary d-none"
                                                id="btnClearMid" title="Hapus pilihan MID">
                                                <i class="mdi mdi-close"></i>
                                            </button>
                                        </div>

                                        <div id="wpmSuggestionList" class="wpm-suggestion-panel d-none"
                                            role="listbox"></div>
                                    </div>

                                    <div id="wpmStatusFeedback" class="mt-1">
                                        <small class="text-muted d-block">
                                            <span class="spinner-border spinner-border-sm text-primary me-1"
                                                role="status"></span>
                                            Menghubungkan ke API WPM via AJAX...
                                        </small>
                                    </div>

                                    @error('mid')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="nama_barang_wpm" class="form-label">
                                        Nama Barang WPM
                                    </label>

                                    <input type="text" id="nama_barang_wpm" class="form-control bg-light"
                                        value="" placeholder="Terisi otomatis setelah MID dipilih" readonly>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="uom_wpm" class="form-label">
                                        UOM WPM
                                    </label>

                                    <input type="text" id="uom_wpm" class="form-control bg-light"
                                        value="" placeholder="Terisi otomatis" readonly>
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="quantity_incoming" class="form-label">
                                        Quantity Incoming
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="mdi mdi-package-variant"></i>
                                        </span>

                                        <input type="number" name="quantity_incoming" id="quantity_incoming"
                                            class="form-control @error('quantity_incoming') is-invalid @enderror"
                                            value="{{ old('quantity_incoming') }}" placeholder="Masukkan quantity"
                                            min="0.01" step="0.01" required>
                                    </div>

                                    @error('quantity_incoming')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-xl-4 col-md-6">
                                    <label for="jumlah_sampel" class="form-label">
                                        Jumlah Sampel
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="mdi mdi-flask-outline"></i>
                                        </span>

                                        <input type="number" name="jumlah_sampel" id="jumlah_sampel"
                                            class="form-control @error('jumlah_sampel') is-invalid @enderror"
                                            value="{{ old('jumlah_sampel') }}" placeholder="Masukkan jumlah sampel"
                                            min="1" max="275" step="1" required>
                                    </div>

                                    @error('jumlah_sampel')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                <div class="col-12">
                                    <label class="form-label">
                                        Status Proses
                                    </label>

                                    <div id="statusDefaultBox" class="status-default-box status-wide">
                                        <i id="statusDefaultIcon" class="mdi mdi-clock-outline"></i>

                                        <div>
                                            <strong id="statusDefaultText">
                                                Belum Sampling
                                            </strong>

                                            <small id="statusDefaultHelp">
                                                Status ditentukan otomatis oleh sistem.
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="keterangan" class="form-label">
                                        Keterangan
                                    </label>

                                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3"
                                        placeholder="Tambahkan catatan apabila diperlukan">{{ old('keterangan') }}</textarea>
                                </div>

                            </div>

                            <div class="form-action-bar mt-4">
                                <button type="button" class="btn btn-light border" id="btnReset">
                                    <i class="mdi mdi-refresh me-1"></i>
                                    Reset Form
                                </button>

                                <button type="submit" class="btn btn-primary px-4" id="btnSubmit">
                                    <i class="mdi mdi-content-save-outline me-1"></i>

                                    <span id="submitText">
                                        Simpan Incoming
                                    </span>
                                </button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

        {{-- LIST --}}
        <div class="row mt-4">
            <div class="col-12">
                <div id="incomingListContainer" class="position-relative">
                    @include('app.rmpm.partials.incoming-list')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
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

    .back-action-label,
    .back-action-content small {
        display: block;
    }

    .back-action-label {
        color: #1e293b;
        font-weight: 700;
    }

    .back-action-content small {
        color: #64748b;
        margin-top: 2px;
    }

    @media (max-width: 575.98px) {
        .back-action-card {
            max-width: 100%;
            flex-wrap: wrap;
        }

        .back-action-card .btn {
            width: 100%;
        }
    }

    .incoming-form-card {
        border-radius: 18px;
        overflow: hidden;
    }

    .incoming-form-card .card-body {
        width: 100%;
    }



    .form-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-section-heading strong,
    .form-section-heading small {
        display: block;
    }

    .form-section-heading strong {
        color: #1e293b;
        font-size: 15px;
    }

    .form-section-heading small {
        margin-top: 2px;
        color: #64748b;
        font-size: 12px;
    }

    .status-wide {
        width: 100%;
        min-height: 54px;
    }

    .form-action-bar {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 575.98px) {
        .form-action-bar {
            flex-direction: column;
        }

        .form-action-bar .btn {
            width: 100%;
        }
    }

    .form-header-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #ecfdf5;
        color: #14b8a6;
        font-size: 31px;
    }

    .status-default-box {
        min-height: 39px;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 8px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
    }

    .status-default-box>i {
        font-size: 23px;
    }

    .status-default-box.status-is-success {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #16a34a;
    }

    .status-default-box.status-is-warning {
        border-color: #fde68a;
        background: #fffbeb;
        color: #d97706;
    }

    .status-default-box.status-is-info {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
    }

    .status-default-box strong,
    .status-default-box small {
        display: block;
    }

    .status-default-box small {
        color: #64748b;
        font-size: 11px;
    }

    .empty-state-icon {
        width: 70px;
        height: 70px;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #f1f5f9;
        color: #94a3b8;
        font-size: 36px;
    }

    #incomingListContainer.is-loading::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 20;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.72);
    }

    #incomingListContainer.is-loading::before {
        content: '';
        position: absolute;
        top: 28px;
        left: 50%;
        z-index: 21;
        width: 34px;
        height: 34px;
        margin-left: -17px;
        border: 4px solid #e2e8f0;
        border-top-color: #4f46e5;
        border-radius: 50%;
        animation: incomingSpin .7s linear infinite;
    }

    @keyframes incomingSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .other-inline-field {
        margin-top: 10px;
        padding: 10px 12px;
        border: 1px solid #dbe4f0;
        border-radius: 10px;
        background: #f8fafc;
    }

    .other-inline-field .form-label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
    }

    .other-inline-field .form-control {
        min-height: 38px;
    }

    /* WPM AUTOSUGGEST */
    .wpm-autosuggest {
        position: relative;
        z-index: 50;
    }

    .wpm-suggestion-panel {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1055;
        max-height: 330px;
        overflow-y: auto;
        border: 1px solid #dbe4f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.15);
    }

    .wpm-suggestion-item {
        width: 100%;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border: 0;
        border-bottom: 1px solid #eef2f7;
        background: transparent;
        text-align: left;
        color: #1e293b;
        cursor: pointer;
    }

    .wpm-suggestion-item:last-child {
        border-bottom: 0;
    }

    .wpm-suggestion-item:hover,
    .wpm-suggestion-item.is-active {
        background: #f5f7ff;
    }

    .wpm-suggestion-main {
        min-width: 0;
        flex: 1;
    }

    .wpm-suggestion-mid {
        display: block;
        margin-bottom: 3px;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .wpm-suggestion-name {
        display: block;
        color: #64748b;
        font-size: 12px;
        line-height: 1.45;
        word-break: break-word;
    }

    .wpm-suggestion-uom {
        flex-shrink: 0;
        padding: 4px 8px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #047857;
        font-size: 11px;
        font-weight: 700;
    }

    .wpm-suggestion-empty {
        padding: 16px;
        color: #64748b;
        text-align: center;
        font-size: 12px;
    }

    .wpm-suggestion-hint {
        padding: 10px 14px;
        border-top: 1px solid #eef2f7;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
    }

    @media (max-width: 575.98px) {
        .wpm-suggestion-panel {
            max-height: 280px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('incomingForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnReset = document.getElementById('btnReset');
        const methodContainer = document.getElementById('methodContainer');
        const formTitle = document.getElementById('formTitle');
        const ajaxAlertContainer = document.getElementById('ajaxAlertContainer');
        const editModeBanner = document.getElementById('editModeBanner');
        const editModeSpb = document.getElementById('editModeSpb');
        const btnCancelEdit = document.getElementById('btnCancelEdit');
        const statusDefaultBox = document.getElementById('statusDefaultBox');
        const statusDefaultIcon = document.getElementById('statusDefaultIcon');
        const statusDefaultText = document.getElementById('statusDefaultText');
        const statusDefaultHelp = document.getElementById('statusDefaultHelp');

        const defaultAction = @json(route('rmpm.pm.incoming.store'));
        const updateBaseUrl = @json(url('/rmpm/pm/incoming'));
        const defaultDate = @json(now()->format('Y-m-d'));
        const defaultExpDate = @json(now()->addMonths(6)->format('Y-m-d'));
        const defaultTime = @json(now()->format('H:i'));
        const listContainer = document.getElementById('incomingListContainer');
        const midInput = document.getElementById('mid');
        const namaBarangWpmInput = document.getElementById('nama_barang_wpm');
        const uomWpmInput = document.getElementById('uom_wpm');
        const wpmAutosuggest = document.getElementById('wpmAutosuggest');
        const wpmSuggestionList = document.getElementById('wpmSuggestionList');
        const btnClearMid = document.getElementById('btnClearMid');

        const tanggalKedatanganInput =
            document.getElementById('tanggal_kedatangan');

        const expDateInput =
            document.getElementById('exp_date');

        const jenisIncomingSelect =
            document.getElementById('jenis_incoming_id');

        const jenisMaterialSelect =
            document.getElementById('jenis_material_id');

        const jenisIncomingLainnyaWrapper =
            document.getElementById('jenisIncomingLainnyaWrapper');

        const jenisIncomingLainnyaInput =
            document.getElementById('jenis_incoming_lainnya');

        const supplierSelect =
            document.getElementById('supplier_id');

        const supplierLainnyaWrapper =
            document.getElementById('supplierLainnyaWrapper');

        const supplierLainnyaInput =
            document.getElementById('supplier_lainnya');

        const wpmDirectEndpoint = @json(env('WPM_API_URL', 'http://10.11.10.130:8087/api/wpm/master-barang'));
        const wpmProxyEndpoint = @json(route('rmpm.pm.incoming.wpm-barang'));
        const wpmApiBadge = document.getElementById('wpmApiBadge');
        const wpmStatusFeedback = document.getElementById('wpmStatusFeedback');

        let masterBarangWpm = {};
        let masterBarangWpmList = [];
        let isWpmLoading = false;
        let wpmLoadError = null;

        let wpmActiveIndex = -1;
        let wpmCurrentResults = [];

        function setListLoading(loading) {
            if (!listContainer) return;
            listContainer.classList.toggle('is-loading', loading);
        }

        async function loadIncomingList(
            url,
            updateBrowserUrl = true
        ) {
            if (!listContainer) {
                return;
            }

            setListLoading(true);

            try {
                const prevScrollLeft =
                    listContainer.querySelector('.table-responsive')?.scrollLeft || 0;

                const requestUrl =
                    new URL(url, window.location.origin);

                requestUrl.searchParams.set(
                    'partial',
                    '1'
                );

                const response = await fetch(
                    requestUrl.toString(), {
                        method: 'GET',
                        headers: {
                            Accept: 'text/html',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        'Daftar incoming gagal dimuat.'
                    );
                }

                listContainer.innerHTML =
                    await response.text();

                const newTableResponsive =
                    listContainer.querySelector('.table-responsive');
                if (newTableResponsive && prevScrollLeft > 0) {
                    newTableResponsive.scrollLeft = prevScrollLeft;
                }

                if (updateBrowserUrl) {
                    requestUrl.searchParams.delete(
                        'partial'
                    );

                    window.history.pushState({},
                        '',
                        requestUrl.toString()
                    );
                }
            } catch (error) {
                showAlert(
                    'danger',
                    error.message ??
                    'Daftar incoming gagal dimuat.'
                );
            } finally {
                setListLoading(false);
            }
        }

        function getFilterUrl(filterForm) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams();
            for (const [key, value] of formData.entries()) {
                const cleanedValue = String(value).trim();
                if (cleanedValue !== '') params.append(key, cleanedValue);
            }
            const queryString = params.toString();
            return queryString ? `${filterForm.action}?${queryString}` : filterForm.action;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function clearValidationErrors() {
            form.querySelectorAll('.is-invalid').forEach(function(element) {
                element.classList.remove('is-invalid');
            });

            form.querySelectorAll('.ajax-invalid-feedback').forEach(function(element) {
                element.remove();
            });
        }

        function showAlert(type, message) {
            const icon = type === 'success' ?
                'mdi-check-circle-outline' :
                'mdi-alert-circle-outline';

            ajaxAlertContainer.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show">
                <i class="mdi ${icon} me-1"></i>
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

        function showValidationErrors(errors) {
            clearValidationErrors();

            let firstField = null;

            Object.entries(errors ?? {}).forEach(function([field, messages]) {
                const input = form.querySelector(`[name="${CSS.escape(field)}"]`);

                if (!input) {
                    return;
                }

                input.classList.add('is-invalid');

                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback ajax-invalid-feedback';
                feedback.textContent = Array.isArray(messages) ?
                    messages[0] :
                    messages;

                const inputGroup = input.closest('.input-group');

                if (inputGroup) {
                    inputGroup.insertAdjacentElement('afterend', feedback);
                } else {
                    input.insertAdjacentElement('afterend', feedback);
                }

                if (!firstField) {
                    firstField = input;
                }
            });

            if (firstField) {
                firstField.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

                firstField.focus();
            }
        }

        function isEditMode() {
            return methodContainer.querySelector(
                'input[name="_method"][value="PUT"]'
            ) !== null;
        }

        function setLoading(loading) {
            btnSubmit.disabled = loading;
            btnReset.disabled = loading;

            if (loading) {
                btnSubmit.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1"></span>
                Memproses...
            `;
                return;
            }

            btnSubmit.innerHTML = `
            <i class="mdi mdi-content-save-outline me-1"></i>
            <span id="submitText">
                ${isEditMode() ? 'Perbarui Incoming' : 'Simpan Incoming'}
            </span>
        `;
        }

        function updateStatusDisplay(statusName = 'Belum Sampling') {
            const normalizedStatus =
                String(statusName ?? 'Belum Sampling').trim();

            const statusLower =
                normalizedStatus.toLowerCase();

            statusDefaultText.textContent =
                normalizedStatus || 'Belum Sampling';

            statusDefaultBox.classList.remove(
                'status-is-success',
                'status-is-warning',
                'status-is-info'
            );

            if (
                statusLower.includes('sudah') ||
                statusLower.includes('selesai')
            ) {
                statusDefaultBox.classList.add(
                    'status-is-success'
                );

                statusDefaultIcon.className =
                    'mdi mdi-check-circle-outline';

                statusDefaultHelp.textContent =
                    'Data incoming ini sudah melalui proses sampling.';

                return;
            }

            if (
                statusLower.includes('proses') ||
                statusLower.includes('draft')
            ) {
                statusDefaultBox.classList.add(
                    'status-is-warning'
                );

                statusDefaultIcon.className =
                    'mdi mdi-progress-clock';

                statusDefaultHelp.textContent =
                    'Proses sampling masih berjalan atau tersimpan sementara.';

                return;
            }

            statusDefaultBox.classList.add(
                'status-is-info'
            );

            statusDefaultIcon.className =
                'mdi mdi-clock-outline';

            statusDefaultHelp.textContent =
                'Status ditentukan otomatis oleh sistem.';
        }

        function isJenisIncomingOthers() {
            const selectedOption =
                jenisIncomingSelect?.options[
                    jenisIncomingSelect.selectedIndex
                ];

            const selectedText =
                String(selectedOption?.textContent ?? '')
                .trim()
                .toLowerCase();

            return selectedText === 'others';
        }

        function updateJenisIncomingLainnya(
            clearWhenHidden = true
        ) {
            const isOthers =
                isJenisIncomingOthers();

            jenisIncomingLainnyaWrapper?.classList.toggle(
                'd-none',
                !isOthers
            );

            if (!jenisIncomingLainnyaInput) {
                return;
            }

            jenisIncomingLainnyaInput.required =
                isOthers;

            jenisIncomingLainnyaInput.disabled = !isOthers;

            if (
                !isOthers &&
                clearWhenHidden
            ) {
                jenisIncomingLainnyaInput.value = '';
            }
        }

        function isSupplierOthers() {
            const selectedOption =
                supplierSelect?.options[
                    supplierSelect.selectedIndex
                ];

            const selectedText =
                String(selectedOption?.textContent ?? '')
                .trim()
                .toLowerCase();

            return selectedText === 'others';
        }

        function updateSupplierLainnya(
            clearWhenHidden = true
        ) {
            const isOthers =
                isSupplierOthers();

            supplierLainnyaWrapper?.classList.toggle(
                'd-none',
                !isOthers
            );

            if (!supplierLainnyaInput) {
                return;
            }

            supplierLainnyaInput.required =
                isOthers;

            supplierLainnyaInput.disabled = !isOthers;

            if (
                !isOthers &&
                clearWhenHidden
            ) {
                supplierLainnyaInput.value = '';
            }
        }



        function updateAutoExpDate(force = false) {
            const tglEl = document.getElementById('tanggal_kedatangan');
            const expEl = document.getElementById('exp_date');
            if (!tglEl || !expEl) return;

            const tglVal = tglEl.value;
            if (!tglVal) {
                if (force) expEl.value = '';
                return;
            }

            const jenisIncOpt = (jenisIncomingSelect?.options[jenisIncomingSelect.selectedIndex]?.textContent || '').trim().toLowerCase();
            const jenisMatOpt = (jenisMaterialSelect?.options[jenisMaterialSelect.selectedIndex]?.textContent || '').trim().toLowerCase();
            const jenisIncLainnya = (jenisIncomingLainnyaInput?.value || '').trim().toLowerCase();

            const isKarton = jenisIncOpt.includes('karton') || jenisIncOpt.includes('kardus') || jenisIncOpt.includes('box') ||
                jenisMatOpt.includes('karton') || jenisMatOpt.includes('kardus') || jenisMatOpt.includes('box') ||
                jenisIncLainnya.includes('karton') || jenisIncLainnya.includes('kardus') || jenisIncLainnya.includes('box');

            const parts = tglVal.split('-');
            if (parts.length !== 3) return;
            const year = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1;
            const day = parseInt(parts[2], 10);
            if (isNaN(year) || isNaN(month) || isNaN(day)) return;

            const d = new Date(year, month, day);
            if (isNaN(d.getTime())) return;

            if (isKarton) {
                const targetYear = year + 1;
                const targetMonth = month;
                d.setFullYear(targetYear);
                if (d.getMonth() !== targetMonth) {
                    d.setDate(0);
                }
            } else {
                const targetMonth = month + 6;
                d.setMonth(targetMonth);
                const expectedMonth = targetMonth % 12;
                if (d.getMonth() !== expectedMonth) {
                    d.setDate(0);
                }
            }

            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const dt = String(d.getDate()).padStart(2, '0');
            expEl.value = `${y}-${m}-${dt}`;
        }

        function resetForm(scrollToTop = true) {
            form.reset();
            form.action = defaultAction;

            methodContainer.innerHTML = '';
            formTitle.textContent = 'Buat Data Incoming PM';

            editModeBanner.classList.add('d-none');
            editModeSpb.textContent = '-';

            const tglKedatanganEl = document.getElementById('tanggal_kedatangan');
            if (tglKedatanganEl) {
                tglKedatanganEl.value = defaultDate;
            }

            const expDateEl = document.getElementById('exp_date');
            if (expDateEl) {
                expDateEl.value = defaultExpDate;
            }
            document.getElementById('jam_kedatangan').value = defaultTime;

            updateStatusDisplay('Belum Sampling');

            if (jenisIncomingLainnyaInput) {
                jenisIncomingLainnyaInput.value = '';
            }

            updateJenisIncomingLainnya();

            if (supplierLainnyaInput) {
                supplierLainnyaInput.value = '';
            }

            updateSupplierLainnya();

            namaBarangWpmInput.value = '';
            uomWpmInput.value = '';
            btnClearMid.classList.add('d-none');
            closeWpmSuggestions();

            if (typeof closeVmsSuggestionsPm === 'function') {
                closeVmsSuggestionsPm();
            }
            const vmsFeedbackResetEl = document.getElementById('vmsInfoFeedbackPm');
            if (vmsFeedbackResetEl) {
                vmsFeedbackResetEl.style.display = 'none';
                vmsFeedbackResetEl.innerHTML = '';
            }

            clearValidationErrors();
            setLoading(false);

            if (scrollToTop) {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        }

        async function parseJsonResponse(response) {
            const contentType = response.headers.get('content-type') ?? '';

            if (!contentType.includes('application/json')) {
                const body = await response.text();

                throw new Error(
                    'Server tidak mengembalikan JSON. Periksa method controller edit/store/update. ' +
                    body.slice(0, 120)
                );
            }

            return response.json();
        }

        btnReset.addEventListener('click', function() {
            resetForm();
        });

        btnCancelEdit.addEventListener('click', function() {
            resetForm();
        });

        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            clearValidationErrors();
            ajaxAlertContainer.innerHTML = '';
            setLoading(true);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });

                const result = await parseJsonResponse(response);

                if (!response.ok) {
                    if (response.status === 422) {
                        showValidationErrors(result.errors ?? {});

                        const firstMessage =
                            Object.values(result.errors ?? {}).flat()[0] ??
                            'Periksa kembali data yang diisi.';

                        showAlert('danger', firstMessage);
                        return;
                    }

                    throw new Error(
                        result.message ?? 'Data incoming gagal diproses.'
                    );
                }

                const message =
                    result.message ?? 'Data incoming berhasil disimpan.';

                showAlert('success', message);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }

                resetForm(false);
                await loadIncomingList(window.location.href, false);
            } catch (error) {
                showAlert(
                    'danger',
                    error.message ?? 'Terjadi kesalahan saat memproses data.'
                );

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: error.message ?? 'Terjadi kesalahan.'
                    });
                }
            } finally {
                setLoading(false);
            }
        });

        document.addEventListener('submit', function(event) {
            const filterForm = event.target.closest('#incomingFilterForm');
            if (!filterForm) return;
            event.preventDefault();
            loadIncomingList(getFilterUrl(filterForm));
        });

        document.addEventListener('click', function(event) {
            const paginationLink = event.target.closest('#incomingListContainer .pagination a');
            if (paginationLink) {
                event.preventDefault();
                loadIncomingList(paginationLink.href);
                return;
            }
            const resetLink = event.target.closest('.incoming-filter-reset');
            if (resetLink) {
                event.preventDefault();
                loadIncomingList(resetLink.href);
            }
        });

        window.addEventListener('popstate', function() {
            loadIncomingList(window.location.href, false);
        });

        /*
        |--------------------------------------------------------------------------
        | EDIT - EVENT DELEGATION
        |--------------------------------------------------------------------------
        | Tetap bekerja walaupun isi tabel berubah.
        */
        document.addEventListener('click', async function(event) {
            const editButton = event.target.closest('.btnEdit');

            if (!editButton) {
                return;
            }

            event.preventDefault();

            const url = editButton.dataset.url;

            if (!url) {
                showAlert('danger', 'URL edit tidak ditemukan pada tombol.');
                return;
            }

            clearValidationErrors();
            ajaxAlertContainer.innerHTML = '';
            editButton.disabled = true;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Memuat data...',
                    allowOutsideClick: false,
                    didOpen: function() {
                        Swal.showLoading();
                    }
                });
            }

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await parseJsonResponse(response);

                if (!response.ok) {
                    throw new Error(
                        result.message ?? 'Data incoming tidak berhasil dimuat.'
                    );
                }

                const data = result.data ?? result;

                form.action = `${updateBaseUrl}/${data.id}`;

                methodContainer.innerHTML = `
                <input type="hidden" name="_method" value="PUT">
            `;

                formTitle.textContent = 'Edit Data Incoming';

                editModeBanner.classList.remove('d-none');
                editModeSpb.textContent = data.no_spb ?? '-';

                document.getElementById('no_spb').value =
                    data.no_spb ?? '';
                if (typeof closeVmsSuggestionsPm === 'function') {
                    closeVmsSuggestionsPm();
                }
                if (vmsInfoFeedbackPm) {
                    vmsInfoFeedbackPm.style.display = 'none';
                    vmsInfoFeedbackPm.innerHTML = '';
                }

                const jenisIncomingSelectEl = document.getElementById('jenis_incoming_id');
                if (data.jenis_incoming_id && !jenisIncomingSelectEl.querySelector(`option[value="${data.jenis_incoming_id}"]`)) {
                    const opt = document.createElement('option');
                    opt.value = data.jenis_incoming_id;
                    opt.textContent = `${data.jenis_incoming_nama || 'Jenis Incoming'} (Tidak Aktif)`;
                    jenisIncomingSelectEl.appendChild(opt);
                }
                jenisIncomingSelectEl.value =
                    data.jenis_incoming_id ?? '';

                if (jenisIncomingLainnyaInput) {
                    jenisIncomingLainnyaInput.value =
                        data.jenis_incoming_lainnya ?? '';
                }

                updateJenisIncomingLainnya(false);

                const supplierSelectEl = document.getElementById('supplier_id');
                if (data.supplier_id && !supplierSelectEl.querySelector(`option[value="${data.supplier_id}"]`)) {
                    const opt = document.createElement('option');
                    opt.value = data.supplier_id;
                    opt.textContent = `${data.supplier_nama || 'Supplier'} (Tidak Aktif)`;
                    supplierSelectEl.appendChild(opt);
                }
                supplierSelectEl.value =
                    data.supplier_id ?? '';

                if (supplierLainnyaInput) {
                    supplierLainnyaInput.value =
                        data.supplier_lainnya ?? '';
                }

                updateSupplierLainnya(false);

                const jenisMaterialSelectEl = document.getElementById('jenis_material_id');
                if (data.jenis_material_id && !jenisMaterialSelectEl.querySelector(`option[value="${data.jenis_material_id}"]`)) {
                    const opt = document.createElement('option');
                    opt.value = data.jenis_material_id;
                    opt.textContent = `${data.jenis_material_nama || 'Jenis Material'} (Tidak Aktif)`;
                    jenisMaterialSelectEl.appendChild(opt);
                }
                jenisMaterialSelectEl.value =
                    data.jenis_material_id ?? '';

                document.getElementById('mid').value =
                    data.mid ?? '';

                updateWpmDetail();

                const tglKedatanganEl = document.getElementById('tanggal_kedatangan');
                if (tglKedatanganEl) {
                    tglKedatanganEl.value =
                        data.tanggal_kedatangan ?
                        String(data.tanggal_kedatangan).slice(0, 10) :
                        defaultDate;
                }

                document.getElementById('no_mobil').value =
                    data.no_mobil ?? '';

                const expDateEl = document.getElementById('exp_date');
                if (expDateEl) {
                    expDateEl.value = data.exp_date ? String(data.exp_date).slice(0, 10) : '';
                    if (!expDateEl.value) {
                        updateAutoExpDate(false);
                    }
                }

                document.getElementById('jam_kedatangan').value =
                    data.jam_kedatangan ?
                    String(data.jam_kedatangan).slice(0, 5) :
                    '';

                document.getElementById('quantity_incoming').value =
                    data.quantity_incoming ?? '';

                document.getElementById('jumlah_sampel').value =
                    data.jumlah_sampel ?? '';

                updateStatusDisplay(
                    data.status_name ?? 'Belum Sampling'
                );

                document.getElementById('keterangan').value =
                    data.keterangan ?? '';

                setLoading(false);

                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } catch (error) {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }

                showAlert(
                    'danger',
                    error.message ?? 'Data incoming tidak berhasil dimuat.'
                );
            } finally {
                editButton.disabled = false;
            }
        });

        function normalizeWpmText(value) {
            return String(value ?? '')
                .trim()
                .toLowerCase();
        }

        function closeWpmSuggestions() {
            wpmSuggestionList.classList.add('d-none');
            wpmSuggestionList.innerHTML = '';
            midInput.setAttribute('aria-expanded', 'false');
            wpmActiveIndex = -1;
            wpmCurrentResults = [];
        }

        function setWpmDetail(mid) {
            const selectedMid = String(mid ?? '').trim();
            const selectedBarang = masterBarangWpm[selectedMid] ?? null;

            namaBarangWpmInput.value =
                selectedBarang?.nama_barang ?? '';

            uomWpmInput.value =
                selectedBarang?.uom ?? '';

            btnClearMid.classList.toggle(
                'd-none',
                selectedMid === ''
            );

            return selectedBarang;
        }

        function selectWpmItem(item) {
            if (!item) {
                return;
            }

            midInput.value = item.mid;
            namaBarangWpmInput.value = item.nama_barang ?? '';
            uomWpmInput.value = item.uom ?? '';
            masterBarangWpm[item.mid] = item;
            btnClearMid.classList.remove('d-none');
            closeWpmSuggestions();

            midInput.classList.remove('is-invalid');

            const existingFeedback =
                midInput
                .closest('.wpm-autosuggest')
                ?.parentElement
                ?.querySelector('.ajax-invalid-feedback');

            existingFeedback?.remove();
        }

        async function fetchWpmData(query = '') {
            const trimmedQuery = String(query ?? '').trim();
            let result = null;
            let activeSource = 'Direct WPM';

            // Build direct and proxy URLs with ?q= param
            let directUrlString = wpmDirectEndpoint;
            if (trimmedQuery !== '') {
                const separator = directUrlString.includes('?') ? '&' : '?';
                directUrlString += `${separator}q=${encodeURIComponent(trimmedQuery)}`;
            }

            let proxyUrlString = wpmProxyEndpoint;
            if (trimmedQuery !== '') {
                const separator = proxyUrlString.includes('?') ? '&' : '?';
                proxyUrlString += `${separator}q=${encodeURIComponent(trimmedQuery)}`;
            }

            try {
                const directController = new AbortController();
                const directTimeout = setTimeout(() => directController.abort(), 3500);

                try {
                    const directResponse = await fetch(directUrlString, {
                        signal: directController.signal
                    });
                    clearTimeout(directTimeout);

                    if (directResponse.ok) {
                        result = await directResponse.json();
                    } else {
                        throw new Error(`Direct HTTP ${directResponse.status}`);
                    }
                } catch (directErr) {
                    clearTimeout(directTimeout);
                    activeSource = 'Proxy Backend';

                    const proxyResponse = await fetch(proxyUrlString, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    result = await proxyResponse.json().catch(() => null);

                    if (!proxyResponse.ok || !result || result.success === false) {
                        const message =
                            result?.message ||
                            result?.error ||
                            `HTTP ${proxyResponse.status} ${proxyResponse.statusText}`;

                        throw new Error(message);
                    }
                }

                if (!result) {
                    throw new Error('Data WPM kosong atau tidak dapat diuraikan.');
                }

                const rawList = Array.isArray(result?.data?.data) ?
                    result.data.data :
                    (Array.isArray(result?.data) ?
                        result.data :
                        (Array.isArray(result) ? result : []));

                const items = [];
                rawList.forEach(function(barang) {
                    const mid = String(barang?.mid ?? '').trim();
                    if (mid !== '') {
                        const itemData = {
                            mid: mid,
                            nama_barang: String(barang?.nama_barang ?? '-'),
                            uom: String(barang?.uom ?? '-')
                        };

                        masterBarangWpm[mid] = itemData;
                        items.push(itemData);
                    }
                });

                return items;
            } catch (error) {
                throw error;
            }
        }

        let searchDebounceTimer = null;
        let activeSearchKeyword = '';

        function renderWpmSuggestions(query) {
            const keyword = String(query ?? '').trim();

            if (keyword === '') {
                closeWpmSuggestions();
                return;
            }

            wpmSuggestionList.innerHTML = `
                    <div class="wpm-suggestion-empty">
                        <span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>
                        Mencari data WPM untuk "<strong>${escapeHtml(keyword)}</strong>"...
                    </div>
                `;
            wpmSuggestionList.classList.remove('d-none');
            midInput.setAttribute('aria-expanded', 'true');

            if (searchDebounceTimer) {
                clearTimeout(searchDebounceTimer);
            }

            searchDebounceTimer = setTimeout(async function() {
                activeSearchKeyword = keyword;

                try {
                    const items = await fetchWpmData(keyword);

                    if (activeSearchKeyword !== keyword) {
                        return;
                    }

                    wpmCurrentResults = items.slice(0, 15);
                    wpmActiveIndex = -1;

                    if (wpmCurrentResults.length === 0) {
                        wpmSuggestionList.innerHTML = `
                                <div class="wpm-suggestion-empty">
                                    <i class="mdi mdi-magnify-close me-1"></i>
                                    MID atau nama barang "<strong>${escapeHtml(keyword)}</strong>" tidak ditemukan.
                                </div>
                            `;
                        wpmSuggestionList.classList.remove('d-none');
                        midInput.setAttribute('aria-expanded', 'true');
                        return;
                    }

                    const itemsHtml = wpmCurrentResults
                        .map(function(item, index) {
                            return `
                            <button
                                type="button"
                                class="wpm-suggestion-item"
                                data-index="${index}"
                                role="option"
                            >
                                <span class="wpm-suggestion-main">
                                    <span class="wpm-suggestion-mid">
                                        ${escapeHtml(item.mid)}
                                    </span>

                                    <span class="wpm-suggestion-name">
                                        ${escapeHtml(item.nama_barang)}
                                    </span>
                                </span>

                                <span class="wpm-suggestion-uom">
                                    ${escapeHtml(item.uom)}
                                </span>
                            </button>
                        `;
                        })
                        .join('');

                    wpmSuggestionList.innerHTML = `
                            ${itemsHtml}

                            <div class="wpm-suggestion-hint">
                                Menampilkan ${wpmCurrentResults.length} hasil. Klik atau gunakan panah keyboard untuk memilih.
                            </div>
                        `;

                    wpmSuggestionList.classList.remove('d-none');
                    midInput.setAttribute('aria-expanded', 'true');
                } catch (error) {
                    if (activeSearchKeyword !== keyword) {
                        return;
                    }

                    wpmSuggestionList.innerHTML = `
                            <div class="wpm-suggestion-empty text-danger">
                                <i class="mdi mdi-alert-circle me-1"></i>
                                Gagal mencari data WPM: ${escapeHtml(error.message || 'Error')}
                            </div>
                        `;
                    wpmSuggestionList.classList.remove('d-none');
                    midInput.setAttribute('aria-expanded', 'true');
                }
            }, 300);
        }

        function updateWpmActiveItem() {
            const items =
                wpmSuggestionList.querySelectorAll(
                    '.wpm-suggestion-item'
                );

            items.forEach(function(item, index) {
                item.classList.toggle(
                    'is-active',
                    index === wpmActiveIndex
                );
            });

            if (
                wpmActiveIndex >= 0 &&
                items[wpmActiveIndex]
            ) {
                items[wpmActiveIndex].scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        async function updateWpmDetail(customMid) {
            const selectedMid =
                String(customMid ?? midInput.value ?? '').trim();

            if (selectedMid === '') {
                namaBarangWpmInput.value = '';
                uomWpmInput.value = '';
                btnClearMid.classList.add('d-none');
                return;
            }

            btnClearMid.classList.remove('d-none');

            if (masterBarangWpm[selectedMid]) {
                namaBarangWpmInput.value = masterBarangWpm[selectedMid].nama_barang ?? '';
                uomWpmInput.value = masterBarangWpm[selectedMid].uom ?? '';
                return;
            }

            try {
                const items = await fetchWpmData(selectedMid);
                const match = items.find(item => String(item.mid).trim() === selectedMid) || items[0];
                if (match && String(midInput.value ?? '').trim() === selectedMid) {
                    masterBarangWpm[match.mid] = match;
                    namaBarangWpmInput.value = match.nama_barang ?? '';
                    uomWpmInput.value = match.uom ?? '';
                }
            } catch (e) {
                console.warn('[WPM Detail Lookup Error]:', e);
            }
        }

        async function loadWpmDataViaAjax() {
            isWpmLoading = true;
            wpmLoadError = null;

            if (wpmApiBadge) {
                wpmApiBadge.className = 'badge bg-warning-subtle text-warning fs-11';
                wpmApiBadge.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i>Memeriksa WPM...';
            }

            if (wpmStatusFeedback) {
                wpmStatusFeedback.innerHTML = `
                <small class="text-muted d-block">
                    <span class="spinner-border spinner-border-sm text-primary me-1" role="status"></span>
                    Menghubungkan ke API WPM via AJAX...
                </small>
            `;
            }

            try {
                await fetchWpmData('');

                if (wpmApiBadge) {
                    wpmApiBadge.className = 'badge bg-success-subtle text-success fs-11';
                    wpmApiBadge.innerHTML =
                        '<i class="mdi mdi-check-circle me-1"></i>WPM Online';
                }

                if (wpmStatusFeedback) {
                    wpmStatusFeedback.innerHTML = `
                    <small class="text-muted d-block">
                        Ketik MID atau nama barang, lalu pilih hasil pencarian dari WPM.
                    </small>
                `;
                }

                const initialMid = String(midInput.value ?? '').trim();
                if (initialMid !== '') {
                    await updateWpmDetail(initialMid);
                }
            } catch (error) {
                wpmLoadError = error.message || 'Gagal terhubung ke API WPM';
                console.error('[WPM AJAX Error]:', error);

                if (wpmApiBadge) {
                    wpmApiBadge.className = 'badge bg-danger-subtle text-danger fs-11';
                    wpmApiBadge.innerHTML = '<i class="mdi mdi-alert-circle me-1"></i>WPM Error';
                }

                if (wpmStatusFeedback) {
                    wpmStatusFeedback.innerHTML = `
                    <div class="alert alert-danger py-1 px-2 mt-1 mb-0 fs-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="mdi mdi-alert-circle me-1"></i>
                                <strong>Error API WPM:</strong> ${escapeHtml(wpmLoadError)}
                            </div>
                            <button type="button" id="btnRetryWpm" class="btn btn-sm btn-outline-danger py-0 px-2 fs-11 ms-2">
                                <i class="mdi mdi-reload me-1"></i>Coba Lagi
                            </button>
                        </div>
                    </div>
                `;

                    document.getElementById('btnRetryWpm')?.addEventListener('click', function() {
                        loadWpmDataViaAjax();
                    });
                }
            } finally {
                isWpmLoading = false;
            }
        }

        jenisIncomingSelect?.addEventListener(
            'change',
            function() {
                updateJenisIncomingLainnya();
                updateAutoExpDate(true);
            }
        );

        jenisIncomingLainnyaInput?.addEventListener(
            'input',
            function() {
                updateAutoExpDate(true);
            }
        );

        jenisMaterialSelect?.addEventListener(
            'change',
            function() {
                updateAutoExpDate(true);
            }
        );

        tanggalKedatanganInput?.addEventListener(
            'change',
            function() {
                updateAutoExpDate(true);
            }
        );

        tanggalKedatanganInput?.addEventListener(
            'input',
            function() {
                updateAutoExpDate(true);
            }
        );

        supplierSelect?.addEventListener(
            'change',
            function() {
                updateSupplierLainnya();
            }
        );

        midInput.addEventListener('input', function() {
            const typedValue =
                String(midInput.value ?? '');

            const exactMid =
                String(typedValue).trim();

            btnClearMid.classList.toggle('d-none', exactMid === '');

            if (exactMid === '') {
                namaBarangWpmInput.value = '';
                uomWpmInput.value = '';
                closeWpmSuggestions();
                return;
            }

            if (masterBarangWpm[exactMid]) {
                namaBarangWpmInput.value = masterBarangWpm[exactMid].nama_barang ?? '';
                uomWpmInput.value = masterBarangWpm[exactMid].uom ?? '';
            }

            renderWpmSuggestions(typedValue);
        });

        midInput.addEventListener('focus', function() {
            if (String(midInput.value ?? '').trim() !== '') {
                renderWpmSuggestions(midInput.value);
            }
        });

        midInput.addEventListener('keydown', function(event) {
            if (
                wpmSuggestionList.classList.contains('d-none') ||
                wpmCurrentResults.length === 0
            ) {
                if (
                    event.key === 'ArrowDown' &&
                    String(midInput.value ?? '').trim() !== ''
                ) {
                    renderWpmSuggestions(midInput.value);
                }

                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                wpmActiveIndex =
                    Math.min(
                        wpmActiveIndex + 1,
                        wpmCurrentResults.length - 1
                    );

                updateWpmActiveItem();
                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                wpmActiveIndex =
                    Math.max(
                        wpmActiveIndex - 1,
                        0
                    );

                updateWpmActiveItem();
                return;
            }

            if (event.key === 'Enter') {
                if (wpmActiveIndex >= 0) {
                    event.preventDefault();
                    selectWpmItem(
                        wpmCurrentResults[wpmActiveIndex]
                    );
                }

                return;
            }

            if (event.key === 'Escape') {
                closeWpmSuggestions();
            }
        });

        wpmSuggestionList.addEventListener(
            'mousedown',
            function(event) {
                const itemButton =
                    event.target.closest(
                        '.wpm-suggestion-item'
                    );

                if (!itemButton) {
                    return;
                }

                event.preventDefault();

                const item =
                    wpmCurrentResults[
                        Number(itemButton.dataset.index)
                    ];

                selectWpmItem(item);
            }
        );

        btnClearMid.addEventListener('click', function() {
            midInput.value = '';
            namaBarangWpmInput.value = '';
            uomWpmInput.value = '';
            btnClearMid.classList.add('d-none');
            closeWpmSuggestions();
            midInput.focus();
        });

        document.addEventListener('click', function(event) {
            if (!wpmAutosuggest.contains(event.target)) {
                closeWpmSuggestions();
            }
        });

        updateStatusDisplay('Belum Sampling');
        updateWpmDetail();
        updateJenisIncomingLainnya(false);
        updateSupplierLainnya(false);
        updateAutoExpDate(true);
        loadWpmDataViaAjax();

        document.addEventListener('submit', function(event) {
            const deleteForm = event.target.closest('.deleteForm');

            if (!deleteForm) {
                return;
            }

            event.preventDefault();

            const executeDelete = async () => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Menghapus data...',
                        allowOutsideClick: false,
                        didOpen: function() {
                            Swal.showLoading();
                        }
                    });
                }

                try {
                    const formData = new FormData(deleteForm);
                    const response = await fetch(deleteForm.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const resData = await response.json().catch(() => null);

                    if (!response.ok || (resData && !resData.success)) {
                        const errText = resData?.message || 'Gagal menghapus data incoming.';
                        throw new Error(errText);
                    }

                    // Simpan posisi scroll vertikal halaman agar tidak meloncat ke atas
                    const scrollY = window.scrollY;

                    // Muat ulang daftar incoming secara AJAX tanpa reload halaman
                    await loadIncomingList(window.location.href, false);

                    // Kembalikan posisi scroll vertikal
                    window.scrollTo({
                        top: scrollY,
                        behavior: 'instant'
                    });

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: resData?.message || 'Data incoming berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } catch (error) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tidak dapat dihapus',
                            text: error.message || 'Terjadi kesalahan saat menghapus data.'
                        });
                    } else {
                        alert(error.message || 'Terjadi kesalahan saat menghapus data.');
                    }
                }
            };

            if (typeof Swal === 'undefined') {
                if (confirm('Hapus data incoming? Data yang dihapus tidak dapat dikembalikan.')) {
                    executeDelete();
                }
                return;
            }

            Swal.fire({
                icon: 'warning',
                title: 'Hapus data incoming?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                showCancelButton: true,
                confirmButtonText: '<i class="mdi mdi-delete me-1"></i> Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    executeDelete();
                }
            });
        });

        // ── VMS INTEGRATION (PM Incoming) ──
        const btnTarikVmsPm = document.getElementById('btnTarikVmsPm');
        const vmsSpbAutosuggestPm = document.getElementById('vmsSpbAutosuggestPm');
        const vmsSpbSuggestionListPm = document.getElementById('vmsSpbSuggestionListPm');
        const noSpbInput = document.getElementById('no_spb');
        const noMobilInput = document.getElementById('no_mobil');
        const jamKedatanganInput = document.getElementById('jam_kedatangan');
        const quantityIncomingInput = document.getElementById('quantity_incoming');
        const vmsInfoFeedbackPm = document.getElementById('vmsInfoFeedbackPm');
        const vmsListStatusBadgePm = document.getElementById('vmsListStatusBadgePm');
        const btnRefreshVmsListPm = document.getElementById('btnRefreshVmsListPm');
        let vmsVehicleMapPm = {};
        let vmsVehicleListPm = [];
        let vmsCurrentResultsPm = [];
        let vmsActiveIndexPm = -1;
        let vmsListLoadingPm = false;
        let vmsJustSelectedPm = false;

        function escapeHtmlVmsPm(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function closeVmsSuggestionsPm() {
            if (!vmsSpbSuggestionListPm) return;
            vmsSpbSuggestionListPm.classList.add('d-none');
            vmsSpbSuggestionListPm.innerHTML = '';
            noSpbInput?.setAttribute('aria-expanded', 'false');
            vmsActiveIndexPm = -1;
        }

        function renderVmsSuggestionsPm(filterQuery = '') {
            if (!vmsSpbSuggestionListPm) return;
            const keyword = String(filterQuery ?? '').trim().toLowerCase();

            if (vmsListLoadingPm && vmsVehicleListPm.length === 0) {
                vmsSpbSuggestionListPm.innerHTML = `
                        <div class="wpm-suggestion-empty">
                            <span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>
                            Memuat antrian VMS (Area WPM)...
                        </div>
                    `;
                vmsSpbSuggestionListPm.classList.remove('d-none');
                noSpbInput?.setAttribute('aria-expanded', 'true');
                return;
            }

            const filtered = keyword === '' ?
                vmsVehicleListPm :
                vmsVehicleListPm.filter(item => {
                    const haystack = `${item.no_spb || ''} ${item.no_pol || ''} ${item.vendor || ''} ${item.jenis_bahan || ''}`.toLowerCase();
                    return haystack.includes(keyword);
                });

            vmsCurrentResultsPm = filtered.slice(0, 20);
            vmsActiveIndexPm = -1;

            if (vmsCurrentResultsPm.length === 0) {
                const emptyMsg = keyword !== '' ?
                    `SPB "<strong>${escapeHtmlVmsPm(filterQuery)}</strong>" tidak ada di daftar WPM aktif. Ketik manual atau klik <strong>Tarik VMS</strong>.` :
                    'Belum ada antrian kendaraan di VMS (Area WPM). Anda dapat mengisi Nomor SPB manual.';
                vmsSpbSuggestionListPm.innerHTML = `<div class="wpm-suggestion-empty"><i class="mdi mdi-information-outline me-1"></i> ${emptyMsg}</div>`;
                vmsSpbSuggestionListPm.classList.remove('d-none');
                noSpbInput?.setAttribute('aria-expanded', 'true');
                return;
            }

            const itemsHtml = vmsCurrentResultsPm.map((item, idx) => {
                const jamShort = item.jam_kedatangan ? item.jam_kedatangan.substring(0, 16) : '-';
                return `
                        <button type="button" class="wpm-suggestion-item" data-index="${idx}" role="option">
                            <span class="wpm-suggestion-main">
                                <span class="wpm-suggestion-mid">${escapeHtmlVmsPm(item.no_spb)}</span>
                                <span class="wpm-suggestion-name">
                                    ${escapeHtmlVmsPm(item.vendor || '-')} &bull; ${escapeHtmlVmsPm(item.jenis_bahan || '-')} &bull; ${escapeHtmlVmsPm(jamShort)}
                                </span>
                            </span>
                            <span class="wpm-suggestion-uom">${escapeHtmlVmsPm(item.no_pol || '-')}</span>
                        </button>
                    `;
            }).join('');

            vmsSpbSuggestionListPm.innerHTML = `
                    ${itemsHtml}
                    <div class="wpm-suggestion-hint">
                        Menampilkan ${vmsCurrentResultsPm.length} data VMS (Area WPM). Klik untuk langsung mengisi form.
                    </div>
                `;
            vmsSpbSuggestionListPm.classList.remove('d-none');
            noSpbInput?.setAttribute('aria-expanded', 'true');
        }

        function updateVmsActiveItemPm() {
            if (!vmsSpbSuggestionListPm) return;
            const items = vmsSpbSuggestionListPm.querySelectorAll('.wpm-suggestion-item');
            items.forEach((btn, idx) => btn.classList.toggle('is-active', idx === vmsActiveIndexPm));
            if (vmsActiveIndexPm >= 0 && items[vmsActiveIndexPm]) {
                items[vmsActiveIndexPm].scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        function applyVmsRecordPm(d, fallbackSpb = '') {
            const spb = d.no_spb || fallbackSpb;
            if (spb && noSpbInput) {
                noSpbInput.value = spb;
            }
            if (d.no_pol && noMobilInput) {
                noMobilInput.value = d.no_pol;
            }
            if (d.jam_kedatangan) {
                if (tanggalKedatanganInput) {
                    tanggalKedatanganInput.value = d.jam_kedatangan.substring(0, 10);
                    updateAutoExpDate(false);
                }
                if (jamKedatanganInput) {
                    jamKedatanganInput.value = d.jam_kedatangan.substring(11, 16);
                }
            }
            if (d.qty !== null && d.qty !== undefined && d.qty !== '' && quantityIncomingInput) {
                const numQty = parseFloat(d.qty);
                if (!isNaN(numQty) && numQty > 0) {
                    quantityIncomingInput.value = numQty;
                }
            }
            if (d.vendor && supplierSelect) {
                const normVendor = String(d.vendor).trim().replace(/[,\.\s]+$/, '').toUpperCase();
                for (const opt of supplierSelect.options) {
                    const optNorm = String(opt.textContent || '').trim().replace(/[,\.\s]+$/, '').toUpperCase();
                    if (optNorm && optNorm === normVendor && opt.value) {
                        supplierSelect.value = opt.value;
                        updateSupplierLainnya(false);
                        break;
                    }
                }
            }

            if (vmsInfoFeedbackPm) {
                const extraVendor = d.vendor ? ` | Vendor: <strong>${escapeHtmlVmsPm(d.vendor)}</strong>` : '';
                const extraDriver = d.driver ? ` | Driver: <strong>${escapeHtmlVmsPm(d.driver)}</strong>` : '';
                vmsInfoFeedbackPm.innerHTML = `<span class="text-success fw-medium"><i class="mdi mdi-check-circle me-1"></i> Data VMS: Mobil <strong>${escapeHtmlVmsPm(d.no_pol || '-')}</strong> | Jam: <strong>${escapeHtmlVmsPm(d.jam_kedatangan || '-')}</strong>${extraVendor}${extraDriver}</span>`;
                vmsInfoFeedbackPm.style.display = 'block';
            }
        }

        function selectVmsItemPm(item) {
            if (!item) return;
            vmsJustSelectedPm = true;
            applyVmsRecordPm(item, item.no_spb || '');
            closeVmsSuggestionsPm();
            setTimeout(() => {
                vmsJustSelectedPm = false;
            }, 200);
        }

        function loadVmsVehicleListPm(openAfterLoad = false) {
            vmsListLoadingPm = true;
            if (vmsListStatusBadgePm) {
                vmsListStatusBadgePm.className = 'badge bg-secondary-subtle text-secondary fs-11';
                vmsListStatusBadgePm.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i> Memuat VMS...';
            }
            if (btnRefreshVmsListPm) {
                btnRefreshVmsListPm.disabled = true;
            }

            fetch("{{ route('rmpm.vms.vehicles', ['area' => 'WPM']) }}", {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(res => {
                    vmsVehicleMapPm = {};
                    vmsVehicleListPm = Array.isArray(res.data) ? res.data.filter(x => x && x.no_spb) : [];
                    vmsVehicleListPm.forEach(item => {
                        vmsVehicleMapPm[item.no_spb] = item;
                    });

                    if (vmsListStatusBadgePm) {
                        if (vmsVehicleListPm.length > 0) {
                            vmsListStatusBadgePm.className = 'badge bg-success-subtle text-success fs-11';
                            vmsListStatusBadgePm.innerHTML = `<i class="mdi mdi-check-circle-outline me-1"></i> ${vmsVehicleListPm.length} SPB WPM tersedia`;
                        } else {
                            vmsListStatusBadgePm.className = 'badge bg-secondary-subtle text-secondary fs-11';
                            vmsListStatusBadgePm.innerHTML = 'Kosong di VMS (WPM)';
                        }
                    }
                })
                .catch(() => {
                    if (vmsListStatusBadgePm) {
                        vmsListStatusBadgePm.className = 'badge bg-danger-subtle text-danger fs-11';
                        vmsListStatusBadgePm.innerHTML = '<i class="mdi mdi-alert-circle-outline me-1"></i> VMS Offline';
                    }
                })
                .finally(() => {
                    vmsListLoadingPm = false;
                    if (btnRefreshVmsListPm) {
                        btnRefreshVmsListPm.disabled = false;
                    }
                    if (openAfterLoad || (vmsSpbSuggestionListPm && !vmsSpbSuggestionListPm.classList.contains('d-none'))) {
                        renderVmsSuggestionsPm('');
                    }
                });
        }

        loadVmsVehicleListPm(false);
        if (btnRefreshVmsListPm) {
            btnRefreshVmsListPm.addEventListener('click', function() {
                noSpbInput?.focus();
                loadVmsVehicleListPm(true);
            });
        }

        function fetchVmsPm() {
            const spbVal = noSpbInput ? noSpbInput.value.trim() : '';
            if (!spbVal) {
                if (vmsInfoFeedbackPm) {
                    vmsInfoFeedbackPm.innerHTML = '<span class="text-warning"><i class="mdi mdi-alert-outline me-1"></i> Masukkan No SPB terlebih dahulu.</span>';
                    vmsInfoFeedbackPm.style.display = 'block';
                }
                return;
            }

            if (vmsVehicleMapPm[spbVal]) {
                applyVmsRecordPm(vmsVehicleMapPm[spbVal], spbVal);
                closeVmsSuggestionsPm();
                return;
            }

            if (btnTarikVmsPm) {
                btnTarikVmsPm.disabled = true;
                btnTarikVmsPm.innerHTML = '<i class="mdi mdi-loading mdi-spin me-1"></i> Menarik...';
            }
            if (vmsInfoFeedbackPm) {
                vmsInfoFeedbackPm.innerHTML = '<span class="text-primary"><i class="mdi mdi-loading mdi-spin me-1"></i> Menghubungi VMS...</span>';
                vmsInfoFeedbackPm.style.display = 'block';
            }

            fetch("{{ url('/rmpm/vms/vehicle') }}/" + encodeURIComponent(spbVal), {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success' && res.found && res.data) {
                        applyVmsRecordPm(res.data, spbVal);
                    } else {
                        if (vmsInfoFeedbackPm) {
                            vmsInfoFeedbackPm.innerHTML = `<span class="text-muted"><i class="mdi mdi-information-outline me-1"></i> Data SPB "${escapeHtmlVmsPm(spbVal)}" tidak ditemukan di VMS. Anda dapat mengisi manual.</span>`;
                            vmsInfoFeedbackPm.style.display = 'block';
                        }
                    }
                })
                .catch(() => {
                    if (vmsInfoFeedbackPm) {
                        vmsInfoFeedbackPm.innerHTML = '<span class="text-danger"><i class="mdi mdi-alert-circle-outline me-1"></i> Gagal terhubung ke VMS.</span>';
                        vmsInfoFeedbackPm.style.display = 'block';
                    }
                })
                .finally(() => {
                    if (btnTarikVmsPm) {
                        btnTarikVmsPm.disabled = false;
                        btnTarikVmsPm.innerHTML = '<i class="mdi mdi-cloud-sync-outline me-1"></i> Tarik VMS';
                    }
                });
        }

        if (btnTarikVmsPm) {
            btnTarikVmsPm.addEventListener('click', function() {
                closeVmsSuggestionsPm();
                fetchVmsPm();
            });
        }
        if (vmsSpbSuggestionListPm) {
            vmsSpbSuggestionListPm.addEventListener('mousedown', function(event) {
                const itemBtn = event.target.closest('.wpm-suggestion-item');
                if (!itemBtn) return;
                event.preventDefault();
                selectVmsItemPm(vmsCurrentResultsPm[Number(itemBtn.dataset.index)]);
            });
        }
        document.addEventListener('click', function(event) {
            if (vmsSpbAutosuggestPm && !vmsSpbAutosuggestPm.contains(event.target)) {
                closeVmsSuggestionsPm();
            }
        });
        if (noSpbInput) {
            noSpbInput.addEventListener('focus', function() {
                renderVmsSuggestionsPm('');
            });
            noSpbInput.addEventListener('click', function() {
                renderVmsSuggestionsPm('');
            });
            noSpbInput.addEventListener('input', function() {
                renderVmsSuggestionsPm(noSpbInput.value);
            });
            noSpbInput.addEventListener('keydown', function(e) {
                const panelOpen = vmsSpbSuggestionListPm && !vmsSpbSuggestionListPm.classList.contains('d-none');
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!panelOpen) {
                        renderVmsSuggestionsPm('');
                        return;
                    }
                    if (vmsCurrentResultsPm.length > 0) {
                        vmsActiveIndexPm = Math.min(vmsActiveIndexPm + 1, vmsCurrentResultsPm.length - 1);
                        updateVmsActiveItemPm();
                    }
                    return;
                }
                if (e.key === 'ArrowUp' && panelOpen && vmsCurrentResultsPm.length > 0) {
                    e.preventDefault();
                    vmsActiveIndexPm = Math.max(vmsActiveIndexPm - 1, 0);
                    updateVmsActiveItemPm();
                    return;
                }
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (panelOpen && vmsActiveIndexPm >= 0 && vmsCurrentResultsPm[vmsActiveIndexPm]) {
                        selectVmsItemPm(vmsCurrentResultsPm[vmsActiveIndexPm]);
                    } else {
                        closeVmsSuggestionsPm();
                        fetchVmsPm();
                    }
                    return;
                }
                if (e.key === 'Escape') {
                    closeVmsSuggestionsPm();
                }
            });
            noSpbInput.addEventListener('blur', function() {
                if (vmsJustSelectedPm) return;
                const spb = noSpbInput.value.trim();
                if (spb.length >= 6 && (!noMobilInput || !noMobilInput.value.trim())) {
                    fetchVmsPm();
                }
            });
        }
    });
</script>
@endsection