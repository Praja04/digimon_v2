@extends('layouts.component.main')
@section('title', 'Raw Material')
@section('content')
<style>
    .rm-page {
        --rm-primary: #16b89f;
        --rm-primary-dark: #0d927d;
        --rm-indigo: #4f46e5;
        --rm-orange: #f97316;
        --rm-cyan: #0891b2;
        --rm-border: #e5e7eb;
        --rm-muted: #64748b;
        --rm-dark: #0f172a;
        --rm-soft: #f8fafc;
    }

    .rm-page .page-title-box h4 {
        font-weight: 700;
        color: var(--rm-dark);
    }

    .form-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0 6px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 4px;
    }

    .form-section-heading strong,
    .form-section-heading small {
        display: block;
    }

    .form-section-heading strong {
        color: #1e293b;
        font-size: 14px;
    }

    .form-section-heading small {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
    }

    .vms-highlight {
        animation: vmsPulse 1.2s ease-in-out;
        border-color: #16b89f !important;
        box-shadow: 0 0 0 0.2rem rgba(22, 184, 159, 0.25) !important;
    }

    @keyframes vmsPulse {
        0% {
            background-color: rgba(22, 184, 159, 0.2);
        }

        100% {
            background-color: transparent;
        }
    }

    /* VMS SPB AUTOSUGGEST */
    .vms-autosuggest {
        position: relative;
        z-index: 60;
    }

    .vms-suggestion-panel {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1055;
        max-height: 320px;
        overflow-y: auto;
        border: 1px solid #dbe4f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.15);
    }

    .vms-suggestion-item {
        width: 100%;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 14px;
        border: 0;
        border-bottom: 1px solid #eef2f7;
        background: transparent;
        text-align: left;
        color: #1e293b;
        cursor: pointer;
    }

    .vms-suggestion-item:last-child {
        border-bottom: 0;
    }

    .vms-suggestion-item:hover,
    .vms-suggestion-item.is-active {
        background: #f5f7ff;
    }

    .vms-suggestion-main {
        min-width: 0;
        flex: 1;
    }

    .vms-suggestion-spb {
        display: block;
        margin-bottom: 2px;
        color: #172554;
        font-size: 13.5px;
        font-weight: 700;
    }

    .vms-suggestion-meta {
        display: block;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
        word-break: break-word;
    }

    .vms-suggestion-plate {
        flex-shrink: 0;
        padding: 3px 9px;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        font-size: 11px;
        font-weight: 700;
    }

    .vms-suggestion-empty {
        padding: 14px;
        color: #64748b;
        text-align: center;
        font-size: 12px;
    }

    .vms-suggestion-hint {
        padding: 8px 14px;
        border-top: 1px solid #eef2f7;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
    }

    .rm-page .rm-hero {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(135deg, var(--rm-primary) 0%, var(--rm-primary-dark) 100%);
        box-shadow: 0 14px 30px rgba(13, 146, 125, .18);
    }

    .rm-page .rm-hero-icon {
        width: 76px;
        height: 76px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: rgba(255, 255, 255, .18);
        color: #fff;
        font-size: 40px;
    }

    .rm-page .rm-hero-label {
        display: block;
        margin-bottom: 4px;
        color: rgba(255, 255, 255, .74);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .rm-page .rm-process-card {
        min-height: 255px;
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .rm-page .rm-process-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(15, 23, 42, .13);
    }

    .rm-page .rm-process-card.incoming {
        border-top: 5px solid #14b8a6;
    }

    .rm-page .rm-process-card.sampling {
        border-top: 5px solid #f97316;
    }

    .rm-page .rm-process-card.analysis {
        border-top: 5px solid #06b6d4;
    }

    .rm-page .rm-step-badge {
        display: inline-flex;
        padding: 6px 12px;
        border-radius: 50px;
        background: #eef2ff;
        color: var(--rm-indigo);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .rm-page .rm-process-icon {
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        margin-top: 20px;
        font-size: 37px;
    }

    .rm-page .incoming .rm-process-icon {
        background: #ecfdf5;
        color: #14b8a6;
    }

    .rm-page .sampling .rm-process-icon {
        background: #fff7ed;
        color: #f97316;
    }

    .rm-page .analysis .rm-process-icon {
        background: #ecfeff;
        color: #0891b2;
    }

    .rm-page .rm-process-action {
        margin-top: auto;
        padding-top: 18px;
    }

    .rm-page .rm-process-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 0;
        background: transparent;
        padding: 0;
        font-weight: 700;
        color: #475569;
    }

    .rm-page .rm-process-btn:hover {
        color: var(--rm-indigo);
    }

    .rm-page .rm-data-toggle {
        border: 1px solid var(--rm-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .05);
        padding: 18px 20px;
    }

    .rm-page .rm-data-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .07);
    }

    .rm-page .rm-data-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef2f7;
        padding: 20px 22px;
    }

    .rm-page .rm-data-card .card-body {
        padding: 22px;
    }

    .rm-page .rm-filter-panel {
        padding: 18px;
        margin-bottom: 22px;
        border: 1px solid var(--rm-border);
        border-radius: 16px;
        background: var(--rm-soft);
    }

    .rm-page .form-control,
    .rm-page .form-select {
        min-height: 42px;
        border-radius: 10px;
        border-color: #dbe3ee;
        box-shadow: none;
    }

    .rm-page .form-control:focus,
    .rm-page .form-select:focus {
        border-color: rgba(79, 70, 229, .55);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, .08);
    }

    .rm-page .btn {
        border-radius: 10px;
        font-weight: 700;
    }

    .rm-page .rm-table-wrap {
        border: 1px solid var(--rm-border);
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
    }

    .rm-page #datatable thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 12px 13px;
    }

    .rm-page #datatable tbody td {
        padding: 12px 13px;
        vertical-align: middle;
        border-color: #eef2f7;
    }

    .rm-page .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, .2);
    }



    .rm-page .rm-process-column {
        transition: all .25s ease;
    }

    .rm-page .rm-process-column.is-hidden {
        display: none;
    }

    .rm-page .rm-process-card.incoming.is-expanded {
        min-height: auto;
    }

    .rm-page .rm-process-card.incoming.is-expanded:hover {
        transform: none;
    }

    .rm-page .incoming-form-inside {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eef2f7;
    }

    .rm-page .incoming-form-inside .form-label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .rm-page .incoming-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }


    .rm-page .rm-card-column {
        transition: all .25s ease;
    }

    .rm-page .rm-card-column.is-hidden {
        display: none;
    }

    .rm-page .rm-process-card.is-expanded {
        min-height: auto;
    }

    .rm-page .rm-process-card.is-expanded:hover {
        transform: none;
    }

    .rm-page .rm-card-detail {
        margin-top: 22px;
        padding-top: 22px;
        border-top: 1px solid #eef2f7;
    }

    .rm-page .rm-card-detail-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .rm-page .rm-card-detail .form-label {
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
    }

    .rm-page .rm-card-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .rm-page .rm-data-detail .rm-filter-panel {
        margin-bottom: 18px;
    }

    /* Custom Select2 Styling for RM page */
    .rm-page .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        height: 38px;
        padding: 5px 12px;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .rm-page .select2-container--default.select2-container--focus .select2-selection--single,
    .rm-page .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #14b8a6;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.2);
    }

    .rm-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1f2937;
        line-height: 26px;
        padding-left: 0;
        font-size: 0.875rem;
    }

    .rm-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 10px;
    }

    .rm-page .rm-filter-panel .select2-container--default .select2-selection--single {
        height: 42px;
        border-radius: 10px;
        border-color: #dbe3ee;
        padding: 7px 12px;
    }

    .rm-page .rm-filter-panel .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .rm-page .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af;
    }

    .select2-dropdown {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        z-index: 1060;
    }

    .select2-container--default .select2-search--dropdown {
        padding: 8px;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 7px 12px;
        font-size: 0.875rem;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #14b8a6;
        outline: none;
        box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.2);
    }

    .select2-container--default .select2-results__option {
        padding: 8px 12px;
        font-size: 0.875rem;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #14b8a6;
        color: #fff;
    }

    @media (max-width: 575.98px) {
        .rm-page .rm-hero-icon {
            width: 64px;
            height: 64px;
            font-size: 32px;
        }

        .rm-page .rm-process-card {
            min-height: auto;
        }
    }
</style>

