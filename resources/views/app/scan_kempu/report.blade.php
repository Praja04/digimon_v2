@extends('layouts.component.main')

@section('title', 'Laporan Scan QC Kempu')

@section('styles')
    <style>
        .progress-reused {
            height: 6px;
            border-radius: 3px;
            background-color: #e2e8f0;
            overflow: hidden;
        }

        .nav-custom-pills .nav-link {
            color: #475569;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-custom-pills .nav-link:hover {
            background-color: #e2e8f0;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        .nav-custom-pills .nav-link.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            border-color: #2563eb !important;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.25);
        }

        .nav-custom-pills .nav-link .badge-counter {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 9999px;
            background-color: #dbeafe;
            color: #1e40af;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .nav-custom-pills .nav-link.active .badge-counter {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }

        .filter-container {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .filter-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 6px;
            display: block;
        }

        .date-chip {
            cursor: pointer;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            transition: all 0.15s ease-in-out;
            user-select: none;
            background-color: #f8fafc;
        }

        .date-chip:hover {
            border-color: #cbd5e1;
            background-color: #f1f5f9;
        }

        .date-chip.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
            border-color: #2563eb !important;
            font-weight: 600;
        }

        .timeline-container {
            position: relative;
            padding-left: 28px;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            top: 5px;
            bottom: 5px;
            left: 10px;
            width: 2px;
            background: #cbd5e1;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -24px;
            top: 4px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #2563eb;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 2px #bfdbfe;
        }

        .timeline-dot.success {
            background: #16a34a;
            box-shadow: 0 0 0 2px #bbf7d0;
        }

        .timeline-dot.warning {
            background: #f59e0b;
            box-shadow: 0 0 0 2px #fde68a;
        }

        .timeline-dot.danger {
            background: #ef4444;
            box-shadow: 0 0 0 2px #fca5a5;
        }

        .timeline-dot.dark {
            background: #475569;
            box-shadow: 0 0 0 2px #cbd5e1;
        }

        /* Photo Thumbnails in Table & Timeline */
        .photo-thumb-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .photo-thumb-mini {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            background-color: #f8fafc;
        }

        .photo-thumb-mini:hover {
            transform: scale(1.15);
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            z-index: 2;
            border-color: #2563eb;
        }

        .btn-photo-preview {
            padding: 2px 7px;
            font-size: 11px;
        }

        .sortable-th {
            cursor: pointer;
            user-select: none;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }
        .sortable-th:hover {
            background-color: #eef2ff !important;
            color: #2563eb !important;
        }
        .sortable-th .sort-icon {
            font-size: 13px;
            opacity: 0.45;
            margin-left: 4px;
            vertical-align: middle;
        }
        .sortable-th.active-sort {
            color: #2563eb !important;
            background-color: #eff6ff !important;
        }
        .sortable-th.active-sort .sort-icon {
            opacity: 1;
            color: #2563eb;
        }
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .gallery-photo-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .gallery-photo-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37,99,235,0.12);
        }

        .gallery-photo-img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            cursor: pointer;
            background-color: #f1f5f9;
        }

        #modalPhotoViewer {
            z-index: 1065 !important;
        }

        :root {
            --km-surface: #ffffff;
            --km-surface-soft: #f8fafc;
            --km-surface-alt: #f1f5f9;
            --km-border: #e2e8f0;
            --km-border-strong: #cbd5e1;
            --km-text: #334155;
            --km-text-strong: #0f172a;
            --km-muted: #64748b;
        }

        [data-layout-mode="dark"],
        [data-bs-theme="dark"] {
            --km-surface: #1e242b;
            --km-surface-soft: #242b33;
            --km-surface-alt: #2b333d;
            --km-border: rgba(255, 255, 255, 0.1);
            --km-border-strong: rgba(255, 255, 255, 0.18);
            --km-text: #cbd5e1;
            --km-text-strong: #f8fafc;
            --km-muted: #94a3b8;
        }

        .km-surface-soft { background: var(--km-surface-soft); }
        .km-text-strong { color: var(--km-text-strong); }
        .km-text-muted { color: var(--km-muted); }

        .reused-track {
            height: 7px;
            border-radius: 99px;
            background: var(--km-surface-alt);
            overflow: hidden;
        }

        .km-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 99px;
            font-size: 10.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .km-pill-ok { background: rgba(16, 185, 129, .14); color: #047857; border: 1px solid rgba(16, 185, 129, .3); }
        .km-pill-warn { background: rgba(245, 158, 11, .16); color: #b45309; border: 1px solid rgba(245, 158, 11, .35); }
        .km-pill-danger { background: rgba(239, 68, 68, .15); color: #dc2626; border: 1px solid rgba(239, 68, 68, .35); }
        .km-pill-info { background: rgba(14, 165, 233, .14); color: #0284c7; border: 1px solid rgba(14, 165, 233, .3); }
        .km-pill-primary { background: rgba(79, 70, 229, .14); color: #4338ca; border: 1px solid rgba(79, 70, 229, .3); }
        .km-pill-purple { background: rgba(139, 92, 246, .15); color: #6d28d9; border: 1px solid rgba(139, 92, 246, .3); }
        .km-pill-neutral { background: var(--km-surface-alt); color: var(--km-text); border: 1px solid var(--km-border); }

        [data-layout-mode="dark"] .km-pill-ok, [data-bs-theme="dark"] .km-pill-ok { color: #6ee7b7; }
        [data-layout-mode="dark"] .km-pill-warn, [data-bs-theme="dark"] .km-pill-warn { color: #fcd34d; }
        [data-layout-mode="dark"] .km-pill-danger, [data-bs-theme="dark"] .km-pill-danger { color: #fca5a5; }
        [data-layout-mode="dark"] .km-pill-info, [data-bs-theme="dark"] .km-pill-info { color: #7dd3fc; }
        [data-layout-mode="dark"] .km-pill-primary, [data-bs-theme="dark"] .km-pill-primary { color: #a5b4fc; }

        .loc-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
            background: var(--km-surface-alt);
            color: var(--km-text-strong);
            border: 1px solid var(--km-border);
        }

        .loc-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .st-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 99px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
            line-height: 1.25;
            border: 1px solid transparent;
        }

        .st-pill-release { background: rgba(16, 185, 129, .14); color: #047857; border-color: rgba(16, 185, 129, .34); }
        .st-pill-filled { background: rgba(37, 99, 235, .13); color: #1d4ed8; border-color: rgba(37, 99, 235, .32); }
        .st-pill-draft { background: rgba(245, 158, 11, .14); color: #b45309; border: 1px dashed rgba(217, 119, 6, .65); }
        .st-pill-cuci { background: rgba(20, 184, 166, .14); color: #0f766e; border-color: rgba(20, 184, 166, .35); }
        .st-pill-transit { background: rgba(14, 165, 233, .14); color: #0369a1; border-color: rgba(14, 165, 233, .34); }
        .st-pill-received { background: rgba(99, 102, 241, .14); color: #4338ca; border-color: rgba(99, 102, 241, .34); }
        .st-pill-pending { background: rgba(100, 116, 139, .13); color: #475569; border-color: rgba(100, 116, 139, .32); }
        .st-pill-hold { background: rgba(249, 115, 22, .15); color: #c2410c; border-color: rgba(249, 115, 22, .38); }
        .st-pill-repro { background: rgba(192, 38, 211, .13); color: #a21caf; border-color: rgba(192, 38, 211, .34); }
        .st-pill-repair { background: rgba(202, 138, 4, .16); color: #854d0e; border-color: rgba(202, 138, 4, .38); }
        .st-pill-danger { background: rgba(239, 68, 68, .14); color: #dc2626; border-color: rgba(239, 68, 68, .36); }

        .km-modal .modal-content {
            background: var(--km-surface);
            color: var(--km-text);
            border: 1px solid var(--km-border);
            border-radius: 16px;
            overflow: hidden;
        }

        .km-modal .modal-footer {
            background: var(--km-surface-soft);
            border-top: 1px solid var(--km-border);
        }

        .km-timeline-wrap { position: relative; padding-left: 28px; width: 100%; }
        .km-timeline-wrap::before { content: ''; position: absolute; left: 9px; top: 14px; bottom: 14px; width: 2px; background: var(--km-border-strong); }
        .km-timeline-item { position: relative; width: 100%; padding-bottom: 12px; }
        .km-timeline-item:last-child { padding-bottom: 0; }

        .km-timeline-bullet {
            position: absolute; left: -24px; top: 14px; width: 12px; height: 12px;
            border-radius: 50%; background: #4f46e5; border: 2px solid var(--km-surface);
            box-shadow: 0 0 0 2px rgba(79, 70, 229, .35); z-index: 1;
        }
        .km-timeline-bullet.bullet-danger { background: #ef4444; box-shadow: 0 0 0 2px rgba(239, 68, 68, .35); }
        .km-timeline-bullet.bullet-warn { background: #f59e0b; box-shadow: 0 0 0 2px rgba(245, 158, 11, .35); }
        .km-timeline-bullet.bullet-ok { background: #10b981; box-shadow: 0 0 0 2px rgba(16, 185, 129, .35); }
        .km-timeline-bullet.bullet-info { background: #0ea5e9; box-shadow: 0 0 0 2px rgba(14, 165, 233, .35); }
        .km-timeline-bullet.bullet-hold { background: #f97316; box-shadow: 0 0 0 2px rgba(249, 115, 22, .35); }
        .km-timeline-bullet.bullet-repro { background: #c026d3; box-shadow: 0 0 0 2px rgba(192, 38, 211, .35); }
        .km-timeline-bullet.bullet-neutral { background: #64748b; box-shadow: 0 0 0 2px rgba(100, 116, 139, .35); }

        .km-timeline-card {
            width: 100%; background: var(--km-surface-soft); border: 1px solid var(--km-border);
            border-radius: 12px; padding: 12px 16px;
        }

        .km-timeline-head {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 8px; padding-bottom: 8px; border-bottom: 1px dashed var(--km-border);
        }

        .km-timeline-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .km-timeline-time { font-size: 11px; font-family: ui-monospace, Menlo, Consolas, monospace; color: var(--km-muted); white-space: nowrap; display: inline-flex; align-items: center; gap: 4px; }
        .km-timeline-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 16px; margin-top: 8px; font-size: 11.5px; color: var(--km-muted); }
        .km-timeline-meta-item { display: inline-flex; align-items: center; gap: 5px; }
        .km-timeline-notes { margin-top: 8px; padding: 7px 11px; border-radius: 8px; background: var(--km-surface); border: 1px solid var(--km-border); border-left: 3px solid var(--km-border-strong); font-size: 11.5px; color: var(--km-muted); }

        .km-timeline-photos { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .km-timeline-photos .mini-thumb { width: 52px; height: 52px; border-radius: 8px; object-fit: cover; cursor: zoom-in; border: 1px solid var(--km-border); }

        .cycle-photo-card { background: var(--km-surface-soft); border: 1px solid var(--km-border); border-radius: 12px; padding: 14px; }
        .modal-photo-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        @media (max-width: 575.98px) { .modal-photo-grid { grid-template-columns: repeat(2, 1fr); } }

        .modal-photo-box {
            aspect-ratio: 4 / 3; border-radius: 9px; overflow: hidden; border: 1px solid var(--km-border);
            background: var(--km-surface); position: relative; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
        }
        .modal-photo-box.has-img { cursor: zoom-in; }
        .modal-photo-box.has-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .2s ease; }
        .modal-photo-box.has-img:hover img { transform: scale(1.06); }
        .modal-photo-caption { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0, 0, 0, .72)); color: #fff; font-size: 10px; font-weight: 600; padding: 10px 6px 4px; }

        #modalPhotoLightbox { z-index: 1065 !important; }
        #modalPhotoLightbox .modal-content { background: #0f172a; color: #f8fafc; border: 1px solid rgba(255, 255, 255, .12); }
        #lightboxImage { max-height: 72vh; max-width: 100%; object-fit: contain; border-radius: 8px; }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Breadcrumb Header -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-sm-0 fw-bold">Laporan Scan QC Kempu</h4>
                            <span class="text-muted fs-12">Monitoring & rekap riwayat pemeriksaan Quality Control (QC PM & QC
                                Proses)</span>
                        </div>
                        <div class="page-title-right d-flex align-items-center gap-2 mt-2 mt-sm-0 flex-wrap">
                            {{-- <a href="{{ route('scan-kempu.pm.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="ri-package-line me-1"></i> Buka QC PM
                            </a>
                            <a href="{{ route('scan-kempu.proses.index') }}" class="btn btn-outline-success btn-sm">
                                <i class="ri-flask-line me-1"></i> Buka QC Proses
                            </a> --}}
                            <button type="button" class="btn btn-success btn-sm" id="btnExportCsv">
                                <i class="ri-file-excel-2-line me-1"></i> Export CSV
                            </button>
                            <button type="button" class="btn btn-light btn-sm" onclick="window.print()">
                                <i class="ri-printer-line me-1"></i> Cetak
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI Metric Cards (5 Tiles + Summary PO Dinamis) -->
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="badge bg-info-subtle text-info fs-11">
                    <i class="ri-filter-3-line me-1"></i>Summary Dinamis (Mengikuti Filter Aktif): <strong id="summaryFilterTag">Hari Ini</strong>
                </span>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
                <!-- Card 1: Total Scan QC -->
                <div class="col">
                    <div class="card card-animate border-0 shadow-sm h-100"
                        style="border-left: 4px solid #2563eb !important;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1" id="kpiLabel1">Total Scan QC (Filter)</p>
                                    <h3 class="fw-bold mb-0 text-primary" id="kpiVal1">0 <span class="fs-13 fw-normal text-muted">Scan</span></h3>
                                    <span class="text-muted fs-11 mt-1 d-block" id="kpiSub1">0 Kempu Unik</span>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title rounded-circle fs-20"
                                        style="background: #dbeafe; color: #1e40af;">
                                        <i class="ri-qr-scan-2-line"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: QC Packaging Material (PM) -->
                <div class="col">
                    <div class="card card-animate border-0 shadow-sm h-100"
                        style="border-left: 4px solid #16a34a !important;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1" id="kpiLabel2">QC PM (Filter)</p>
                                    <h3 class="fw-bold mb-0 text-success" id="kpiVal2">0 <span class="fs-13 fw-normal text-muted">Scan</span></h3>
                                    <span class="badge bg-soft-success text-success fs-11 mt-1" id="kpiSub2">Lolos / OK: 0</span>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title rounded-circle fs-20"
                                        style="background: #dcfce7; color: #16a34a;">
                                        <i class="ri-shield-check-line"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: QC Proses (Pre Cuci & After Filling) -->
                <div class="col">
                    <div class="card card-animate border-0 shadow-sm h-100"
                        style="border-left: 4px solid #0d9488 !important;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1" id="kpiLabel3">QC Proses (Filter)</p>
                                    <h3 class="fw-bold mb-0" style="color: #0f766e;" id="kpiVal3">0 <span class="fs-13 fw-normal text-muted">Scan</span></h3>
                                    <span class="badge fs-11 mt-1" style="background: #ccfbf1; color: #0f766e;" id="kpiSub3">Pre Cuci &amp; After Filling</span>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title rounded-circle fs-20"
                                        style="background: #ccfbf1; color: #0f766e;">
                                        <i class="ri-flask-line"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Masalah / Reject & Hold -->
                <div class="col">
                    <div class="card card-animate border-0 shadow-sm h-100"
                        style="border-left: 4px solid #ef4444 !important;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1" id="kpiLabel4">Reject &amp; Hold (Filter)</p>
                                    <h3 class="fw-bold mb-0 text-danger" id="kpiVal4">0 <span class="fs-13 fw-normal text-muted">Kasus</span></h3>
                                    <span class="text-muted fs-11 mt-1 d-block" id="kpiSub4">Reject: 0 | Hold: 0</span>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title rounded-circle fs-20"
                                        style="background: #fee2e2; color: #dc2626;">
                                        <i class="ri-error-warning-line"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Summary PO (Dinamis mengikuti Filter) -->
                <div class="col">
                    <div class="card card-animate border-0 shadow-sm h-100"
                        style="border-left: 4px solid #0284c7 !important; cursor: pointer;"
                        id="cardPoSummaryTrigger" title="Klik untuk melihat rincian count kempu per PO">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Summary PO (Filter)</p>
                                    <h3 class="fw-bold mb-0 text-info" id="kpiValPo">0 PO</h3>
                                    <span class="text-muted fs-11 mt-1 d-block" id="kpiSubPo">0 Kempu Unik (klik rincian)</span>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title rounded-circle fs-20"
                                        style="background: #e0f2fe; color: #0284c7;">
                                        <i class="ri-shopping-bag-3-line"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation & Main Content Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header border-bottom py-3 px-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <!-- Navigation Custom Pills -->
                        <ul class="nav nav-custom-pills gap-2" id="reportTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tabHistoryLink" data-bs-toggle="tab" href="#paneHistory"
                                    role="tab">
                                    <i class="ri-history-line"></i>
                                    Log Riwayat Scan QC
                                    <span class="badge-counter" id="badgeCounterHistory">-</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tabCurrentLink" data-bs-toggle="tab" href="#paneCurrent"
                                    role="tab">
                                    <i class="ri-archive-line"></i>
                                    Kempu Aktif di Area QC
                                    <span class="badge-counter" id="badgeCounterCurrent">-</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Right Stats Pill Info -->
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-soft-primary text-primary px-3 py-2 fs-12 rounded-pill">
                                <i class="ri-shield-flash-line me-1"></i> Force Scan: <strong
                                    id="kpiForceScanBadge">{{ $statsData['total_force_all'] ?? 0 }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Filter Box Container -->
                    <div class="filter-container mb-4">
                        <div class="row g-3 align-items-end">
                            <!-- Filter 1: Klasifikasi QC (QC PM / QC Proses / Force Scan) -->
                            <div class="col-lg-3 col-md-6">
                                <label class="filter-label">
                                    <i class="ri-filter-3-line text-primary me-1"></i> Klasifikasi QC
                                </label>
                                <select class="form-select form-select-sm fw-semibold" id="filterQcCategory">
                                    <option value="all">Semua Klasifikasi QC</option>
                                    <option value="qc-pm">QC PM (Packaging Material)</option>
                                    <option value="qc-proses">QC Proses (Pre Cuci &amp; Filling)</option>
                                    <option value="qc-force">Force Scan (Manual Override)</option>
                                </select>
                            </div>

                            <!-- Filter 2: Hasil Keputusan -->
                            <div class="col-lg-3 col-md-6">
                                <label class="filter-label">
                                    <i class="ri-checkbox-circle-line text-success me-1"></i> Hasil Keputusan
                                </label>
                                <select class="form-select form-select-sm" id="filterActionResult">
                                    <option value="all">Semua Hasil</option>
                                    <option value="OK">Lolos / Release (OK)</option>
                                    <option value="HOLD">Tahan / Evaluasi (HOLD)</option>
                                    <option value="REPRO">Repro (Produk Reject ke Produksi)</option>
                                    <option value="NOT_OK">Reject / Kirim Workshop</option>
                                    <option value="SCRAPPED">Scrap</option>
                                </select>
                            </div>

                            <!-- Filter 3: Quick Date Chips -->
                            <div class="col-lg-4 col-md-8">
                                <label class="filter-label">
                                    <i class="ri-calendar-line text-info me-1"></i> Periode Waktu
                                </label>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="date-chip active" data-range="today">Hari Ini</span>
                                    <span class="date-chip" data-range="7days">7 Hari</span>
                                    <span class="date-chip" data-range="this_month">Bulan Ini</span>
                                    <span class="date-chip" data-range="all">Semua</span>
                                </div>
                            </div>

                            <!-- Filter 4: Reset Button -->
                            <div class="col-lg-2 col-md-4 text-lg-end">
                                <button type="button" class="btn btn-outline-danger btn-sm w-100"
                                    id="btnResetFilter">
                                    <i class="ri-refresh-line me-1"></i> Reset Filter
                                </button>
                            </div>
                        </div>

                        <!-- Secondary Row: Date Pickers, Photo Filter & Search -->
                        <div class="row g-3 align-items-end mt-1 pt-3">
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <label class="filter-label">Dari Tanggal</label>
                                <input type="date" class="form-control form-control-sm" id="filterStartDate"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <label class="filter-label">Sampai Tanggal</label>
                                <input type="date" class="form-control form-control-sm" id="filterEndDate"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <label class="filter-label"><i class="ri-camera-3-line text-info me-1"></i> Foto Filling</label>
                                <select class="form-select form-select-sm" id="filterHasPhoto">
                                    <option value="all">Semua Data</option>
                                    <option value="yes">Ada Foto</option>
                                    <option value="no">Tanpa Foto</option>
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-9 col-sm-6">
                                <label class="filter-label">Pencarian Cepat</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i
                                            class="ri-search-line text-muted"></i></span>
                                    <input type="text" class="form-control" id="filterSearch"
                                        placeholder="Cari ID Kempu, RFID, No SPB, No PO, Catatan, Petugas...">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <label class="filter-label">Tampilkan</label>
                                <select class="form-select form-select-sm" id="filterPerPage">
                                    <option value="10">10 Baris</option>
                                    <option value="20" selected>20 Baris</option>
                                    <option value="50">50 Baris</option>
                                    <option value="100">100 Baris</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Contents -->
                    <div class="tab-content" id="reportTabsContent">
                        <!-- PANE 1: Riwayat Log Scan QC -->
                        <div class="tab-pane fade show active" id="paneHistory" role="tabpanel">
                            <div class="table-responsive border rounded mb-3">
                                <table class="table table-hover align-middle table-nowrap mb-0" id="tableHistory">
                                    <thead class="table-light">
                                        <tr class="fs-12 text-uppercase text-muted">
                                            <th class="text-center" style="width: 45px;">No</th>
                                            <th class="sortable-th" data-table="history" data-sort="created_at" style="width: 130px;">Waktu Scan <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="sortable-th" data-table="history" data-sort="id_kempu">ID Kempu &amp; RFID <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th>Klasifikasi QC</th>
                                            <th class="sortable-th" data-table="history" data-sort="action">Aksi Pemeriksaan <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="sortable-th" data-table="history" data-sort="no_po">No. PO <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="text-center">Foto Filling</th>
                                            <th>Perpindahan Lokasi</th>
                                            <th class="text-center sortable-th" data-table="history" data-sort="reused_count">Siklus Reused <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="text-center sortable-th" data-table="history" data-sort="action_result">Hasil <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th>Petugas &amp; Catatan</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyHistory">
                                        <tr>
                                            <td colspan="13" class="text-center py-5 text-muted">
                                                <div class="spinner-border spinner-border-sm text-primary me-2"
                                                    role="status"></div>
                                                Memuat data riwayat QC...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Container -->
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
                                <div class="text-muted fs-13" id="paginationInfoHistory">
                                    Menampilkan 0 dari 0 data
                                </div>
                                <ul class="pagination pagination-sm mb-0" id="paginationLinksHistory"></ul>
                            </div>
                        </div>

                        <!-- PANE 2: Kempu Aktif di Lokasi QC -->
                        <div class="tab-pane fade" id="paneCurrent" role="tabpanel">
                            <div class="table-responsive border rounded mb-3">
                                <table class="table table-hover align-middle table-nowrap mb-0" id="tableCurrent">
                                    <thead class="table-light">
                                        <tr class="fs-12 text-uppercase text-muted">
                                            <th class="text-center" style="width: 45px;">No</th>
                                            <th class="sortable-th" data-table="current" data-sort="id_kempu">ID Kempu <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th>RFID</th>
                                            <th class="sortable-th" data-table="current" data-sort="current_location">Lokasi Fisik <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="sortable-th" data-table="current" data-sort="current_status">Status Saat Ini <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="sortable-th" data-table="current" data-sort="no_po">No. PO Filling <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="text-center">Foto Filling</th>
                                            <th class="text-center sortable-th" data-table="current" data-sort="reused_count">Siklus Reused <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th class="sortable-th" data-table="current" data-sort="last_scanned_at">Terakhir Diperiksa <i class="ri-arrow-up-down-line sort-icon"></i></th>
                                            <th>Keterangan / SPB</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyCurrent">
                                        <tr>
                                            <td colspan="11" class="text-center py-5 text-muted">
                                                <div class="spinner-border spinner-border-sm text-primary me-2"
                                                    role="status"></div>
                                                Memuat data kempu aktif...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Container -->
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
                                <div class="text-muted fs-13" id="paginationInfoCurrent">
                                    Menampilkan 0 dari 0 data
                                </div>
                                <ul class="pagination pagination-sm mb-0" id="paginationLinksCurrent"></ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- MODAL RINCIAN SUMMARY PO (DINAMIS MENGIKUTI FILTER) -->
    <div class="modal fade" id="modalPoSummary" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light border-bottom py-3">
                    <h5 class="modal-title fs-15 fw-bold mb-0">
                        <i class="ri-shopping-bag-3-line text-info me-1"></i> Rincian Jumlah Kempu per No. PO
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light fs-12">
                                <tr>
                                    <th class="ps-3" style="width: 45px;">No</th>
                                    <th>No. PO / SPB</th>
                                    <th class="text-end pe-3">Jumlah Kempu Unik</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyPoSummary">
                                <tr><td colspan="3" class="text-center py-3 text-muted fs-12">Memuat data...</td></tr>
                            </tbody>
                            <tfoot class="table-light fw-bold fs-12">
                                <tr>
                                    <td colspan="2" class="ps-3">Total Kempu Unik (Filter Aktif)</td>
                                    <td class="text-end pe-3 text-info" id="poSummaryGrandTotal">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-2">
                    <span class="text-muted fs-11 me-auto">Klik baris PO untuk filter tabel</span>
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL: TRACEABILITY, MULTI-CYCLE PHOTOS & TIMELINE ===================== --}}
    <div class="modal fade km-modal" id="modalTraceabilityHistory" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                            style="width:36px; height:36px; background:rgba(255,255,255,.18)">
                            <i class="ri-route-line fs-18"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">Detail Traceability &amp; Dokumentasi Kempu</h5>
                            <span class="fs-12 text-white-50" id="modalHistorySubtitle">ID Kempu: -</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-3 p-lg-4">
                    {{-- Quick Profile Card --}}
                    <div class="p-3 rounded-3 km-surface-soft border mb-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-6 col-lg-3">
                                <div class="fs-11 km-text-muted text-uppercase fw-semibold">ID Kempu &amp; RFID</div>
                                <div class="d-flex align-items-center gap-1 mt-1">
                                    <span class="fw-bold fs-15 km-text-strong font-monospace" id="modalKempuId">-</span>
                                    <span id="modalKempuFormatBadge"></span>
                                </div>
                                <div class="fs-11 km-text-muted mt-1" id="modalKempuRfid">RFID: -</div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="fs-11 km-text-muted text-uppercase fw-semibold">Lokasi &amp; Status</div>
                                <div class="mt-1" id="modalKempuLocBadge">-</div>
                                <div class="fs-11 km-text-muted mt-1" id="modalKempuStatus">-</div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="fs-11 km-text-muted text-uppercase fw-semibold">Siklus Reused</div>
                                <div class="fw-bold fs-14 km-text-strong mt-1" id="modalKempuReused">0 / 21x</div>
                                <div class="reused-track mt-1">
                                    <div class="h-100 bg-success" id="modalReusedProgress" style="width:0%"></div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <div class="fs-11 km-text-muted text-uppercase fw-semibold">Fisik &amp; Tag</div>
                                <div class="mt-1 d-flex flex-wrap gap-1 align-items-center">
                                    <span id="modalKempuCond"></span>
                                    <span id="modalKempuTags" class="d-inline-flex gap-1"></span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-3 pt-2 mt-2 border-top fs-12 km-text-muted">
                            <span><i class="ri-file-list-3-line text-primary me-1"></i>No. SPB: <strong class="km-text-strong" id="modalKempuSpb">-</strong></span>
                            <span><i class="ri-shopping-bag-3-line text-info me-1"></i>No. PO Terakhir: <strong class="km-text-strong" id="modalKempuPo">-</strong></span>
                            <span><i class="ri-calendar-line text-success me-1"></i>Tgl GR: <strong class="km-text-strong" id="modalKempuGrDate">-</strong></span>
                        </div>
                    </div>

                    {{-- Tabs inside Modal --}}
                    <ul class="nav nav-pills gap-2 mb-3" id="modalTraceTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-1 px-3 fs-12 fw-semibold" id="tabPhotosBtn"
                                data-bs-toggle="pill" data-bs-target="#tabPhotosPane" type="button" role="tab">
                                <i class="ri-image-2-line me-1"></i>Dokumentasi Foto per Siklus <span
                                    class="badge bg-dark bg-opacity-25 text-reset ms-1" id="modalCycleCountBadge">0</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1 px-3 fs-12 fw-semibold" id="tabTimelineBtn"
                                data-bs-toggle="pill" data-bs-target="#tabTimelinePane" type="button" role="tab">
                                <i class="ri-history-line me-1"></i>Timeline Audit Trail <span
                                    class="badge bg-dark bg-opacity-25 text-reset ms-1" id="modalHistoryCountBadge">0</span>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tabPhotosPane" role="tabpanel">
                            <div id="modalCyclesContainer">
                                <div class="text-center py-4 km-text-muted">Memuat dokumentasi foto...</div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tabTimelinePane" role="tabpanel">
                            <div class="km-timeline-wrap" id="modalTimelineContainer">
                                <div class="text-center py-4 km-text-muted">Memuat riwayat pergerakan...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-2 d-flex justify-content-between align-items-center">
                    <div>
                        @can('permission', 'kempu-edit-data')
                        <button type="button" class="btn btn-sm btn-warning fw-semibold d-none" id="btnOpenEditFromDetail">
                            <i class="ri-edit-box-line me-1"></i>Edit Data
                        </button>
                        @endcan
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @include('app.scan_kempu.partials.edit_data_modal')

    {{-- ===================== MODAL: FULL-SCREEN PHOTO LIGHTBOX ===================== --}}
    <div class="modal fade" id="modalPhotoLightbox" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-bottom border-secondary border-opacity-25 py-2 px-3">
                    <div>
                        <h6 class="modal-title text-white fw-bold mb-0" id="lightboxTitle">Dokumentasi Foto</h6>
                        <small class="text-white-50" id="lightboxSubtitle">-</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-secondary" id="lightboxCounter">1 / 1</span>
                        <a href="#" target="_blank" id="lightboxOpenOriginal" class="btn btn-xs btn-outline-light py-1 px-2 fs-11">
                            <i class="ri-external-link-line me-1"></i>Buka Asli
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body text-center p-3 position-relative" style="min-height: 360px;">
                    <button type="button" id="btnLightboxPrev"
                        class="btn btn-dark bg-opacity-75 position-absolute top-50 start-0 translate-middle-y ms-2 rounded-circle"
                        style="width:40px; height:40px; z-index:5;">
                        <i class="ri-arrow-left-s-line fs-20"></i>
                    </button>
                    <img id="lightboxImage" src="" alt="Foto Dokumentasi Kempu">
                    <button type="button" id="btnLightboxNext"
                        class="btn btn-dark bg-opacity-75 position-absolute top-50 end-0 translate-middle-y me-2 rounded-circle"
                        style="width:40px; height:40px; z-index:5;">
                        <i class="ri-arrow-right-s-line fs-20"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PHOTO VIEWER / LIGHTBOX PREVIEW -->
    <div class="modal fade" id="modalPhotoViewer" tabindex="-1" aria-labelledby="modalPhotoViewerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white py-2">
                    <h6 class="modal-title fs-14 fw-bold" id="modalPhotoViewerLabel">
                        <i class="ri-image-line me-1"></i> Dokumentasi Foto Filling Kempu
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 text-center bg-black">
                    <div class="d-flex align-items-center justify-content-center" style="min-height: 400px; max-height: 550px;">
                        <img src="" id="photoViewerMainImg" class="img-fluid rounded" style="max-height: 520px; object-fit: contain;" alt="Foto Filling Kempu">
                    </div>
                </div>
                <div class="modal-footer bg-light d-flex align-items-center justify-content-between py-2">
                    <div class="text-start">
                        <span class="fw-bold text-dark fs-13 d-block" id="photoViewerTitle">Foto 1: Kondisi Kempu</span>
                        <small class="text-muted fs-11" id="photoViewerSubtitle">ID Kempu: - | No PO: -</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="btn-group btn-group-sm" id="photoViewerNavButtons" role="group">
                            <!-- Nav buttons for Foto 1-4 -->
                        </div>
                        <a href="#" target="_blank" id="btnPhotoViewerOpenRaw" class="btn btn-outline-secondary btn-sm" title="Buka Gambar Asli">
                            <i class="ri-external-link-line me-1"></i> Tab Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const WAREHOUSE_API = "{{ env('WAREHOUSE_API_URL', 'http://127.0.0.1:8000/api') }}";
        const ROUTE_REPORT_DATA = "{{ route('scan-kempu.report.data') }}";
        const ROUTE_REPORT_EXPORT = "{{ route('scan-kempu.report.export') }}";
        const ROUTE_REPORT_STATS = "{{ route('scan-kempu.report.stats') }}";
        const ROUTE_HISTORY_BASE = "{{ url('/scan-kempu/report/history') }}";

        // Foto Labels standard (Before & After 8 Foto, dan Legacy 4 Foto)
        const PHOTO_TITLES = {
            'foto_before_1': 'Foto Before 1: Kondisi Luar Kempu (Sebelum Isi)',
            'foto_before_2': 'Foto Before 2: Valve / Katup / Tutup Bawah (Sebelum Isi)',
            'foto_before_3': 'Foto Before 3: Plat Identitas / Segel (Sebelum Isi)',
            'foto_before_4': 'Foto Before 4: Tutup Atas / Indikator (Sebelum Isi)',
            'foto_after_1': 'Foto After 1: Kondisi Luar Kempu (Setelah Isi)',
            'foto_after_2': 'Foto After 2: Valve / Katup Tersegel (Setelah Isi)',
            'foto_after_3': 'Foto After 3: Plat Identitas / Label PO (Setelah Isi)',
            'foto_after_4': 'Foto After 4: Tutup Atas Tersegel (Setelah Isi)',
            'foto_1': 'Foto 1: Kondisi Luar Kempu',
            'foto_2': 'Foto 2: Valve / Katup / Tutup Bawah',
            'foto_3': 'Foto 3: Plat Identitas / Segel',
            'foto_4': 'Foto 4: Tutup Atas / Indikator Isi',
        };

        function getCleanPhotoKeys(photos) {
            if (!photos) return [];
            const allKeys = Object.keys(photos).filter(k => photos[k]);
            const hasBeforeOrAfter = allKeys.some(k => k.startsWith('foto_before_') || k.startsWith('foto_after_'));
            if (hasBeforeOrAfter) {
                const ordered = [
                    'foto_before_1', 'foto_before_2', 'foto_before_3', 'foto_before_4',
                    'foto_after_1', 'foto_after_2', 'foto_after_3', 'foto_after_4'
                ];
                return ordered.filter(k => photos[k]);
            }
            return allKeys;
        }

        function getPhotoShortLabel(key) {
            if (key.startsWith('foto_before_')) return 'Before ' + key.replace('foto_before_', '');
            if (key.startsWith('foto_after_')) return 'After ' + key.replace('foto_after_', '');
            if (key.startsWith('foto_')) return 'Foto ' + key.replace('foto_', '');
            return key.toUpperCase();
        }

        // Helper: Resolve Photo URL through digimon_v2 Photo Proxy to avoid CORS
        function resolvePhotoUrl(rawUrlOrPath) {
            if (!rawUrlOrPath) return '';
            if (typeof rawUrlOrPath !== 'string') return '';
            if (rawUrlOrPath.includes('/scan-kempu/report/photo')) {
                return rawUrlOrPath;
            }
            return `{{ route('scan-kempu.report.photo') }}?path=${encodeURIComponent(rawUrlOrPath)}`;
        }

        $(document).ready(function() {
            let currentViewMode = 'history'; // 'history' | 'current'
            let currentPageHistory = 1;
            let currentPageCurrent = 1;
            let historySortBy = 'created_at';
            let historySortOrder = 'desc';
            let currentSortBy = 'last_scanned_at';
            let currentSortOrder = 'desc';
            let searchDebounceTimer = null;

            function escHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderPoSummary(poSum) {
                const rows = (poSum && poSum.rows) ? poSum.rows : [];
                const totalPo = (poSum && poSum.total_po !== undefined) ? poSum.total_po : 0;
                const grandTotal = (poSum && poSum.grand_total !== undefined) ? poSum.grand_total : 0;
                $('#kpiValPo').text(`${Number(totalPo).toLocaleString('id-ID')} PO`);
                $('#kpiSubPo').text(`${Number(grandTotal).toLocaleString('id-ID')} Kempu Unik (klik rincian)`);
                $('#poSummaryGrandTotal').text(Number(grandTotal).toLocaleString('id-ID'));

                const tbody = $('#tbodyPoSummary');
                if (!rows.length) {
                    tbody.html('<tr><td colspan="3" class="text-center py-3 text-muted fs-12">Tidak ada data PO pada filter aktif.</td></tr>');
                    return;
                }

                tbody.html(rows.map((r, idx) => {
                    const poText = r.po_number || 'Tanpa PO';
                    const isEmptyPo = (poText === 'Tanpa PO');
                    return `<tr class="${isEmptyPo ? '' : 'po-summary-row'}" data-po="${escHtml(poText)}" style="${isEmptyPo ? '' : 'cursor:pointer;'}">
                        <td class="ps-3 text-muted fs-12">${idx + 1}</td>
                        <td class="fs-12 fw-semibold ${isEmptyPo ? 'text-muted fst-italic' : 'font-monospace text-primary'}">${escHtml(poText)}</td>
                        <td class="text-end pe-3 fw-bold fs-12">${Number(r.kempu_count || 0).toLocaleString('id-ID')}</td>
                    </tr>`;
                }).join(''));
            }

            function updateSortIcons(tableType, sortBy, sortOrder) {
                $(`.sortable-th[data-table="${tableType}"]`).each(function() {
                    const col = $(this).data('sort');
                    const icon = $(this).find('i.sort-icon');
                    if (col === sortBy) {
                        $(this).addClass('active-sort');
                        icon.removeClass('ri-arrow-up-down-line ri-arrow-up-s-fill ri-arrow-down-s-fill')
                            .addClass(sortOrder === 'asc' ? 'ri-arrow-up-s-fill' : 'ri-arrow-down-s-fill');
                    } else {
                        $(this).removeClass('active-sort');
                        icon.removeClass('ri-arrow-up-s-fill ri-arrow-down-s-fill')
                            .addClass('ri-arrow-up-down-line');
                    }
                });
            }

            $(document).on('click', '.sortable-th', function() {
                const tableType = $(this).data('table');
                const field = $(this).data('sort');
                const descDefaults = ['created_at', 'reused_count', 'last_scanned_at'];
                if (tableType === 'history') {
                    if (historySortBy === field) {
                        historySortOrder = (historySortOrder === 'asc') ? 'desc' : 'asc';
                    } else {
                        historySortBy = field;
                        historySortOrder = descDefaults.includes(field) ? 'desc' : 'asc';
                    }
                    updateSortIcons('history', historySortBy, historySortOrder);
                    currentPageHistory = 1;
                } else {
                    if (currentSortBy === field) {
                        currentSortOrder = (currentSortOrder === 'asc') ? 'desc' : 'asc';
                    } else {
                        currentSortBy = field;
                        currentSortOrder = descDefaults.includes(field) ? 'desc' : 'asc';
                    }
                    updateSortIcons('current', currentSortBy, currentSortOrder);
                    currentPageCurrent = 1;
                }
                loadReportData();
            });

            $('#cardPoSummaryTrigger').on('click', function() {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPoSummary')).show();
            });

            $(document).on('click', '.po-summary-row', function() {
                const po = $(this).data('po');
                if (!po || po === 'Tanpa PO') return;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPoSummary')).hide();
                $('#filterSearch').val(po);
                resetPage();
                loadReportData();
            });

            updateSortIcons('history', historySortBy, historySortOrder);
            updateSortIcons('current', currentSortBy, currentSortOrder);

            // Load KPI stats awal
            loadStats();

            // Load Data awal
            loadReportData();

            // Tab switch event
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('href');
                if (target === '#paneHistory') {
                    currentViewMode = 'history';
                    loadReportData();
                } else if (target === '#paneCurrent') {
                    currentViewMode = 'current';
                    loadReportData();
                }
            });

            // Date chip quick filter
            $('.date-chip').on('click', function() {
                $('.date-chip').removeClass('active');
                $(this).addClass('active');

                const range = $(this).data('range');
                const today = new Date();
                const formatDate = (d) => d.toISOString().split('T')[0];

                if (range === 'today') {
                    $('#filterStartDate').val(formatDate(today));
                    $('#filterEndDate').val(formatDate(today));
                } else if (range === '7days') {
                    const past = new Date();
                    past.setDate(today.getDate() - 7);
                    $('#filterStartDate').val(formatDate(past));
                    $('#filterEndDate').val(formatDate(today));
                } else if (range === 'this_month') {
                    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
                    $('#filterStartDate').val(formatDate(firstDay));
                    $('#filterEndDate').val(formatDate(today));
                } else if (range === 'all') {
                    $('#filterStartDate').val('');
                    $('#filterEndDate').val('');
                }

                resetPage();
                loadReportData();
            });

            // Filter changes
            $('#filterQcCategory, #filterActionResult, #filterHasPhoto, #filterPerPage').on('change', function() {
                resetPage();
                loadReportData();
            });

            $('#filterStartDate, #filterEndDate').on('change', function() {
                $('.date-chip').removeClass('active');
                resetPage();
                loadReportData();
            });

            $('#filterSearch').on('keyup', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function() {
                    resetPage();
                    loadReportData();
                }, 350);
            });

            // Reset Filter
            $('#btnResetFilter').on('click', function() {
                $('#filterQcCategory').val('all');
                $('#filterActionResult').val('all');
                $('#filterHasPhoto').val('all');
                $('#filterSearch').val('');
                $('#filterPerPage').val('20');

                // Set ke today
                $('.date-chip').removeClass('active');
                $('.date-chip[data-range="today"]').addClass('active');
                const todayStr = new Date().toISOString().split('T')[0];
                $('#filterStartDate').val(todayStr);
                $('#filterEndDate').val(todayStr);

                resetPage();
                loadReportData();
                loadStats();
            });

            // Export CSV
            $('#btnExportCsv').on('click', function() {
                const params = buildQueryParams();
                window.location.href = ROUTE_REPORT_EXPORT + '?' + $.param(params);
            });

            function resetPage() {
                currentPageHistory = 1;
                currentPageCurrent = 1;
            }

            function buildQueryParams() {
                return {
                    view_mode: currentViewMode,
                    qc_category: $('#filterQcCategory').val(),
                    action_result: $('#filterActionResult').val(),
                    start_date: $('#filterStartDate').val(),
                    end_date: $('#filterEndDate').val(),
                    has_photo: $('#filterHasPhoto').val(),
                    search: $('#filterSearch').val().trim(),
                    per_page: $('#filterPerPage').val(),
                    sort_by: (currentViewMode === 'history' ? historySortBy : currentSortBy),
                    sort_order: (currentViewMode === 'history' ? historySortOrder : currentSortOrder),
                    page: (currentViewMode === 'history' ? currentPageHistory : currentPageCurrent)
                };
            }

            // AJAX: Load Stats KPI (hanya untuk badge Force Scan global)
            function loadStats() {
                $.ajax({
                    url: ROUTE_REPORT_STATS,
                    method: 'GET',
                    success: function(res) {
                        if (res.status && res.data) {
                            $('#kpiForceScanBadge').text(res.data.total_force_all || 0);
                        }
                    }
                });
            }

            function updateDynamicSummary(mode, summary) {
                const s = summary || {};
                const start = $('#filterStartDate').val();
                const end = $('#filterEndDate').val();
                const search = ($('#filterSearch').val() || '').trim();
                const qcCat = $('#filterQcCategory').val();
                const actRes = $('#filterActionResult').val();
                const hasPhoto = $('#filterHasPhoto').val();

                const tags = [];
                if (mode === 'history') {
                    if (start && end) tags.push(start === end ? start : `${start} s/d ${end}`);
                    else if (start) tags.push(`Dari ${start}`);
                    else if (end) tags.push(`s/d ${end}`);
                    else tags.push('Semua Tanggal');
                    if (qcCat && qcCat !== 'all') tags.push($('#filterQcCategory option:selected').text());
                    if (actRes && actRes !== 'all') tags.push($('#filterActionResult option:selected').text());
                } else {
                    tags.push('Stok Saat Ini');
                }
                if (hasPhoto && hasPhoto !== 'all') tags.push($('#filterHasPhoto option:selected').text());
                if (search) tags.push(`Cari: "${search}"`);
                $('#summaryFilterTag').text(tags.join(' • '));

                if (mode === 'history') {
                    const total = Number(s.total_filtered ?? 0);
                    const unique = Number(s.unique_kempu ?? 0);
                    const pm = Number(s.qc_pm_count ?? 0);
                    const ok = Number(s.ok_count ?? 0);
                    const proses = Number(s.qc_proses_count ?? 0);
                    const rej = Number(s.reject_count ?? 0);
                    const hold = Number(s.hold_count ?? 0);

                    $('#kpiLabel1').text('Total Scan QC (Filter)');
                    $('#kpiVal1').html(`${total.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Scan</span>`);
                    $('#kpiSub1').text(`${unique.toLocaleString('id-ID')} Kempu Unik`);

                    $('#kpiLabel2').text('QC PM (Filter)');
                    $('#kpiVal2').html(`${pm.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Scan</span>`);
                    $('#kpiSub2').text(`Lolos / OK: ${ok.toLocaleString('id-ID')}`);

                    $('#kpiLabel3').text('QC Proses (Filter)');
                    $('#kpiVal3').html(`${proses.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Scan</span>`);
                    $('#kpiSub3').text('Pre Cuci & After Filling');

                    $('#kpiLabel4').text('Reject & Hold (Filter)');
                    $('#kpiVal4').html(`${(rej + hold).toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Kasus</span>`);
                    $('#kpiSub4').html(`Reject: <strong class="text-danger">${rej.toLocaleString('id-ID')}</strong> | Hold: <strong class="text-warning">${hold.toLocaleString('id-ID')}</strong>`);
                } else {
                    const total = Number(s.total_filtered ?? 0);
                    const hasPo = Number(s.has_po_count ?? 0);
                    const norm = Number(s.normal_count ?? 0);
                    const warn = Number(s.warning_count ?? 0);
                    const max = Number(s.max_count ?? 0);

                    $('#kpiLabel1').text('Total Kempu (Filter)');
                    $('#kpiVal1').html(`${total.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Unit</span>`);
                    $('#kpiSub1').text(`Memiliki No. PO: ${hasPo.toLocaleString('id-ID')}`);

                    $('#kpiLabel2').text('Siklus Normal (<18x)');
                    $('#kpiVal2').html(`${norm.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Unit</span>`);
                    $('#kpiSub2').text('Kondisi siklus aman');

                    $('#kpiLabel3').text('Mendekati Batas (18-20x)');
                    $('#kpiVal3').html(`${warn.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Unit</span>`);
                    $('#kpiSub3').text('Perlu perhatian sebelum 21x');

                    $('#kpiLabel4').text('Maksimal (>=21x)');
                    $('#kpiVal4').html(`${max.toLocaleString('id-ID')} <span class="fs-13 fw-normal text-muted">Unit</span>`);
                    $('#kpiSub4').text('Batas siklus reused tercapai');
                }

                renderPoSummary(s.po_summary || { rows: [], total_po: 0, grand_total: 0 });
            }

            // AJAX: Load Report Data
            function loadReportData() {
                const params = buildQueryParams();
                const tbody = currentViewMode === 'history' ? $('#tbodyHistory') : $('#tbodyCurrent');
                const colSpan = currentViewMode === 'history' ? 13 : 11;

                if (tbody.find('tr').length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="${colSpan}" class="text-center py-5 text-muted">
                                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                Memuat data laporan...
                            </td>
                        </tr>
                    `);
                } else {
                    tbody.css('opacity', '0.55');
                }

                $.ajax({
                    url: ROUTE_REPORT_DATA,
                    method: 'GET',
                    data: params,
                    success: function(res) {
                        updateDynamicSummary(currentViewMode, res ? res.summary : null);

                        if (res.status && res.data) {
                            if (currentViewMode === 'history') {
                                renderHistoryTable(res.data, res.pagination);
                            } else {
                                renderCurrentTable(res.data, res.pagination);
                            }
                        } else {
                            tbody.html(`
                                <tr>
                                    <td colspan="${colSpan}" class="text-center py-5 text-muted">
                                        <i class="ri-inbox-line fs-32 d-block text-muted mb-2"></i>
                                        Tidak ada data yang sesuai filter.
                                    </td>
                                </tr>
                            `);
                        }
                    },
                    error: function(xhr) {
                        tbody.html(`
                            <tr>
                                <td colspan="${colSpan}" class="text-center py-4 text-danger">
                                    <i class="ri-error-warning-line fs-24 d-block mb-1"></i>
                                    Gagal memuat data dari server Warehouse.
                                </td>
                            </tr>
                        `);
                    },
                    complete: function() {
                        tbody.css('opacity', '1');
                    }
                });
            }

            // Render Table: Riwayat Log Scan QC
            function renderHistoryTable(items, pagination) {
                const tbody = $('#tbodyHistory');
                tbody.empty();

                $('#badgeCounterHistory').text(pagination ? pagination.total : items.length);

                if (!items || items.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="13" class="text-center py-5 text-muted">
                                <i class="ri-inbox-line fs-32 d-block text-muted mb-2"></i>
                                Tidak ada catatan riwayat scan QC ditemukan.
                            </td>
                        </tr>
                    `);
                    $('#paginationInfoHistory').text('Menampilkan 0 dari 0 data');
                    $('#paginationLinksHistory').empty();
                    return;
                }

                const startIndex = ((pagination.current_page - 1) * pagination.per_page);

                items.forEach((item, idx) => {
                    const dt = item.created_at ? new Date(item.created_at).toLocaleString('id-ID', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }) : '-';

                    // Klasifikasi QC Badge
                    let qcCategoryBadge =
                        '<span class="badge bg-soft-primary text-primary px-2 py-1 fs-11">QC PM</span>';
                    if (item.stage === 'QC_PROSES') {
                        qcCategoryBadge =
                            '<span class="badge bg-soft-success text-success px-2 py-1 fs-11">QC Proses</span>';
                    } else if (item.stage === 'QC_FORCE') {
                        qcCategoryBadge =
                            '<span class="badge bg-soft-danger text-danger px-2 py-1 fs-11"><i class="ri-shield-flash-line me-1"></i>Force Scan</span>';
                    }

                    // Hasil Badge
                    let resultBadge = '<span class="badge bg-success fs-11">OK / Release</span>';
                    if (item.action_result === 'HOLD') {
                        resultBadge = '<span class="badge bg-warning text-dark fs-11">HOLD (Tahan)</span>';
                    } else if (item.action_result === 'REPRO') {
                        resultBadge =
                        '<span class="badge bg-info text-white fs-11">REPRO (Produksi)</span>';
                    } else if (item.action_result === 'NOT_OK') {
                        resultBadge = '<span class="badge bg-danger fs-11">Reject / Repair</span>';
                    } else if (item.action_result === 'SCRAPPED') {
                        resultBadge = '<span class="badge bg-dark fs-11">Scrap / Afkir</span>';
                    }

                    // Reused Progress
                    const reused = item.reused_count || 0;
                    const pct = Math.min(100, Math.round((reused / 21) * 100));
                    let reusedColor = 'bg-success';
                    if (reused >= 21) reusedColor = 'bg-danger';
                    else if (reused >= 18) reusedColor = 'bg-warning';

                    // Actor Operator
                    const actor = item.operator_display_name ||
                        (item.created_by && (item.created_by.nama_lengkap || item.created_by.username)) ||
                        (item.metadata && (item.metadata.operator_name || item.metadata.operator_email)) ||
                        'System';

                    // No PO
                    const noPo = item.no_po || (item.metadata && item.metadata.no_po) || (item.master_kempu?.latest_cycle_filling?.no_po) || (item.master_kempu?.main?.no_po) || '-';

                    // Foto Filling
                    const photos = item.photo_urls || (item.metadata && item.metadata.photos) || (item.master_kempu?.latest_cycle_filling?.photo_urls) || (item.master_kempu?.main?.photo_urls) || {};
                    let photosCell = '<span class="text-muted fs-11">-</span>';
                    const photoKeys = getCleanPhotoKeys(photos);

                    if (photoKeys.length > 0) {
                        const firstPhotoKey = photoKeys[0];
                        const firstPhotoUrl = resolvePhotoUrl(photos[firstPhotoKey]);
                        const photosJsonEscaped = JSON.stringify(photos).replace(/"/g, '&quot;');

                        photosCell = `
                            <div class="photo-thumb-group">
                                <img src="${firstPhotoUrl}" class="photo-thumb-mini" onclick="openPhotoViewer('${item.id_kempu}', '${noPo}', ${photosJsonEscaped}, '${firstPhotoKey}')" title="Klik untuk lihat foto" alt="Foto">
                                <button type="button" class="btn btn-sm btn-outline-info btn-photo-preview rounded-pill" onclick="openPhotoViewer('${item.id_kempu}', '${noPo}', ${photosJsonEscaped}, '${firstPhotoKey}')">
                                    <i class="ri-camera-3-line"></i> ${photoKeys.length} Foto
                                </button>
                            </div>
                        `;
                    }

                    const row = `
                        <tr>
                            <td class="text-center text-muted fs-12">${startIndex + idx + 1}</td>
                            <td class="fs-12 text-muted font-monospace">${dt}</td>
                            <td>
                                <strong class="font-monospace text-primary fs-13 d-block">${item.id_kempu}</strong>
                                <span class="fs-11 text-muted font-monospace">${item.master_kempu?.rfid || '-'}</span>
                            </td>
                            <td>${qcCategoryBadge}</td>
                            <td><strong class="text-dark fs-12">${item.action || '-'}</strong></td>
                            <td><span class="font-monospace fw-semibold text-dark fs-12">${noPo}</span></td>
                            <td class="text-center">${photosCell}</td>
                            <td class="fs-12 text-muted">
                                <span>${item.from_location || '-'}</span> &rarr; <strong class="text-dark">${item.to_location || '-'}</strong>
                            </td>
                            <td class="text-center" style="min-width: 90px;">
                                <span class="fw-bold fs-12">${reused}/21x</span>
                                <div class="progress-reused mt-1">
                                    <div class="progress-bar ${reusedColor}" style="width: ${pct}%"></div>
                                </div>
                            </td>
                            <td class="text-center">${resultBadge}</td>
                            <td>
                                <div class="fw-semibold fs-12 text-body">${escHtml(actor)}</div>
                                <small class="text-muted text-truncate d-block" style="max-width: 170px;" title="${escHtml(item.notes || '')}">${escHtml(item.notes || '-')}</small>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-light border shadow-sm btn-timeline" data-id="${item.id_kempu}" title="Lihat Riwayat Pelacakan">
                                    <i class="ri-history-line me-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });

                renderPagination(pagination, 'History', (p) => {
                    currentPageHistory = p;
                    loadReportData();
                });
            }

            // Render Table: Kempu Aktif di Lokasi QC
            function renderCurrentTable(items, pagination) {
                const tbody = $('#tbodyCurrent');
                tbody.empty();

                $('#badgeCounterCurrent').text(pagination ? pagination.total : items.length);

                if (!items || items.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="11" class="text-center py-5 text-muted">
                                <i class="ri-inbox-line fs-32 d-block text-muted mb-2"></i>
                                Tidak ada kempu aktif di lokasi QC saat ini.
                            </td>
                        </tr>
                    `);
                    $('#paginationInfoCurrent').text('Menampilkan 0 dari 0 data');
                    $('#paginationLinksCurrent').empty();
                    return;
                }

                const startIndex = ((pagination.current_page - 1) * pagination.per_page);

                items.forEach((item, idx) => {
                    const main = item.main || {};
                    const loc = main.current_location || item.current_location || '-';
                    const status = main.current_status || item.current_status || '-';
                    const reused = main.reused_count !== undefined ? main.reused_count : (item
                        .reused_count || 0);

                    const pct = Math.min(100, Math.round((reused / 21) * 100));
                    let reusedColor = 'bg-success';
                    if (reused >= 21) reusedColor = 'bg-danger';
                    else if (reused >= 18) reusedColor = 'bg-warning';

                    const lastScanned = main.last_scanned_at ? new Date(main.last_scanned_at)
                        .toLocaleString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-';

                    // No PO & Photos
                    const noPo = (item.latest_cycle_filling && item.latest_cycle_filling.no_po) || main.no_po || '-';
                    const photos = (item.latest_cycle_filling && item.latest_cycle_filling.photo_urls) || main.photo_urls || {};
                    let photosCell = '<span class="text-muted fs-11">-</span>';
                    const photoKeys = getCleanPhotoKeys(photos);

                    if (photoKeys.length > 0) {
                        const firstPhotoKey = photoKeys[0];
                        const firstPhotoUrl = resolvePhotoUrl(photos[firstPhotoKey]);
                        const photosJsonEscaped = JSON.stringify(photos).replace(/"/g, '&quot;');

                        photosCell = `
                            <div class="photo-thumb-group">
                                <img src="${firstPhotoUrl}" class="photo-thumb-mini" onclick="openPhotoViewer('${item.id_kempu}', '${noPo}', ${photosJsonEscaped}, '${firstPhotoKey}')" title="Klik untuk lihat foto" alt="Foto">
                                <button type="button" class="btn btn-sm btn-outline-info btn-photo-preview rounded-pill" onclick="openPhotoViewer('${item.id_kempu}', '${noPo}', ${photosJsonEscaped}, '${firstPhotoKey}')">
                                    <i class="ri-camera-3-line"></i> ${photoKeys.length} Foto
                                </button>
                            </div>
                        `;
                    }

                    const row = `
                        <tr>
                            <td class="text-center text-muted fs-12">${startIndex + idx + 1}</td>
                            <td><strong class="font-monospace text-primary fs-13">${item.id_kempu}</strong></td>
                            <td class="font-monospace fs-12 text-muted">${item.rfid || '-'}</td>
                            <td><span class="badge bg-light text-dark border px-2 py-1 fs-12">${loc}</span></td>
                            <td><span class="badge bg-soft-primary text-primary px-2 py-1 fs-12">${normalizeKempuStatus(status)}</span></td>
                            <td><span class="font-monospace fw-semibold text-dark fs-12">${noPo}</span></td>
                            <td class="text-center">${photosCell}</td>
                            <td class="text-center" style="min-width: 90px;">
                                <span class="fw-bold fs-12">${reused}/21x</span>
                                <div class="progress-reused mt-1">
                                    <div class="progress-bar ${reusedColor}" style="width: ${pct}%"></div>
                                </div>
                            </td>
                            <td class="fs-12 text-muted font-monospace">${lastScanned}</td>
                            <td class="fs-12 text-muted">
                                ${item.no_spb ? `<span class="badge bg-light text-muted border me-1">SPB: ${escHtml(item.no_spb)}</span>` : ''}
                                <small class="text-muted text-truncate d-block" style="max-width: 170px;" title="${escHtml(item.keterangan || '')}">${escHtml(item.keterangan || '-')}</small>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-light border shadow-sm btn-timeline" data-id="${item.id_kempu}" title="Lihat Riwayat Pelacakan">
                                    <i class="ri-history-line me-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });

                renderPagination(pagination, 'Current', (p) => {
                    currentPageCurrent = p;
                    loadReportData();
                });
            }

            // Pagination Component
            function renderPagination(p, mode, onPageClick) {
                const infoEl = $(`#paginationInfo${mode}`);
                const linksEl = $(`#paginationLinks${mode}`);
                linksEl.empty();

                if (!p || p.total === 0) {
                    infoEl.text('Menampilkan 0 dari 0 data');
                    return;
                }

                const from = ((p.current_page - 1) * p.per_page) + 1;
                const to = Math.min(p.total, p.current_page * p.per_page);
                infoEl.text(`Menampilkan ${from} - ${to} dari total ${p.total} data`);

                if (p.last_page <= 1) return;

                // Tombol Prev
                const prevDisabled = p.current_page === 1 ? 'disabled' : '';
                linksEl.append(`
                    <li class="page-item ${prevDisabled}">
                        <a class="page-link" href="#" data-page="${p.current_page - 1}">&laquo;</a>
                    </li>
                `);

                // Nomor Halaman
                let startPage = Math.max(1, p.current_page - 2);
                let endPage = Math.min(p.last_page, p.current_page + 2);

                if (startPage > 1) {
                    linksEl.append(`<li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>`);
                    if (startPage > 2) linksEl.append(
                        `<li class="page-item disabled"><span class="page-link">...</span></li>`);
                }

                for (let i = startPage; i <= endPage; i++) {
                    const activeClass = i === p.current_page ? 'active' : '';
                    linksEl.append(`
                        <li class="page-item ${activeClass}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>
                    `);
                }

                if (endPage < p.last_page) {
                    if (endPage < p.last_page - 1) linksEl.append(
                        `<li class="page-item disabled"><span class="page-link">...</span></li>`);
                    linksEl.append(
                        `<li class="page-item"><a class="page-link" href="#" data-page="${p.last_page}">${p.last_page}</a></li>`
                    );
                }

                // Tombol Next
                const nextDisabled = p.current_page === p.last_page ? 'disabled' : '';
                linksEl.append(`
                    <li class="page-item ${nextDisabled}">
                        <a class="page-link" href="#" data-page="${p.current_page + 1}">&raquo;</a>
                    </li>
                `);

                linksEl.find('a.page-link').on('click', function(e) {
                    e.preventDefault();
                    const page = parseInt($(this).data('page'));
                    if (page && page >= 1 && page <= p.last_page) {
                        onPageClick(page);
                    }
                });
            }

            // =========================================================================
            // PHOTO VIEWER / LIGHTBOX MODAL HANDLER
            // =========================================================================
            let activeModalPhotos = {};
            let activeModalIdKempu = '';
            let activeModalNoPo = '';

            window.switchPhotoViewerTab = function(key) {
                if (!activeModalPhotos || !activeModalPhotos[key]) return;

                const resolvedUrl = resolvePhotoUrl(activeModalPhotos[key]);
                $('#photoViewerMainImg').attr('src', resolvedUrl);
                $('#btnPhotoViewerOpenRaw').attr('href', resolvedUrl);
                $('#photoViewerTitle').text(PHOTO_TITLES[key] || getPhotoShortLabel(key));

                $('#photoViewerNavButtons .btn').each(function() {
                    const btnKey = $(this).data('key');
                    const isBefore = btnKey && btnKey.startsWith('foto_before_');
                    const isAfter = btnKey && btnKey.startsWith('foto_after_');
                    const baseClass = isBefore ? 'btn-outline-primary' : (isAfter ? 'btn-outline-success' : 'btn-outline-secondary');
                    const activeClass = isBefore ? 'btn-primary text-white' : (isAfter ? 'btn-success text-white' : 'btn-secondary text-white');

                    if (btnKey === key) {
                        $(this).removeClass('btn-outline-primary btn-outline-success btn-outline-secondary').addClass(activeClass);
                    } else {
                        $(this).removeClass('btn-primary btn-success btn-secondary text-white').addClass(baseClass);
                    }
                });
            };

            window.openPhotoViewer = function(idKempu, noPo, photos, selectedKey) {
                if (!photos || Object.keys(photos).length === 0) return;

                const validKeys = getCleanPhotoKeys(photos);
                if (validKeys.length === 0) return;

                activeModalPhotos = photos;
                activeModalIdKempu = idKempu;
                activeModalNoPo = noPo;

                const currentKey = selectedKey && photos[selectedKey] ? selectedKey : validKeys[0];
                const resolvedUrl = resolvePhotoUrl(photos[currentKey]);

                $('#photoViewerMainImg').attr('src', resolvedUrl);
                $('#btnPhotoViewerOpenRaw').attr('href', resolvedUrl);
                $('#photoViewerTitle').text(PHOTO_TITLES[currentKey] || getPhotoShortLabel(currentKey));
                $('#photoViewerSubtitle').text(`ID Kempu: ${idKempu} | No PO: ${noPo || '-'}`);

                const navContainer = $('#photoViewerNavButtons');
                navContainer.empty();

                validKeys.forEach(key => {
                    const label = getPhotoShortLabel(key);
                    const isBefore = key.startsWith('foto_before_');
                    const isAfter = key.startsWith('foto_after_');
                    const baseClass = isBefore ? 'btn-outline-primary' : (isAfter ? 'btn-outline-success' : 'btn-outline-secondary');
                    const activeClass = isBefore ? 'btn-primary text-white' : (isAfter ? 'btn-success text-white' : 'btn-secondary text-white');
                    const btnClass = (key === currentKey) ? activeClass : baseClass;

                    navContainer.append(`
                        <button type="button" id="photoBtn_${key}" data-key="${key}" class="btn btn-sm ${btnClass} px-2" onclick="switchPhotoViewerTab('${key}')">
                            ${label}
                        </button>
                    `);
                });

                const modalEl = document.getElementById('modalPhotoViewer');
                let photoModal = bootstrap.Modal.getInstance(modalEl);
                if (!photoModal) {
                    photoModal = new bootstrap.Modal(modalEl);
                }
                photoModal.show();
            };

            // Event handler untuk membersihkan overlay modal backdrop agar tidak menumpuk / freeze
            $('#modalPhotoViewer').on('hidden.bs.modal', function () {
                if ($('#modalTraceabilityHistory').hasClass('show')) {
                    $('body').addClass('modal-open');
                } else {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('overflow', '');
                }
            });

            $('#modalPhotoLightbox').on('hidden.bs.modal', function () {
                if ($('#modalTraceabilityHistory').hasClass('show')) {
                    $('body').addClass('modal-open');
                } else {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('overflow', '');
                }
            });

            $('#modalTraceabilityHistory').on('hidden.bs.modal', function () {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').css('overflow', '');
            });

            // ===================== MODAL TRACEABILITY DETAIL (UNIFIED WFG STYLE) =====================
            (function() {
                const modalState = {
                    photoGalleryRegistry: {},
                    lightboxList: [],
                    lightboxIndex: 0,
                    currentKempuId: null,
                };

                const LOCATION_LABELS = {
                    'WPM': 'Warehouse PM',
                    'QC_PM': 'QC PM',
                    'PRODUKSI': 'Produksi',
                    'QC_PROSES': 'QC Proses',
                    'WFG': 'Warehouse FG',
                    'WAREHOUSE_PAS': 'Warehouse PAS',
                    'PAS': 'Warehouse PAS',
                    'ENGINEERING_WORKSHOP': 'ENG Workshop',
                    'ENG': 'ENG Workshop',
                    'IN_TRANSIT': 'In Transit',
                    'SCRAP': 'Scrap / Afkir',
                    'PRODUKSI_FORCE': 'Produksi (Force)',
                    'QC_FORCE': 'QC (Force)',
                    'DATA_EDIT': 'Edit Data',
                };

                const LOCATION_DOT_COLORS = {
                    'WPM': '#4f46e5', 'QC_PM': '#f59e0b', 'PRODUKSI': '#0ea5e9',
                    'QC_PROSES': '#f97316', 'WFG': '#10b981', 'WAREHOUSE_PAS': '#8b5cf6',
                    'PAS': '#8b5cf6', 'ENGINEERING_WORKSHOP': '#64748b', 'ENG': '#64748b',
                    'IN_TRANSIT': '#06b6d4', 'SCRAP': '#ef4444', 'PRODUKSI_FORCE': '#ef4444', 'QC_FORCE': '#ef4444',
                    'DATA_EDIT': '#f59e0b',
                };

                const STATUS_BADGE_MAP = {
                    'REGISTERED': { cls: 'st-pill-pending', icon: 'ri-file-add-line' },
                    'GR_COMPLETED': { cls: 'st-pill-pending', icon: 'ri-checkbox-indeterminate-line' },
                    'QC_PM_PENDING': { cls: 'st-pill-pending', icon: 'ri-time-line' },
                    'QC_PRE_CUCI_PENDING': { cls: 'st-pill-pending', icon: 'ri-time-line' },
                    'QC_AFTER_FILLING_PENDING': { cls: 'st-pill-pending', icon: 'ri-time-line' },
                    'WPM_TRANSFER_OUT_TO_PROD': { cls: 'st-pill-transit', icon: 'ri-truck-line' },
                    'PROD_TRANSFER_OUT_TO_WFG': { cls: 'st-pill-transit', icon: 'ri-truck-line' },
                    'WFG_TRANSFER_OUT_TO_PAS': { cls: 'st-pill-transit', icon: 'ri-truck-line' },
                    'PAS_TRANSFER_OUT_TO_BAS': { cls: 'st-pill-transit', icon: 'ri-truck-line' },
                    'WPM_TRANSFER_IN_FROM_PAS': { cls: 'st-pill-received', icon: 'ri-inbox-archive-line' },
                    'PROD_TRANSFER_IN_FROM_WPM': { cls: 'st-pill-received', icon: 'ri-inbox-archive-line' },
                    'WFG_TRANSFER_IN_FROM_PROD': { cls: 'st-pill-received', icon: 'ri-inbox-archive-line' },
                    'PAS_TRANSFER_IN_FROM_BAS': { cls: 'st-pill-received', icon: 'ri-inbox-archive-line' },
                    'PROD_CUCI_KEMPU': { cls: 'st-pill-cuci', icon: 'ri-water-flash-line' },
                    'PROD_FILLING_DRAFT': { cls: 'st-pill-draft', icon: 'ri-draft-line' },
                    'PROD_FILLING_KEMPU': { cls: 'st-pill-filled', icon: 'ri-drop-line' },
                    'QC_PM_RELEASE': { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line' },
                    'QC_PRE_CUCI_RELEASE': { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line' },
                    'QC_AFTER_FILLING_RELEASE': { cls: 'st-pill-release', icon: 'ri-shield-check-line' },
                    'QC_PM_HOLD': { cls: 'st-pill-hold', icon: 'ri-pause-circle-line' },
                    'QC_PRE_CUCI_HOLD': { cls: 'st-pill-hold', icon: 'ri-pause-circle-line' },
                    'QC_AFTER_FILLING_HOLD': { cls: 'st-pill-hold', icon: 'ri-pause-circle-line' },
                    'QC_AFTER_FILLING_REPRO': { cls: 'st-pill-repro', icon: 'ri-loop-left-line' },
                    'PROD_REPRO_KEMPU': { cls: 'st-pill-repro', icon: 'ri-loop-left-line' },
                    'WFG_RETUR_FROM_PAS': { cls: 'st-pill-repro', icon: 'ri-arrow-go-back-line' },
                    'PROD_TRANSFER_IN_FROM_WFG': { cls: 'st-pill-repro', icon: 'ri-arrow-go-back-line' },
                    'ENG_REPAIR': { cls: 'st-pill-repair', icon: 'ri-tools-line' },
                    'QC_AFTER_FILLING_REJECT': { cls: 'st-pill-danger', icon: 'ri-close-circle-line' },
                    'WFG_REJECT_FROM_PROD': { cls: 'st-pill-danger', icon: 'ri-close-circle-line' },
                    'ENG_SCRAP_PRODUKSI': { cls: 'st-pill-danger', icon: 'ri-delete-bin-line' },
                    'SCRAPPED': { cls: 'st-pill-danger', icon: 'ri-forbid-line' },
                };

                function esc(str) {
                    if (str === null || str === undefined) return '-';
                    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                }

                function renderLocationTag(locKey, customLabel) {
                    const key = (locKey || '').toString().toUpperCase().trim();
                    const label = customLabel || LOCATION_LABELS[key] || (locKey || '-');
                    const dotColor = LOCATION_DOT_COLORS[key] || '#94a3b8';
                    return `<span class="loc-tag"><span class="loc-dot" style="background:${dotColor}"></span>${esc(label)}</span>`;
                }

                function renderStatusBadge(statusCode, statusLabel) {
                    const code = (statusCode || '').toString().toUpperCase().trim();
                    const text = statusLabel || (typeof normalizeKempuStatus === 'function' ? normalizeKempuStatus(statusCode) : statusCode) || '-';
                    let cfg = STATUS_BADGE_MAP[code] || { cls: 'st-pill-pending', icon: 'ri-information-line' };
                    return `<span class="st-pill ${cfg.cls}"><i class="${cfg.icon}"></i>${esc(text)}</span>`;
                }

                function getActionBadgeConfig(actionText, actionResult) {
                    const act = (actionText || '').toString().toUpperCase().trim();
                    const res = (actionResult || '').toString().toUpperCase().trim();
                    if (act.includes('DRAFT') || res === 'DRAFT') return { cls: 'st-pill-draft', icon: 'ri-draft-line' };
                    if (act.includes('EXPIRED') || res === 'EXPIRED_CUCI') return { cls: 'st-pill-hold', icon: 'ri-time-line' };
                    if (act.includes('SCRAP') || act.includes('NONAKTIF') || ['SCRAPPED', 'BA_SCRAP', 'TIDAK_BISA_REPAIR'].includes(res)) return { cls: 'st-pill-danger', icon: 'ri-forbid-line' };
                    if (act.includes('REPRO') || res === 'REPRO' || res === 'REPRO_COMPLETED') return { cls: 'st-pill-repro', icon: 'ri-loop-left-line' };
                    if (act.includes('REJECT') || res === 'NOT_OK' || res === 'REJECT') return { cls: 'st-pill-danger', icon: 'ri-close-circle-line' };
                    if (act.includes('HOLD') || res === 'HOLD') return { cls: 'st-pill-hold', icon: 'ri-pause-circle-line' };
                    if (act.includes('REPAIR') || res === 'BISA_REPAIR') return { cls: 'st-pill-repair', icon: 'ri-tools-line' };
                    if (act.includes('LOLOS') || act.includes('RELEASE') || act.includes('PASSED') || ['RELEASE', 'PASSED', 'RESTORED'].includes(res)) return { cls: 'st-pill-release', icon: 'ri-shield-check-line' };
                    if (act.includes('CUCI')) return { cls: 'st-pill-cuci', icon: 'ri-water-flash-line' };
                    if (act.includes('FILLING')) return { cls: 'st-pill-filled', icon: 'ri-drop-line' };
                    if (act.includes('RETUR')) return { cls: 'st-pill-repro', icon: 'ri-arrow-go-back-line' };
                    if (act.includes('TRANSFER OUT') || act.includes('TRANSIT') || res === 'TRANSFERRED') return { cls: 'st-pill-transit', icon: 'ri-truck-line' };
                    if (act.includes('TRANSFER IN') || act.includes('DITERIMA') || res === 'RECEIVED') return { cls: 'st-pill-received', icon: 'ri-inbox-archive-line' };
                    if (['OK', 'SUCCESS'].includes(res)) return { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line' };
                    return { cls: 'st-pill-pending', icon: 'ri-history-line' };
                }

                function renderActionBadge(actionText, actionResult) {
                    const text = actionText || '-';
                    const cfg = getActionBadgeConfig(text, actionResult);
                    return `<span class="st-pill ${cfg.cls}"><i class="${cfg.icon}"></i>${esc(text)}</span>`;
                }

                function renderActionResultBadge(actionResult) {
                    const code = (actionResult || '').toString().toUpperCase().trim();
                    const map = {
                        'OK': { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line', label: 'OK' },
                        'RELEASE': { cls: 'st-pill-release', icon: 'ri-shield-check-line', label: 'RELEASE' },
                        'PASSED': { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line', label: 'PASSED' },
                        'SUCCESS': { cls: 'st-pill-release', icon: 'ri-checkbox-circle-line', label: 'SUCCESS' },
                        'DRAFT': { cls: 'st-pill-draft', icon: 'ri-draft-line', label: 'DRAFT' },
                        'RECEIVED': { cls: 'st-pill-received', icon: 'ri-inbox-archive-line', label: 'RECEIVED' },
                        'TRANSFERRED': { cls: 'st-pill-transit', icon: 'ri-truck-line', label: 'TRANSFERRED' },
                        'HOLD': { cls: 'st-pill-hold', icon: 'ri-pause-circle-line', label: 'HOLD' },
                        'REPRO': { cls: 'st-pill-repro', icon: 'ri-loop-left-line', label: 'REPRO' },
                        'UPDATED': { cls: 'st-pill-draft', icon: 'ri-edit-box-line', label: 'UPDATED' },
                        'NOT_OK': { cls: 'st-pill-danger', icon: 'ri-close-circle-line', label: 'NOT OK' },
                        'REJECT': { cls: 'st-pill-danger', icon: 'ri-close-circle-line', label: 'REJECT' },
                        'SCRAPPED': { cls: 'st-pill-danger', icon: 'ri-forbid-line', label: 'SCRAPPED' },
                    };
                    const cfg = map[code] || { cls: 'st-pill-pending', icon: 'ri-information-line', label: actionResult || '-' };
                    return `<span class="st-pill ${cfg.cls}"><i class="${cfg.icon}"></i>${esc(cfg.label)}</span>`;
                }

                function getResultBulletClass(actionResult, isForce) {
                    if (isForce) return 'bullet-danger';
                    const code = (actionResult || '').toString().toUpperCase().trim();
                    if (['OK', 'RELEASE', 'PASSED', 'SUCCESS', 'RESTORED', 'REPRO_COMPLETED'].includes(code)) return 'bullet-ok';
                    if (['DRAFT', 'BISA_REPAIR', 'UPDATED'].includes(code)) return 'bullet-warn';
                    if (['HOLD', 'EXPIRED_CUCI'].includes(code)) return 'bullet-hold';
                    if (code === 'REPRO') return 'bullet-repro';
                    if (['TRANSFERRED', 'RECEIVED'].includes(code)) return 'bullet-info';
                    if (['REGISTERED'].includes(code)) return 'bullet-neutral';
                    return 'bullet-danger';
                }

                function openLightbox(galleryKey, startIdx) {
                    const list = modalState.photoGalleryRegistry[galleryKey] || [];
                    if (!list.length) return;
                    modalState.lightboxList = list;
                    modalState.lightboxIndex = Math.max(0, Math.min(startIdx || 0, list.length - 1));
                    renderLightboxFrame();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPhotoLightbox')).show();
                }

                function renderLightboxFrame() {
                    const item = modalState.lightboxList[modalState.lightboxIndex];
                    if (!item) return;
                    $('#lightboxImage').attr('src', item.url);
                    $('#lightboxTitle').text(item.title || 'Dokumentasi Foto');
                    $('#lightboxSubtitle').text(item.subtitle || '');
                    $('#lightboxCounter').text((modalState.lightboxIndex + 1) + ' / ' + modalState.lightboxList.length);
                    $('#lightboxOpenOriginal').attr('href', item.url);
                    $('#btnLightboxPrev, #btnLightboxNext').toggle(modalState.lightboxList.length > 1);
                }

                function stepLightbox(dir) {
                    if (modalState.lightboxList.length <= 1) return;
                    modalState.lightboxIndex = (modalState.lightboxIndex + dir + modalState.lightboxList.length) % modalState.lightboxList.length;
                    renderLightboxFrame();
                }

                window.openKempuTraceabilityModal = function(idKempu) {
                    if (!idKempu) return;

                    modalState.currentKempuId = null;
                    $('#btnOpenEditFromDetail').addClass('d-none');

                    $('#modalHistorySubtitle').text('Memuat ID / RFID / PO: ' + idKempu);
                    $('#modalCyclesContainer').html('<div class="text-center py-4 km-text-muted"><i class="ri-loader-4-line ri-spin fs-22 d-block mb-1"></i>Memuat dokumentasi foto siklus...</div>');
                    $('#modalTimelineContainer').html('<div class="text-center py-4 km-text-muted"><i class="ri-loader-4-line ri-spin fs-22 d-block mb-1"></i>Memuat riwayat jejak kempu...</div>');

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTraceabilityHistory')).show();

                    $.get(ROUTE_HISTORY_BASE + '/' + encodeURIComponent(idKempu))
                        .done(function(res) {
                            if (!res.status || !res.kempu) return;
                            const k = res.kempu;
                            const cycles = res.cycle_fillings || [];
                            const histories = res.histories || [];

                            modalState.currentKempuId = k.id_kempu;
                            $('#btnOpenEditFromDetail').removeClass('d-none');

                            $('#modalHistorySubtitle').text('ID Kempu: ' + k.id_kempu + ' • Update terakhir: ' + k.last_scanned_at);
                            $('#modalKempuId').text(k.id_kempu);
                            $('#modalKempuFormatBadge').html(k.is_old_kempu ? '<span class="km-pill km-pill-warn">FORMAT LAMA</span>' : '<span class="km-pill km-pill-primary">STANDAR</span>');
                            $('#modalKempuRfid').text('RFID: ' + k.rfid);
                            $('#modalKempuSpb').text(k.no_spb);
                            $('#modalKempuPo').text(k.no_po);
                            $('#modalKempuGrDate').text(k.gr_date);

                            const locLabel = LOCATION_LABELS[k.current_location] || k.current_location;
                            $('#modalKempuLocBadge').html(renderLocationTag(k.current_location, locLabel));
                            $('#modalKempuStatus').html(renderStatusBadge(k.current_status, k.status_label));

                            const pct = Math.min(100, Math.round((k.reused_count / Math.max(1, k.max_reused)) * 100));
                            $('#modalKempuReused').text(k.reused_count + ' / ' + k.max_reused + 'x (' + pct + '%)');
                            $('#modalReusedProgress').css('width', pct + '%').removeClass('bg-success bg-warning bg-danger')
                                .addClass(k.reused_count >= 21 ? 'bg-danger' : (k.reused_count >= 18 ? 'bg-warning' : 'bg-success'));

                            $('#modalKempuCond').html(k.condition === 'OK' ? '<span class="km-pill km-pill-ok">Fisik OK</span>' : '<span class="km-pill km-pill-danger">NOT OK</span>');
                            $('#modalKempuTags').html(
                                (k.has_barcode ? '<span class="km-pill km-pill-ok">✓ BC</span>' : '<span class="km-pill km-pill-danger">✗ BC</span>') +
                                (k.has_rfid ? '<span class="km-pill km-pill-ok">✓ RF</span>' : '<span class="km-pill km-pill-danger">✗ RF</span>') +
                                (k.has_nti ? '<span class="km-pill km-pill-ok">✓ NTI</span>' : '<span class="km-pill km-pill-danger">✗ NTI</span>')
                            );

                            $('#modalCycleCountBadge').text(cycles.length);
                            $('#modalHistoryCountBadge').text(histories.length);

                            if (!cycles.length) {
                                $('#modalCyclesContainer').html(`
                                    <div class="text-center py-4 km-surface-soft rounded-3 border border-dashed km-text-muted">
                                        <i class="ri-camera-off-line fs-28 d-block mb-1 opacity-50"></i>
                                        <div class="fw-semibold km-text-strong fs-13">Belum ada dokumentasi foto filling pada kempu ini</div>
                                        <small>Foto Before (4) &amp; After (4) akan tersimpan per siklus setelah proses Filling Produksi.</small>
                                    </div>
                                `);
                                bootstrap.Tab.getOrCreateInstance(document.getElementById('tabTimelineBtn')).show();
                            } else {
                                bootstrap.Tab.getOrCreateInstance(document.getElementById('tabPhotosBtn')).show();
                                let cHtml = '<div class="d-flex flex-column gap-3">';
                                cycles.forEach(function(cy, cIdx) {
                                    const ph = cy.photos || {};
                                    const gKey = 'modal_cycle_' + k.id + '_' + cIdx;
                                    const flatList = (ph.photos_list || []).map(p => ({
                                        url: resolvePhotoUrl(p.url),
                                        title: k.id_kempu + ' — ' + p.label,
                                        subtitle: 'Siklus #' + cy.reused_count + 'x • PO: ' + cy.no_po + ' • ' + cy.operator + ' (' + cy.filled_at + ')',
                                    }));
                                    modalState.photoGalleryRegistry[gKey] = flatList;

                                    const buildModalSlots = function(groupObj, prefix, labelText) {
                                        let s = '';
                                        for (let i = 1; i <= 4; i++) {
                                            const rawUrl = groupObj ? groupObj[prefix + i] : null;
                                            if (rawUrl) {
                                                const resolved = resolvePhotoUrl(rawUrl);
                                                const idx = flatList.findIndex(x => x.url === resolved);
                                                s += `<div class="modal-photo-box has-img btn-open-lightbox" data-gallery="${gKey}" data-index="${idx >= 0 ? idx : 0}"><img src="${esc(resolved)}" loading="lazy" alt="${labelText} ${i}"><div class="modal-photo-caption">${labelText} ${i}</div></div>`;
                                            } else {
                                                s += `<div class="modal-photo-box border-dashed km-text-muted"><i class="ri-camera-off-line fs-18 opacity-50"></i><span style="font-size:10px">${labelText} ${i} Kosong</span></div>`;
                                            }
                                        }
                                        return s;
                                    };

                                    const stBadge = cy.is_draft
                                        ? '<span class="km-pill km-pill-warn"><i class="ri-draft-line"></i>DRAFT (' + (ph.total_count || 0) + '/8)</span>'
                                        : '<span class="km-pill km-pill-ok"><i class="ri-checkbox-circle-line"></i>LENGKAP 8/8</span>';

                                    cHtml += `
                                        <div class="cycle-photo-card">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <span class="km-pill km-pill-primary fs-11">Siklus #${cy.reused_count}x</span>
                                                    <span class="fs-12">No. PO: <strong class="km-text-strong">${esc(cy.no_po)}</strong></span>
                                                    ${stBadge}
                                                </div>
                                                <div class="fs-11 km-text-muted"><i class="ri-user-line me-1"></i>${esc(cy.operator)} &bull; <i class="ri-time-line me-1"></i>${esc(cy.filled_at)}</div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-lg-6">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="fs-11 fw-bold text-info text-uppercase"><i class="ri-camera-line me-1"></i>Foto Before Filling</span>
                                                        <span class="km-pill km-pill-info">${ph.before_count || 0} / 4</span>
                                                    </div>
                                                    <div class="modal-photo-grid">${buildModalSlots(ph.before, 'foto_before_', 'Before')}</div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="fs-11 fw-bold text-success text-uppercase"><i class="ri-camera-3-line me-1"></i>Foto After Filling</span>
                                                        <span class="km-pill km-pill-ok">${ph.after_count || 0} / 4</span>
                                                    </div>
                                                    <div class="modal-photo-grid">${buildModalSlots(ph.after, 'foto_after_', 'After')}</div>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                });
                                cHtml += '</div>';
                                $('#modalCyclesContainer').html(cHtml);
                            }

                            if (!histories.length) {
                                $('#modalTimelineContainer').html('<div class="text-center py-4 km-text-muted fs-12">Belum ada riwayat pergerakan tercatat.</div>');
                            } else {
                                let tHtml = '';
                                histories.forEach(function(h) {
                                    let hPhotosHtml = '';
                                    if (h.photos && h.photos.length) {
                                        const gKey = 'hist_' + h.id;
                                        modalState.photoGalleryRegistry[gKey] = h.photos.map(p => ({
                                            url: resolvePhotoUrl(p.url),
                                            title: k.id_kempu + ' — ' + p.label,
                                            subtitle: h.action + ' • ' + h.operator_display_name + ' (' + h.created_at + ')',
                                        }));
                                        hPhotosHtml = '<div class="km-timeline-photos">';
                                        h.photos.forEach((p, pi) => {
                                            hPhotosHtml += `<img src="${esc(resolvePhotoUrl(p.url))}" class="mini-thumb btn-open-lightbox" data-gallery="${gKey}" data-index="${pi}" loading="lazy" title="${esc(p.label)}">`;
                                        });
                                        hPhotosHtml += '</div>';
                                    }

                                    let editDiffHtml = '';
                                    if (h.edit_changes && h.edit_changes.length) {
                                        let rowsHtml = '';
                                        h.edit_changes.forEach(c => {
                                            rowsHtml += `<tr>
                                                <td class="py-1 px-2 fw-semibold">${esc(c.label || c.field)}</td>
                                                <td class="py-1 px-2 text-danger text-decoration-line-through font-monospace">${esc(c.old)}</td>
                                                <td class="py-1 px-2 text-success fw-semibold font-monospace">${esc(c.new)}</td>
                                            </tr>`;
                                        });
                                        editDiffHtml = `
                                            <div class="mt-2 p-2 rounded border bg-warning bg-opacity-10">
                                                ${h.edit_reason ? `<div class="fs-11 mb-1"><strong>Alasan Edit:</strong> ${esc(h.edit_reason)}</div>` : ''}
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered mb-0 fs-11 bg-body">
                                                        <thead><tr class="table-light"><th>Field</th><th>Nilai Lama</th><th>Nilai Baru</th></tr></thead>
                                                        <tbody>${rowsHtml}</tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        `;
                                    }

                                    tHtml += `
                                        <div class="km-timeline-item">
                                            <div class="km-timeline-bullet ${getResultBulletClass(h.action_result, h.is_force)}"></div>
                                            <div class="km-timeline-card">
                                                <div class="km-timeline-head">
                                                    <div class="km-timeline-badges">
                                                        ${renderLocationTag(h.stage)}
                                                        ${renderActionBadge(h.action, h.action_result)}
                                                        ${h.is_force ? '<span class="km-pill km-pill-danger"><i class="ri-shield-flash-line"></i>FORCE</span>' : ''}
                                                        ${h.is_data_edit ? '<span class="km-pill km-pill-warn"><i class="ri-edit-box-line"></i>EDIT DATA</span>' : ''}
                                                        ${renderActionResultBadge(h.action_result)}
                                                    </div>
                                                    <span class="km-timeline-time"><i class="ri-time-line"></i>${esc(h.created_at)}</span>
                                                </div>
                                                <div class="km-timeline-meta">
                                                    <span class="km-timeline-meta-item"><i class="ri-route-line text-primary"></i><span>Rute: <strong class="km-text-strong">${esc(h.from_location)}</strong> <i class="ri-arrow-right-line mx-1"></i> <strong class="km-text-strong">${esc(h.to_location)}</strong></span></span>
                                                    <span class="km-timeline-meta-item"><i class="ri-user-3-line text-info"></i><span>Operator: <strong class="km-text-strong">${esc(h.operator_display_name)}</strong></span></span>
                                                    <span class="km-timeline-meta-item"><i class="ri-refresh-line text-success"></i><span>Siklus: <strong class="km-text-strong">${h.reused_count}x</strong></span></span>
                                                    ${h.no_po ? '<span class="km-timeline-meta-item"><i class="ri-shopping-bag-3-line text-warning"></i><span>PO: <strong class="km-text-strong font-monospace">' + esc(h.no_po) + '</strong></span></span>' : ''}
                                                </div>
                                                ${editDiffHtml || (h.notes ? '<div class="km-timeline-notes"><i class="ri-sticky-note-line me-1"></i>' + esc(h.notes) + '</div>' : '')}
                                                ${hPhotosHtml}
                                            </div>
                                        </div>
                                    `;
                                });
                                $('#modalTimelineContainer').html(tHtml);
                            }
                        })
                        .fail(function(xhr) {
                            const msg = xhr.responseJSON?.message || ('Kempu "' + idKempu + '" tidak ditemukan.');
                            $('#modalCyclesContainer, #modalTimelineContainer').html(`<div class="text-center py-4 text-danger"><i class="ri-error-warning-line fs-24 d-block mb-1"></i><div class="fs-13 fw-semibold">${esc(msg)}</div></div>`);
                        });
                };

                $(document).on('click', '.btn-timeline, .btn-view-history', function() {
                    window.openKempuTraceabilityModal($(this).data('id'));
                });

                $(document).on('click', '#btnOpenEditFromDetail', function() {
                    if (!modalState.currentKempuId || typeof window.openKempuEditModal !== 'function') return;
                    window.openKempuEditModal(modalState.currentKempuId, function() {
                        window.openKempuTraceabilityModal(modalState.currentKempuId);
                    });
                });

                $(document).on('click', '.btn-open-lightbox', function(e) {
                    e.stopPropagation();
                    openLightbox($(this).data('gallery'), parseInt($(this).data('index'), 10) || 0);
                });

                $(document).on('click', '#btnLightboxPrev', () => stepLightbox(-1));
                $(document).on('click', '#btnLightboxNext', () => stepLightbox(1));

                $(document).on('keydown', function(e) {
                    if ($('#modalPhotoLightbox').hasClass('show')) {
                        if (e.key === 'ArrowLeft') stepLightbox(-1);
                        else if (e.key === 'ArrowRight') stepLightbox(1);
                    }
                });
            })();
        });
    </script>
@endsection
