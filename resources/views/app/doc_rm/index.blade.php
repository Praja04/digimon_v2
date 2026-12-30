@extends('layouts.component.main')
@section('title', 'Dokumen Hasil Analisis Raw Material')

@section('styles')
<style>
    .lembar-sheet-card {
        background: #ffffff;
        border: 2px solid #000000;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        padding: 14px 18px;
        position: relative;
        max-width: 1180px;
        margin: 0 auto 24px auto;
        color: #000000;
    }

    .lembar-sheet-card .text-muted,
    .lembar-sheet-card small {
        color: #000000 !important;
    }

    .doc-title-main {
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #000000;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 10px;
    }

    /* Metadata Header Grid */
    .doc-meta-table {
        width: 100%;
        margin-bottom: 8px;
        border-collapse: collapse;
        color: #000000;
    }

    .doc-meta-table td {
        padding: 2px 6px;
        font-size: 11.5pt;
        font-weight: 400;
        vertical-align: middle;
        color: #000000;
    }

    .doc-meta-table .meta-label {
        font-weight: 700;
        color: #000000;
        width: 210px;
    }

    .doc-meta-table .meta-val {
        font-weight: 600;
        color: #000000;
    }

    /* Official Metadata Grid Persis Format Dokumen Excel */
    .doc-meta-grid {
        width: 100%;
        border-collapse: collapse;
        font-size: 10.5pt;
        margin-bottom: 10px;
        color: #000000;
    }

    .doc-meta-grid th,
    .doc-meta-grid td {
        border: 1px solid #000000;
        padding: 3px 7px;
        vertical-align: middle;
        color: #000000;
    }

    .doc-meta-grid th {
        background-color: #f1f5f9;
        font-weight: 700;
        color: #000000;
        width: 18%;
    }

    .doc-meta-grid td {
        color: #000000;
        font-weight: 600;
        width: 32%;
    }

    /* Tables Side-by-Side */
    .table-kalkulasi {
        width: 100%;
        border-collapse: collapse;
        font-size: 11pt;
        line-height: 1.2;
        font-weight: 400;
        background: #ffffff;
        margin-bottom: 0;
        color: #000000;
    }

    .table-kalkulasi th,
    .table-kalkulasi td {
        border: 1px solid #000000;
        padding: 3px 7px;
        vertical-align: middle;
        color: #000000;
    }

    .table-kalkulasi thead th {
        background-color: #d9e1f2;
        color: #000000;
        font-weight: 700;
        text-align: center;
    }

    .table-kalkulasi .section-header {
        background-color: #d9e1f2;
        font-weight: 700;
        color: #000000;
        text-align: left;
    }

    .table-kalkulasi .cell-center {
        text-align: center;
    }

    .table-kalkulasi .cell-right {
        text-align: right;
    }

    /* Table Official Form Excel */
    .table-doc-excel {
        width: 100%;
        border-collapse: collapse;
        font-size: 10pt;
        line-height: 1.2;
        font-weight: 400;
        background: #ffffff;
        margin-bottom: 8px;
        color: #000000;
    }

    .table-doc-excel th,
    .table-doc-excel td {
        border: 1px solid #000000;
        padding: 3px 6px;
        vertical-align: middle;
        color: #000000;
    }

    .table-doc-excel .th-header {
        background-color: #d9e1f2;
        color: #000000;
        font-weight: 700;
        text-align: center;
    }

    .table-doc-excel .th-sub {
        background-color: #e2e8f0;
        font-weight: 600;
        text-align: center;
    }

    .table-doc-excel .cell-center {
        text-align: center;
    }

    .table-doc-excel .cell-right {
        text-align: right;
    }

    /* Highlight Colors persis Excel */
    .bg-yellow-highlight {
        background-color: #ffff00 !important;
        font-weight: 700;
        color: #000000;
    }

    .bg-green-highlight {
        background-color: #c6efce !important;
        font-weight: 700;
        color: #000000;
    }

    .bps-plain-input {
        background-color: #ffffff !important;
        color: #000000 !important;
        border: 1px solid #94a3b8 !important;
        border-radius: 4px;
        padding: 2px 8px;
        font-size: 11pt;
        font-weight: 700;
        max-width: 220px;
        display: inline-block;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .bps-plain-input:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2) !important;
        outline: none;
    }

    .signature-block {
        margin-top: 25px;
        padding-top: 10px;
    }

    .doc-watermark-no {
        font-size: 0.84rem;
        font-weight: 700;
        color: #000000;
        text-align: right;
        margin-top: 15px;
    }

    /* Tab Custom Styling */
    .nav-tabs-custom .nav-link {
        font-weight: 600;
        color: #475569;
        border: 1px solid transparent;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
        padding: 8px 18px;
    }

    .nav-tabs-custom .nav-link.active {
        color: #1e40af;
        background-color: #ffffff;
        border-color: #cbd5e1 #cbd5e1 #ffffff;
    }

    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        html,
        body {
            background: #ffffff !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            overflow-x: hidden !important;
        }

        body> :not(#layout-wrapper),
        #preloader,
        #page-topbar,
        .app-menu,
        .navbar-menu,
        .vertical-overlay,
        .footer,
        #back-to-top,
        .page-title-box,
        .no-print {
            display: none !important;
        }

        #layout-wrapper,
        .main-content,
        .page-content,
        .container-fluid {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            overflow: visible !important;
        }

        #printableDocArea {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .tab-pane:not(.active) {
            display: none !important;
        }

        .lembar-sheet-card {
            box-shadow: none !important;
            border: 1px solid #1e293b !important;
            border-radius: 0 !important;
            padding: 10px 14px !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        /* Gunakan CSS Grid di print (bebas bug shrink-to-35% Chromium/Edge pada flex + table-responsive) */
        #printableDocArea .row {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
            gap: 10px !important;
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        #printableDocArea .doc-excel-grid {
            display: grid !important;
            grid-template-columns: minmax(0, 41fr) minmax(0, 59fr) !important;
            gap: 10px !important;
            width: 100% !important;
        }

        #printableDocArea .signature-block .row {
            grid-template-columns: repeat(3, 1fr) !important;
        }

        #printableDocArea .row>[class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            box-sizing: border-box !important;
        }

        #printableDocArea .table-responsive {
            overflow: visible !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        .doc-title-main {
            font-size: 16pt !important;
            font-weight: 800 !important;
            color: #000000 !important;
            letter-spacing: 0.3px !important;
            margin-bottom: 4mm !important;
        }

        .doc-meta-table td,
        .doc-meta-grid {
            font-size: 10pt !important;
            margin-bottom: 3.5mm !important;
        }

        .doc-meta-grid th,
        .doc-meta-grid td {
            padding: 1.2mm 2mm !important;
            line-height: 1.25 !important;
        }

        .table-kalkulasi {
            font-size: 10.5pt !important;
        }

        .table-doc-excel {
            width: 100% !important;
            table-layout: fixed !important;
            font-size: 9pt !important;
            margin-bottom: 2.5mm !important;
            page-break-inside: avoid;
        }

        .table-doc-excel th,
        .table-doc-excel td {
            height: auto !important;
            padding: 0.9mm 1.5mm !important;
            line-height: 1.22 !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }

        .signature-block {
            margin-top: 4mm !important;
            padding-top: 2mm !important;
            font-size: 9.5pt !important;
            page-break-inside: avoid;
        }

        .signature-block .mb-4 {
            margin-bottom: 10mm !important;
        }

        .doc-watermark-no {
            font-size: 9pt !important;
            margin-top: 2mm !important;
        }

        .table-doc-excel .th-header {
            background-color: #dbeafe !important;
        }

        .table-doc-excel .th-sub {
            background-color: #eff6ff !important;
        }

        .bps-plain-input {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: transparent !important;
        }
    }

    /* Custom Select2 Styling for SPB Search */
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        height: 38px;
        padding: 4px 6px;
    }

    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #405189;
        outline: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #212529;
        line-height: 28px;
        font-size: 0.85rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 8px;
    }

    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 6px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        z-index: 9999;
    }

    .select2-container--default .select2-search--dropdown {
        padding: 8px;
        background: #f8fafc;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 0.85rem;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #405189;
        outline: none;
    }

    .select2-container--default .select2-results__option {
        padding: 7px 12px;
        font-size: 0.85rem;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #405189;
        color: #fff;
    }