<div class="page-content rm-page">
    <div class="container-fluid">

        {{-- PAGE TITLE --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Raw Material</h4>
                        <p class="text-muted mb-0 mt-1">
                            Pilih proses Raw Material yang akan dikerjakan.
                        </p>
                    </div>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.index') }}">RMPM</a>
                            </li>
                            <li class="breadcrumb-item active">RM</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- HERO --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card rm-hero">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="rm-hero-icon">
                                <i class="mdi mdi-flask-outline"></i>
                            </div>

                            <div class="ms-4">
                                <span class="rm-hero-label">RAW MATERIAL</span>
                                <h2 class="text-white mb-1">RM</h2>
                                <p class="text-white-50 mb-0">
                                    Penerimaan, sampling, dan analisa bahan baku.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PILIH PROSES --}}
        <div class="row mb-2">
            <div class="col-12">
                <div class="d-flex align-items-end justify-content-between flex-wrap gap-2">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Alur Kerja</span>
                        <h5 class="mb-0 mt-1 fw-bold">Pilih proses yang akan dikerjakan</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4" id="rmProcessRow">

            {{-- INPUT INCOMING --}}
            @if (auth()->user()?->hasPermission('rm-incoming-input'))
            <div class="col-xl-6 col-lg-6 col-md-6 rm-card-column" id="incomingCardColumn">
                <div class="card rm-process-card incoming h-100" id="incomingProcessCard">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="rm-step-badge" id="incomingCardBadge">Raw Material</span>

                                <div class="rm-process-icon">
                                    <i class="mdi mdi-truck-delivery-outline"></i>
                                </div>

                                <h4 class="text-dark mt-4 mb-2" id="incomingCardTitle">Input Incoming</h4>

                                <p class="text-muted mb-0" id="incomingCardSubtitle">
                                    Input identitas dan data kedatangan Raw Material.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="btn btn-light d-none"
                                id="btnCloseIncomingCard"
                                title="Tutup">
                                <i class="mdi mdi-close"></i>
                            </button>
                        </div>

                        <div class="rm-process-action" id="incomingOpenAction">
                            <button type="button" id="btnOpenIncomingCard" class="rm-process-btn">
                                Tambah Incoming
                                <i class="mdi mdi-arrow-right"></i>
                            </button>
                        </div>

                        {{-- FORM BENAR-BENAR ADA DI DALAM CARD INPUT INCOMING --}}
                        <div class="collapse rm-card-detail" id="incomingCardDetail">
                            <div class="rm-card-detail-header">
                                <div>
                                    <h5 class="fw-bold mb-1" id="incomingFormTitle">Tambah Incoming Raw Material</h5>
                                    <p class="text-muted small mb-0" id="incomingFormSubtitle">
                                        Lengkapi identitas kedatangan Raw Material.
                                    </p>
                                </div>
                            </div>

                            <form id="form">
                                <div class="row g-3">
                                    {{-- SECTION 1: DATA KEDATANGAN & KENDARAAN (VMS) --}}
                                    <div class="col-12">
                                        <div class="form-section-heading">
                                            <div>
                                                <strong><i class="mdi mdi-truck-delivery-outline text-primary me-1"></i> Data Kedatangan & Kendaraan (VMS)</strong>
                                                <small>
                                                    Masukkan No SPB untuk menarik otomatis Plat Nomor & Jam Kedatangan dari sistem VMS.
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_spb" class="form-label d-flex justify-content-between align-items-center">
                                            <span>
                                                No SPB <span class="text-danger">*</span>
                                            </span>
                                            <span id="vmsListStatusBadge" class="badge bg-secondary-subtle text-secondary" style="font-size: 11px;">
                                                Memuat VMS...
                                            </span>
                                        </label>
                                        <div class="vms-autosuggest" id="vmsSpbAutosuggest">
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="no_spb"
                                                    name="no_spb"
                                                    placeholder="Klik untuk pilih dari VMS atau ketik No SPB..."
                                                    autocomplete="off"
                                                    role="combobox"
                                                    aria-autocomplete="list"
                                                    aria-expanded="false"
                                                    aria-controls="vmsSpbSuggestionList">
                                                <button class="btn btn-outline-secondary" type="button" id="btnRefreshVmsList" title="Muat ulang daftar kendaraan VMS (WRM)">
                                                    <i class="mdi mdi-refresh"></i>
                                                </button>
                                                <button class="btn btn-outline-primary" type="button" id="btnTarikVms" title="Tarik data kendaraan dari VMS">
                                                    <i class="mdi mdi-cloud-sync-outline me-1"></i> Tarik VMS
                                                </button>
                                            </div>
                                            <div id="vmsSpbSuggestionList" class="vms-suggestion-panel d-none" role="listbox"></div>
                                        </div>
                                        <div id="vmsInfoFeedback" class="small mt-1" style="display:none;"></div>
                                        <small class="text-danger errorNoSPB"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_plat" class="form-label">
                                            No Plat <span class="text-danger">*</span>
                                            <span class="badge bg-soft-info text-info ms-1" style="font-size: 10px;">Auto VMS / Manual</span>
                                        </label>
                                        <input type="text" class="form-control" id="no_plat" name="no_plat" placeholder="Contoh: BE8254AUE">
                                        <small class="text-danger errorNoPlat"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="tanggal_kedatangan" class="form-label">
                                            Tanggal & Jam Kedatangan <span class="text-danger">*</span>
                                            <span class="badge bg-soft-info text-info ms-1" style="font-size: 10px;">Auto VMS / Manual</span>
                                        </label>
                                        <input
                                            type="datetime-local"
                                            class="form-control"
                                            id="tanggal_kedatangan"
                                            name="tanggal_kedatangan"
                                            value="{{ now()->format('Y-m-d\TH:i') }}">
                                        <small class="text-danger errorTanggalKedatangan"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_kontainer" class="form-label">
                                            Nomor Kontainer
                                        </label>
                                        <input type="text" class="form-control" id="no_kontainer" name="no_kontainer" placeholder="Contoh: MSKU1234567">
                                        <small class="text-danger errorNoKontainer"></small>
                                    </div>

                                    <div class="col-md-6" id="vmsExtraCol" style="display:none;">
                                        <label class="form-label text-muted">
                                            Info Referensi VMS
                                        </label>
                                        <div class="p-2 border rounded bg-light small" id="vmsExtraInfo">
                                            -
                                        </div>
                                    </div>

                                    {{-- SECTION 2: DATA MATERIAL & SPESIFIKASI --}}
                                    <div class="col-12 mt-3">
                                        <div class="form-section-heading">
                                            <div>
                                                <strong><i class="mdi mdi-cube-outline text-primary me-1"></i> Data Material & Spesifikasi</strong>
                                                <small>
                                                    Identitas jenis bahan, supplier pabrikan, jumlah kuantitas, dan lot batch.
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jenis" class="form-label">
                                            Jenis Bahan <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select select2-jenis" name="jenis" id="jenis" style="width:100%;">
                                            <option value="">-- Cari / Pilih Jenis Bahan --</option>
                                            @if(isset($masterJenisBahans) && $masterJenisBahans->count() > 0)
                                            @foreach($masterJenisBahans as $jb)
                                            <option value="{{ $jb->nama }}" data-id="{{ $jb->id }}">{{ $jb->nama }}</option>
                                            @endforeach
                                            @else
                                            <option value="Gula Tebu">Gula Tebu</option>
                                            <option value="Gula Kelapa">Gula Kelapa</option>
                                            <option value="Gula">Gula</option>
                                            <option value="Garam">Garam</option>
                                            @endif
                                        </select>
                                        <small class="text-danger errorJenis"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="supplier" class="form-label">
                                            Supplier / Manufactur <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select select2-supplier" id="supplier" name="supplier" style="width:100%;">
                                            <option value="">-- Cari / Pilih Supplier (Ketik Nama) --</option>
                                            @if(isset($masterSuppliers) && $masterSuppliers->count() > 0)
                                            @foreach($masterSuppliers as $sup)
                                            <option value="{{ $sup->nama_supplier }}" data-id="{{ $sup->id }}">{{ $sup->nama_supplier }}</option>
                                            @endforeach
                                            @else
                                            <option value="SUMBER SARI MANIS">SUMBER SARI MANIS</option>
                                            <option value="SUMBER BERKAH AGUNG CV">SUMBER BERKAH AGUNG CV</option>
                                            <option value="CAKRAWALA PASIR GANCLENG">CAKRAWALA PASIR GANCLENG</option>
                                            <option value="SLAMET SUMBER SEJAHTERA, PT">SLAMET SUMBER SEJAHTERA, PT</option>
                                            <option value="PT KARUNIA TIRTO MULYO">PT KARUNIA TIRTO MULYO</option>
                                            <option value="PT CAHAYA MAKMUR SUMARDI">PT CAHAYA MAKMUR SUMARDI</option>
                                            <option value="PERTIWI JAYA, CV">PERTIWI JAYA, CV</option>
                                            <option value="LANGSUNG SUGIH BERKAH">LANGSUNG SUGIH BERKAH</option>
                                            @endif
                                        </select>
                                        <small class="text-danger errorSupplier"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="asal_bahan" class="form-label">
                                            Asal Bahan <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select select2-asal" id="asal_bahan" name="asal_bahan" style="width:100%;">
                                            <option value="">-- Cari / Pilih Asal Bahan --</option>
                                            @if(isset($masterAsalBahans) && $masterAsalBahans->count() > 0)
                                            @foreach($masterAsalBahans as $ab)
                                            <option value="{{ $ab->asal_bahan }}">{{ $ab->asal_bahan }}</option>
                                            @endforeach
                                            @else
                                            <option value="TULUNGAGUNG">TULUNGAGUNG</option>
                                            <option value="SUKABUMI">SUKABUMI</option>
                                            <option value="PURWOKERTO">PURWOKERTO</option>
                                            <option value="LAMPUNG">LAMPUNG</option>
                                            <option value="KUDUS">KUDUS</option>
                                            <option value="PANGANDARAN">PANGANDARAN</option>
                                            @endif
                                        </select>
                                        <small class="text-danger errorAsalBahan"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="jumlah_kedatangan" class="form-label">
                                            Jumlah Kedatangan (kg) <span class="text-danger">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            class="form-control"
                                            id="jumlah_kedatangan"
                                            name="jumlah_kedatangan"
                                            placeholder="Dalam kilogram">
                                        <small class="text-danger errorJumlahKedatangan"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="lot_batch" class="form-label">
                                            Lot / Batch <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="lot_batch" name="lot_batch">
                                        <small class="text-danger errorLotBatch"></small>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="exp_date" class="form-label">
                                            Exp. Date
                                        </label>
                                        <input type="date" class="form-control" id="exp_date" name="exp_date">
                                        <small class="text-danger errorExpDate"></small>
                                    </div>
                                </div>

                                <div class="rm-card-actions">
                                    <button type="button" class="btn btn-light px-4" id="btnCancelIncomingCard">
                                        Batal
                                    </button>

                                    <button type="submit" class="btn btn-primary px-4" id="save">
                                        <i class="mdi mdi-content-save-outline me-1"></i>
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- DATA RAW MATERIAL --}}
            <div class="{{ auth()->user()?->hasPermission('rm-incoming-input') ? 'col-xl-6 col-lg-6 col-md-6' : 'col-12' }} rm-card-column" id="dataCardColumn">
                <div class="card rm-process-card analysis h-100" id="dataProcessCard">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="rm-step-badge">Raw Material</span>

                                <div class="rm-process-icon">
                                    <i class="mdi mdi-format-list-bulleted-square"></i>
                                </div>

                                <h4 class="text-dark mt-4 mb-2">Data Raw Material</h4>

                                <p class="text-muted mb-0">
                                    Lihat seluruh data incoming Raw Material dan lanjutkan proses yang sudah ada.
                                </p>
                            </div>

                            <button
                                type="button"
                                class="btn btn-light d-none"
                                id="btnCloseDataCard"
                                title="Tutup">
                                <i class="mdi mdi-close"></i>
                            </button>
                        </div>

                        <div class="rm-process-action" id="dataOpenAction">
                            <button type="button" id="btnOpenDataCard" class="rm-process-btn">
                                Lihat Data Raw Material
                                <i class="mdi mdi-arrow-right"></i>
                            </button>
                        </div>

                        {{-- TABEL BENAR-BENAR ADA DI DALAM CARD DATA RAW MATERIAL --}}
                        <div class="collapse rm-card-detail rm-data-detail" id="dataCardDetail">
                            <div class="rm-card-detail-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div>
                                    <h5 class="fw-bold mb-1">Daftar Raw Material</h5>
                                    <p class="text-muted small mb-0">
                                        Pilih data melalui tombol Lihat untuk analisa, atau tombol Export untuk dokumen kalkulasi.
                                    </p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @if (auth()->user() && in_array(strtolower(trim((string) auth()->user()->role)), ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept'], true))
                                    <button type="button" id="btnBulkApproveSpv" class="btn btn-primary btn-sm" title="Approve sekaligus data RM lama yang sudah punya disposisi (TTD Backdate)">
                                        <i class="mdi mdi-check-decagram me-1"></i> Approval Data Lama (Backdate)
                                    </button>
                                    @endif
                                    <a href="{{ route('doc-rm.index', ['from' => 'rm']) }}" class="btn btn-success btn-sm">
                                        <i class="ri-file-excel-2-line me-1"></i> Form Dokumen Kalkulasi RM
                                    </a>
                                </div>
                            </div>

                            <div class="rm-filter-panel">
                                <div class="row g-3 align-items-end">
                                    <div class="col-12 col-sm-6 col-lg-2">
                                        <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                                        <input type="date" id="start_date" class="form-control">
                                    </div>

                                    <div class="col-12 col-sm-6 col-lg-2">
                                        <label for="end_date" class="form-label fw-semibold">Tanggal Akhir</label>
                                        <input type="date" id="end_date" class="form-control">
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3">
                                        <label for="filter_jenis" class="form-label fw-semibold">Jenis</label>
                                        <select id="filter_jenis" class="form-select" style="width: 100%;">
                                            <option value="">-- Semua --</option>
                                            @foreach($filterJenisList ?? [] as $fj)
                                            <option value="{{ $fj }}">{{ $fj }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-2">
                                        <label for="filter_status" class="form-label fw-semibold">Status Analisa</label>
                                        <select id="filter_status" class="form-select">
                                            <option value="">-- Semua --</option>
                                            <option value="draft">Draft</option>
                                            <option value="final">Final (Selesai)</option>
                                            <option value="proses">Proses</option>
                                        </select>
                                    </div>

                                    <div class="col-8 col-lg-2">
                                        <button type="button" id="btnFilter" class="btn btn-primary w-100">
                                            <i class="mdi mdi-filter-variant me-1"></i> Filter
                                        </button>
                                    </div>

                                    <div class="col-4 col-lg-1">
                                        <button type="button" id="btnReset" class="btn btn-light w-100" title="Reset Filter">
                                            <i class="mdi mdi-refresh"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="rm-table-wrap">
                                <div class="table-responsive">
                                    <table id="datatable" class="table nowrap align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Aksi</th>
                                                <th>No SPB</th>
                                                <th>Jenis</th>
                                                <th>Supplier</th>
                                                <th>Tanggal Kedatangan</th>
                                                <th>Asal Bahan</th>
                                                <th>Jumlah Kedatangan</th>
                                                <th>Selesai Analisa</th>
                                                <th>Disposisi</th>
                                                <th>QR Code</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<!-- QR modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-sm">
            <div class="modal-header bg-light py-2">
                <h6 class="modal-title" id="qrModalLabel">QR Code</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-3" id="qrPrintArea">
                <div id="qrImageArea">
                    {{-- QR diinjeksi via JS --}}
                </div>
                <div class="mt-2 small text-muted" id="qrLabelText"></div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
                <button onclick="printQR('qrPrintArea')" class="btn btn-sm btn-primary">
                    <span class="mdi mdi-printer"></span> Cetak
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
        printWindow.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Print QR</title><style>@page{size:75mm 100mm;margin:0;}*{margin:0;padding:0;box-sizing:border-box;}html,body{width:75mm;height:100mm;margin:0 auto;font-family:Arial,sans-serif;background:white;-webkit-print-color-adjust:exact;print-color-adjust:exact;}.container{width:75mm;height:100mm;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:4mm;}.qr-image{width:58mm;height:58mm;display:block;flex-shrink:0;}.qr-label{font-size:8pt;color:#000;word-wrap:break-word;line-height:1.4;margin-top:3mm;width:100%;overflow:hidden;}@media print{html,body{width:75mm;height:100mm;overflow:hidden;}}</style></head><body><div class="container"><img src="${qrImage.src}" alt="QR" class="qr-image"><div class="qr-label"><strong>${qrLabel ? qrLabel.textContent.trim() : ''}</strong></div></div></body></html>`);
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
        canvas.width = 302;
        canvas.height = 378;
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            const qrSize = 220,
                qrX = (canvas.width - qrSize) / 2,
                qrY = (canvas.height - qrSize) / 2 - 15;
            ctx.drawImage(img, qrX, qrY, qrSize, qrSize);
            ctx.fillStyle = 'black';
            ctx.font = 'bold 11px Arial';
            ctx.textAlign = 'center';
            const labelText = qrLabel ? qrLabel.textContent.trim() : '';
            const maxWidth = 270,
                lineHeight = 15,
                words = labelText.split('/');
            let line = '',
                y = qrY + qrSize + 20;
            words.forEach((word, index) => {
                if (index > 0) line += '/';
                const testLine = line + word;
                if (ctx.measureText(testLine).width > maxWidth && index > 0) {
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
                        files: [new File([blob], 'qr.png', {
                            type: 'image/png'
                        })]
                    })) {
                    navigator.share({
                        files: [new File([blob], 'qr-code.png', {
                            type: 'image/png'
                        })],
                        title: 'Print QR Code'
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
                text: 'Gagal memuat QR code'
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

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: false,
            deferRender: true,
            ajax: {
                url: "{{ route('rmpm.rm') }}",

                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.jenis = $('#filter_jenis').val();
                    d.status = $('#filter_status').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'no_spb',
                    name: 'no_spb'
                },
                {
                    data: 'jenis',
                    name: 'jenis'
                },
                {
                    data: 'supplier',
                    name: 'supplier'
                },
                {
                    data: 'tanggal_kedatangan',
                    name: 'tanggal_kedatangan',
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            return row.tanggal_kedatangan_sort || '';
                        }
                        return data;
                    }
                },
                {
                    data: 'asal_bahan',
                    name: 'asal_bahan'
                },
                {
                    data: 'jumlah_kedatangan',
                    name: 'jumlah_kedatangan'
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false
                },
                {
                    // Kolom Disposisi — tracking & detail disposisi per tahap analisa
                    data: 'disposisi_tracking',
                    name: 'disposisi_tracking',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'qr_code',
                    name: 'qr_code',
                    orderable: false,
                    searchable: false
                },
            ]
        });

        // Inisialisasi Select2 pada dropdown form incoming
        function initSelect2Fields() {
            if (!$('#jenis').hasClass('select2-hidden-accessible')) {
                $('#jenis').select2({
                    placeholder: '-- Cari / Pilih Jenis Bahan --',
                    allowClear: true,
                    width: '100%'
                });
            }

            if (!$('#supplier').hasClass('select2-hidden-accessible')) {
                $('#supplier').select2({
                    placeholder: '-- Cari / Pilih Supplier (Ketik Nama) --',
                    allowClear: true,
                    width: '100%'
                });
            }

            if (!$('#asal_bahan').hasClass('select2-hidden-accessible')) {
                $('#asal_bahan').select2({
                    placeholder: '-- Cari / Pilih Asal Bahan --',
                    allowClear: true,
                    width: '100%'
                });
            }

            if (!$('#filter_jenis').hasClass('select2-hidden-accessible')) {
                $('#filter_jenis').select2({
                    placeholder: '-- Semua --',
                    allowClear: true,
                    width: '100%'
                });
            }
        }
        initSelect2Fields();

        let editingIdentitasId = null;
        let pendingEditSupplier = null;
        let pendingEditAsalBahan = null;
        let returnToDataCardOnClose = false;

        function setIncomingFormMode(isEditMode, noSpb = '') {
            if (isEditMode) {
                $('#incomingCardBadge').text('Edit Data RM');
                $('#incomingCardTitle').text('Edit Identitas Raw Material');
                $('#incomingCardSubtitle').text(noSpb ? `Perbarui data kedatangan untuk No SPB: ${noSpb}` : 'Perbarui identitas dan data kedatangan Raw Material.');
                $('#incomingFormTitle').text('Edit Identitas Raw Material');
                $('#incomingFormSubtitle').text(noSpb ? `Mengubah identitas SPB ${noSpb} (termasuk tanggal & jam kedatangan).` : 'Perbarui data identitas Raw Material.');
                $('#save').html('<i class="mdi mdi-content-save-edit-outline me-1"></i> Simpan Perubahan');
            } else {
                $('#incomingCardBadge').text('Raw Material');
                $('#incomingCardTitle').text('Input Incoming');
                $('#incomingCardSubtitle').text('Input identitas dan data kedatangan Raw Material.');
                $('#incomingFormTitle').text('Tambah Incoming Raw Material');
                $('#incomingFormSubtitle').text('Lengkapi identitas kedatangan Raw Material.');
                $('#save').html('<i class="mdi mdi-content-save-outline me-1"></i> Simpan');
            }
        }

        // INPUT INCOMING: card melebar dan form tampil di dalam card.
        function openIncomingCard(isEditMode = false) {
            const detailElement = document.getElementById('incomingCardDetail');
            const detailCollapse = bootstrap.Collapse.getOrCreateInstance(detailElement, {
                toggle: false
            });

            if (!isEditMode) {
                editingIdentitasId = null;
                pendingEditSupplier = null;
                pendingEditAsalBahan = null;
                returnToDataCardOnClose = false;
            }
            setIncomingFormMode(isEditMode);

            $('#form').trigger('reset');
            if (typeof closeVmsSuggestionsRm === 'function') closeVmsSuggestionsRm();
            pendingVmsVendor = null;
            lastVmsAutoJenis = '';
            lastVmsAutoSupplier = '';
            if (!isEditMode) {
                $('#jenis').val('').trigger('change');
                $('#supplier').val('').trigger('change');
                $('#asal_bahan').val('').trigger('change');
                $('#exp_date').val('');
                $('#tanggal_kedatangan').val("{{ now()->format('Y-m-d\TH:i') }}");
            }
            $('#vmsInfoFeedback').hide().empty();
            $('#vmsExtraCol').hide();
            $('#vmsExtraInfo').empty();
            if (!isEditMode) {
                loadVmsVehicleListRm();
            }
            $('.form-control, .form-select').removeClass('is-invalid');
            $('.text-danger').html('');

            const dataDetailEl = document.getElementById('dataCardDetail');
            if (dataDetailEl) {
                bootstrap.Collapse.getOrCreateInstance(dataDetailEl, { toggle: false }).hide();
            }
            $('#dataProcessCard').removeClass('is-expanded');
            $('#btnCloseDataCard').addClass('d-none');
            $('#dataOpenAction').removeClass('d-none');
            $('#dataCardColumn')
                .removeClass('col-12')
                .addClass('col-xl-6 col-lg-6 col-md-6');

            $('#incomingCardColumn')
                .removeClass('col-xl-6 col-lg-6 col-md-6 is-hidden')
                .addClass('col-12');

            $('#incomingProcessCard').addClass('is-expanded');
            $('#dataCardColumn').addClass('is-hidden');
            $('#incomingOpenAction').addClass('d-none');
            $('#btnCloseIncomingCard').removeClass('d-none');

            detailCollapse.show();

            setTimeout(function() {
                initSelect2Fields();
                document.getElementById('incomingProcessCard').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 160);
        }

        function closeIncomingCard() {
            const shouldReturnToDataCard = returnToDataCardOnClose;
            editingIdentitasId = null;
            pendingEditSupplier = null;
            pendingEditAsalBahan = null;
            returnToDataCardOnClose = false;
            setIncomingFormMode(false);

            const detailElement = document.getElementById('incomingCardDetail');
            const detailCollapse = bootstrap.Collapse.getOrCreateInstance(detailElement, {
                toggle: false
            });

            detailCollapse.hide();

            $('#incomingCardColumn')
                .removeClass('col-12')
                .addClass('col-xl-6 col-lg-6 col-md-6');

            $('#incomingProcessCard').removeClass('is-expanded');
            $('#dataCardColumn').removeClass('is-hidden');
            $('#incomingOpenAction').removeClass('d-none');
            $('#btnCloseIncomingCard').addClass('d-none');
            $('#vmsInfoFeedback').hide().empty();
            $('#vmsExtraCol').hide();
            $('#vmsExtraInfo').empty();

            if (shouldReturnToDataCard) {
                openDataCard();
            }
        }

        $('#btnOpenIncomingCard').on('click', function() {
            openIncomingCard(false);
        });
        $('#btnCloseIncomingCard, #btnCancelIncomingCard').on('click', closeIncomingCard);

        // DATA RAW MATERIAL: card melebar dan tabel tampil di dalam card.
        function openDataCard() {
            const detailElement = document.getElementById('dataCardDetail');
            const detailCollapse = bootstrap.Collapse.getOrCreateInstance(detailElement, {
                toggle: false
            });

            $('#dataCardColumn')
                .removeClass('col-xl-6 col-lg-6 col-md-6')
                .addClass('col-12');

            $('#dataProcessCard').addClass('is-expanded');
            $('#incomingCardColumn').addClass('is-hidden');
            $('#dataOpenAction').addClass('d-none');
            $('#btnCloseDataCard').removeClass('d-none');

            detailCollapse.show();

            setTimeout(function() {
                table.columns.adjust().draw(false);

                document.getElementById('dataProcessCard').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 200);
        }

        function closeDataCard() {
            const detailElement = document.getElementById('dataCardDetail');
            const detailCollapse = bootstrap.Collapse.getOrCreateInstance(detailElement, {
                toggle: false
            });

            detailCollapse.hide();

            $('#dataCardColumn')
                .removeClass('col-12')
                .addClass('col-xl-6 col-lg-6 col-md-6');

            $('#dataProcessCard').removeClass('is-expanded');
            $('#incomingCardColumn').removeClass('is-hidden');
            $('#dataOpenAction').removeClass('d-none');
            $('#btnCloseDataCard').addClass('d-none');

            // Bersihkan query param open dari URL tanpa refresh
            if (window.history.replaceState) {
                const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
                window.history.replaceState({
                    path: cleanUrl
                }, '', cleanUrl);
            }
        }

        $('#btnOpenDataCard').on('click', openDataCard);
        $('#btnCloseDataCard').on('click', closeDataCard);

        function saveRmFilterState() {
            try {
                sessionStorage.setItem('rm_data_filters', JSON.stringify({
                    start_date: $('#start_date').val() || '',
                    end_date: $('#end_date').val() || '',
                    jenis: $('#filter_jenis').val() || '',
                    status: $('#filter_status').val() || ''
                }));
            } catch (e) {}
        }

        function restoreRmFilterState() {
            try {
                const raw = sessionStorage.getItem('rm_data_filters');
                if (!raw) return false;
                const f = JSON.parse(raw);
                let hasAny = false;
                if (f.start_date) { $('#start_date').val(f.start_date); hasAny = true; }
                if (f.end_date) { $('#end_date').val(f.end_date); hasAny = true; }
                if (f.jenis) { $('#filter_jenis').val(f.jenis).trigger('change'); hasAny = true; }
                if (f.status) { $('#filter_status').val(f.status); hasAny = true; }
                return hasAny;
            } catch (e) {
                return false;
            }
        }

        // Auto buka tabel Data Raw Material jika diarahkan kembali dari Detail Identitas / Ekspor (?open=data)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('open') === 'data' || urlParams.get('tab') === 'data' || window.location.hash === '#data' || window.location.hash === '#dataCardDetail') {
            const restored = restoreRmFilterState();
            openDataCard();
            if (restored) {
                setTimeout(function() { table.ajax.reload(); }, 150);
            }
        }

        $('#dataCardDetail').on('shown.bs.collapse', function() {
            initSelect2Fields();
            table.columns.adjust().draw(false);
        });

        $('#btnFilter').click(function() {
            saveRmFilterState();
            table.ajax.reload();
        });

        $('#filter_status').on('change', function() {
            saveRmFilterState();
            table.ajax.reload();
        });

        $('#btnReset').on('click', function() {
            try { sessionStorage.removeItem('rm_data_filters'); } catch (e) {}
        });

        $('#btnReset').click(function() {
            $('#start_date').val('');
            $('#end_date').val('');
            $('#filter_jenis').val('').trigger('change.select2');
            $('#filter_status').val('');
            table.ajax.reload();
        });

        $('#start_date, #end_date').on('keypress', function(e) {
            if (e.which == 13) table.ajax.reload();
        });

        $('body').on('click', '#btnQRCode', function() {
            let id = $(this).data('id');
            $('#qrModalLabel').html("QR Code - RMPM #" + id);
            $('#qrImageArea').html('<div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>');
            $('#qrLabelText').html('Memuat QR Code...');
            $('#qrModal').modal('show');
            $.ajax({
                url: "{{ route('rmpm.qrcode', '') }}/" + id,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#qrImageArea').html('<img src="data:image/png;base64,' + response.qrCode + '" alt="QR Code" style="max-width: 300px;">');
                        $('#qrLabelText').html('<strong>' + response.label + '</strong>');
                    } else {
                        $('#qrImageArea').html('<p class="text-danger">Gagal memuat QR Code</p>');
                        $('#qrLabelText').html('');
                    }
                },
                error: function() {
                    $('#qrImageArea').html('<p class="text-danger">Terjadi kesalahan saat memuat QR Code</p>');
                    $('#qrLabelText').html('');
                }
            });
        });

        $('body').on('click', '#btnBulkApproveSpv', function() {
            Swal.fire({
                title: 'Approval Data Lama (TTD Backdate)',
                html: `
                    <p class="text-muted small mb-3">Menyetujui sekaligus seluruh data RM lama yang sudah memiliki <strong>Disposisi Final</strong> tetapi belum di-Approve SPV, sehingga TTD SPV langsung muncul di laporan.</p>
                    <div class="row g-2 text-start mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold mb-1">Dari Tanggal (Opsional)</label>
                            <input type="date" id="bulkApproveStart" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold mb-1">Sampai Tanggal (Opsional)</label>
                            <input type="date" id="bulkApproveEnd" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-check text-start">
                        <input class="form-check-input" type="checkbox" id="bulkUseDisposisiDate" checked>
                        <label class="form-check-label small" for="bulkUseDisposisiDate">
                            Gunakan tanggal disposisi masing-masing data (Backdate)
                        </label>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#405189',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="mdi mdi-check-decagram me-1"></i> Proses Approval',
                cancelButtonText: 'Batal',
                preConfirm: () => ({
                    start_date: document.getElementById('bulkApproveStart').value,
                    end_date: document.getElementById('bulkApproveEnd').value,
                    use_disposisi_date: document.getElementById('bulkUseDisposisiDate').checked ? 1 : 0,
                })
            }).then(function(result) {
                if (!result.isConfirmed) return;

                Swal.fire({ title: 'Memproses Approval...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                $.post("{{ route('rmpm.rm.bulk-approve-spv') }}", {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    start_date: result.value.start_date,
                    end_date: result.value.end_date,
                    use_disposisi_date: result.value.use_disposisi_date
                }).done(function(res) {
                    Swal.fire({
                        icon: res.status === 'info' ? 'info' : 'success',
                        title: res.status === 'info' ? 'Info' : 'Berhasil!',
                        text: res.message
                    });
                    table.ajax.reload(null, false);
                }).fail(function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message || 'Gagal memproses Approval Backdate.'
                    });
                });
            });
        });

        $('body').on('click', '.btnApproveSpv', function() {
            let id = $(this).data('id');
            let spb = $(this).data('spb') || ('#' + id);

            Swal.fire({
                title: 'Approve / Verifikasi SPV?',
                text: 'Konfirmasi bahwa hasil analisis & disposisi untuk SPB "' + spb + '" sudah sesuai. Tanda tangan Anda akan ditampilkan di kolom "Dicek oleh" pada dokumen laporan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#405189',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="mdi mdi-check-decagram me-1"></i> Ya, Approve',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: "{{ url('/rmpm/rm') }}/" + id + "/approve-spv",
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Data RM berhasil diverifikasi.',
                            timer: 1800,
                            showConfirmButton: false
                        });
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message || 'Gagal melakukan Approval SPV.'
                        });
                    }
                });
            });
        });

        $('body').on('click', '.btnDelete', function() {
            let id = $(this).data('id');
            let spb = $(this).data('spb') || ('#' + id);

            Swal.fire({
                title: 'Hapus Data Raw Material?',
                text: 'Data SPB: "' + spb + '" akan dihapus permanen beserta seluruh riwayat sampling dan analisa terkait.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="mdi mdi-delete me-1"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Menghapus data...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: "{{ route('rmpm.destroy', '') }}/" + id,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message || 'Data Raw Material berhasil dihapus.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Tidak dapat dihapus',
                                    text: response.message || 'Terjadi kesalahan saat menghapus data.'
                                });
                            }
                        },
                        error: function(xhr) {
                            let errMsg = 'Terjadi kesalahan pada server saat menghapus data.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errMsg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Tidak dapat dihapus',
                                text: errMsg
                            });
                        }
                    });
                }
            });
        });

        // ── INTEGRASI VMS (Vehicle Management System) ──
        let vmsVehicleMapRm = {};
        let vmsVehicleListRm = [];
        let vmsCurrentResultsRm = [];
        let vmsActiveIndexRm = -1;
        let vmsListLoadingRm = false;
        let vmsJustSelectedRm = false;
        let pendingVmsVendor = null;
        let lastVmsAutoJenis = '';
        let lastVmsAutoSupplier = '';
        let asalBahanRequestSeq = 0;

        function escapeHtmlVms(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function closeVmsSuggestionsRm() {
            $('#vmsSpbSuggestionList').addClass('d-none').empty();
            $('#no_spb').attr('aria-expanded', 'false');
            vmsActiveIndexRm = -1;
        }

        function renderVmsSuggestionsRm(filterQuery = '') {
            const $panel = $('#vmsSpbSuggestionList');
            const keyword = String(filterQuery ?? '').trim().toLowerCase();

            if (vmsListLoadingRm && vmsVehicleListRm.length === 0) {
                $panel.html(`
                        <div class="vms-suggestion-empty">
                            <span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>
                            Memuat antrian VMS (Area WRM)...
                        </div>
                    `).removeClass('d-none');
                $('#no_spb').attr('aria-expanded', 'true');
                return;
            }

            const filtered = keyword === '' ?
                vmsVehicleListRm :
                vmsVehicleListRm.filter(item => {
                    const haystack = `${item.no_spb || ''} ${item.no_pol || ''} ${item.vendor || ''} ${item.jenis_bahan || ''}`.toLowerCase();
                    return haystack.includes(keyword);
                });

            vmsCurrentResultsRm = filtered.slice(0, 20);
            vmsActiveIndexRm = -1;

            if (vmsCurrentResultsRm.length === 0) {
                const emptyText = keyword !== '' ?
                    `SPB "<strong>${escapeHtmlVms(filterQuery)}</strong>" tidak ada di daftar WRM aktif. Ketik manual atau klik <strong>Tarik VMS</strong>.` :
                    'Belum ada antrian kendaraan di VMS (Area WRM). Anda dapat mengisi No SPB manual.';
                $panel.html(`<div class="vms-suggestion-empty"><i class="mdi mdi-information-outline me-1"></i> ${emptyText}</div>`)
                    .removeClass('d-none');
                $('#no_spb').attr('aria-expanded', 'true');
                return;
            }

            const itemsHtml = vmsCurrentResultsRm.map((item, idx) => {
                const jamShort = item.jam_kedatangan ? item.jam_kedatangan.substring(0, 16) : '-';
                const qtyTxt = (item.qty !== null && item.qty !== undefined && item.qty !== '') ?
                    ` &bull; Qty: ${Number(item.qty).toLocaleString('id-ID')}` :
                    '';
                return `
                        <button type="button" class="vms-suggestion-item" data-index="${idx}" role="option">
                            <span class="vms-suggestion-main">
                                <span class="vms-suggestion-spb">${escapeHtmlVms(item.no_spb)}</span>
                                <span class="vms-suggestion-meta">
                                    ${escapeHtmlVms(item.vendor || '-')} &bull; ${escapeHtmlVms(item.jenis_bahan || '-')} &bull; ${escapeHtmlVms(jamShort)}${qtyTxt}
                                </span>
                            </span>
                            <span class="vms-suggestion-plate">${escapeHtmlVms(item.no_pol || '-')}</span>
                        </button>
                    `;
            }).join('');

            $panel.html(`
                    ${itemsHtml}
                    <div class="vms-suggestion-hint">
                        Menampilkan ${vmsCurrentResultsRm.length} data VMS (Area WRM). Klik untuk langsung mengisi form.
                    </div>
                `).removeClass('d-none');
            $('#no_spb').attr('aria-expanded', 'true');
        }

        function updateVmsActiveItemRm() {
            const $items = $('#vmsSpbSuggestionList .vms-suggestion-item');
            $items.each(function(idx) {
                $(this).toggleClass('is-active', idx === vmsActiveIndexRm);
            });
            if (vmsActiveIndexRm >= 0 && $items.eq(vmsActiveIndexRm).length) {
                $items.eq(vmsActiveIndexRm)[0].scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        const VMS_JENIS_ALIASES = {
            'GULA PASIR': 'GULA RAFINASI',
            'GARAM': 'GARAM HALUS'
        };

        function normalizeVmsJenis(val) {
            return String(val ?? '')
                .trim()
                .replace(/\s+/g, ' ')
                .toUpperCase();
        }

        function normalizeVmsVendor(val) {
            return String(val ?? '')
                .trim()
                .replace(/^\d+\s*-\s*/, '')
                .replace(/[,\.\s]+$/g, '')
                .replace(/^(PT|CV|UD|PD)\.?\s+/i, '')
                .replace(/[,\.\s]+(PT|CV|UD|PD|TBK)\.?$/i, '')
                .replace(/[^a-zA-Z0-9\s]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim()
                .toUpperCase();
        }

        function matchAndSelectVmsJenis(rawJenis, allowOverwrite = false) {
            if (!rawJenis) return false;
            const currentVal = ($('#jenis').val() || '').trim();
            if (!allowOverwrite && currentVal && currentVal !== lastVmsAutoJenis) {
                return false;
            }

            const rawNorm = normalizeVmsJenis(rawJenis);
            const aliasNorm = VMS_JENIS_ALIASES[rawNorm] || null;
            const options = $('#jenis option').toArray().filter(o => o.value);

            let matchedOpt = options.find(o => normalizeVmsJenis(o.value) === rawNorm);
            if (!matchedOpt && aliasNorm) {
                matchedOpt = options.find(o => normalizeVmsJenis(o.value) === aliasNorm);
            }
            if (!matchedOpt) {
                const fuzzyMatches = options.filter(o => {
                    const oNorm = normalizeVmsJenis(o.value);
                    return oNorm.includes(rawNorm) || rawNorm.includes(oNorm);
                });
                if (fuzzyMatches.length === 1) {
                    matchedOpt = fuzzyMatches[0];
                }
            }

            if (!matchedOpt) return false;

            const nextVal = matchedOpt.value;
            lastVmsAutoJenis = nextVal;
            if (currentVal !== nextVal) {
                $('#jenis').val(nextVal).trigger('change');
                $('#jenis').next('.select2-container').find('.select2-selection--single').addClass('vms-highlight');
                setTimeout(() => $('#jenis').next('.select2-container').find('.select2-selection--single').removeClass('vms-highlight'), 2000);
                return true;
            }
            return false;
        }

        function matchAndSelectVmsSupplier(rawVendor, allowOverwrite = false) {
            if (!rawVendor) return false;
            const currentVal = ($('#supplier').val() || '').trim();
            if (!allowOverwrite && currentVal && currentVal !== lastVmsAutoSupplier) {
                return false;
            }

            const rawUpper = String(rawVendor).trim().replace(/[,\.\s]+$/g, '').toUpperCase();
            const rawNorm = normalizeVmsVendor(rawVendor);
            const options = $('#supplier option').toArray().filter(o => o.value);

            let matchedOpt = options.find(o => String(o.value).trim().replace(/[,\.\s]+$/g, '').toUpperCase() === rawUpper);
            if (!matchedOpt && rawNorm) {
                matchedOpt = options.find(o => normalizeVmsVendor(o.value) === rawNorm);
            }
            if (!matchedOpt && rawNorm) {
                const fuzzyMatches = options.filter(o => {
                    const oNorm = normalizeVmsVendor(o.value);
                    return oNorm && (oNorm.includes(rawNorm) || rawNorm.includes(oNorm));
                });
                if (fuzzyMatches.length === 1) {
                    matchedOpt = fuzzyMatches[0];
                }
            }

            if (!matchedOpt) return false;

            const nextVal = matchedOpt.value;
            lastVmsAutoSupplier = nextVal;
            if (currentVal !== nextVal) {
                $('#supplier').val(nextVal).trigger('change');
                $('#supplier').next('.select2-container').find('.select2-selection--single').addClass('vms-highlight');
                setTimeout(() => $('#supplier').next('.select2-container').find('.select2-selection--single').removeClass('vms-highlight'), 2000);
            }
            return true;
        }

        function applyVmsDataToFormRm(d, fallbackSpb = '', isExplicitSelect = false) {
            const spb = d.no_spb || fallbackSpb;
            if (spb && $('#no_spb').val().trim() !== spb) {
                $('#no_spb').val(spb).addClass('vms-highlight');
            }

            // Saat ganti/pilih SPB baru (bukan mode Edit), kosongkan dulu field dari SPB sebelumnya
            // agar data yang tidak ketarik otomatis dari VMS tidak tertinggal dari SPB lama.
            if (!editingIdentitasId) {
                $('#no_plat').val('');
                $('#no_kontainer').val('');
                $('#tanggal_kedatangan').val("{{ now()->format('Y-m-d\TH:i') }}");
                $('#jumlah_kedatangan').val('');
                $('#lot_batch').val('');
                $('#exp_date').val('');
                pendingVmsVendor = null;
                lastVmsAutoJenis = '';
                lastVmsAutoSupplier = '';
                $('#vmsExtraInfo').empty();
                $('#vmsExtraCol').hide();
            }

            if (d.no_pol) {
                $('#no_plat').val(d.no_pol).addClass('vms-highlight');
            }
            if (d.jam_kedatangan) {
                // Format: "2026-11-30 08:56:50" -> "2026-11-30T08:56"
                const dtFormatted = d.jam_kedatangan.replace(' ', 'T').substring(0, 16);
                $('#tanggal_kedatangan').val(dtFormatted).addClass('vms-highlight');
            }
            if (d.qty !== null && d.qty !== undefined && d.qty !== '') {
                const numQty = parseFloat(d.qty);
                if (!isNaN(numQty) && numQty > 0) {
                    $('#jumlah_kedatangan').val(numQty).addClass('vms-highlight');
                }
            }

            pendingVmsVendor = d.vendor || null;
            const prevJenis = ($('#jenis').val() || '').trim();
            const jenisMatched = d.jenis_bahan ? matchAndSelectVmsJenis(d.jenis_bahan, true) : false;

            if (!jenisMatched) {
                if (!editingIdentitasId && prevJenis) {
                    // Jenis baru tidak cocok/kosong -> reset Jenis, Supplier, dan Asal Bahan (cascade change)
                    $('#jenis').val('').trigger('change');
                } else {
                    if (!editingIdentitasId) {
                        $('#supplier').val('').trigger('change');
                        $('#asal_bahan').val('').trigger('change');
                    }
                    if (pendingVmsVendor) {
                        const vendorToApply = pendingVmsVendor;
                        pendingVmsVendor = null;
                        matchAndSelectVmsSupplier(vendorToApply, true);
                    }
                }
            } else if (!editingIdentitasId && prevJenis === ($('#jenis').val() || '').trim()) {
                // Jenis bahan sama dengan SPB sebelumnya -> tetap reset Supplier & Asal Bahan lalu cocokkan vendor baru
                $('#supplier').val('').trigger('change');
                $('#asal_bahan').val('').trigger('change');
                if (pendingVmsVendor) {
                    const vendorToApply = pendingVmsVendor;
                    pendingVmsVendor = null;
                    matchAndSelectVmsSupplier(vendorToApply, true);
                }
            }

            $('#vmsInfoFeedback').html(
                `<div class="text-success fw-medium">` +
                `<i class="mdi mdi-check-circle me-1"></i> Data VMS Ditemukan: Plat <strong>${escapeHtmlVms(d.no_pol || '-')}</strong> | Jam: <strong>${escapeHtmlVms(d.jam_kedatangan || '-')}</strong>` +
                `</div>`
            ).show();

            // Tampilkan info tambahan (Driver, Vendor, Area, Jenis Bahan, Qty)
            let extras = [];
            if (d.driver) extras.push(`<strong>Driver:</strong> ${escapeHtmlVms(d.driver)}`);
            if (d.vendor) extras.push(`<strong>Vendor:</strong> ${escapeHtmlVms(d.vendor)}`);
            if (d.jenis_bahan) extras.push(`<strong>Bahan VMS:</strong> ${escapeHtmlVms(d.jenis_bahan)}`);
            if (d.qty) extras.push(`<strong>Qty VMS:</strong> ${Number(d.qty).toLocaleString('id-ID')}`);
            if (d.area) extras.push(`<strong>Area:</strong> ${escapeHtmlVms(d.area)}`);
            if (extras.length > 0) {
                $('#vmsExtraInfo').html(extras.join(' &bull; '));
                $('#vmsExtraCol').slideDown(150);
            }

            setTimeout(function() {
                $('#no_spb, #no_plat, #tanggal_kedatangan, #jumlah_kedatangan').removeClass('vms-highlight');
            }, 2000);
        }

        function selectVmsItemRm(item) {
            if (!item) return;
            vmsJustSelectedRm = true;
            applyVmsDataToFormRm(item, item.no_spb || '', true);
            closeVmsSuggestionsRm();
            setTimeout(function() {
                vmsJustSelectedRm = false;
            }, 200);
        }

        function loadVmsVehicleListRm(openAfterLoad = false) {
            const $badge = $('#vmsListStatusBadge');
            const $btn = $('#btnRefreshVmsList');

            vmsListLoadingRm = true;
            $badge.removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass('bg-secondary-subtle text-secondary')
                .html('<i class="mdi mdi-loading mdi-spin me-1"></i> Memuat VMS...');
            $btn.prop('disabled', true);

            $.ajax({
                url: "{{ route('rmpm.vms.vehicles') }}",
                data: {
                    area: 'WRM'
                },
                type: 'GET',
                dataType: 'json',
                timeout: 8000,
                success: function(res) {
                    vmsVehicleMapRm = {};
                    vmsVehicleListRm = Array.isArray(res.data) ? res.data.filter(x => x && x.no_spb) : [];

                    vmsVehicleListRm.forEach(function(item) {
                        vmsVehicleMapRm[item.no_spb] = item;
                    });

                    if (vmsVehicleListRm.length > 0) {
                        $badge.removeClass('bg-secondary-subtle text-secondary bg-danger-subtle text-danger')
                            .addClass('bg-success-subtle text-success')
                            .html(`<i class="mdi mdi-check-circle-outline me-1"></i> ${vmsVehicleListRm.length} SPB WRM tersedia`);
                    } else {
                        $badge.removeClass('bg-success-subtle text-success bg-danger-subtle text-danger')
                            .addClass('bg-secondary-subtle text-secondary')
                            .html('Kosong di VMS (WRM)');
                    }
                },
                error: function() {
                    $badge.removeClass('bg-secondary-subtle text-secondary bg-success-subtle text-success')
                        .addClass('bg-danger-subtle text-danger')
                        .html('<i class="mdi mdi-alert-circle-outline me-1"></i> VMS Offline');
                },
                complete: function() {
                    vmsListLoadingRm = false;
                    $btn.prop('disabled', false);
                    if (openAfterLoad || !$('#vmsSpbSuggestionList').hasClass('d-none')) {
                        renderVmsSuggestionsRm('');
                    }
                }
            });
        }

        $('#btnRefreshVmsList').on('click', function() {
            $('#no_spb').focus();
            loadVmsVehicleListRm(true);
        });
        loadVmsVehicleListRm(false);

        function fetchVmsData() {
            const spbVal = $('#no_spb').val().trim();
            if (!spbVal) {
                $('#vmsInfoFeedback').html('<span class="text-warning"><i class="mdi mdi-alert-outline me-1"></i> Silakan masukkan nomor SPB terlebih dahulu.</span>').show();
                return;
            }

            if (vmsVehicleMapRm[spbVal]) {
                applyVmsDataToFormRm(vmsVehicleMapRm[spbVal], spbVal);
                closeVmsSuggestionsRm();
                return;
            }

            const $btn = $('#btnTarikVms');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i> Menarik...');
            $('#vmsInfoFeedback').html('<span class="text-primary"><i class="mdi mdi-loading mdi-spin me-1"></i> Menghubungi server VMS...</span>').show();

            $.ajax({
                url: "{{ url('/rmpm/vms/vehicle') }}/" + encodeURIComponent(spbVal),
                type: 'GET',
                dataType: 'json',
                timeout: 8000,
                success: function(res) {
                    if (res.status === 'success' && res.found && res.data) {
                        applyVmsDataToFormRm(res.data, spbVal);
                    } else {
                        $('#vmsInfoFeedback').html(
                            `<span class="text-muted"><i class="mdi mdi-information-outline me-1"></i> Data SPB "${escapeHtmlVms(spbVal)}" tidak ditemukan di VMS. Anda dapat mengisi Plat & Tanggal manual.</span>`
                        ).show();
                        $('#vmsExtraCol').slideUp(150);
                    }
                },
                error: function(xhr) {
                    let errMsg = 'Gagal terhubung ke server VMS.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    $('#vmsInfoFeedback').html(
                        `<span class="text-danger"><i class="mdi mdi-alert-circle-outline me-1"></i> ${escapeHtmlVms(errMsg)} (Plat nomor dapat diisi manual)</span>`
                    ).show();
                    $('#vmsExtraCol').slideUp(150);
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        }

        $('#btnTarikVms').on('click', function() {
            closeVmsSuggestionsRm();
            fetchVmsData();
        });

        $('#no_spb').on('focus click', function() {
            renderVmsSuggestionsRm('');
        });

        $('#no_spb').on('input', function() {
            renderVmsSuggestionsRm($(this).val());
        });

        $('#no_spb').on('keydown', function(e) {
            const panelOpen = !$('#vmsSpbSuggestionList').hasClass('d-none');
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!panelOpen) {
                    renderVmsSuggestionsRm('');
                    return;
                }
                if (vmsCurrentResultsRm.length > 0) {
                    vmsActiveIndexRm = Math.min(vmsActiveIndexRm + 1, vmsCurrentResultsRm.length - 1);
                    updateVmsActiveItemRm();
                }
                return;
            }
            if (e.key === 'ArrowUp' && panelOpen && vmsCurrentResultsRm.length > 0) {
                e.preventDefault();
                vmsActiveIndexRm = Math.max(vmsActiveIndexRm - 1, 0);
                updateVmsActiveItemRm();
                return;
            }
            if (e.key === 'Enter') {
                e.preventDefault();
                if (panelOpen && vmsActiveIndexRm >= 0 && vmsCurrentResultsRm[vmsActiveIndexRm]) {
                    selectVmsItemRm(vmsCurrentResultsRm[vmsActiveIndexRm]);
                } else {
                    closeVmsSuggestionsRm();
                    fetchVmsData();
                }
                return;
            }
            if (e.key === 'Escape') {
                closeVmsSuggestionsRm();
            }
        });

        $('#vmsSpbSuggestionList').on('mousedown', '.vms-suggestion-item', function(e) {
            e.preventDefault();
            const idx = Number($(this).data('index'));
            selectVmsItemRm(vmsCurrentResultsRm[idx]);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#vmsSpbAutosuggest').length) {
                closeVmsSuggestionsRm();
            }
        });

        $('#no_spb').on('blur', function() {
            if (vmsJustSelectedRm) return;
            const spb = $(this).val().trim();
            // Jika No Plat masih kosong dan No SPB sudah diisi (minimal 6 digit), auto fetch
            if (spb.length >= 6 && !$('#no_plat').val().trim()) {
                fetchVmsData();
            }
        });

        function populateAsalBahan(url, autoSelectSingle = false) {
            const reqSeq = ++asalBahanRequestSeq;
            let asalBahanSelect = $('#asal_bahan');
            asalBahanSelect.empty().append('<option value="">Memuat asal bahan...</option>').trigger('change');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (reqSeq !== asalBahanRequestSeq) return;
                    let opts = '<option value="">-- Cari / Pilih Asal Bahan --</option>';
                    let selectedAsal = '';
                    if (res.status && res.data && res.data.length > 0) {
                        res.data.forEach(function(a) {
                            opts += `<option value="${a.asal_bahan}">${a.asal_bahan}</option>`;
                        });
                        if (autoSelectSingle && !pendingEditAsalBahan && res.data.length === 1) {
                            selectedAsal = res.data[0].asal_bahan;
                        }
                    }
                    asalBahanSelect.html(opts);
                    if (pendingEditAsalBahan !== null) {
                        const editAsal = pendingEditAsalBahan;
                        pendingEditAsalBahan = null;
                        if (editAsal) {
                            const matchedOpt = asalBahanSelect.find('option').toArray().find(o =>
                                String(o.value || '').trim().toUpperCase() === String(editAsal).trim().toUpperCase()
                            );
                            if (matchedOpt) {
                                selectedAsal = matchedOpt.value;
                            } else {
                                asalBahanSelect.append(new Option(editAsal, editAsal, true, true));
                                selectedAsal = editAsal;
                            }
                        }
                    }
                    asalBahanSelect.val(selectedAsal).trigger('change');
                    if (selectedAsal && autoSelectSingle && !editingIdentitasId) {
                        asalBahanSelect.next('.select2-container').find('.select2-selection--single').addClass('vms-highlight');
                        setTimeout(() => asalBahanSelect.next('.select2-container').find('.select2-selection--single').removeClass('vms-highlight'), 2000);
                    }
                },
                error: function() {
                    if (reqSeq !== asalBahanRequestSeq) return;
                    let opts = '<option value="">-- Cari / Pilih Asal Bahan --</option>';
                    asalBahanSelect.html(opts);
                    if (pendingEditAsalBahan) {
                        const editAsal = pendingEditAsalBahan;
                        pendingEditAsalBahan = null;
                        asalBahanSelect.append(new Option(editAsal, editAsal, true, true)).trigger('change');
                    } else {
                        asalBahanSelect.trigger('change');
                    }
                }
            });
        }

        $('#jenis').on('change', function() {
            let selectedOption = $(this).find('option:selected');
            let jenisId = selectedOption.data('id');
            let supplierSelect = $('#supplier');

            supplierSelect.empty().append('<option value="">Memuat supplier...</option>').trigger('change');

            const applyLoadedSuppliers = function(res) {
                let opts = '<option value="">-- Cari / Pilih Supplier (Ketik Nama) --</option>';
                if (res.status && res.data && res.data.length > 0) {
                    res.data.forEach(function(s) {
                        opts += `<option value="${s.nama_supplier}" data-id="${s.id}">${s.nama_supplier}</option>`;
                    });
                }
                supplierSelect.html(opts);

                if (pendingEditSupplier !== null) {
                    const editSup = pendingEditSupplier;
                    pendingEditSupplier = null;
                    if (editSup) {
                        const matchedSup = supplierSelect.find('option').toArray().find(o =>
                            String(o.value || '').trim().toUpperCase() === String(editSup).trim().toUpperCase()
                        );
                        if (matchedSup) {
                            supplierSelect.val(matchedSup.value).trigger('change');
                        } else {
                            supplierSelect.append(new Option(editSup, editSup, true, true)).trigger('change');
                        }
                        if (!supplierSelect.find('option:selected').data('id') && pendingEditAsalBahan !== null) {
                            populateAsalBahan("{{ url('/master-data-rm/asal-bahan/get-all-active') }}");
                        }
                        return;
                    }
                }

                const vendorToApply = pendingVmsVendor;
                pendingVmsVendor = null;
                if (vendorToApply && matchAndSelectVmsSupplier(vendorToApply, true)) {
                    return;
                }
                supplierSelect.val('').trigger('change');
            };

            if (jenisId) {
                $.ajax({
                    url: "{{ url('/master-data-rm/supplier/get-by-jenis-bahan') }}/" + jenisId,
                    type: 'GET',
                    dataType: 'json',
                    success: applyLoadedSuppliers,
                    error: function() {
                        pendingVmsVendor = null;
                        pendingEditSupplier = null;
                        supplierSelect.html('<option value="">-- Cari / Pilih Supplier (Ketik Nama) --</option>').trigger('change');
                    }
                });

                if (pendingEditSupplier === null) {
                    populateAsalBahan("{{ url('/master-data-rm/asal-bahan/get-by-jenis-bahan') }}/" + jenisId);
                }
            } else {
                $.ajax({
                    url: "{{ url('/master-data-rm/supplier/get-all-active') }}",
                    type: 'GET',
                    dataType: 'json',
                    success: applyLoadedSuppliers,
                    error: function() {
                        pendingVmsVendor = null;
                        pendingEditSupplier = null;
                        supplierSelect.html('<option value="">-- Cari / Pilih Supplier (Ketik Nama) --</option>').trigger('change');
                    }
                });

                if (pendingEditSupplier === null) {
                    populateAsalBahan("{{ url('/master-data-rm/asal-bahan/get-all-active') }}");
                }
            }
        });

        $('#supplier').on('change', function() {
            let selectedOption = $(this).find('option:selected');
            let supplierId = selectedOption.data('id');

            if (supplierId) {
                populateAsalBahan("{{ url('/master-data-rm/asal-bahan/get-by-supplier') }}/" + supplierId, true);
            }
        });

        $(document).on('click', '.btnEditIdentitas', function() {
            const $btn = $(this);
            const id = $btn.data('id');
            if (!id) return;

            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                url: "{{ url('/rmpm/rm') }}/" + id + "/edit",
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (!res || res.status !== 'success' || !res.data) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data identitas tidak ditemukan.' });
                        return;
                    }
                    const d = res.data;
                    editingIdentitasId = d.id;
                    returnToDataCardOnClose = true;
                    openIncomingCard(true);
                    setIncomingFormMode(true, d.no_spb || '');

                    $('#no_spb').val(d.no_spb || '');
                    $('#no_plat').val(d.no_plat || '');
                    $('#no_kontainer').val(d.no_kontainer || '');
                    $('#tanggal_kedatangan').val(d.tanggal_kedatangan_formatted || '');
                    $('#jumlah_kedatangan').val(d.jumlah_kedatangan || '');
                    $('#lot_batch').val(d.lot_batch || '');
                    $('#exp_date').val(d.exp_date_formatted || '');

                    pendingEditSupplier = d.supplier || '';
                    pendingEditAsalBahan = d.asal_bahan || '';

                    const jenisVal = (d.jenis || '').trim();
                    if (jenisVal) {
                        const matchedJenisOpt = $('#jenis option').toArray().find(o =>
                            String(o.value || '').trim().toUpperCase() === jenisVal.toUpperCase()
                        );
                        if (matchedJenisOpt) {
                            $('#jenis').val(matchedJenisOpt.value).trigger('change');
                        } else {
                            $('#jenis').append(new Option(jenisVal, jenisVal, true, true)).trigger('change');
                        }
                    } else {
                        $('#jenis').val('').trigger('change');
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Data',
                        text: xhr.responseJSON?.message || 'Terjadi kesalahan saat mengambil data identitas.'
                    });
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        $('#form').submit(function(e) {
            e.preventDefault();
            if ($(this).data('submitting')) return false;
            $(this).data('submitting', true);

            const isEdit = !!editingIdentitasId;
            const targetUrl = isEdit
                ? ("{{ url('/rmpm/rm') }}/" + editingIdentitasId)
                : "{{ route('rmpm.store') }}";
            const payload = isEdit
                ? ($(this).serialize() + '&_method=PUT')
                : $(this).serialize();

            $.ajax({
                data: payload,
                url: targetUrl,
                type: "POST",
                dataType: 'json',
                beforeSend: function() {
                    $('#save').prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-2"></i> Proses...');
                    $('.form-control, .form-select').removeClass('is-invalid');
                    $('.text-danger').html('');
                },
                complete: function() {
                    $('#form').data('submitting', false);
                    setIncomingFormMode(!!editingIdentitasId);
                    $('#save').prop('disabled', false);
                },
                success: function(response) {
                    const submittedJenis = ($('#jenis').val() || '').trim();
                    if (submittedJenis) {
                        const existsInFilter = $('#filter_jenis option').toArray().some(function(opt) {
                            return (opt.value || '').trim().toUpperCase() === submittedJenis.toUpperCase();
                        });
                        if (!existsInFilter) {
                            $('#filter_jenis').append(new Option(submittedJenis, submittedJenis, false, false)).trigger('change.select2');
                        }
                    }
                    closeIncomingCard();
                    $('#form').trigger("reset");
                    pendingVmsVendor = null;
                    lastVmsAutoJenis = '';
                    lastVmsAutoSupplier = '';
                    $('#jenis').val('').trigger('change');
                    $('#supplier').val('').trigger('change');
                    $('#asal_bahan').val('').trigger('change');
                    $('#exp_date').val('');
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: response.message
                    });
                    $('#datatable').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors || {};
                        let firstError = Object.values(errors).flat()[0] || xhr.responseJSON.message || 'Periksa kembali inputan Anda.';
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validasi Gagal',
                            text: firstError
                        });
                        if (errors.jenis) {
                            $('#jenis').addClass('is-invalid');
                            $('.errorJenis').html(errors.jenis.join('<br>'));
                        }
                        if (errors.tanggal_kedatangan) {
                            $('#tanggal_kedatangan').addClass('is-invalid');
                            $('.errorTanggalKedatangan').html(errors.tanggal_kedatangan.join('<br>'));
                        }
                        if (errors.supplier) {
                            $('#supplier').addClass('is-invalid');
                            $('.errorSupplier').html(errors.supplier.join('<br>'));
                        }
                        if (errors.asal_bahan) {
                            $('#asal_bahan').addClass('is-invalid');
                            $('.errorAsalBahan').html(errors.asal_bahan.join('<br>'));
                        }
                        if (errors.no_plat) {
                            $('#no_plat').addClass('is-invalid');
                            $('.errorNoPlat').html(errors.no_plat.join('<br>'));
                        }
                        if (errors.no_spb) {
                            $('#no_spb').addClass('is-invalid');
                            $('.errorNoSPB').html(errors.no_spb.join('<br>'));
                        }
                        if (errors.jumlah_kedatangan) {
                            $('#jumlah_kedatangan').addClass('is-invalid');
                            $('.errorJumlahKedatangan').html(errors.jumlah_kedatangan.join('<br>'));
                        }
                        if (errors.lot_batch) {
                            $('#lot_batch').addClass('is-invalid');
                            $('.errorLotBatch').html(errors.lot_batch.join('<br>'));
                        }
                        if (errors.exp_date) {
                            $('#exp_date').addClass('is-invalid');
                            $('.errorExpDate').html(errors.exp_date.join('<br>'));
                        }
                    } else {
                        let msg = xhr.responseJSON?.message || 'Terjadi kesalahan, silakan coba lagi.';
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan',
                            text: msg
                        });
                    }
                }
            });
        });
    });
</script>
@endsection