</style>
@include('app.partials.doc-fullscreen', ['part' => 'styles'])
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row no-print">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Dokumen Hasil Analisis Raw Material</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('rmpm.index') }}">RMPM</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('rmpm.rm', ['open' => 'data']) }}">Raw Material</a></li>
                            <li class="breadcrumb-item active">Dokumen Laporan Kalkulasi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- Control Bar: Switch SPB & Export Actions --}}
        <div class="card mb-3 shadow-sm border-0 no-print doc-control-card">
            <div class="card-body p-3">
                <div class="row align-items-center g-3">
                    <div class="col-lg-5 col-md-6">
                        <label for="selectSpb" class="form-label fw-bold fs-13 mb-1">
                            <i class="ri-search-line me-1 text-primary"></i> Cari / Pilih Nomor SPB Kedatangan:
                        </label>
                        <select id="selectSpb" class="form-select select2" style="width: 100%;">
                            @foreach($identitasList as $item)
                            <option value="{{ $item->id }}" {{ $selectedId == $item->id ? 'selected' : '' }}>
                                SPB: {{ $item->no_spb ?? '-' }} — {{ $item->jenis ?? 'RM' }} ({{ $item->supplier ?? '-' }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-7 col-md-6 text-md-end text-start d-flex flex-wrap gap-2 justify-content-md-end justify-content-start align-items-end">
                        @php
                        $from = request('from');
                        if ($from === 'show' && $selectedId) {
                        $backUrl = route('rmpm.show', $selectedId);
                        } else {
                        $backUrl = route('rmpm.rm', ['open' => 'data']);
                        }
                        @endphp
                        @php
                        $canApproveSpv = auth()->user() && in_array(strtolower(trim((string) auth()->user()->role)), ['supervisor', 'head of dapartement'], true);
                        @endphp
                        @if($docData && !empty($docData['has_disposisi']) && empty($docData['spv_approved']) && $canApproveSpv)
                        <button type="button" id="btnApproveSpvDoc" data-id="{{ $docData['id'] }}" data-spb="{{ $docData['spb'] }}" data-default-backdate="{{ $docData['default_backdate'] ?? '' }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-check-decagram me-1"></i> Approve SPV
                        </button>
                        @elseif($docData && !empty($docData['spv_approved']))
                        <span class="badge bg-soft-success text-success py-2 px-2">
                            <i class="mdi mdi-check-decagram me-1"></i> Approved SPV
                        </span>
                        @endif
                        <a href="{{ $backUrl }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ri-arrow-left-line me-1"></i> Kembali
                        </a>
                        <button type="button" id="btnDownloadExcel" class="btn btn-success btn-sm">
                            <i class="ri-file-excel-2-line me-1"></i> Download Excel
                        </button>
                        <button type="button" class="btn btn-info btn-sm text-white" onclick="window.print()">
                            <i class="ri-printer-line me-1"></i> Cetak / Print
                        </button>
                        @include('app.partials.doc-fullscreen', ['part' => 'button'])
                    </div>
                </div>
            </div>
        </div>

        @include('app.partials.doc-fullscreen', ['part' => 'exit'])

        {{-- Printable Document Sheet Area --}}
        @if($docData)
        @php
        $isGulaSpecial = ($docData['is_gula_kelapa'] || $docData['is_gula_tebu']);
        @endphp

        <div id="printableDocArea">

            {{-- Tab Switcher Khusus Gula Tebu & Gula Kelapa --}}
            @if($isGulaSpecial)
            <div class="no-print mb-2">
                <ul class="nav nav-tabs nav-tabs-custom" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-kalkulasi-btn" data-bs-toggle="tab" data-bs-target="#pane-kalkulasi" type="button" role="tab">
                            <i class="ri-calculator-line me-1"></i> Laporan Kalkulasi Statistik (Gula)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-form-btn" data-bs-toggle="tab" data-bs-target="#pane-form-dokumen" type="button" role="tab">
                            <i class="ri-file-list-3-line me-1"></i> Form Hasil Pengecekan & Analisis (Excel)
                        </button>
                    </li>
                </ul>
            </div>
            @endif

            <div class="tab-content" id="reportTabsContent">

                {{-- PANE 1: TABEL KALKULASI STATISTIK (Khusus Gula Tebu & Gula Kelapa) --}}
                @if($isGulaSpecial)
                <div class="tab-pane fade show active" id="pane-kalkulasi" role="tabpanel">
                    <div class="lembar-sheet-card">

                        {{-- Title Center --}}
                        <div class="doc-title-main">
                            {{ strtoupper(trim($docData['jenis'] ?? $docData['nama_bahan'] ?? ($docData['is_gula_tebu'] ? 'GULA TEBU' : 'GULA KELAPA'))) }}
                        </div>

                        {{-- Header Metadata --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="doc-meta-table">
                                    <tr>
                                        <td class="meta-label">Tgl Incoming</td>
                                        <td class="meta-val">: {{ $docData['tgl_incoming'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="meta-label">Vendor</td>
                                        <td class="meta-val">: {{ $docData['vendor'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="meta-label">SPB</td>
                                        <td class="meta-val">: {{ $docData['spb'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="meta-label">Standart BPS</td>
                                        <td class="meta-val">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <span>:</span>
                                                <input
                                                    type="text"
                                                    id="inputStandartBps"
                                                    name="standart_bps"
                                                    class="bps-plain-input"
                                                    value="{{ $docData['standart_bps'] ?? '' }}"
                                                    placeholder="Input Standart BPS..."
                                                    autocomplete="off">
                                                <span id="bpsSaveStatus" class="badge bg-success-subtle text-success fs-12 no-print" style="display:none;">
                                                    <i class="ri-check-line"></i> Tersimpan
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="doc-meta-table ms-md-auto" style="max-width: 400px;">
                                    <tr>
                                        <td class="meta-label">No. Mobil / No. Kontainer</td>
                                        <td class="meta-val">: {{ $docData['nopol'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="meta-label">Qty (kg)</td>
                                        <td class="meta-val">: {{ $docData['qty'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="meta-label">Jumlah Sampel</td>
                                        <td class="meta-val">: <strong>{{ $docData['sample_count'] }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Two Tables Side-By-Side (Left & Right) Khusus Gula Tebu & Gula Kelapa --}}
                        <div class="row g-4">

                            {{-- TABEL KIRI: pH, Brix, %Kotoran --}}
                            <div class="col-lg-6">
                                <table class="table-kalkulasi">
                                    <thead>
                                        <tr>
                                            <th colspan="2" style="width: 80%;">Parameter</th>
                                            <th style="width: 20%;">Awal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Section: pH --}}
                                        @php
                                        $phMinStd = $docData['ph_min_std'] ?? ($docData['is_gula_kelapa'] ? 5.30 : 5.50);
                                        $phMaxStd = $docData['ph_max_std'] ?? 6.50;
                                        $phStdLabel = $docData['ph_std_label'] ?? ($docData['is_gula_kelapa'] ? '5,30-6,50' : '5,50-6,50');
                                        @endphp
                                        <tr>
                                            <td colspan="3" class="section-header">pH (STD : {{ $phStdLabel }})</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Avg,</td>
                                            <td class="cell-center {{ ($docData['avg_ph'] !== null && ($docData['avg_ph'] < $phMinStd || $docData['avg_ph'] > $phMaxStd)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['avg_ph'] !== null ? number_format($docData['avg_ph'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Min,</td>
                                            <td class="cell-center {{ ($docData['min_ph'] !== null && $docData['min_ph'] < $phMinStd) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['min_ph'] !== null ? number_format($docData['min_ph'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Max,</td>
                                            <td class="cell-center {{ ($docData['max_ph'] !== null && $docData['max_ph'] > $phMaxStd) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['max_ph'] !== null ? number_format($docData['max_ph'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>

                                        @if($docData['is_gula_kelapa'])
                                        <tr>
                                            <td rowspan="3" class="align-middle fw-bold text-center" style="width: 22%;">%Qty Sample</td>
                                            <td style="width: 58%;">pH Under {{ number_format($phMinStd, 2, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_under'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_under'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>pH Sesuai Standar ({{ number_format($phMinStd, 2, ',', '.') }} - {{ number_format($phMaxStd, 2, ',', '.') }}) (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_inspec'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_inspec'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>pH Over {{ number_format($phMaxStd, 2, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_over'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_over'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        @else
                                        <tr>
                                            <td rowspan="4" class="align-middle fw-bold text-center" style="width: 22%;">%Qty Sample</td>
                                            <td style="width: 58%;">pH Under {{ number_format($phMinStd, 2, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_under'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_under'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>pH Sesuai Standar ({{ number_format($phMinStd, 2, ',', '.') }} - {{ number_format($phMaxStd, 2, ',', '.') }}) (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_inspec'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_inspec'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>pH Over {{ number_format($phMaxStd, 2, ',', '.') }}-{{ number_format($phMaxStd + 0.50, 2, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_over_65_70'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_over_65_70'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>pH Over {{ number_format($phMaxStd + 0.50, 2, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ph_over_70'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ph_over_70'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        @endif

                                        {{-- Section: Brix --}}
                                        <tr>
                                            <td colspan="3" class="section-header">Brix (STD : {{ $docData['brix_std_label'] ?? 'Min, 8,7' }})</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Avg,</td>
                                            <td class="cell-center {{ ($docData['avg_brix'] !== null && $docData['avg_brix'] < ($docData['brix_min_std'] ?? 8.7)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['avg_brix'] !== null ? number_format($docData['avg_brix'], 1, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Min,</td>
                                            <td class="cell-center {{ ($docData['min_brix'] !== null && $docData['min_brix'] < ($docData['brix_min_std'] ?? 8.7)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['min_brix'] !== null ? number_format($docData['min_brix'], 1, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Max,</td>
                                            <td class="cell-center">
                                                {{ $docData['max_brix'] !== null ? number_format($docData['max_brix'], 1, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td rowspan="2" class="align-middle fw-bold text-center" style="width: 22%;">%Qty Sample</td>
                                            <td style="width: 58%;">Brix Sesuai Standar (&gt;= {{ number_format($docData['brix_min_std'] ?? 8.7, 1, ',', '.') }}) (#)</td>
                                            <td class="cell-center {{ ($docData['pct_brix_inspec'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ number_format($docData['pct_brix_inspec'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Brix Under {{ number_format($docData['brix_min_std'] ?? 8.7, 1, ',', '.') }} (#)</td>
                                            <td class="cell-center {{ ($docData['pct_brix_under'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_brix_under'] ?? 0, 0) }}%
                                            </td>
                                        </tr>

                                        {{-- Section: %Kotoran --}}
                                        <tr>
                                            <td colspan="3" class="section-header">%Kotoran (STD : {{ $docData['kot_std_label'] ?? 'Max, 10% w/w' }})</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Avg,</td>
                                            <td class="cell-center {{ ($docData['avg_kotoran'] !== null && $docData['avg_kotoran'] > ($docData['kot_max_std'] ?? 10.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['avg_kotoran'] !== null ? number_format($docData['avg_kotoran'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Min,</td>
                                            <td class="cell-center {{ ($docData['min_kotoran'] !== null && $docData['min_kotoran'] > ($docData['kot_max_std'] ?? 10.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['min_kotoran'] !== null ? number_format($docData['min_kotoran'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Max,</td>
                                            <td class="cell-center {{ ($docData['max_kotoran'] !== null && $docData['max_kotoran'] > ($docData['kot_max_std'] ?? 10.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['max_kotoran'] !== null ? number_format($docData['max_kotoran'], 2, ',', '.') : '-' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td rowspan="3" class="align-middle fw-bold text-center" style="width: 22%;">%Qty Sample</td>
                                            <td style="width: 58%;">Kotoran Sesuai Standar (&lt;= {{ $docData['kot_max_label'] ?? number_format($docData['kot_max_std'] ?? 10, 0, ',', '.') }}%) (#)</td>
                                            <td class="cell-center {{ ($docData['pct_kot_inspec'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ number_format($docData['pct_kot_inspec'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>%Qty Sample Kotoran Over {{ $docData['kot_max_label'] ?? number_format($docData['kot_max_std'] ?? 10, 0, ',', '.') }}-{{ $docData['kot_upper_label'] ?? '14' }}%(#)</td>
                                            <td class="cell-center {{ ($docData['pct_kot_10_14'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_kot_10_14'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>%Qty Sample Kotoran Over {{ $docData['kot_upper_label'] ?? '14' }}%(#)</td>
                                            <td class="cell-center {{ ($docData['pct_kot_over_14'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_kot_over_14'] ?? 0, 0) }}%
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- TABEL KANAN: Organo, %KA, Rasa Khas --}}
                            <div class="col-lg-6">
                                <table class="table-kalkulasi">
                                    <thead>
                                        <tr>
                                            <th style="width: 45%;">Parameter</th>
                                            <th style="width: 15%;">Awal</th>
                                            <th style="width: 40%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- Section: Organo --}}
                                        <tr>
                                            <td colspan="3" class="section-header">Organo</td>
                                        </tr>
                                        @foreach($docData['organo_items'] ?? [] as $org)
                                        <tr>
                                            <td>{{ $org['label'] }}</td>
                                            <td class="cell-center {{ ($org['key'] === 'ok' && $org['pct'] > 0) ? 'bg-green-highlight' : '' }}">
                                                {{ $org['pct'] }}%
                                            </td>
                                            <td class="text-muted" style="font-size: 10.5pt;">{{ $org['ket'] }}</td>
                                        </tr>
                                        @endforeach

                                        {{-- Section: %Kadar Air --}}
                                        <tr>
                                            <td colspan="3" class="section-header">%Kadar Air (STD : {{ $docData['ka_std_label'] ?? 'Max, 8%' }})</td>
                                        </tr>
                                        <tr>
                                            <td>Avg,</td>
                                            <td class="cell-center {{ ($docData['avg_ka'] !== null && $docData['avg_ka'] > ($docData['ka_max_std'] ?? 8.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['avg_ka'] !== null ? number_format($docData['avg_ka'], 2, ',', '.') : '-' }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>Min,</td>
                                            <td class="cell-center {{ ($docData['min_ka'] !== null && $docData['min_ka'] > ($docData['ka_max_std'] ?? 8.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['min_ka'] !== null ? number_format($docData['min_ka'], 2, ',', '.') : '-' }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>Max,</td>
                                            <td class="cell-center {{ ($docData['max_ka'] !== null && $docData['max_ka'] > ($docData['ka_max_std'] ?? 8.0)) ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['max_ka'] !== null ? number_format($docData['max_ka'], 2, ',', '.') : '-' }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>%Qty Sample KA Sesuai Standar (&lt;= {{ $docData['ka_max_label'] ?? number_format($docData['ka_max_std'] ?? 8, 0, ',', '.') }}%) (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ka_inspec'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ number_format($docData['pct_ka_inspec'] ?? 0, 2, ',', '.') }}%
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td>%Qty Sample KA Over {{ $docData['ka_max_label'] ?? number_format($docData['ka_max_std'] ?? 8, 0, ',', '.') }}% (#)</td>
                                            <td class="cell-center {{ ($docData['pct_ka_over'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ number_format($docData['pct_ka_over'] ?? 0, 2, ',', '.') }}%
                                            </td>
                                            <td></td>
                                        </tr>

                                        {{-- Section: Rasa Khas --}}
                                        <tr>
                                            <td colspan="3" class="section-header">Rasa Khas {{ !empty($docData['jenis']) ? ucwords(strtolower($docData['jenis'])) : ($docData['is_gula_tebu'] ? 'Gula Tebu' : 'Gula Kelapa') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Murni</td>
                                            <td class="cell-center {{ ($docData['murni_pct'] ?? 0) > 0 ? 'bg-green-highlight' : '' }}">
                                                {{ $docData['murni_pct'] ?? 0 }}%
                                            </td>
                                            <td style="font-size: 10.5pt;">{{ $docData['ket_murni'] ?? 'Total poin organo dari no 1 & 3-6' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Campuran</td>
                                            <td class="cell-center {{ ($docData['campuran_pct'] ?? 0) > 0 ? 'bg-yellow-highlight' : '' }}">
                                                {{ $docData['campuran_pct'] ?? 0 }}%
                                            </td>
                                            <td style="font-size: 10.5pt;">{{ $docData['ket_campuran'] ?? 'Rasa campuran dan pahit' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
                @endif

                {{-- PANE 2: FORM HASIL PENGECEKAN & ANALISIS PERSIS EXCEL (Default untuk selain Gula Tebu & Kelapa) --}}
                <div class="tab-pane fade {{ !$isGulaSpecial ? 'show active' : '' }}" id="pane-form-dokumen" role="tabpanel">
                    <div class="lembar-sheet-card">

                        {{-- Document Title --}}
                        <div class="doc-title-main">
                            {{ $docData['title'] }}
                        </div>

                        {{-- Metadata Grid Persis Format Dokumen Excel --}}
                        <table class="doc-meta-grid">
                            <tr>
                                <th>Nama Bahan</th>
                                <td>: {{ $docData['nama_bahan'] }}</td>
                                <th>Jam Kedatangan</th>
                                <td>: {{ $docData['jam_kedatangan'] }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kedatangan</th>
                                <td>: {{ $docData['tgl_incoming'] }}</td>
                                <th>No. SPB</th>
                                <td>: {{ $docData['spb'] }}</td>
                            </tr>
                            <tr>
                                <th>Supplier & Manufacturing</th>
                                <td>: {{ $docData['vendor'] }}</td>
                                <th>Lot / Batch</th>
                                <td>: {{ $docData['lot_batch'] }}</td>
                            </tr>
                            <tr>
                                <th>Negara / Kota Asal</th>
                                <td>: {{ $docData['asal_bahan'] }}</td>
                                <th>Jumlah Kedatangan</th>
                                <td>: {{ $docData['qty'] }}</td>
                            </tr>
                            <tr>
                                <th>No. Mobil / No. Kontainer</th>
                                <td>: {{ $docData['nopol'] }}</td>
                                <th>Exp. Date</th>
                                <td>: {{ $docData['exp_date'] }}</td>
                            </tr>
                        </table>

                        {{-- Body: Left (Pengecekan Kedatangan, Fisik, Dokumen, Serah Terima) & Right (Analisis) --}}
                        <div class="row g-3 doc-excel-grid">

                            {{-- KOLOM KIRI: Kedatangan, Fisik, Dokumen, Serah Terima --}}
                            <div class="col-lg-5">

                                {{-- 1. Kondisi Mobil --}}
                                <table class="table-doc-excel">
                                    <thead>
                                        <tr>
                                            <th colspan="2" class="th-header">Pengecekan Kedatangan</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="th-sub">Kondisi Mobil</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 70%;">Spesifikasi</th>
                                            <th style="width: 30%; text-align: center;">Kondisi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Bersih</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['bersih'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Kering</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['kering'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Tidak ada benda asing</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['benda_asing'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Tidak berbau</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['berbau'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Tidak cacat/bolong</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['cacat'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Segel container</td>
                                            <td class="cell-center fw-bold">{{ $docData['kondisi_mobil']['segel'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="small text-muted">
                                                Keterangan: {{ $docData['kondisi_mobil']['keterangan'] ?? '-' }}<br>
                                                <span class="fst-italic">Note: √ = Ya &nbsp;&nbsp;&nbsp; × = Tidak</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                {{-- 2. Dokumen dan Identitas --}}
                                <table class="table-doc-excel">
                                    <thead>
                                        <tr>
                                            <th colspan="2" class="th-header">Dokumen dan Identitas</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 70%;">Dokumen</th>
                                            <th style="width: 30%; text-align: center;">Ada / Tidak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>COA</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['coa'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Surat Jalan Vendor</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['surat_jalan'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Packing List</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['packing_list'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Identitas RM di kemasan</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['identitas_kemasan'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Logo Halal Kemasan</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['logo_halal'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Sesuai Matriks Bahan Baku</td>
                                            <td class="cell-center fw-bold">{{ $docData['dokumen']['matriks_bahan'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="small text-muted fst-italic">
                                                Note: √ : Ada &nbsp;&nbsp;&nbsp; x : Tidak ada
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                {{-- 3. Pengecekan Fisik (Disamakan persis dengan Sample Fisik Kemasan & Raw di sistem) --}}
                                <table class="table-doc-excel">
                                    <thead>
                                        <tr>
                                            <th colspan="3" class="th-header">Pengecekan Fisik</th>
                                        </tr>
                                        <tr>
                                            <th style="width: 45%;">Kriteria</th>
                                            <th style="width: 20%; text-align: center;">Kondisi</th>
                                            <th style="width: 35%; text-align: center;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="3" class="th-sub">Sample Fisik Kemasan</td>
                                        </tr>
                                        @foreach($docData['fisik_kemasan_items'] ?? [] as $fk)
                                        <tr>
                                            <td class="{{ $fk['is_bad'] ? 'text-danger fw-semibold' : '' }}">{{ $fk['status'] }}</td>
                                            <td class="cell-center fw-bold {{ $fk['is_bad'] ? 'text-danger' : ($fk['symbol'] === '√' ? 'text-success' : '') }}">{{ $fk['symbol'] }}</td>
                                            <td class="cell-center {{ $fk['is_bad'] && $fk['keterangan'] !== '-' ? 'text-danger fst-italic' : '' }}">{{ $fk['keterangan'] }}</td>
                                        </tr>
                                        @endforeach
                                        @if(!empty($docData['fisik_kemasan_lain']))
                                        <tr>
                                            <td>Lain-lain</td>
                                            <td class="cell-center fw-bold">-</td>
                                            <td class="cell-center fst-italic">{{ $docData['fisik_kemasan_lain'] }}</td>
                                        </tr>
                                        @endif

                                        <tr>
                                            <td colspan="3" class="th-sub">Sample Fisik Raw</td>
                                        </tr>
                                        @foreach($docData['fisik_raw_items'] ?? [] as $fr)
                                        <tr>
                                            <td class="{{ $fr['is_bad'] ? 'text-danger fw-semibold' : '' }}">{{ $fr['status'] }}</td>
                                            <td class="cell-center fw-bold {{ $fr['is_bad'] ? 'text-danger' : ($fr['symbol'] === '√' ? 'text-success' : '') }}">{{ $fr['symbol'] }}</td>
                                            <td class="cell-center {{ $fr['is_bad'] && $fr['keterangan'] !== '-' ? 'text-danger fst-italic' : '' }}">{{ $fr['keterangan'] }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="3" class="small text-muted fst-italic">
                                                Note: √ = Baik / Sesuai &nbsp;&nbsp;&nbsp; × = Bermasalah / Tidak Sesuai
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                {{-- 4. Serah Terima Sampel & Disposisi --}}
                                <table class="table-doc-excel">
                                    <thead>
                                        <tr>
                                            <th colspan="4" class="th-header">Serah Terima Sampel</th>
                                        </tr>
                                        <tr>
                                            <th>Tahap</th>
                                            <th style="text-align: center;">Tanggal / Jam</th>
                                            <th style="text-align: center;">Ttd</th>
                                            <th style="text-align: center;">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($docData['template_type'] === 'gula_cair')
                                        <tr>
                                            <td>Sampling 1</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_sampling'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_sampling'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jumlah_sampling'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Sampling 2</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_sampling_2'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_sampling_2'] ?? '-' }}</td>
                                            <td class="cell-center">-</td>
                                        </tr>
                                        <tr>
                                            <td>Sampling 3</td>
                                            <td class="cell-center">-</td>
                                            <td class="cell-center">-</td>
                                            <td class="cell-center">-</td>
                                        </tr>
                                        <tr>
                                            <td>Sampling 2 / Re-Sampling</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_sampling_2'] ?? ($docData['serah_terima']['jam_resampling'] ?? '-') }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_sampling_2'] ?? ($docData['serah_terima']['ttd_resampling'] ?? '-') }}</td>
                                            <td class="cell-center">-</td>
                                        </tr>
                                        <tr>
                                            <td>Analisa</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_analisa'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_analisa'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jumlah_sampling'] ?? '-' }}</td>
                                        </tr>
                                        @else
                                        <tr>
                                            <td>Sampling</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_sampling'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_sampling'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jumlah_sampling'] ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Sampling 2 / Re-Sampling</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_sampling_2'] ?? ($docData['serah_terima']['jam_resampling'] ?? '-') }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_sampling_2'] ?? ($docData['serah_terima']['ttd_resampling'] ?? '-') }}</td>
                                            <td class="cell-center">-</td>
                                        </tr>
                                        <tr>
                                            <td>Analisa</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jam_analisa'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['ttd_analisa'] ?? '-' }}</td>
                                            <td class="cell-center">{{ $docData['serah_terima']['jumlah_sampling'] ?? '-' }}</td>
                                        </tr>
                                        @endif
                                        <tr style="background-color: #f8fafc;">
                                            <th colspan="2">Disposisi</th>
                                            <td colspan="2" class="cell-center fw-bold">
                                                <span class="badge {{ str_contains(strtolower($docData['serah_terima']['disposisi']), 'terima') ? 'bg-success' : 'bg-primary' }} fs-11">
                                                    {{ $docData['serah_terima']['disposisi'] ?? 'Belum Disposisi' }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if(!empty($docData['serah_terima']['group']) && $docData['serah_terima']['group'] !== '-')
                                        <tr>
                                            <th colspan="2">Group</th>
                                            <td colspan="2" class="cell-center fw-bold">
                                                <span class="badge bg-secondary fs-11">{{ $docData['serah_terima']['group'] }}</span>
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>

                            </div>

                            {{-- KOLOM KANAN: Tabel Analisis Sampel --}}
                            <div class="col-lg-7">
                                <div class="table-responsive">
                                    <table class="table-doc-excel">
                                        <thead>
                                            <tr>
                                                <th colspan="{{ count($docData['template_meta']['param_labels']) + 1 }}" class="th-header">
                                                    Analisis
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="width: 8%; text-align: center;">No</th>
                                                @foreach($docData['template_meta']['param_labels'] as $label)
                                                <th class="cell-center">{{ $label }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            $rows = $docData['sample_rows'] ?? [];
                                            $totalRows = count($rows);
                                            $minDisplayRows = max(10, $totalRows);
                                            @endphp

                                            @for ($i = 0; $i < $minDisplayRows; $i++)
                                                @php
                                                $s=$rows[$i] ?? null;
                                                @endphp
                                                <tr>
                                                <td class="cell-center fw-semibold text-muted" style="height: 28px;">{{ $i + 1 }}</td>
                                                @foreach($docData['template_meta']['param_keys'] as $key)
                                                <td class="cell-center">
                                                    @if($s && isset($s[$key]) && $s[$key] !== '')
                                                    {{ $s[$key] }}
                                                    @else
                                                    -
                                                    @endif
                                                </td>
                                                @endforeach
                                                </tr>
                                                @endfor

                                                {{-- Baris Average --}}
                                                <tr style="background-color: #d9e1f2; font-weight: 700;">
                                                    <td class="cell-center">Average</td>
                                                    @foreach($docData['template_meta']['param_keys'] as $key)
                                                    <td class="cell-center">
                                                        {{ $docData['averages'][$key] ?? '-' }}
                                                    </td>
                                                    @endforeach
                                                </tr>

                                                {{-- Baris Keterangan --}}
                                                <tr>
                                                    <td class="cell-center fw-bold" style="background-color: #f8f9fa;">Keterangan</td>
                                                    <td colspan="{{ count($docData['template_meta']['param_keys']) }}" style="text-align: left; padding: 6px 8px;">
                                                        {!! nl2br(e($docData['analisa_keterangan'] ?? '-')) !!}
                                                    </td>
                                                </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                        {{-- Tanda Tangan Section --}}
                        <div class="signature-block">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="small text-muted mb-1">Disampling oleh,</div>
                                    <div style="height: 48px;" class="d-flex align-items-center justify-content-center my-1">
                                        @if(!empty($docData['signatures']['qc_field_ttd']))
                                            <img src="{{ asset('storage/' . $docData['signatures']['qc_field_ttd']) }}" alt="TTD QC Field" style="max-height: 46px; max-width: 140px; object-fit: contain;">
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark">({{ $docData['signatures']['qc_field'] ?: '....................................' }})</div>
                                    <div class="small text-muted">{{ $docData['signatures']['qc_field_role'] ?? 'QC Field' }}</div>
                                    @if(!empty($docData['signatures']['qc_field_date']))
                                        <div class="text-muted" style="font-size: 11px;">Tgl: {{ $docData['signatures']['qc_field_date'] }}</div>
                                    @endif
                                </div>
                                <div class="col-4">
                                    <div class="small text-muted mb-1">Dianalisis oleh,</div>
                                    <div style="height: 48px;" class="d-flex align-items-center justify-content-center my-1">
                                        @if(!empty($docData['signatures']['qc_analis_ttd']))
                                            <img src="{{ asset('storage/' . $docData['signatures']['qc_analis_ttd']) }}" alt="TTD QC Analis" style="max-height: 46px; max-width: 140px; object-fit: contain;">
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark">({{ $docData['signatures']['qc_analis'] ?: '....................................' }})</div>
                                    <div class="small text-muted">{{ $docData['signatures']['qc_analis_role'] ?? 'QC Analis' }}</div>
                                    @if(!empty($docData['signatures']['qc_analis_date']))
                                        <div class="text-muted" style="font-size: 11px;">Tgl: {{ $docData['signatures']['qc_analis_date'] }}</div>
                                    @endif
                                </div>
                                <div class="col-4">
                                    <div class="small text-muted mb-1">Dicek oleh,</div>
                                    <div style="height: 48px;" class="d-flex align-items-center justify-content-center my-1">
                                        @if(!empty($docData['signatures']['spv_ttd']))
                                            <img src="{{ asset('storage/' . $docData['signatures']['spv_ttd']) }}" alt="TTD SPV" style="max-height: 46px; max-width: 140px; object-fit: contain;">
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark">({{ $docData['signatures']['spv'] ?: '....................................' }})</div>
                                    <div class="small text-muted">{{ $docData['signatures']['spv_role'] ?? 'Staff / SPV / MNG QC' }}</div>
                                    @if(!empty($docData['signatures']['spv_date']))
                                        <div class="text-muted" style="font-size: 11px;">Tgl: {{ $docData['signatures']['spv_date'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Watermark Kode Dokumen di Kanan Bawah --}}
                        <div class="doc-watermark-no">
                            {{ $docData['doc_no'] }}
                        </div>

                    </div>
                </div>

            </div>

        </div>
        @else
        <div class="card border-0 shadow-sm p-5 text-center">
            <h5 class="text-muted">Silakan pilih data SPB Kedatangan untuk melihat dokumen.</h5>
        </div>
        @endif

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

        $('#selectSpb').select2({
            placeholder: '-- Cari / Pilih Nomor SPB (Ketik No. SPB / Supplier) --',
            width: '100%'
        });

        // Switch SPB
        $('#selectSpb').on('change', function() {
            const id = $(this).val();
            if (id) {
                const urlParams = new URLSearchParams(window.location.search);
                const from = urlParams.get('from');
                let targetUrl = "{{ route('doc-rm.index') }}?id=" + id;
                if (from) {
                    targetUrl += "&from=" + encodeURIComponent(from);
                }
                window.location.href = targetUrl;
            }
        });

        var bpsSaveTimeout = null;

        function autoSaveBps(val) {
            clearTimeout(bpsSaveTimeout);
            bpsSaveTimeout = setTimeout(function() {
                const id = $('#selectSpb').val();
                if (!id) return;
                $.ajax({
                    url: "{{ route('doc-rm.update-bps') }}",
                    type: 'POST',
                    data: {
                        id: id,
                        standart_bps: val
                    },
                    success: function(res) {
                        $('#bpsSaveStatus').stop(true, true).fadeIn(150).delay(1500).fadeOut(300);
                    }
                });
            }, 400);
        }

        // Event saat input manual di lembar dokumen berubah
        $('#inputStandartBps').on('input change', function() {
            const val = $(this).val();
            autoSaveBps(val);
        });

        // Download Excel Button Action
        $('#btnDownloadExcel').on('click', function(e) {
            e.preventDefault();
            const id = $('#selectSpb').val();
            if (!id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih SPB',
                    text: 'Silakan pilih SPB terlebih dahulu.'
                });
                return;
            }
            const standartBps = encodeURIComponent($('#inputStandartBps').val() || '');
            window.location.href = "{{ route('doc-rm.export') }}?id=" + id + "&standart_bps=" + standartBps;
        });

        // Approve SPV langsung dari Dokumen RM (mendukung backdate otomatis dari DB / ubah manual)
        $('#btnApproveSpvDoc').on('click', function() {
            const id = $(this).data('id');
            const spb = $(this).data('spb') || ('#' + id);
            const defaultBackdate = $(this).data('default-backdate') || '';
            Swal.fire({
                title: '',
                width: 440,
                padding: '1.25rem',
                html: `
                    <div class="text-center mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:46px; height:46px; background:#eef2ff; color:#405189;">
                            <i class="mdi mdi-check-decagram fs-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2 text-dark">Verifikasi &amp; Approval SPV</h5>
                        <div class="mb-1">
                            <span class="badge bg-light text-dark border px-2 py-1 font-monospace" style="font-size:12px;">SPB: ${spb}</span>
                        </div>
                        <div style="font-size:12.5px; color:#64748b;">
                            Tanda tangan Anda akan muncul pada kolom <strong>Dicek oleh</strong>
                        </div>
                    </div>
                    <div class="text-start bg-light border rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label small fw-semibold mb-0 text-dark">Tanggal Approval</label>
                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">Otomatis dari DB</span>
                        </div>
                        <input type="datetime-local" id="docApproveBackdateInput" class="form-control form-control-sm bg-white" value="${defaultBackdate}">
                        <div class="text-muted mt-1" style="font-size:11px;">
                            Terisi sesuai tanggal disposisi data ini (ubah manual jika perlu).
                        </div>
                    </div>
                `,
                showCancelButton: true,
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-sm px-3 text-white',
                    cancelButton: 'btn btn-sm btn-light border px-3 me-2'
                },
                didOpen: () => {
                    const cBtn = Swal.getConfirmButton();
                    if (cBtn) cBtn.style.backgroundColor = '#405189';
                },
                confirmButtonText: '<i class="mdi mdi-check-bold me-1"></i> Ya, Approve',
                cancelButtonText: 'Batal',
                preConfirm: () => ({
                    approved_at: document.getElementById('docApproveBackdateInput').value || ''
                })
            }).then(function(result) {
                if (!result.isConfirmed) return;
                $.post("{{ url('/rmpm/rm') }}/" + id + "/approve-spv", {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    approved_at: result.value.approved_at
                }).done(function(res) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                }).fail(function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal melakukan Approval SPV.' });
                });
            });
        });
    });
</script>
@include('app.partials.doc-fullscreen', ['part' => 'scripts'])
@endsection