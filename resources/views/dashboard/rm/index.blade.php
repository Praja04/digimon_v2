@extends('layouts.component.main')
@section('title', 'Dashboard - Raw Material (RM)')
@section('styles')
    <style>
        .stats-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.25s ease;
            height: 100%;
            background: #ffffff;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.09);
        }

        .stats-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stats-value {
            font-size: 26px;
            font-weight: 700;
            margin: 10px 0 4px 0;
            line-height: 1.1;
            color: #1e293b;
        }

        .stats-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .stats-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .chart-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            height: 100%;
            background: #ffffff;
        }

        .chart-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
        }

        .chart-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .filter-card {
            background: #ffffff;
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .filter-card .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        .status-accept {
            background-color: #dcfce7;
            color: #15803d;
        }

        .status-reject {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #b45309;
        }

        .status-info {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .bg-primary-light {
            background-color: #e0e7ff;
            color: #4338ca;
        }

        .bg-success-light {
            background-color: #dcfce7;
            color: #15803d;
        }

        .bg-warning-light {
            background-color: #fef3c7;
            color: #b45309;
        }

        .bg-danger-light {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .bg-info-light {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .bg-primary-light {
            background-color: #dbeafe;
            color: #1d4ed8;
        }

        .bg-teal-light {
            background-color: #ccfbf1;
            color: #0f766e;
        }

        #dispositionChartFilterGroup .btn {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
        }

        #dispositionChartFilterGroup .btn.active {
            color: #ffffff !important;
        }

        #dispositionChartFilterGroup .btn[data-disp="all"].active,
        #dispositionChartFilterGroup .btn[data-disp="release"].active {
            background-color: #10b981;
            border-color: #10b981;
        }

        #dispositionChartFilterGroup .btn[data-disp="bersyarat"].active {
            background-color: #f59e0b;
            border-color: #f59e0b;
        }

        #dispositionChartFilterGroup .btn[data-disp="reject"].active {
            background-color: #ef4444;
            border-color: #ef4444;
        }

        #dispositionChartFilterGroup .btn[data-disp="pending"].active {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 10px;
        }

        /* Sugar Priority Cards */
        .sugar-batch-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-left: 4px solid #ef4444;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .sugar-batch-card:hover {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
            transform: translateY(-1px);
            border-color: #e2e8f0;
            border-left-color: #dc2626;
        }

        .section-banner {
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 18px;
            margin-bottom: 20px;
        }

        .section-pill {
            background-color: #3b82f6;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
        }

        /* Detail Standar Mutu per Transaksi Styles */
        .table-row-clickable {
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .table-row-clickable:hover {
            background-color: #f8fafc !important;
        }

        .expanded-detail-row {
            background-color: #f8fafc;
        }

        .param-detail-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            margin: 10px 14px 18px 14px;
            overflow: hidden;
            border-left: 5px solid #4338ca;
        }

        .param-detail-card .sub-header {
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 20px;
        }

        .sub-param-table {
            font-size: 12.5px;
            margin-bottom: 0;
        }

        .sub-param-table th {
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            padding: 10px 14px;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #e2e8f0;
        }

        .sub-param-table td {
            padding: 10px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .sub-param-table tr:hover {
            background-color: #fcfcfd;
        }

        .filter-tab-pill {
            cursor: pointer;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .filter-tab-pill:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #1e293b;
        }

        .filter-tab-pill.active {
            background: #4338ca;
            border-color: #4338ca;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(67, 56, 202, 0.25);
        }

        .disposisi-filter-btn {
            font-size: 11.5px;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .disposisi-filter-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1e293b;
        }

        .disposisi-filter-btn.active {
            background: #1e293b;
            border-color: #1e293b;
            color: #ffffff;
        }

        .compliance-bar-container {
            width: 75px;
            height: 6px;
            background-color: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
        }

        .compliance-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .transition-transform {
            transition: transform 0.2s ease;
        }

        .rotate-180 {
            transform: rotate(180deg);
        }

        /* Responsive Grid & Chart Container Sizing */
        .chart-card, .stats-card, .filter-card, .param-detail-card {
            min-width: 0;
        }

        #qualityChartsGrid > div {
            min-width: 0;
        }

        .apexcharts-canvas {
            max-width: 100% !important;
        }

        /* Responsive Breakpoints for Tablet & Mobile */
        @media (max-width: 991.98px) {
            .page-content {
                padding: calc(70px + 0.75rem) 0.5rem 40px 0.5rem !important;
            }
            .stats-card .card-body {
                padding: 10px 12px !important;
            }
            .stats-icon {
                width: 36px !important;
                height: 36px !important;
                font-size: 18px !important;
                border-radius: 8px !important;
            }
            .stats-value {
                font-size: 19px !important;
                margin: 4px 0 2px 0 !important;
            }
            .stats-label {
                font-size: 10px !important;
                letter-spacing: 0.2px;
            }
            .stats-subtitle {
                font-size: 10px !important;
            }
            .filter-card {
                padding: 12px 14px !important;
                margin-bottom: 14px !important;
            }
            .filter-card .form-label {
                font-size: 11px !important;
                margin-bottom: 4px;
            }
            .filter-tab-pill {
                padding: 4px 9px !important;
                font-size: 11px !important;
                gap: 4px;
            }
            .chart-header {
                padding: 10px 14px !important;
            }
            .chart-title {
                font-size: 13.5px !important;
            }
            .chart-card .card-body {
                padding: 10px 12px !important;
            }
            .section-banner {
                padding: 8px 12px !important;
                margin-bottom: 14px !important;
                flex-direction: column;
                align-items: flex-start !important;
                gap: 6px;
            }
            .section-banner h5 {
                font-size: 13.5px !important;
            }
            .section-pill {
                font-size: 10px !important;
                padding: 2px 8px !important;
            }
            #qualityChartsGrid .card-header h6 {
                font-size: 13px !important;
            }
            #activeMaterialTitle {
                font-size: 15px !important;
            }
        }

        @media (max-width: 575.98px) {
            .page-content {
                padding: calc(60px + 0.5rem) 0.35rem 30px 0.35rem !important;
            }
            .stats-card .card-body {
                padding: 8px 10px !important;
            }
            .stats-icon {
                width: 30px !important;
                height: 30px !important;
                font-size: 15px !important;
            }
            .stats-value {
                font-size: 16px !important;
            }
            .stats-label {
                font-size: 9px !important;
            }
            .stats-subtitle {
                font-size: 9px !important;
            }
            .filter-card {
                padding: 10px 12px !important;
            }
            .filter-tab-pill {
                padding: 3px 7px !important;
                font-size: 10px !important;
            }
            .btn-group-sm > .btn {
                padding: 2px 5px !important;
                font-size: 10px !important;
            }
            .badge {
                font-size: 10px !important;
            }
        }
        .dashboard-fullscreen-exit {
            display: none;
        }

        body.dashboard-fullscreen-mode,
        body.dashboard-fullscreen-mode #layout-wrapper,
        body.dashboard-fullscreen-mode .main-content {
            background: #ffffff !important;
            margin-left: 0 !important;
        }

        body.dashboard-fullscreen-mode #page-topbar,
        body.dashboard-fullscreen-mode .app-menu,
        body.dashboard-fullscreen-mode .navbar-menu,
        body.dashboard-fullscreen-mode .vertical-overlay,
        body.dashboard-fullscreen-mode .footer,
        body.dashboard-fullscreen-mode .page-title-box,
        body.dashboard-fullscreen-mode .filter-card {
            display: none !important;
        }

        body.dashboard-fullscreen-mode .dashboard-fullscreen-exit {
            display: inline-flex;
            align-items: center;
        }

        body.dashboard-fullscreen-mode .main-content > .page-content {
            padding: 8px 12px !important;
            margin-top: 0 !important;
        }

        body.dashboard-fullscreen-mode .container-fluid {
            max-width: 100% !important;
            padding-left: 6px !important;
            padding-right: 6px !important;
        }

        body.dashboard-fullscreen-mode #btnDashboardFullscreen {
            display: none !important;
        }

        /* Layar Penuh menampilkan seluruh DATA HASIL ANALISIS (Grafik Utama, Breakdown & Histogram, Over Time 1 baris, Organoleptik) muat 1 layar */
        body.dashboard-fullscreen-mode .container-fluid > .row:not(#gulaAnalyticsSection) {
            display: none !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection {
            margin-bottom: 0 !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .card {
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 0 !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .card-header {
            padding: 4px 10px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .card-header p.text-muted,
        body.dashboard-fullscreen-mode #gulaAnalyticsSection .card-body > .d-flex.flex-wrap.align-items-center.gap-2.mb-3 {
            display: none !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .card-body {
            padding: 6px 10px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .row.g-3 {
            --bs-gutter-x: 0.45rem;
            --bs-gutter-y: 0.45rem;
            margin-bottom: 0.45rem !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .border.rounded.p-2 {
            padding: 4px 6px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection h6 {
            font-size: 11px !important;
            margin-bottom: 2px !important;
        }

        body.dashboard-fullscreen-mode #gulaOverviewRow .apexcharts-canvas,
        body.dashboard-fullscreen-mode #gulaSupplierBarChart,
        body.dashboard-fullscreen-mode #gulaDisposisiPieChart,
        body.dashboard-fullscreen-mode #gulaGrupPieChart,
        body.dashboard-fullscreen-mode #gulaKristalBarChart {
            min-height: 175px !important;
        }

        body.dashboard-fullscreen-mode #histPhChart,
        body.dashboard-fullscreen-mode #histBrixChart,
        body.dashboard-fullscreen-mode #histKotoranChart,
        body.dashboard-fullscreen-mode #histKaChart {
            min-height: 155px !important;
        }

        body.dashboard-fullscreen-mode #gulaOverTimeRow {
            flex-wrap: nowrap !important;
            margin-top: 0.25rem !important;
            margin-bottom: 0 !important;
        }

        body.dashboard-fullscreen-mode #gulaOverTimeRow > .gula-overtime-col {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: none !important;
        }

        body.dashboard-fullscreen-mode #gulaOverTimeWrmWrapper {
            flex-wrap: nowrap !important;
            margin-top: 0.25rem !important;
        }

        body.dashboard-fullscreen-mode #gulaOverTimeCol {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: none !important;
        }

        body.dashboard-fullscreen-mode #gulaWrmStockCol {
            flex: 0 0 210px !important;
            max-width: 210px !important;
        }

        body.dashboard-fullscreen-mode #gulaOverTimeRow .apexcharts-canvas,
        body.dashboard-fullscreen-mode #otPhUnderChart,
        body.dashboard-fullscreen-mode #otPhOverChart,
        body.dashboard-fullscreen-mode #otKaOverChart,
        body.dashboard-fullscreen-mode #otPhOver7Chart,
        body.dashboard-fullscreen-mode #otKot1014Chart,
        body.dashboard-fullscreen-mode #otKotOver14Chart {
            min-height: 130px !important;
        }

        body.dashboard-fullscreen-mode #gulaOrganoRow {
            padding: 4px 8px !important;
            margin-top: 0.35rem !important;
        }

        body.dashboard-fullscreen-mode #organoBreakdownGrid .p-2 {
            padding: 3px 6px !important;
            font-size: 11px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .table-sm td,
        body.dashboard-fullscreen-mode #gulaAnalyticsSection .table-sm th {
            padding: 1px 4px !important;
            font-size: 10.5px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .fs-4 {
            font-size: 16px !important;
        }

        body.dashboard-fullscreen-mode #gulaAnalyticsSection .fs-6 {
            font-size: 12px !important;
        }

        @media (min-width: 992px) {
            .kpi-metrics-row > .col {
                flex: 0 0 20% !important;
                max-width: 20% !important;
            }
            .kpi-metrics-row .stats-card .card-body {
                padding: 14px 12px !important;
            }
            .kpi-metrics-row .stats-icon {
                width: 40px !important;
                height: 40px !important;
                font-size: 18px !important;
                flex-shrink: 0;
            }
            .kpi-metrics-row .stats-label {
                font-size: 10.5px !important;
            }
            .kpi-metrics-row .stats-value {
                font-size: 20px !important;
            }
            .kpi-metrics-row .stats-subtitle {
                font-size: 11px !important;
            }
        }

        /* Distinct Modern QC Lab Design for Non-Gula Materials */
        .gen-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .gen-kpi-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
        }
        .gen-kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .gen-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .gen-hist-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .gen-stat-strip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 8px;
        }

        /* Layar Penuh untuk Desain Bahan Non-Gula agar muat 1 layar */
        body.dashboard-fullscreen-mode #genericMaterialBody {
            padding: 6px 10px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-kpi-card {
            padding: 6px 10px !important;
            border-radius: 8px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-kpi-icon {
            width: 30px !important;
            height: 30px !important;
            font-size: 15px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-kpi-card .fs-5 {
            font-size: 15px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-panel {
            padding: 6px 10px !important;
            margin-bottom: 6px !important;
            border-radius: 8px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody #genDisposisiDonutChart {
            min-height: 135px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody #genSupplierBarChart {
            min-height: 145px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody #genericHistogramsGrid {
            flex-wrap: nowrap !important;
            --bs-gutter-x: 0.45rem;
            --bs-gutter-y: 0.45rem;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody #genericHistogramsGrid > div {
            flex: 1 1 0% !important;
            min-width: 0 !important;
            max-width: none !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-hist-card {
            padding: 6px 8px !important;
            border-radius: 8px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-hist-card [id^="genericHistChart_"] {
            min-height: 110px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .gen-stat-strip {
            padding: 3px 4px !important;
            margin-top: 4px !important;
        }
        body.dashboard-fullscreen-mode #genericMaterialBody .mb-3 {
            margin-bottom: 0.4rem !important;
        }

        .pie-grid-legend {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 4px 10px;
            font-size: 11px;
            padding: 2px 4px 0;
        }
        .pie-grid-legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            color: #334155;
        }
        .pie-grid-legend-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            flex-shrink: 0;
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- Header Page -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h4 class="mb-1 text-primary fw-bold">
                                <i class="ri-dashboard-3-line me-1"></i> Dashboard - Raw Material (RM)
                            </h4>
                            <p class="text-muted mb-0 small">
                                Monitoring analisa mutu, ketahanan simpan gula (uji kristal), kepatuhan armada truk, dan kedatangan bahan baku
                            </p>
                        </div>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">RMPM</a></li>
                                <li class="breadcrumb-item active">Raw Material</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="filter-card">
                <div class="row g-3 align-items-end">
                    <div class="col-xl-3 col-md-6">
                        <label class="form-label"><i class="ri-calendar-line me-1"></i> Periode Waktu</label>
                        <select class="form-select" id="periodFilter">
                            <option value="all" selected>Semua Data (Total Historis)</option>
                            <option value="today">Hari Ini</option>
                            <option value="7days">7 Hari Terakhir</option>
                            <option value="30days">30 Hari Terakhir</option>
                            <option value="range">Rentang Tanggal (Custom Range)</option>
                            <option value="custom">Pilih Tanggal Tertentu</option>
                        </select>
                    </div>

                    <div class="col-xl-3 col-md-6" id="datePickerCol" style="display: none;">
                        <label class="form-label"><i class="ri-calendar-event-line me-1"></i> Tanggal Kedatangan</label>
                        <input type="date" class="form-control" id="dateFilter" value="{{ $defaultDate ?? date('Y-m-d') }}">
                    </div>

                    <div class="col-xl-3 col-md-6" id="dateRangePickerCol" style="display: none;">
                        <label class="form-label"><i class="ri-calendar-event-line me-1"></i> Rentang Tanggal Kedatangan</label>
                        <div class="d-flex align-items-center gap-1">
                            <input type="date" class="form-control form-control-sm" id="startDateFilter" value="{{ date('Y-m-01') }}" title="Mulai Tanggal">
                            <span class="text-muted small px-1">s/d</span>
                            <input type="date" class="form-control form-control-sm" id="endDateFilter" value="{{ date('Y-m-d') }}" title="Sampai Tanggal">
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <label class="form-label"><i class="ri-archive-line me-1"></i> Jenis Bahan</label>
                        <select class="form-select" id="materialTypeFilter">
                            <option value="all" selected>Semua Jenis Bahan</option>
                            @foreach($jenisBahanOptions ?? [] as $jenis)
                                <option value="{{ $jenis }}">{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3 col-md-6 ms-auto d-flex gap-2">
                        <button class="btn btn-primary flex-grow-1" id="applyFilter">
                            <i class="ri-filter-3-line me-1"></i> Terapkan
                        </button>
                        <button class="btn btn-light" id="resetFilter" title="Atur Ulang ke Semua Data">
                            <i class="ri-restart-line"></i> Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- KPI Metric Cards Row (5 Key Metrics) -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-2 g-md-3 mb-3 mb-md-4 kpi-metrics-row">
                <!-- Card 1: Total Kedatangan -->
                <div class="col">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-primary-light">
                                    <i class="ri-truck-line"></i>
                                </div>
                                <div class="ms-2 ms-md-3 flex-grow-1 min-w-0">
                                    <p class="stats-label mb-0 text-truncate">Total Kedatangan</p>
                                    <h3 class="stats-value" id="totalArrivals">-</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="stats-subtitle text-truncate">Tonase Masuk</span>
                                <span class="badge bg-primary-light" id="totalVolumeFormatted">- Ton</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Tingkat Penerimaan -->
                <div class="col">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-success-light">
                                    <i class="ri-checkbox-circle-line"></i>
                                </div>
                                <div class="ms-2 ms-md-3 flex-grow-1 min-w-0">
                                    <p class="stats-label mb-0 text-truncate">Tingkat Penerimaan</p>
                                    <h3 class="stats-value text-success" id="acceptanceRate">-%</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="stats-subtitle text-truncate">Disetujui Lab</span>
                                <span class="badge bg-success-light" id="acceptCountBadge">- Batch</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Tingkat Penolakan -->
                <div class="col">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-danger-light">
                                    <i class="ri-close-circle-line"></i>
                                </div>
                                <div class="ms-2 ms-md-3 flex-grow-1 min-w-0">
                                    <p class="stats-label mb-0 text-truncate">Tingkat Penolakan</p>
                                    <h3 class="stats-value text-danger" id="rejectionRate">-%</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="stats-subtitle text-truncate">Ditolak (Reject)</span>
                                <span class="badge bg-danger-light" id="rejectCountBadge">- Batch</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Kepatuhan Dokumen -->
                <div class="col">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-info-light">
                                    <i class="ri-file-shield-line"></i>
                                </div>
                                <div class="ms-2 ms-md-3 flex-grow-1 min-w-0">
                                    <p class="stats-label mb-0 text-truncate">Kepatuhan Dokumen</p>
                                    <h3 class="stats-value text-info" id="documentCompleteness">-%</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="stats-subtitle text-truncate">Berkas Mutu</span>
                                <span class="badge bg-info-light">COA &amp; SJ</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Kepatuhan Armada Truk -->
                <div class="col">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-teal-light">
                                    <i class="ri-shield-check-line"></i>
                                </div>
                                <div class="ms-2 ms-md-3 flex-grow-1 min-w-0">
                                    <p class="stats-label mb-0 text-truncate">Kepatuhan Truk</p>
                                    <h3 class="stats-value" style="color: #0f766e;" id="vehicleCleanlinessRate">-%</h3>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top">
                                <span class="stats-subtitle text-truncate">Pemeriksaan Truk</span>
                                <span class="badge bg-teal-light">Bersih &amp; Segel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: DATA HASIL ANALISIS (Model Looker Studio Gula Tebu / Gula Kelapa) -->
            <div class="row g-3 mb-4" id="gulaAnalyticsSection">
                <div class="col-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <!-- Header & Material Switcher -->
                        <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 gap-md-3">
                                <div>
                                    <h5 class="card-title mb-0 fw-bold text-dark fs-5 text-uppercase" id="activeMaterialTitle">
                                        DATA HASIL ANALISIS GULA TEBU
                                    </h5>
                                    <p class="text-muted mb-0 small">
                                        Breakdown supplier, disposisi, grup, kristal positif, distribusi histogram parameter, dan organoleptik
                                    </p>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-wrap flex-lg-nowrap">
                                    <span id="materialFilterSyncBadge" class="badge bg-primary-subtle text-primary border border-primary-subtle d-none text-nowrap" title="Filter atas sedang memilih bahan tertentu. Ubah Filter Atas ke 'Semua' untuk memilih bebas.">
                                        <i class="ri-lock-line me-1"></i>Mengikuti Filter Atas
                                    </span>
                                    <div class="d-flex align-items-center gap-1">
                                        <label class="form-label mb-0 small text-muted fw-semibold text-nowrap">Bahan:</label>
                                        <select class="form-select form-select-sm" id="materialSelectDropdown" style="width: 170px;">
                                            <option value="GULA TEBU" selected>GULA TEBU</option>
                                            <option value="GULA KELAPA">GULA KELAPA</option>
                                            @foreach($jenisBahanOptions ?? [] as $jenis)
                                                @if(!in_array($jenis, ['GULA TEBU', 'GULA KELAPA'], true))
                                                    <option value="{{ $jenis }}">{{ $jenis }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <label class="form-label mb-0 small text-muted fw-semibold text-nowrap">Supplier:</label>
                                        <select class="form-select form-select-sm" id="gulaSupplierFilter" style="width: 170px;">
                                            <option value="all">Semua Supplier</option>
                                        </select>
                                    </div>
                                    <button type="button" id="btnDashboardFullscreen" class="btn btn-sm btn-dark text-nowrap flex-shrink-0" title="Tampilkan grafik dalam mode layar penuh untuk screenshot">
                                        <i class="ri-fullscreen-line me-1"></i> Layar Penuh
                                    </button>
                                    <button type="button" id="btnExitDashboardFullscreen" class="btn btn-sm btn-outline-dark text-nowrap flex-shrink-0 dashboard-fullscreen-exit" title="Keluar Layar Penuh (Esc)">
                                        <i class="ri-fullscreen-exit-line me-1"></i> Kembali
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-3" id="gulaAnalyticsBody">
                            <!-- Row 1: Breakdown Supplier, Final Disposisi Pie, Final Grup Pie, Kristal Positif -->
                            <div class="row g-3 mb-3" id="gulaOverviewRow">
                                <div class="col-12 col-md-6 col-xl-3 gula-overview-col">
                                    <div class="border rounded p-2 bg-light-subtle h-100">
                                        <h6 class="fw-bold mb-2 small text-dark">Breakdown Supplier</h6>
                                        <div id="gulaSupplierBarChart" style="min-height: 210px;"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-xl-3 gula-overview-col">
                                    <div class="border rounded p-2 bg-light-subtle h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-2 small text-dark">Final Disposisi by Quantity (Kg)</h6>
                                            <div id="gulaDisposisiPieChart" style="min-height: 170px;"></div>
                                        </div>
                                        <div id="gulaDisposisiLegend" class="pie-grid-legend"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-xl-3 gula-overview-col">
                                    <div class="border rounded p-2 bg-light-subtle h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-2 small text-dark">Final Grup by Quantity (Kg)</h6>
                                            <div id="gulaGrupPieChart" style="min-height: 170px;"></div>
                                        </div>
                                        <div id="gulaGrupLegend" class="pie-grid-legend"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-xl-3 gula-overview-col" id="gulaKristalCol">
                                    <div class="border rounded p-2 bg-light-subtle h-100">
                                        <h6 class="fw-bold mb-2 small text-dark">Kristal Positif</h6>
                                        <div id="gulaKristalBarChart" style="min-height: 210px;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Left Summary (Breakdown Disposisi & Grup) + Right 4 Histograms -->
                            <div class="row g-3 mb-3">
                                <!-- Left Column -->
                                <div class="col-12 col-xl-3">
                                    <div class="border rounded p-2 mb-3 bg-white">
                                        <h6 class="fw-bold mb-2 small text-dark">Breakdown Disposisi</h6>
                                        <div class="row g-2 mb-2">
                                            <div class="col-7">
                                                <div class="bg-dark text-white rounded p-2">
                                                    <div style="font-size:10px; opacity:.8;">Quantity (Kg)</div>
                                                    <div class="fw-bold fs-5 text-truncate" id="gulaTotalQtyBadge">0</div>
                                                </div>
                                            </div>
                                            <div class="col-5">
                                                <div class="bg-dark text-white rounded p-2">
                                                    <div style="font-size:10px; opacity:.8;">SPB</div>
                                                    <div class="fw-bold fs-5" id="gulaTotalSpbBadge">0</div>
                                                </div>
                                            </div>
                                        </div>
                                        <table class="table table-sm mb-0" style="font-size:11.5px;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Final Disposisi</th>
                                                    <th class="text-end">Quantity (Kg)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="gulaDisposisiTableBody">
                                                <tr><td colspan="2" class="text-center text-muted py-2">-</td></tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="border rounded p-2 bg-white">
                                        <h6 class="fw-bold mb-2 small text-dark">Breakdown per Grup</h6>
                                        <table class="table table-sm mb-0" style="font-size:11.5px;">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Final Grup</th>
                                                    <th class="text-end">Quantity (Kg)</th>
                                                </tr>
                                            </thead>
                                            <tbody id="gulaGroupTableBody">
                                                <tr><td colspan="2" class="text-center text-muted py-2">-</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Right Column: 4 Histograms (Gula) -->
                                <div class="col-12 col-xl-9" id="gulaChartsRightCol">
                                    <div class="row g-3">
                                        <div class="col-12 col-md-6 col-xl-3">
                                            <div class="border rounded p-2 h-100 bg-white overflow-hidden">
                                                <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                                                    <h6 class="fw-bold mb-0 small text-primary text-truncate" id="histPhTitle">Distribution of Avg. pH</h6>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle flex-shrink-0" style="font-size:10px;" id="avgPhBadge"></span>
                                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none d-none" style="font-size:10px;" id="btnResetPhHist">Semua</button>
                                                </div>
                                                <div id="histPhChart" style="min-height: 185px;"></div>
                                                <div id="phBadgeCarousel" class="carousel slide mt-2" data-bs-ride="false">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <button class="btn btn-sm btn-light border px-1 py-0 flex-shrink-0" type="button" data-bs-target="#phBadgeCarousel" data-bs-slide="prev" title="Sebelumnya">
                                                            <i class="ri-arrow-left-s-line"></i>
                                                        </button>
                                                        <div class="carousel-inner flex-grow-1">
                                                            <div class="carousel-item active">
                                                                <div class="bg-primary text-white rounded px-2 py-1 text-start" id="boxPhUnder">
                                                                    <div style="font-size:9.5px; opacity:.9;" id="lblPhUnder">%Qty Sample pH Under 5.5</div>
                                                                    <div class="fw-bold fs-6 lh-sm" id="valPhUnder">0%</div>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item">
                                                                <div class="bg-info text-white rounded px-2 py-1 text-start" id="boxPhOver">
                                                                    <div style="font-size:9.5px; opacity:.9;" id="lblPhOver">%Qty Sample pH Over 6.7-7.0</div>
                                                                    <div class="fw-bold fs-6 lh-sm" id="valPhOver">0%</div>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item" id="slidePhOver7">
                                                                <div class="bg-primary text-white rounded px-2 py-1 text-start" id="boxPhOver7">
                                                                    <div style="font-size:9.5px; opacity:.9;" id="lblPhOver7">%Qty Sample pH Over 7.0-8.0</div>
                                                                    <div class="fw-bold fs-6 lh-sm" id="valPhOver7">0%</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-sm btn-light border px-1 py-0 flex-shrink-0" type="button" data-bs-target="#phBadgeCarousel" data-bs-slide="next" title="Berikutnya">
                                                            <i class="ri-arrow-right-s-line"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-xl-3">
                                            <div class="border rounded p-2 h-100 bg-white">
                                                <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                                                    <h6 class="fw-bold mb-0 small text-truncate" style="color:#854d0e;">Distribution of Avg. Brix</h6>
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle flex-shrink-0" style="font-size:10px;" id="avgBrixBadge"></span>
                                                </div>
                                                <div id="histBrixChart" style="min-height: 185px;"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-xl-3">
                                            <div class="border rounded p-2 h-100 bg-white overflow-hidden">
                                                <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                                                    <h6 class="fw-bold mb-0 small text-dark text-truncate" id="histKotTitle">Distribution of Avg. %Kotoran</h6>
                                                    <span class="badge bg-light text-dark border flex-shrink-0" style="font-size:10px;" id="avgKotBadge"></span>
                                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none d-none" style="font-size:10px;" id="btnResetKotHist">Semua</button>
                                                </div>
                                                <div id="histKotoranChart" style="min-height: 185px;"></div>
                                                <div id="kotBadgeCarousel" class="carousel slide mt-2" data-bs-ride="false">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <button class="btn btn-sm btn-light border px-1 py-0 flex-shrink-0" type="button" data-bs-target="#kotBadgeCarousel" data-bs-slide="prev" title="Sebelumnya">
                                                            <i class="ri-arrow-left-s-line"></i>
                                                        </button>
                                                        <div class="carousel-inner flex-grow-1">
                                                            <div class="carousel-item active">
                                                                <div class="bg-dark text-white rounded px-2 py-1 text-start">
                                                                    <div style="font-size:9.5px; opacity:.9;">%Qty Sample Kotoran Over 10-14%</div>
                                                                    <div class="fw-bold fs-6 lh-sm" id="valKot1014">0%</div>
                                                                </div>
                                                            </div>
                                                            <div class="carousel-item">
                                                                <div class="bg-dark text-white rounded px-2 py-1 text-start">
                                                                    <div style="font-size:9.5px; opacity:.9;">%Qty Sample Kotoran Over 14%</div>
                                                                    <div class="fw-bold fs-6 lh-sm" id="valKotOver14">0%</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-sm btn-light border px-1 py-0 flex-shrink-0" type="button" data-bs-target="#kotBadgeCarousel" data-bs-slide="next" title="Berikutnya">
                                                            <i class="ri-arrow-right-s-line"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-xl-3">
                                            <div class="border rounded p-2 h-100 bg-white">
                                                <div class="d-flex justify-content-between align-items-center mb-1 gap-1">
                                                    <h6 class="fw-bold mb-0 small text-truncate" style="color:#7c3aed;">Distribution of Avg. KA (%)</h6>
                                                    <span class="badge bg-light text-dark border flex-shrink-0" style="font-size:10px;" id="avgKaBadge"></span>
                                                </div>
                                                <div id="histKaChart" style="min-height: 185px;"></div>
                                                <div class="mt-2 rounded px-2 py-1 text-white text-start" style="background:#7c3aed;">
                                                    <div style="font-size:9.5px; opacity:.9;">%Qty Sample KA Over</div>
                                                    <div class="fw-bold fs-6 lh-sm" id="valKaOver">0%</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Over Time Charts + Update Stok Saat Ini (WRM) -->
                                    <div class="row g-3 mt-1" id="gulaOverTimeWrmWrapper">
                                        <div class="col-12 col-xl-9" id="gulaOverTimeCol">
                                            <div class="row g-3" id="gulaOverTimeRow">
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small text-primary" id="titleOtPhUnder">%Qty Sample pH Under 5.5 over time</h6>
                                                        <div id="otPhUnderChart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small text-primary" id="titleOtPhOver">%Qty Sample pH Over 6.7-7.0 over time</h6>
                                                        <div id="otPhOverChart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small" style="color:#7c3aed;">%Qty Sample KA Over (#) over time</h6>
                                                        <div id="otKaOverChart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col" id="wrapOtPhOver7">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small text-primary">%Qty Sample pH Over 7.0-8.0 over time</h6>
                                                        <div id="otPhOver7Chart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small text-dark">%Qty Sample Kotoran Over 10-14% over time</h6>
                                                        <div id="otKot1014Chart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-xl-4 gula-overtime-col">
                                                    <div class="border rounded p-2 h-100 bg-white">
                                                        <h6 class="fw-bold mb-1 small text-danger">%Qty Sample Kotoran Over 14% over time</h6>
                                                        <div id="otKotOver14Chart" style="min-height: 155px;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-xl-3" id="gulaWrmStockCol">
                                            <div class="border rounded p-2 h-100 bg-white d-flex flex-column justify-content-between">
                                                <div>
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <h6 class="fw-bold mb-0 small text-danger">Update Stok saat ini :</h6>
                                                        <span class="badge bg-light text-muted border" style="font-size:10px;">WRM</span>
                                                    </div>
                                                    <table class="table table-sm table-hover mb-0" style="font-size:11.5px;">
                                                        <thead class="table-danger">
                                                            <tr>
                                                                <th>Grup</th>
                                                                <th class="text-end">Qty (kg)</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="gulaWrmStockTableBody">
                                                            <tr><td colspan="2" class="text-center text-muted py-2">Memuat stok WRM...</td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="border-top pt-1 mt-2 d-flex justify-content-between align-items-center small fw-bold">
                                                    <span>Total Stok</span>
                                                    <span class="text-dark" id="gulaWrmStockTotal">0 kg</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Organoleptik -->
                            <div class="border rounded p-2 bg-white" id="gulaOrganoRow">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-bold small text-dark me-2">Organoleptik :</span>
                                    <div class="row g-1 flex-grow-1" id="organoBreakdownGrid">
                                        <div class="col-12 text-muted small">Memuat data organoleptik...</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Distinct QC Lab Template for Non-Gula Materials -->
                        <div class="card-body p-3 d-none" id="genericMaterialBody" style="background: #f8fafc;">
                            <!-- Top Hero KPI Strip -->
                            <div class="row g-2 g-md-3 mb-3">
                                <div class="col-6 col-xl-3">
                                    <div class="gen-kpi-card d-flex align-items-center gap-3 h-100">
                                        <div class="gen-kpi-icon" style="background:#eef2ff; color:#4f46e5;">
                                            <i class="ri-scales-3-line"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-muted text-uppercase fw-semibold" style="font-size:10px; letter-spacing:.5px;">Total Kedatangan</div>
                                            <div class="fw-bold fs-5 text-dark text-truncate"><span id="genTotalQty">0</span> <span class="fs-6 fw-normal text-muted">Kg</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="gen-kpi-card d-flex align-items-center gap-3 h-100">
                                        <div class="gen-kpi-icon" style="background:#e0f2fe; color:#0284c7;">
                                            <i class="ri-file-list-3-line"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-muted text-uppercase fw-semibold" style="font-size:10px; letter-spacing:.5px;">Total Batch / SPB</div>
                                            <div class="fw-bold fs-5 text-dark" id="genTotalSpb">0</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="gen-kpi-card d-flex align-items-center gap-3 h-100">
                                        <div class="gen-kpi-icon" style="background:#dcfce7; color:#15803d;">
                                            <i class="ri-checkbox-circle-line"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-muted text-uppercase fw-semibold" style="font-size:10px; letter-spacing:.5px;">Release Rate</div>
                                            <div class="fw-bold fs-5 text-success" id="genReleaseRate">0%</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 col-xl-3">
                                    <div class="gen-kpi-card d-flex align-items-center gap-3 h-100">
                                        <div class="gen-kpi-icon" style="background:#ffe4e6; color:#e11d48;">
                                            <i class="ri-close-circle-line"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-muted text-uppercase fw-semibold" style="font-size:10px; letter-spacing:.5px;">Reject Rate</div>
                                            <div class="fw-bold fs-5 text-danger" id="genRejectRate">0%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Update Stok WRM (hanya tampil jika tersedia di API WRM untuk bahan ini) -->
                            <div class="gen-panel mb-3 py-2 px-3 d-none" id="genWrmStockBar">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="fw-bold small text-danger"><i class="ri-store-2-line me-1"></i>Update Stok WRM saat ini:</span>
                                        <div class="d-flex flex-wrap gap-2" id="genWrmStockPills"></div>
                                    </div>
                                    <div class="small fw-bold text-dark">
                                        Total Stok: <span id="genWrmStockTotal">0 kg</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Disposition Donut + Progress Breakdown & Supplier Stacked Bar -->
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-xl-5">
                                    <div class="gen-panel h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark">Breakdown Disposisi &amp; Grup</h6>
                                                <div class="text-muted" style="font-size:11px;">Proporsi kuantitas (Kg) berdasarkan status disposisi lab</div>
                                            </div>
                                        </div>
                                        <div class="row align-items-center g-2">
                                            <div class="col-12 col-sm-6">
                                                <div id="genDisposisiDonutChart" style="min-height: 205px;"></div>
                                            </div>
                                            <div class="col-12 col-sm-6" id="genDisposisiProgressList"></div>
                                        </div>
                                        <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center gap-1" id="genGroupPills"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-xl-7">
                                    <div class="gen-panel h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h6 class="fw-bold mb-0 text-dark">Performa Mutu per Supplier</h6>
                                                <div class="text-muted" style="font-size:11px;">Perbandingan volume Release, Release Bersyarat, dan Reject (Kg)</div>
                                            </div>
                                        </div>
                                        <div id="genSupplierBarChart" style="min-height: 225px;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Dynamic Parameter Histograms + AVG/MIN/MAX -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="ri-bar-chart-grouped-line text-primary me-1"></i>Distribusi Histogram &amp; Rata-Rata (AVG) Parameter Mutu</h6>
                                <span class="text-muted small" id="genParamCountLabel"></span>
                            </div>
                            <div class="row g-3" id="genericHistogramsGrid"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Analitik Distribusi Disposisi & Frekuensi Kedatangan RM -->
            <div class="row g-3 mb-4">
                <!-- Frekuensi Kedatangan RM -->
                <div class="col-12 col-xl-6">
                    <div class="card chart-card">
                        <div class="chart-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="chart-title">Frekuensi Kedatangan Raw Material</h5>
                                <p class="text-muted mb-0 small">Volume tonase dan frekuensi kedatangan armada per tanggal</p>
                            </div>
                            <span class="badge bg-light text-muted border" style="font-size: 11px;">Jumlah Armada SPB</span>
                        </div>
                        <div class="card-body position-relative">
                            <div id="trendChart"></div>
                            <div id="emptyStateTrend" class="text-center py-5 d-none">
                                <i class="ri-inbox-line" style="font-size:48px;color:#cbd5e1;"></i>
                                <h6 class="mt-2 text-muted">Data Tidak Tersedia</h6>
                                <p class="text-muted small">Tidak ada transaksi kedatangan pada rentang waktu ini</p>
                            </div>
                            <div class="loading-overlay d-none" id="trendLoading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Memuat...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Distribusi Disposisi Laboratorium -->
                <div class="col-12 col-xl-6">
                    <div class="card chart-card">
                        <div class="chart-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h5 class="chart-title mb-1">Distribusi Disposisi Mutu Laboratorium</h5>
                                <p class="text-muted mb-0 small">Perbandingan status persetujuan release lab QC</p>
                            </div>
                            <!-- Filter Pill Buttons (Semua, Release, Bersyarat, Reject, Pending) -->
                            <div class="btn-group btn-group-sm" role="group" id="dispositionChartFilterGroup">
                                <button type="button" class="btn btn-sm btn-outline-success active" data-disp="all">Semua</button>
                                <button type="button" class="btn btn-sm btn-outline-success" data-disp="release">Release</button>
                                <button type="button" class="btn btn-sm btn-outline-warning" data-disp="bersyarat">Bersyarat</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-disp="reject">Reject</button>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-disp="pending">Pending</button>
                            </div>
                        </div>
                        <div class="card-body position-relative">
                            <div id="dispositionChart"></div>
                            <div id="emptyStateDisposition" class="text-center py-5 d-none">
                                <i class="ri-inbox-line" style="font-size:48px;color:#cbd5e1;"></i>
                                <h6 class="mt-2 text-muted">Data Tidak Tersedia</h6>
                                <p class="text-muted small">Tidak ada data disposisi yang tercatat</p>
                            </div>
                            <div class="loading-overlay d-none" id="dispositionLoading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Memuat...</span>
                                </div>
                            </div>

                            <!-- Legend Pills Container (Dynamically rendered based on active filter) -->
                            <div class="row g-2 mt-2 pt-2 border-top text-center" id="dispositionLegendPillsContainer" style="font-size: 11px;">
                                <!-- Injected dynamically via JS -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Kepatuhan Armada Truk, Top Bahan & Kinerja Pemasok -->
            <div class="row g-3 mb-4">
                <!-- Radar: Kepatuhan Armada Mobil -->
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card chart-card">
                        <div class="chart-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="chart-title">Kepatuhan Armada Truk Masuk</h5>
                                <p class="text-muted mb-0 small">Pemeriksaan sampling fisik gerbang pabrik</p>
                            </div>
                            <i class="ri-radar-line text-muted fs-5"></i>
                        </div>
                        <div class="card-body position-relative">
                            <div id="vehicleRadarChart"></div>
                            <div id="emptyStateVehicleRadar" class="text-center py-5 d-none">
                                <i class="ri-inbox-line" style="font-size:48px;color:#cbd5e1;"></i>
                                <h6 class="mt-2 text-muted">Data Armada Tidak Ada</h6>
                                <p class="text-muted small">Belum ada catatan sampling kendaraan masuk</p>
                            </div>
                            <div class="loading-overlay d-none" id="vehicleLoading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Memuat...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bahan Baku Paling Banyak -->
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card chart-card">
                        <div class="chart-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="chart-title">Bahan Baku Paling Banyak Datang</h5>
                                <p class="text-muted mb-0 small">Volume kedatangan paling sering di gerbang RM</p>
                            </div>
                            <i class="ri-bar-chart-horizontal-line text-muted fs-5"></i>
                        </div>
                        <div class="card-body position-relative">
                            <div id="topMaterialsChart"></div>
                            <div id="emptyStateTopMaterials" class="text-center py-5 d-none">
                                <i class="ri-inbox-line" style="font-size:48px;color:#cbd5e1;"></i>
                                <h6 class="mt-2 text-muted">Data Tidak Tersedia</h6>
                                <p class="text-muted small">Tidak ada data bahan masuk</p>
                            </div>
                            <div class="loading-overlay d-none" id="topMaterialsLoading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Memuat...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kinerja & Kualitas Mutu Supplier Raw Material -->
                <div class="col-12 col-xl-4">
                    <div class="card chart-card">
                        <div class="chart-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="chart-title" id="supplierChartTitle">Kualitas Mutu per Vendor</h5>
                                <p class="text-muted mb-0 small" id="supplierChartSubtitle">Persentase kelulusan mutu & disposisi penerimaan per pemasok</p>
                            </div>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary active py-0 px-2" id="btnVendorQuality" style="font-size: 11px;">Kualitas (%)</button>
                                <button type="button" class="btn btn-outline-primary py-0 px-2" id="btnVendorVolume" style="font-size: 11px;">Frekuensi (SPB)</button>
                            </div>
                        </div>
                        <div class="card-body position-relative">
                            <div id="supplierChart"></div>
                            <div id="emptyStateSupplier" class="text-center py-5 d-none">
                                <i class="ri-inbox-line" style="font-size:48px;color:#cbd5e1;"></i>
                                <h6 class="mt-2 text-muted">Data Supplier Tidak Ada</h6>
                                <p class="text-muted small">Belum ada evaluasi supplier</p>
                            </div>
                            <div class="loading-overlay d-none" id="supplierLoading">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Memuat...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        let trendChart, dispositionChart, topMaterialsChart, supplierChart, sugarDonutChart, vehicleRadarChart;
        let histPhChart, histBrixChart, histKotoranChart, histKaChart;
        let genericDispChart, genericSupChart;
        let genericHistCharts = [];
        let gulaSupplierBarChart, gulaDisposisiPieChart, gulaGrupPieChart, gulaKristalBarChart;
        let otPhUnderChart, otPhOverChart, otPhOver7Chart, otKot1014Chart, otKotOver14Chart, otKaOverChart;
        let cachedGulaData = null;
        let currentVendorView = 'quality'; // 'quality' or 'volume'
        let cachedSupplierData = null;
        const defaultFilterDate = "{{ $defaultDate ?? date('Y-m-d') }}";

        $(document).ready(function() {
            // Handle period change to show/hide date picker
            $('#periodFilter').on('change', function() {
                const val = $(this).val();
                if (val === 'custom') {
                    $('#dateRangePickerCol').hide();
                    $('#datePickerCol').fadeIn(200);
                } else if (val === 'range') {
                    $('#datePickerCol').hide();
                    $('#dateRangePickerCol').fadeIn(200);
                } else {
                    $('#datePickerCol').fadeOut(150);
                    $('#dateRangePickerCol').fadeOut(150);
                }
            });

            // Vendor view toggle handler (Kualitas vs Frekuensi)
            $('#btnVendorQuality').on('click', function() {
                $('#btnVendorVolume').removeClass('active');
                $(this).addClass('active');
                currentVendorView = 'quality';
                $('#supplierChartTitle').text('Kualitas Mutu per Vendor');
                $('#supplierChartSubtitle').text('Persentase kelulusan mutu & disposisi penerimaan per pemasok');
                if (cachedSupplierData) renderSupplierChart(cachedSupplierData);
            });

            $('#btnVendorVolume').on('click', function() {
                $('#btnVendorQuality').removeClass('active');
                $(this).addClass('active');
                currentVendorView = 'volume';
                $('#supplierChartTitle').text('Frekuensi Kedatangan Supplier');
                $('#supplierChartSubtitle').text('Frekuensi pengiriman bahan baku per pemasok (SPB)');
                if (cachedSupplierData) renderSupplierChart(cachedSupplierData);
            });

            // Trigger load data immediately on page load
            loadAllData();

            function syncMaterialControlsWithTopFilter() {
                const topMat = $('#materialTypeFilter').val();
                if (topMat && topMat !== 'all') {
                    currentSelectedMaterial = topMat;
                    $('#materialSelectDropdown').val(topMat).prop('disabled', true);
                    $('#materialFilterSyncBadge').removeClass('d-none');
                } else {
                    $('#materialSelectDropdown').prop('disabled', false);
                    $('#materialFilterSyncBadge').addClass('d-none');
                }
            }

            $('#applyFilter').on('click', function() {
                syncMaterialControlsWithTopFilter();
                loadAllData();
            });

            $('#resetFilter').on('click', function() {
                $('#periodFilter').val('all');
                $('#dateFilter').val(defaultFilterDate);
                $('#materialTypeFilter').val('all');
                syncMaterialControlsWithTopFilter();
                $('#datePickerCol').hide();
                $('#dateRangePickerCol').hide();
                $('#dispositionChartFilterGroup button').removeClass('active');
                $('#dispositionChartFilterGroup button[data-disp="all"]').addClass('active');
                currentDispositionFilter = 'all';
                loadAllData();
            });

            // Filter pill buttons for Distribusi Disposisi Mutu Laboratorium
            $('#dispositionChartFilterGroup button').on('click', function() {
                $('#dispositionChartFilterGroup button').removeClass('active');
                $(this).addClass('active');
                const disp = $(this).data('disp');
                renderDispositionChartWithFilter(disp);
            });
        });

        function showEmptyState(chartId, emptyId) {
            $(chartId).hide();
            $(emptyId).removeClass('d-none');
        }

        function showChart(chartId, emptyId) {
            $(emptyId).addClass('d-none');
            $(chartId).show();
        }

        function getFilterParams() {
            const period = $('#periodFilter').val();
            const date = $('#dateFilter').val();
            const startDate = $('#startDateFilter').val();
            const endDate = $('#endDateFilter').val();
            const materialType = $('#materialTypeFilter').val();

            const params = {
                category: 'rm',
                period: period,
                material_type: materialType
            };

            if (period === 'custom' && date) {
                params.date = date;
            } else if (period === 'range') {
                if (startDate) params.start_date = startDate;
                if (endDate) params.end_date = endDate;
            }

            return params;
        }

        function loadAllData() {
            const params = getFilterParams();

            loadStatistics(params);
            // loadSugarStability(params); // Hidden (MoM 24 Des No. 7c)
            loadGulaAnalytics(params);
            loadTrendChart(params);
            loadDispositionChart(params);
            loadVehicleRadarChart(params);
            loadTopMaterialsChart(params);
            loadSupplierChart(params);
        }

        function getFsChartHeight(normalHeight, fsHeight) {
            return document.body.classList.contains('dashboard-fullscreen-mode') ? fsHeight : normalHeight;
        }

        function renderHistogramChart(selector, existingChart, histData, color, title) {
            if (existingChart) existingChart.destroy();
            const labels = histData?.labels || [];
            const counts = histData?.counts || [];

            if (labels.length === 0) {
                $(selector).html('<div class="text-center text-muted small py-5">Belum ada data</div>');
                return null;
            }

            const options = {
                series: [{ name: title, data: counts }],
                chart: { type: 'bar', height: getFsChartHeight(195, 155), toolbar: { show: false } },
                plotOptions: {
                    bar: {
                        columnWidth: '100%',
                        borderRadius: 0,
                        dataLabels: { position: 'top' }
                    }
                },
                stroke: { width: 1, colors: ['#ffffff'] },
                dataLabels: {
                    enabled: true,
                    offsetY: -15,
                    style: { fontSize: '10px', colors: ['#334155'] },
                    formatter: v => (v > 0 ? v : '')
                },
                xaxis: {
                    categories: labels,
                    labels: { rotate: -25, maxHeight: 38, style: { fontSize: '9.5px' } }
                },
                yaxis: {
                    min: 0,
                    tickAmount: 3,
                    forceNiceScale: true,
                    labels: {
                        formatter: v => Math.round(v),
                        style: { fontSize: '9.5px' }
                    }
                },
                colors: [color],
                grid: { strokeDashArray: 3, padding: { top: 10, bottom: 0, left: 4, right: 4 } }
            };

            $(selector).empty();
            const chart = new ApexCharts(document.querySelector(selector), options);
            chart.render();
            return chart;
        }

        function loadGulaAnalytics(params) {
            const mat = (params && params.material_type && params.material_type !== 'all')
                ? params.material_type
                : currentSelectedMaterial;
            const supplier = $('#gulaSupplierFilter').val() || 'all';
            const reqParams = Object.assign({}, params || getFilterParams(), {
                material_type: mat,
                supplier: supplier
            });
            $('#activeMaterialTitle').text('DATA HASIL ANALISIS ' + String(mat).toUpperCase());

            $.ajax({
                url: '/api/dashboard/rmpm/gula-analytics',
                method: 'GET',
                data: reqParams,
                success: function(response) {
                    if (!response.success || !response.data) return;
                    const d = response.data;
                    cachedGulaData = d;

                    // Populate dropdown Supplier sesuai bahan aktif
                    const $supSel = $('#gulaSupplierFilter');
                    const prevSup = $supSel.val() || 'all';
                    const supList = Array.isArray(d.suppliers) ? d.suppliers : [];
                    $supSel.empty().append('<option value="all">Semua Supplier</option>');
                    supList.forEach(function(supName) {
                        $supSel.append($('<option>', { value: supName, text: supName }));
                    });
                    if (prevSup !== 'all' && supList.includes(prevSup)) {
                        $supSel.val(prevSup);
                    } else {
                        $supSel.val('all');
                    }
                    $('#histPhTitle').text('Distribution of Avg. pH');
                    $('#btnResetPhHist').addClass('d-none');
                    $('#histKotTitle').text('Distribution of Avg. %Kotoran');
                    $('#btnResetKotHist').addClass('d-none');

                    $('#gulaTotalQtyBadge').text(Number(d.total_qty_kg || 0).toLocaleString('id-ID'));
                    $('#gulaTotalSpbBadge').text(d.total_spb || 0);

                    const rates = d.sample_rates || {};
                    $('#lblPhUnder').text('%Qty Sample pH Under ' + (d.ph_min_label || '5.5'));
                    $('#valPhUnder').text((rates.ph_under_pct ?? 0) + '%');
                    if (d.is_kelapa) {
                        $('#lblPhOver').text('%Qty Sample pH Over 6.5');
                        $('#valPhOver').text((rates.ph_over_pct ?? 0) + '%');
                        $('#slidePhOver7').removeClass('active').addClass('d-none');
                        $('#wrapOtPhOver7').addClass('d-none');
                        $('#titleOtPhUnder').text('%Qty Sample pH Under 5.3 over time');
                        $('#titleOtPhOver').text('%Qty Sample pH Over 6.5 over time');
                    } else {
                        $('#lblPhOver').text('%Qty Sample pH Over 6.7-7.0');
                        $('#valPhOver').text((rates.ph_over_pct ?? 0) + '%');
                        $('#slidePhOver7').removeClass('d-none');
                        $('#valPhOver7').text((rates.ph_over7_pct ?? 0) + '%');
                        $('#wrapOtPhOver7').removeClass('d-none');
                        $('#titleOtPhUnder').text('%Qty Sample pH Under 5.5 over time');
                        $('#titleOtPhOver').text('%Qty Sample pH Over 6.7-7.0 over time');
                    }
                    $('#valKot1014').text((rates.kotoran_10_14_pct ?? 0) + '%');
                    $('#valKotOver14').text((rates.kotoran_over_14_pct ?? 0) + '%');
                    $('#valKaOver').text((rates.ka_over_pct ?? 0) + '%');

                    // Breakdown Supplier Horizontal Bar (Release vs Reject)
                    if (gulaSupplierBarChart) gulaSupplierBarChart.destroy();
                    const supLabels = d.supplier_breakdown?.labels || [];
                    if (supLabels.length === 0) {
                        $('#gulaSupplierBarChart').html('<div class="text-center text-muted small py-5">Belum ada data</div>');
                    } else {
                        $('#gulaSupplierBarChart').empty();
                        gulaSupplierBarChart = new ApexCharts(document.querySelector('#gulaSupplierBarChart'), {
                            series: [
                                { name: 'Release', data: d.supplier_breakdown.release || [] },
                                { name: 'Release Bersyarat', data: d.supplier_breakdown.bersyarat || [] },
                                { name: 'Reject', data: d.supplier_breakdown.reject || [] }
                            ],
                            chart: { type: 'bar', height: getFsChartHeight(210, 175), toolbar: { show: false } },
                            plotOptions: { bar: { horizontal: true, barHeight: '80%' } },
                            colors: ['#15803d', '#3b82f6', '#dc2626'],
                            dataLabels: { enabled: false },
                            xaxis: { categories: supLabels, tickAmount: 4, labels: { formatter: v => (v >= 1000 ? Math.round(v / 1000) + 'rb' : Math.round(v)), style: { fontSize: '10px' } } },
                            yaxis: { labels: { style: { fontSize: '10px' }, maxWidth: 110 } },
                            legend: { position: 'top', fontSize: '11px' }
                        });
                        gulaSupplierBarChart.render();
                    }

                    // Final Disposisi Pie
                    if (gulaDisposisiPieChart) gulaDisposisiPieChart.destroy();
                    const dispEntries = Object.entries(d.disposisi_breakdown || {});
                    if (dispEntries.length === 0) {
                        $('#gulaDisposisiPieChart').html('<div class="text-center text-muted small py-5">Belum ada data</div>');
                        $('#gulaDisposisiLegend').empty();
                        $('#gulaDisposisiTableBody').html('<tr><td colspan="2" class="text-center text-muted py-2">Tidak ada data</td></tr>');
                    } else {
                        $('#gulaDisposisiPieChart').empty();
                        const dispColors = dispEntries.map(([k]) => k.toLowerCase().includes('reject') ? '#dc2626' : (k.toLowerCase().includes('bersyarat') ? '#3b82f6' : (k.toLowerCase().includes('release') ? '#15803d' : '#f59e0b')));
                        const dispTotal = dispEntries.reduce((s, [, v]) => s + Number(v || 0), 0);
                        gulaDisposisiPieChart = new ApexCharts(document.querySelector('#gulaDisposisiPieChart'), {
                            series: dispEntries.map(([, v]) => v),
                            labels: dispEntries.map(([k]) => k),
                            chart: { type: 'pie', height: getFsChartHeight(175, 138) },
                            colors: dispColors,
                            stroke: { width: 1.5, colors: ['#ffffff'] },
                            plotOptions: { pie: { dataLabels: { offset: -10, minAngleToShowLabel: 18 } } },
                            dataLabels: { style: { fontSize: '10px', fontWeight: 700 }, dropShadow: { enabled: false } },
                            legend: { show: false }
                        });
                        gulaDisposisiPieChart.render();

                        $('#gulaDisposisiLegend').html(dispEntries.map(([k, v], i) => {
                            const pct = dispTotal > 0 ? ((Number(v) / dispTotal) * 100).toFixed(1) : '0.0';
                            return `<div class="pie-grid-legend-item" title="${k}: ${pct}%"><span class="pie-grid-legend-dot" style="background:${dispColors[i]};"></span><span class="text-truncate">${k}</span></div>`;
                        }).join(''));

                        $('#gulaDisposisiTableBody').html(dispEntries.map(([k, v]) =>
                            `<tr><td class="fw-semibold">${k}</td><td class="text-end">${Number(v).toLocaleString('id-ID')}</td></tr>`
                        ).join(''));
                    }

                    // Final Grup Pie
                    if (gulaGrupPieChart) gulaGrupPieChart.destroy();
                    const groupEntries = Object.entries(d.group_breakdown || {});
                    if (groupEntries.length === 0) {
                        $('#gulaGrupPieChart').html('<div class="text-center text-muted small py-5">Belum ada data</div>');
                        $('#gulaGrupLegend').empty();
                        $('#gulaGroupTableBody').html('<tr><td colspan="2" class="text-center text-muted py-2">Tidak ada data</td></tr>');
                    } else {
                        $('#gulaGrupPieChart').empty();
                        const grpColors = ['#1e293b', '#6366f1', '#eab308', '#dc2626', '#06b6d4', '#10b981'];
                        const grpTotal = groupEntries.reduce((s, [, v]) => s + Number(v || 0), 0);
                        gulaGrupPieChart = new ApexCharts(document.querySelector('#gulaGrupPieChart'), {
                            series: groupEntries.map(([, v]) => v),
                            labels: groupEntries.map(([k]) => k),
                            chart: { type: 'pie', height: getFsChartHeight(175, 138) },
                            colors: grpColors,
                            stroke: { width: 1.5, colors: ['#ffffff'] },
                            plotOptions: { pie: { dataLabels: { offset: -10, minAngleToShowLabel: 18 } } },
                            dataLabels: { style: { fontSize: '10px', fontWeight: 700 }, dropShadow: { enabled: false } },
                            legend: { show: false }
                        });
                        gulaGrupPieChart.render();

                        $('#gulaGrupLegend').html(groupEntries.map(([k, v], i) => {
                            const pct = grpTotal > 0 ? ((Number(v) / grpTotal) * 100).toFixed(1) : '0.0';
                            return `<div class="pie-grid-legend-item" title="${k}: ${pct}%"><span class="pie-grid-legend-dot" style="background:${grpColors[i % grpColors.length]};"></span><span class="text-truncate">${k}</span></div>`;
                        }).join(''));

                        $('#gulaGroupTableBody').html(groupEntries.map(([grp, qty]) =>
                            `<tr><td class="fw-semibold">${grp}</td><td class="text-end">${Number(qty).toLocaleString('id-ID')}</td></tr>`
                        ).join(''));
                    }

                    // Kristal Positif per Supplier
                    if (gulaKristalBarChart) gulaKristalBarChart.destroy();
                    const krisLabels = d.kristal_positif_suppliers?.labels || [];
                    if (krisLabels.length === 0) {
                        $('#gulaKristalBarChart').html('<div class="text-center text-muted small py-5">Tidak ada kristal positif</div>');
                    } else {
                        $('#gulaKristalBarChart').empty();
                        gulaKristalBarChart = new ApexCharts(document.querySelector('#gulaKristalBarChart'), {
                            series: [{ name: 'Quantity (Kg)', data: d.kristal_positif_suppliers.values || [] }],
                            chart: { type: 'bar', height: getFsChartHeight(210, 175), toolbar: { show: false } },
                            colors: ['#881337'],
                            dataLabels: { enabled: false },
                            xaxis: { categories: krisLabels, labels: { rotate: -20, trim: true, style: { fontSize: '10px' } } },
                            yaxis: { tickAmount: 4, labels: { formatter: v => (v >= 1000 ? Math.round(v / 1000) + 'rb' : Math.round(v)), style: { fontSize: '10px' } } }
                        });
                        gulaKristalBarChart.render();
                    }

                    // Switch between Gula template vs Distinct Generic QC Lab template
                    genericHistCharts.forEach(c => { if (c && c.destroy) c.destroy(); });
                    genericHistCharts = [];
                    if (genericDispChart) { genericDispChart.destroy(); genericDispChart = null; }
                    if (genericSupChart) { genericSupChart.destroy(); genericSupChart = null; }

                    if (d.is_generic_material) {
                        $('#gulaAnalyticsBody').addClass('d-none');
                        $('#genericMaterialBody').removeClass('d-none');

                        const totalKg = Number(d.total_qty_kg || 0);
                        const dispMap = d.disposisi_breakdown || {};
                        const relKg = Number(dispMap['Release'] || 0);
                        const rejKg = Number(dispMap['Reject'] || 0);
                        const relPct = totalKg > 0 ? ((relKg / totalKg) * 100).toFixed(1) : '0.0';
                        const rejPct = totalKg > 0 ? ((rejKg / totalKg) * 100).toFixed(1) : '0.0';

                        $('#genTotalQty').text(totalKg.toLocaleString('id-ID'));
                        $('#genTotalSpb').text(d.total_spb || 0);
                        $('#genReleaseRate').text(relPct + '%');
                        $('#genRejectRate').text(rejPct + '%');

                        // Update Stok WRM (jika ada datanya di API WRM untuk bahan ini)
                        const genWrm = d.wrm_stock || {};
                        const genWrmRows = Array.isArray(genWrm.rows) ? genWrm.rows : [];
                        if (genWrm.available && genWrmRows.length > 0) {
                            $('#genWrmStockPills').html(genWrmRows.map(r =>
                                `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size:11px;">Grup ${r.group}: <strong>${Number(r.qty || 0).toLocaleString('id-ID')} kg</strong></span>`
                            ).join(''));
                            $('#genWrmStockTotal').text(Number(genWrm.total_qty || 0).toLocaleString('id-ID') + ' kg');
                            $('#genWrmStockBar').removeClass('d-none');
                        } else {
                            $('#genWrmStockBar').addClass('d-none');
                        }

                        // Disposition Donut + Progress List
                        const dispEntriesGen = Object.entries(dispMap);
                        if (dispEntriesGen.length === 0) {
                            $('#genDisposisiDonutChart').html('<div class="text-center text-muted small py-5">Belum ada data</div>');
                            $('#genDisposisiProgressList').html('<div class="text-muted small">Tidak ada data disposisi</div>');
                        } else {
                            $('#genDisposisiDonutChart').empty();
                            const dispColors = dispEntriesGen.map(([k]) =>
                                k.toLowerCase().includes('reject') ? '#e11d48' :
                                (k.toLowerCase().includes('bersyarat') ? '#3b82f6' :
                                (k.toLowerCase().includes('release') ? '#10b981' : '#f59e0b'))
                            );
                            genericDispChart = new ApexCharts(document.querySelector('#genDisposisiDonutChart'), {
                                series: dispEntriesGen.map(([, v]) => v),
                                labels: dispEntriesGen.map(([k]) => k),
                                chart: { type: 'donut', height: getFsChartHeight(210, 135) },
                                colors: dispColors,
                                plotOptions: {
                                    pie: {
                                        donut: {
                                            size: '64%',
                                            labels: {
                                                show: true,
                                                total: {
                                                    show: true,
                                                    label: 'Total Kg',
                                                    fontSize: '11px',
                                                    formatter: () => totalKg.toLocaleString('id-ID')
                                                }
                                            }
                                        }
                                    }
                                },
                                legend: { show: false },
                                dataLabels: { enabled: false }
                            });
                            genericDispChart.render();

                            const progHtml = dispEntriesGen.map(([k, v], i) => {
                                const pct = totalKg > 0 ? Math.round((Number(v) / totalKg) * 1000) / 10 : 0;
                                const col = dispColors[i];
                                return `
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between align-items-center small mb-1">
                                            <span class="fw-semibold text-dark">${k}</span>
                                            <span class="text-muted">${Number(v).toLocaleString('id-ID')} Kg (${pct}%)</span>
                                        </div>
                                        <div class="progress" style="height:6px; background:#f1f5f9;">
                                            <div class="progress-bar" style="width:${pct}%; background:${col};"></div>
                                        </div>
                                    </div>
                                `;
                            }).join('');
                            $('#genDisposisiProgressList').html(progHtml);
                        }

                        // Group Pills
                        const grpEntriesGen = Object.entries(d.group_breakdown || {});
                        if (grpEntriesGen.length > 0) {
                            $('#genGroupPills').html('<span class="text-muted small fw-semibold me-1">Grup:</span>' + grpEntriesGen.map(([g, q]) =>
                                `<span class="badge bg-light text-dark border" style="font-size:11px;">${g}: <strong>${Number(q).toLocaleString('id-ID')} Kg</strong></span>`
                            ).join(''));
                        } else {
                            $('#genGroupPills').empty();
                        }

                        // Supplier Stacked Horizontal Bar
                        const supLabelsGen = d.supplier_breakdown?.labels || [];
                        if (supLabelsGen.length === 0) {
                            $('#genSupplierBarChart').html('<div class="text-center text-muted small py-5">Belum ada data pemasok</div>');
                        } else {
                            $('#genSupplierBarChart').empty();
                            genericSupChart = new ApexCharts(document.querySelector('#genSupplierBarChart'), {
                                series: [
                                    { name: 'Release', data: d.supplier_breakdown.release || [] },
                                    { name: 'Release Bersyarat', data: d.supplier_breakdown.bersyarat || [] },
                                    { name: 'Reject', data: d.supplier_breakdown.reject || [] }
                                ],
                                chart: { type: 'bar', height: getFsChartHeight(225, 145), stacked: true, toolbar: { show: false } },
                                plotOptions: { bar: { horizontal: true, barHeight: '55%', borderRadius: 4 } },
                                colors: ['#10b981', '#3b82f6', '#e11d48'],
                                dataLabels: { enabled: false },
                                xaxis: { categories: supLabelsGen, labels: { style: { fontSize: '10.5px' } } },
                                yaxis: { labels: { style: { fontSize: '10.5px' }, maxWidth: 140 } },
                                legend: { position: 'top', fontSize: '11px' },
                                grid: { borderColor: '#f1f5f9', strokeDashArray: 3 }
                            });
                            genericSupChart.render();
                        }

                        // Dynamic Parameter Histograms with AVG / MIN / MAX
                        const gHists = Array.isArray(d.generic_histograms) ? d.generic_histograms : [];
                        $('#genParamCountLabel').text(gHists.length > 0 ? `${gHists.length} Parameter Terukur` : '');
                        const palette = ['#4f46e5', '#0d9488', '#0284c7', '#d97706', '#7c3aed', '#e11d48'];
                        if (gHists.length === 0) {
                            $('#genericHistogramsGrid').html(`
                                <div class="col-12">
                                    <div class="gen-panel text-center text-muted py-4">
                                        <i class="ri-bar-chart-2-line fs-2 d-block mb-1 opacity-50"></i>
                                        <div class="fw-semibold">Belum ada data parameter numerik untuk bahan ini</div>
                                        <div class="small">Breakdown Disposisi &amp; Performa Supplier tetap ditampilkan di atas.</div>
                                    </div>
                                </div>
                            `);
                        } else {
                            const colClass = gHists.length === 1 ? 'col-12 col-xl-6' : (gHists.length === 2 ? 'col-12 col-md-6' : (gHists.length === 3 ? 'col-12 col-md-6 col-xl-4' : 'col-12 col-md-6 col-xl-3'));
                            let cardsHtml = '';
                            gHists.forEach((gh, idx) => {
                                const cColor = palette[idx % palette.length];
                                const chartId = `genericHistChart_${idx}`;
                                const uomTxt = gh.uom ? ` (${gh.uom})` : '';
                                const avgTxt = gh.avg !== null && gh.avg !== undefined ? `${gh.avg}` : '-';
                                const minTxt = gh.min !== null && gh.min !== undefined ? `${gh.min}` : '-';
                                const maxTxt = gh.max !== null && gh.max !== undefined ? `${gh.max}` : '-';
                                const oosPct = gh.out_of_spec_pct ?? 0;
                                const oosBadgeCls = oosPct > 0 ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle';
                                cardsHtml += `
                                    <div class="${colClass}">
                                        <div class="gen-hist-card h-100 d-flex flex-column justify-content-between" style="border-top: 3px solid ${cColor};">
                                            <div>
                                                <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                                                    <h6 class="fw-bold mb-0 small text-truncate" style="color:${cColor};">${gh.parameter}${uomTxt}</h6>
                                                    <span class="badge ${oosBadgeCls} border flex-shrink-0" style="font-size:10px;">OOS: ${oosPct}%</span>
                                                </div>
                                                <div class="text-muted mb-2" style="font-size:10.5px;">Standar: <strong>${gh.standard_label || '-'}</strong> &bull; ${gh.spb_count || 0} SPB</div>
                                                <div id="${chartId}" style="min-height: 180px;"></div>
                                            </div>
                                            <div class="gen-stat-strip mt-2 row g-1 text-center">
                                                <div class="col-4 border-end">
                                                    <div class="text-muted" style="font-size:9.5px;">AVG</div>
                                                    <div class="fw-bold small" style="color:${cColor};">${avgTxt}</div>
                                                </div>
                                                <div class="col-4 border-end">
                                                    <div class="text-muted" style="font-size:9.5px;">MIN</div>
                                                    <div class="fw-semibold small text-dark">${minTxt}</div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="text-muted" style="font-size:9.5px;">MAX</div>
                                                    <div class="fw-semibold small text-dark">${maxTxt}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            });
                            $('#genericHistogramsGrid').html(cardsHtml);
                            gHists.forEach((gh, idx) => {
                                const cColor = palette[idx % palette.length];
                                const ch = renderHistogramChart(`#genericHistChart_${idx}`, null, gh.histogram, cColor, 'SPB');
                                if (ch) genericHistCharts.push(ch);
                            });
                        }
                        return;
                    }

                    $('#gulaAnalyticsBody').removeClass('d-none');
                    $('#genericMaterialBody').addClass('d-none');

                    // 4 Histograms + AVG badges
                    const avgs = d.hist_avgs || {};
                    $('#avgPhBadge').text(avgs.ph !== null && avgs.ph !== undefined ? `Avg: ${avgs.ph}` : '');
                    $('#avgBrixBadge').text(avgs.brix !== null && avgs.brix !== undefined ? `Avg: ${avgs.brix}` : '');
                    $('#avgKotBadge').text(avgs.kotoran !== null && avgs.kotoran !== undefined ? `Avg: ${avgs.kotoran}%` : '');
                    $('#avgKaBadge').text(avgs.ka !== null && avgs.ka !== undefined ? `Avg: ${avgs.ka}%` : '');

                    histPhChart = renderHistogramChart('#histPhChart', histPhChart, d.histograms?.ph, '#3b82f6', 'SPB');
                    histBrixChart = renderHistogramChart('#histBrixChart', histBrixChart, d.histograms?.brix, '#854d0e', 'SPB');
                    histKotoranChart = renderHistogramChart('#histKotoranChart', histKotoranChart, d.histograms?.kotoran, '#111827', 'SPB');
                    histKaChart = renderHistogramChart('#histKaChart', histKaChart, d.histograms?.ka, '#7c3aed', 'SPB');

                    // Over Time Area Charts
                    const otLabels = d.over_time?.labels || [];
                    const otSeries = d.over_time?.series || {};
                    const renderOverTime = (sel, existing, dataArr, color) => {
                        if (existing) existing.destroy();
                        if (!otLabels.length) {
                            $(sel).html('<div class="text-center text-muted small py-4">Belum ada data</div>');
                            return null;
                        }
                        $(sel).empty();
                        const c = new ApexCharts(document.querySelector(sel), {
                            series: [{ name: '% Qty', data: dataArr || [] }],
                            chart: { type: 'area', height: getFsChartHeight(155, 130), toolbar: { show: false } },
                            stroke: { curve: 'straight', width: 2 },
                            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.05 } },
                            colors: [color],
                            dataLabels: { enabled: false },
                            xaxis: { categories: otLabels, tickAmount: 4, labels: { rotate: -25, maxHeight: 34, style: { fontSize: '9px' } } },
                            yaxis: { min: 0, tickAmount: 3, forceNiceScale: true, labels: { formatter: v => Math.round(v), style: { fontSize: '9.5px' } } },
                            grid: { strokeDashArray: 3, padding: { top: 6, bottom: 0, left: 4, right: 4 } }
                        });
                        c.render();
                        return c;
                    };

                    otPhUnderChart = renderOverTime('#otPhUnderChart', otPhUnderChart, otSeries.ph_under, '#3b82f6');
                    otPhOverChart = renderOverTime('#otPhOverChart', otPhOverChart, otSeries.ph_over, '#3b82f6');
                    otPhOver7Chart = renderOverTime('#otPhOver7Chart', otPhOver7Chart, otSeries.ph_over7, '#3b82f6');
                    otKot1014Chart = renderOverTime('#otKot1014Chart', otKot1014Chart, otSeries.kot_10_14, '#111827');
                    otKotOver14Chart = renderOverTime('#otKotOver14Chart', otKotOver14Chart, otSeries.kot_over14, '#dc2626');
                    otKaOverChart = renderOverTime('#otKaOverChart', otKaOverChart, otSeries.ka_over, '#7c3aed');

                    // Update Stok Saat Ini (WRM API)
                    const wrm = d.wrm_stock || {};
                    const wrmRows = Array.isArray(wrm.rows) ? wrm.rows : [];
                    if (!wrm.available) {
                        $('#gulaWrmStockTableBody').html('<tr><td colspan="2" class="text-center text-muted py-2">API WRM tidak terjangkau</td></tr>');
                        $('#gulaWrmStockTotal').text('-');
                    } else if (wrmRows.length === 0) {
                        $('#gulaWrmStockTableBody').html('<tr><td colspan="2" class="text-center text-muted py-2">Stok kosong</td></tr>');
                        $('#gulaWrmStockTotal').text('0 kg');
                    } else {
                        $('#gulaWrmStockTableBody').html(wrmRows.map(r =>
                            `<tr><td class="fw-semibold">${r.group}</td><td class="text-end fw-semibold">${Number(r.qty || 0).toLocaleString('id-ID')}</td></tr>`
                        ).join(''));
                        $('#gulaWrmStockTotal').text(Number(wrm.total_qty || 0).toLocaleString('id-ID') + ' kg');
                    }

                    // Organoleptik
                    const organoColors = d.is_kelapa
                        ? ['#15803d', '#eab308', '#d97706', '#a16207', '#854d0e', '#a5b4fc', '#60a5fa', '#6b7280', '#dc2626']
                        : ['#15803d', '#854d0e', '#a16207', '#d97706', '#eab308', '#6b7280', '#dc2626'];
                    const organoHtml = (d.organoleptik || []).map((o, idx) =>
                        `<div class="col-6 col-md-3 col-lg">
                            <div class="p-2 rounded text-white" style="background:${organoColors[idx % organoColors.length]};">
                                <div class="small text-truncate" style="font-size:11px;">${idx + 1}. ${o.label}</div>
                                <div class="fw-bold fs-5">${o.pct}%</div>
                            </div>
                        </div>`
                    ).join('');
                    $('#organoBreakdownGrid').html(organoHtml);
                }
            });
        }

        // 1. Load Statistics
        function loadStatistics(params) {
            $.ajax({
                url: '/api/dashboard/rmpm/statistics',
                method: 'GET',
                data: params,
                success: function(response) {
                    if (response.success && response.data) {
                        const d = response.data;
                        $('#totalArrivals').text(d.total_arrivals ?? d.total_kedatangan ?? 0);
                        $('#totalVolumeFormatted').text(d.total_volume_formatted ?? '0 Kg');
                        $('#acceptanceRate').text((d.acceptance_rate ?? 0) + '%');
                        $('#acceptCountBadge').text((d.accept_count ?? 0) + ' Batch');
                        $('#rejectionRate').text((d.rejection_rate ?? 0) + '%');
                        $('#rejectCountBadge').text((d.reject_count ?? 0) + ' Batch');
                        $('#documentCompleteness').text((d.document_completeness ?? 0) + '%');
                        $('#vehicleCleanlinessRate').text((d.vehicle_cleanliness_rate ?? 0) + '%');
                    }
                }
            });
        }

        // 2. Load Sugar Stability (Donut Chart & Priority Queue)
        function loadSugarStability(params) {
            $.ajax({
                url: '/api/dashboard/rmpm/sugar-stability',
                method: 'GET',
                data: params,
                success: function(response) {
                    if (!response.success || !response.is_available) {
                        $('#sugarStabilitySection').hide();
                        return;
                    }

                    $('#sugarStabilitySection').show();
                    const data = response.data;

                    $('#totalSugarBatchesBadge').text(data.total_batches + ' Batch Teruji');
                    $('#criticalAlertCountBadge').text(data.group_c + ' Kritis');
                    $('#sugarGroupACount').text(data.group_a + ' Batch (' + data.group_a_pct + '%)');
                    $('#sugarGroupBCount').text(data.group_b + ' Batch (' + data.group_b_pct + '%)');
                    $('#sugarGroupCCount').text(data.group_c + ' Batch (' + data.group_c_pct + '%)');

                    // 1. Donut Chart
                    if (data.total_batches === 0) {
                        if (sugarDonutChart) sugarDonutChart.destroy();
                        $('#sugarDonutChart').hide();
                        $('#emptyStateSugarDonut').removeClass('d-none');
                    } else {
                        $('#emptyStateSugarDonut').addClass('d-none');
                        $('#sugarDonutChart').show();

                        const donutOptions = {
                            series: data.values,
                            chart: {
                                type: 'donut',
                                height: window.innerWidth < 768 ? 220 : 260
                            },
                            labels: [
                                'Grup A (~30 Hari)',
                                'Grup B (~14 Hari)',
                                'Grup C (3–7 Hari)'
                            ],
                            colors: ['#10b981', '#f59e0b', '#ef4444'],
                            legend: {
                                position: 'bottom',
                                fontSize: '12px',
                                markers: { radius: 12 },
                                formatter: function(seriesName, opts) {
                                    const val = opts.w.globals.series[opts.seriesIndex];
                                    return seriesName + ': ' + val + ' Batch';
                                }
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return Math.round(val) + "%";
                                }
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '68%',
                                        labels: {
                                            show: true,
                                            total: {
                                                show: true,
                                                label: 'Total Teruji',
                                                fontSize: '13px',
                                                fontWeight: 600,
                                                color: '#64748b',
                                                formatter: function() {
                                                    return data.total_batches + ' Batch';
                                                }
                                            }
                                        }
                                    }
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        const pct = data.total_batches > 0 ? Math.round((val / data.total_batches) * 100) : 0;
                                        return val + ' Batch (' + pct + '%)';
                                    }
                                }
                            }
                        };

                        if (sugarDonutChart) sugarDonutChart.destroy();
                        sugarDonutChart = new ApexCharts(document.querySelector("#sugarDonutChart"), donutOptions);
                        sugarDonutChart.render();
                    }

                    // 2. Alert Banner & Priority Queue
                    if (data.group_c > 0) {
                        $('#sugarAlertBanner')
                            .removeClass('alert-success')
                            .addClass('alert-warning')
                            .html(`
                                <i class="ri-alert-line fs-5 me-2 text-danger"></i>
                                <div>
                                    <strong>Perhatian Operasional:</strong> Terdeteksi <strong>${data.group_c} batch Grup C</strong> rentan mengkristal. Prioritaskan ke tangki pelarutan sebelum memadat.
                                </div>
                            `);
                    } else {
                        $('#sugarAlertBanner')
                            .removeClass('alert-warning')
                            .addClass('alert-success')
                            .html(`
                                <i class="ri-checkbox-circle-line fs-5 me-2 text-success"></i>
                                <div>
                                    <strong>Kondisi Baik:</strong> Seluruh persediaan gula saat ini dalam kondisi stabil (Grup A &amp; B).
                                </div>
                            `);
                    }

                    let listHtml = '';
                    if (!data.critical_alerts || data.critical_alerts.length === 0) {
                        listHtml = `
                            <div class="text-center py-4 my-auto">
                                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px;">
                                    <i class="ri-check-double-line fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-success mb-1">Tidak Ada Antrean Mendesak</h6>
                                <p class="text-muted small mb-0">Masa simpan persediaan gula masih aman sesuai standar laboratorium.</p>
                            </div>
                        `;
                    } else {
                        data.critical_alerts.forEach(function(item, idx) {
                            listHtml += `
                                <div class="sugar-batch-card d-flex justify-content-between align-items-center">
                                    <div class="me-3">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge bg-danger" style="font-size: 10px;">Prioritas #${idx + 1}</span>
                                            <span class="fw-bold text-dark" style="font-size: 13px;">${item.spb}</span>
                                            <span class="badge bg-light text-muted border">${item.jenis}</span>
                                        </div>
                                        <div class="small text-muted">
                                            Pemasok: <strong>${item.supplier}</strong> &bull; Masuk: ${item.tanggal}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="badge bg-danger-subtle text-danger mb-1" style="font-size: 11px;">
                                            <i class="ri-time-line me-1"></i> Aging: ${item.aging_hari} Hari
                                        </div>
                                        <div>
                                            <span class="badge bg-danger" style="font-size: 10px;">Segera Larutkan</span>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    $('#criticalAlertContainer').html(listHtml);
                }
            });
        }

        // 3. Load Trend Chart
        function loadTrendChart(params) {
            $('#trendLoading').removeClass('d-none');

            $.ajax({
                url: '/api/dashboard/rmpm/trend-data',
                method: 'GET',
                data: params,
                success: function(response) {
                    $('#trendLoading').addClass('d-none');

                    if (!response.success || response.data.labels.length === 0) {
                        if (trendChart) trendChart.destroy();
                        showEmptyState('#trendChart', '#emptyStateTrend');
                        return;
                    }

                    showChart('#trendChart', '#emptyStateTrend');

                    const options = {
                        series: [{
                            name: 'Kedatangan (Armada/SPB)',
                            data: response.data.raw_material
                        }],
                        chart: {
                            type: 'area',
                            height: window.innerWidth < 768 ? 220 : 270,
                            toolbar: { show: false }
                        },
                        dataLabels: { enabled: false },
                        stroke: { curve: 'smooth', width: 2.5 },
                        xaxis: {
                            categories: response.data.labels,
                            tickAmount: window.innerWidth < 768 ? 6 : undefined,
                            labels: {
                                rotate: -30,
                                style: { fontSize: window.innerWidth < 768 ? '10px' : '11px' }
                            }
                        },
                        yaxis: {
                            labels: {
                                formatter: function(val) { return Math.round(val); }
                            }
                        },
                        colors: ['#4338ca'],
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.45,
                                opacityTo: 0.05,
                            }
                        },
                        tooltip: {
                            y: {
                                formatter: function(val, opt) {
                                    let str = val + ' SPB';
                                    if (response.data.raw_material_volume && response.data.raw_material_volume[opt.dataPointIndex] !== undefined) {
                                        const vol = response.data.raw_material_volume[opt.dataPointIndex];
                                        const volFormatted = vol >= 1000 ? (vol / 1000).toFixed(1) + ' Ton' : vol + ' Kg';
                                        str += ' (' + volFormatted + ')';
                                    }
                                    return str;
                                }
                            }
                        }
                    };

                    if (trendChart) trendChart.destroy();
                    trendChart = new ApexCharts(document.querySelector("#trendChart"), options);
                    trendChart.render();
                }
            });
        }

        // 4. Load Disposition Chart
        let currentDispositionFilter = 'all';
        let cachedDispositionBreakdowns = null;

        function renderDispositionChartWithFilter(dispType) {
            currentDispositionFilter = dispType || 'all';

            if (!cachedDispositionBreakdowns || !cachedDispositionBreakdowns[currentDispositionFilter]) {
                if (dispositionChart) dispositionChart.destroy();
                $('#dispositionChart').hide();
                $('#emptyStateDisposition').removeClass('d-none');
                $('#dispositionLegendPillsContainer').empty();
                return;
            }

            const data = cachedDispositionBreakdowns[currentDispositionFilter];
            const total = data.total || 0;
            const values = data.values || [];
            const labels = data.labels || [];
            const colors = data.colors || ['#10b981', '#f59e0b', '#ef4444', '#3b82f6'];
            const centerTitle = data.title || 'Total Analisa';

            if (total === 0 || values.length === 0 || values.every(v => v === 0)) {
                if (dispositionChart) dispositionChart.destroy();
                $('#dispositionChart').hide();
                $('#emptyStateDisposition').removeClass('d-none');
                $('#dispositionLegendPillsContainer').html(`
                    <div class="col-12 py-2 text-muted fst-italic">
                        Tidak ada data analisa dengan disposisi ini
                    </div>
                `);
                return;
            }

            $('#emptyStateDisposition').addClass('d-none');
            $('#dispositionChart').show();

            const options = {
                series: values,
                chart: {
                    type: 'donut',
                    height: window.innerWidth < 768 ? 220 : 260
                },
                labels: labels,
                colors: colors,
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    markers: { radius: 12 }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return Math.round(val) + "%";
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: centerTitle,
                                    fontSize: '13px',
                                    fontWeight: 600,
                                    color: '#64748b',
                                    formatter: function() {
                                        return total + ' SPB';
                                    }
                                }
                            }
                        }
                    }
                }
            };

            if (dispositionChart) dispositionChart.destroy();
            dispositionChart = new ApexCharts(document.querySelector("#dispositionChart"), options);
            dispositionChart.render();

            // Render Dynamic Legend Pills
            let pillsHtml = '';
            const pills = data.pills || [];
            const colSize = pills.length === 1 ? 'col-12' : (pills.length === 2 ? 'col-6' : (pills.length === 3 ? 'col-4' : (pills.length === 4 ? 'col-md-3 col-6' : 'col-md-4 col-6')));
            pills.forEach(p => {
                const pct = total > 0 ? Math.round((p.val / total) * 100) : 0;
                pillsHtml += `
                    <div class="${colSize}">
                        <div class="p-2 rounded bg-${p.color}-light">
                            <div class="fw-bold text-${p.color}">${p.val} SPB (${pct}%)</div>
                            <div class="text-muted small text-truncate" title="${p.label}">${p.label}</div>
                        </div>
                    </div>
                `;
            });
            $('#dispositionLegendPillsContainer').html(pillsHtml);
        }

        function loadDispositionChart(params) {
            $('#dispositionLoading').removeClass('d-none');

            $.ajax({
                url: '/api/dashboard/rmpm/disposition-data',
                method: 'GET',
                data: params,
                success: function(response) {
                    $('#dispositionLoading').addClass('d-none');

                    if (!response.success || response.data.values.length === 0) {
                        if (dispositionChart) dispositionChart.destroy();
                        showEmptyState('#dispositionChart', '#emptyStateDisposition');
                        $('#dispositionLegendPillsContainer').empty();
                        return;
                    }

                    cachedDispositionBreakdowns = response.data.disposition_breakdowns || null;
                    renderDispositionChartWithFilter(currentDispositionFilter);
                },
                error: function() {
                    $('#dispositionLoading').addClass('d-none');
                    if (dispositionChart) dispositionChart.destroy();
                    showEmptyState('#dispositionChart', '#emptyStateDisposition');
                    $('#dispositionLegendPillsContainer').empty();
                }
            });
        }

        // 5. Load Vehicle Radar Chart (Armada Mobil Pengangkut)
        function loadVehicleRadarChart(params) {
            $('#vehicleLoading').removeClass('d-none');

            $.ajax({
                url: '/api/dashboard/rmpm/vehicle-condition',
                method: 'GET',
                data: params,
                success: function(response) {
                    $('#vehicleLoading').addClass('d-none');

                    if (!response.success || !response.data || !response.data.values) {
                        if (vehicleRadarChart) vehicleRadarChart.destroy();
                        showEmptyState('#vehicleRadarChart', '#emptyStateVehicleRadar');
                        return;
                    }

                    showChart('#vehicleRadarChart', '#emptyStateVehicleRadar');

                    const options = {
                        series: [{
                            name: 'Tingkat Kepatuhan (%)',
                            data: response.data.values
                        }],
                        chart: {
                            height: window.innerWidth < 768 ? 290 : 340,
                            type: 'radar',
                            toolbar: { show: false }
                        },
                        plotOptions: {
                            radar: {
                                size: window.innerWidth < 768 ? 95 : 115
                            }
                        },
                        colors: ['#0f766e'],
                        markers: { size: 4 },
                        yaxis: {
                            min: 0,
                            max: 100,
                            labels: {
                                formatter: function(val) { return val + '%'; }
                            }
                        },
                        xaxis: {
                            categories: response.data.labels,
                            labels: {
                                style: {
                                    fontSize: '11px',
                                    colors: ['#475569', '#475569', '#475569', '#475569', '#475569', '#475569']
                                }
                            }
                        }
                    };

                    if (vehicleRadarChart) vehicleRadarChart.destroy();
                    vehicleRadarChart = new ApexCharts(document.querySelector("#vehicleRadarChart"), options);
                    vehicleRadarChart.render();
                }
            });
        }

        // 6. Load Top Materials Chart
        function loadTopMaterialsChart(params) {
            $('#topMaterialsLoading').removeClass('d-none');

            $.ajax({
                url: '/api/dashboard/rmpm/top-materials',
                method: 'GET',
                data: params,
                success: function(response) {
                    $('#topMaterialsLoading').addClass('d-none');

                    if (!response.success || response.data.values.length === 0) {
                        if (topMaterialsChart) topMaterialsChart.destroy();
                        showEmptyState('#topMaterialsChart', '#emptyStateTopMaterials');
                        return;
                    }
                    showChart('#topMaterialsChart', '#emptyStateTopMaterials');

                    const options = {
                        series: [{
                            name: 'Kedatangan (Batch)',
                            data: response.data.values
                        }],
                        chart: {
                            type: 'bar',
                            height: window.innerWidth < 768 ? 230 : 270,
                            toolbar: { show: false }
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 5,
                                horizontal: true,
                                distributed: true,
                                dataLabels: { position: 'bottom' }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            textAnchor: 'start',
                            style: { colors: ['#fff'], fontSize: '11px', fontWeight: 600 },
                            formatter: function (val, opt) {
                                return val + ' SPB';
                            },
                            offsetX: 0
                        },
                        xaxis: { categories: response.data.labels },
                        colors: ['#4338ca', '#2563eb', '#0284c7', '#0d9488', '#059669'],
                        legend: { show: false },
                        tooltip: {
                            y: {
                                formatter: function(val, opt) {
                                    let str = val + ' Kedatangan';
                                    if (response.data.volumes && response.data.volumes[opt.dataPointIndex]) {
                                        str += ' (Tonase: ' + response.data.volumes[opt.dataPointIndex] + ')';
                                    }
                                    return str;
                                }
                            }
                        }
                    };

                    if (topMaterialsChart) topMaterialsChart.destroy();
                    topMaterialsChart = new ApexCharts(document.querySelector("#topMaterialsChart"), options);
                    topMaterialsChart.render();
                }
            });
        }

        // 7. Load & Render Supplier Performance (Kualitas Mutu % & Frekuensi SPB)
        function loadSupplierChart(params) {
            $('#supplierLoading').removeClass('d-none');

            $.ajax({
                url: '/api/dashboard/rmpm/supplier-performance',
                method: 'GET',
                data: params,
                success: function(response) {
                    $('#supplierLoading').addClass('d-none');

                    if (!response.success || !response.data || response.data.labels.length === 0) {
                        if (supplierChart) supplierChart.destroy();
                        cachedSupplierData = null;
                        showEmptyState('#supplierChart', '#emptyStateSupplier');
                        return;
                    }
                    cachedSupplierData = response.data;
                    renderSupplierChart(response.data);
                },
                error: function() {
                    $('#supplierLoading').addClass('d-none');
                    if (supplierChart) supplierChart.destroy();
                    showEmptyState('#supplierChart', '#emptyStateSupplier');
                }
            });
        }

        function renderSupplierChart(data) {
            showChart('#supplierChart', '#emptyStateSupplier');

            const isQualityView = (currentVendorView === 'quality');
            const isMobile = window.innerWidth < 768;

            let seriesData, yaxisConfig, dataLabelsFormatter, chartColors, tooltipConfig;

            if (isQualityView) {
                const rates = data.rates || data.values || [];
                seriesData = [{
                    name: 'Tingkat Kelulusan Mutu (%)',
                    data: rates
                }];
                chartColors = [function({ value }) {
                    if (value >= 90) return '#10b981'; // Sesuai standar / aman
                    if (value >= 75) return '#f59e0b'; // Peringatan / bersyarat
                    return '#ef4444'; // Kritis / reject tinggi
                }];
                dataLabelsFormatter = function(val) { return val + '%'; };
                yaxisConfig = {
                    min: 0,
                    max: 100,
                    labels: {
                        formatter: function(val) { return Math.round(val) + '%'; }
                    }
                };
                tooltipConfig = {
                    custom: function({ series, seriesIndex, dataPointIndex }) {
                        const sup = data.labels[dataPointIndex] || '-';
                        const rate = (data.rates || data.values)[dataPointIndex] ?? 0;
                        const total = (data.totals || [])[dataPointIndex] ?? 0;
                        const rel = (data.release || [])[dataPointIndex] ?? 0;
                        const ber = (data.bersyarat || [])[dataPointIndex] ?? 0;
                        const rej = (data.reject || [])[dataPointIndex] ?? 0;

                        return `
                            <div class="p-2.5 bg-white shadow border rounded" style="font-size: 12px; min-width: 200px;">
                                <div class="fw-bold text-dark border-bottom pb-1 mb-1.5">${sup}</div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Kelulusan Mutu:</span>
                                    <strong class="fs-6 ${rate >= 90 ? 'text-success' : (rate >= 75 ? 'text-warning' : 'text-danger')}">${rate}%</strong>
                                </div>
                                <div class="small d-flex justify-content-between text-muted">
                                    <span>• Release:</span>
                                    <span class="text-success fw-semibold">${rel} SPB</span>
                                </div>
                                <div class="small d-flex justify-content-between text-muted">
                                    <span>• Bersyarat:</span>
                                    <span class="text-warning fw-semibold">${ber} SPB</span>
                                </div>
                                <div class="small d-flex justify-content-between text-muted">
                                    <span>• Reject:</span>
                                    <span class="text-danger fw-semibold">${rej} SPB</span>
                                </div>
                                <div class="mt-1.5 pt-1 border-top small d-flex justify-content-between text-muted">
                                    <span>Total Kedatangan:</span>
                                    <span class="fw-bold text-dark">${total} SPB</span>
                                </div>
                            </div>
                        `;
                    }
                };
            } else {
                const totals = (data.totals && data.totals.length > 0) ? data.totals : data.values;
                seriesData = [{
                    name: 'Frekuensi Pengiriman (SPB)',
                    data: totals
                }];
                chartColors = ['#059669'];
                dataLabelsFormatter = function(val) { return val + ' SPB'; };
                yaxisConfig = {
                    forceNiceScale: true,
                    min: 0,
                    labels: {
                        formatter: function(val) { return Math.round(val) + ' SPB'; }
                    }
                };
                tooltipConfig = {
                    y: {
                        formatter: function(val, opt) {
                            let str = val + ' Pengiriman (SPB)';
                            if (data.rates && data.rates[opt.dataPointIndex] !== undefined) {
                                str += ' • Kelulusan: ' + data.rates[opt.dataPointIndex] + '%';
                            }
                            return str;
                        }
                    }
                };
            }

            const options = {
                series: seriesData,
                chart: {
                    type: 'bar',
                    height: isMobile ? 270 : 320,
                    toolbar: { show: false },
                    animations: { enabled: true, easing: 'easeinout', speed: 500 }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 5,
                        dataLabels: { position: 'top' },
                        columnWidth: '45%',
                        distributed: isQualityView
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: dataLabelsFormatter,
                    offsetY: -20,
                    style: { fontSize: '11px', colors: ["#334155"], fontWeight: 600 }
                },
                xaxis: {
                    categories: data.labels,
                    labels: {
                        rotate: -35,
                        rotateAlways: true,
                        trim: false,
                        hideOverlappingLabels: false,
                        maxHeight: 115,
                        style: { fontSize: isMobile ? '9.5px' : '10.5px' }
                    }
                },
                grid: {
                    padding: {
                        bottom: 14
                    }
                },
                yaxis: yaxisConfig,
                colors: chartColors,
                legend: { show: false },
                tooltip: tooltipConfig
            };

            if (supplierChart) supplierChart.destroy();
            supplierChart = new ApexCharts(document.querySelector("#supplierChart"), options);
            supplierChart.render();
        }

        // 8. Quality Control Charts (Diagram Monitoring Bahan Baku vs Standar Mutu)
        let currentSelectedMaterial = 'GULA TEBU';

        $(document).ready(function() {
            // Material Dropdown handler
            $('#materialSelectDropdown').on('change', function() {
                currentSelectedMaterial = $(this).val();
                $('#gulaSupplierFilter').val('all');
                loadGulaAnalytics();
            });

            // Supplier Dropdown handler
            $('#gulaSupplierFilter').on('change', function() {
                loadGulaAnalytics();
            });

            // Sinkronkan Carousel pH dengan Histogram pH
            $('#phBadgeCarousel').on('slid.bs.carousel', function(e) {
                if (!cachedGulaData || !cachedGulaData.histograms) return;
                const idx = e.to;
                const h = cachedGulaData.histograms;
                if (idx === 0) {
                    $('#histPhTitle').text('Distribusi Sampel pH < ' + (cachedGulaData.ph_min_label || '5.5'));
                    histPhChart = renderHistogramChart('#histPhChart', histPhChart, h.ph_under, '#3b82f6', 'Sampel');
                } else if (idx === 1) {
                    $('#histPhTitle').text(cachedGulaData.is_kelapa ? 'Distribusi Sampel pH > 6.5' : 'Distribusi Sampel pH 6.7-7.0');
                    histPhChart = renderHistogramChart('#histPhChart', histPhChart, h.ph_over, '#0ea5e9', 'Sampel');
                } else {
                    $('#histPhTitle').text('Distribusi Sampel pH > 7.0');
                    histPhChart = renderHistogramChart('#histPhChart', histPhChart, h.ph_over7, '#1d4ed8', 'Sampel');
                }
                $('#btnResetPhHist').removeClass('d-none');
            });

            $('#btnResetPhHist').on('click', function() {
                if (!cachedGulaData || !cachedGulaData.histograms) return;
                $('#histPhTitle').text('Distribution of Avg. pH');
                histPhChart = renderHistogramChart('#histPhChart', histPhChart, cachedGulaData.histograms.ph, '#3b82f6', 'SPB');
                $(this).addClass('d-none');
            });

            // Sinkronkan Carousel Kotoran dengan Histogram Kotoran
            $('#kotBadgeCarousel').on('slid.bs.carousel', function(e) {
                if (!cachedGulaData || !cachedGulaData.histograms) return;
                const idx = e.to;
                const h = cachedGulaData.histograms;
                if (idx === 0) {
                    $('#histKotTitle').text('Distribusi Kotoran 10-14%');
                    histKotoranChart = renderHistogramChart('#histKotoranChart', histKotoranChart, h.kot_10_14, '#111827', 'Sampel');
                } else {
                    $('#histKotTitle').text('Distribusi Kotoran > 14%');
                    histKotoranChart = renderHistogramChart('#histKotoranChart', histKotoranChart, h.kot_over14, '#dc2626', 'Sampel');
                }
                $('#btnResetKotHist').removeClass('d-none');
            });

            $('#btnResetKotHist').on('click', function() {
                if (!cachedGulaData || !cachedGulaData.histograms) return;
                $('#histKotTitle').text('Distribution of Avg. %Kotoran');
                histKotoranChart = renderHistogramChart('#histKotoranChart', histKotoranChart, cachedGulaData.histograms.kotoran, '#111827', 'SPB');
                $(this).addClass('d-none');
            });
        });

        function destroyAllQualityCharts() {
            for (const key in qualityChartsMap) {
                if (qualityChartsMap[key] && typeof qualityChartsMap[key].destroy === 'function') {
                    try { qualityChartsMap[key].destroy(); } catch (e) {}
                }
            }
            qualityChartsMap = {};
        }

        function loadMaterialQualityTrends(material) {
            $('#qualityChartsGrid').html(`
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Memuat diagram mutu...</span>
                    </div>
                    <p class="text-muted mt-2 mb-0 small">Menyiapkan diagram kontrol mutu ${material}...</p>
                </div>
            `);
            $('#materialChartsEmpty').addClass('d-none');

            const params = getFilterParams();
            params.material = material;

            $.ajax({
                url: '/api/dashboard/rmpm/material-quality-trends',
                method: 'GET',
                data: params,
                success: function(response) {
                    if (response.success && response.parameters && response.parameters.length > 0) {
                        renderQualityCharts(response);
                    } else {
                        destroyAllQualityCharts();
                        $('#qualityChartsGrid').html('');
                        $('#materialChartsEmpty').removeClass('d-none');
                    }
                },
                error: function() {
                    destroyAllQualityCharts();
                    $('#qualityChartsGrid').html('<div class="col-12 text-center py-5 text-danger"><i class="ri-error-warning-line fs-3"></i><p class="mt-2 mb-0">Gagal memuat diagram kontrol mutu.</p></div>');
                }
            });
        }

        function renderQualityCharts(data) {
            destroyAllQualityCharts();

            // Update banner titles & stats
            $('#activeMaterialTitle').text(data.material_name.toUpperCase());
            const paramNames = data.parameters.map(p => p.parameter).join(', ');
            $('#activeMaterialParamsList').text(paramNames);
            $('#activeMatBatchCount').text(data.total_transactions);
            $('#collapseLogTitle').text(`Lihat Log Data Transaksi Teruji (${data.material_name})`);

            // Calculate overall in-spec rate across all parameters
            let totalTestedPoints = 0;
            let totalInSpecPoints = 0;
            data.parameters.forEach(p => {
                totalTestedPoints += p.stats.total;
                totalInSpecPoints += p.stats.in_spec;
            });
            const overallRate = totalTestedPoints > 0 ? Math.round((totalInSpecPoints / totalTestedPoints) * 100) : 100;
            $('#activeMatInSpecRate').text(overallRate + '%');

            // Populate dropdown options if available
            if (data.available_materials && data.available_materials.length > 0) {
                let opts = '';
                data.available_materials.forEach(m => {
                    const isSelected = (m.name === data.material_name || m.name === currentSelectedMaterial);
                    opts += `<option value="${m.name}" ${isSelected ? 'selected' : ''}>${m.name} (${m.count} SPB)</option>`;
                });
                $('#materialSelectDropdown').html(opts);
            }

            // Render Cards in Grid
            let cardsHtml = '';
            data.parameters.forEach((param, idx) => {
                const chartId = `paramChart_${idx}`;
                const inSpecPct = param.stats.in_spec_pct;
                let badgeClass = 'bg-success-subtle text-success border-success';
                if (inSpecPct < 60) badgeClass = 'bg-danger-subtle text-danger border-danger';
                else if (inSpecPct < 90) badgeClass = 'bg-warning-subtle text-warning border-warning';

                cardsHtml += `
                    <div class="col-12 col-xl-6">
                        <div class="card h-100 border shadow-xs" style="border-radius: 10px; background: #ffffff; min-width: 0; overflow: hidden;">
                            <div class="card-header bg-white border-bottom py-2.5 px-3 py-md-3 px-md-3.5 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div style="min-width: 0; flex: 1 1 auto;">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h6 class="mb-0 fw-bold text-dark fs-6 text-truncate">
                                            <i class="ri-pulse-line text-primary me-1"></i> ${param.parameter}
                                        </h6>
                                        ${param.uom ? `<span class="badge bg-light text-dark border font-monospace">${param.uom}</span>` : ''}
                                        ${param.has_standard_change ? `
                                            <span class="badge bg-purple-subtle text-purple border border-purple-subtle px-2 py-0.5" style="font-size: 10px;" title="Standar mutu mengalami revisi master data">
                                                <i class="ri-git-commit-line me-1"></i>Standar Mutu Dinamis
                                            </span>
                                        ` : ''}
                                    </div>
                                    <p class="text-muted mb-0 small text-truncate" style="font-size: 11.5px;" title="Batas Standar QC: ${param.standard_label} &bull; Rata-rata: ${param.stats.avg} ${param.uom}">
                                        Batas Standar QC: <strong class="text-dark">${param.standard_label}</strong> &bull; Rata-rata: <strong>${param.stats.avg} ${param.uom}</strong>
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="badge ${badgeClass} px-2 py-1 px-md-2.5 py-md-1.5" style="font-size: 11px;">
                                        <i class="ri-shield-check-line me-1"></i> ${inSpecPct}% Lolos
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-2 p-md-3" style="min-width: 0; overflow: hidden;">
                                <div id="${chartId}" style="min-height: 230px; width: 100%;"></div>
                            </div>
                            <div class="card-footer bg-light-subtle border-top py-2 px-3 px-md-3.5 d-flex flex-wrap justify-content-between align-items-center text-muted gap-1" style="font-size: 11px;">
                                <span><i class="ri-truck-line me-1"></i> ${param.stats.total} SPB Teruji</span>
                                <span><span class="text-success fw-bold">${param.stats.in_spec} Sesuai</span> &bull; <span class="text-danger fw-bold">${param.stats.out_spec} Menyimpang</span></span>
                            </div>
                        </div>
                    </div>
                `;
            });

            $('#qualityChartsGrid').html(cardsHtml);

            // Initialize each ApexChart
            data.parameters.forEach((param, idx) => {
                const chartId = `paramChart_${idx}`;
                const points = param.point_details || [];

                // Y-axis min and max bounds for sensible chart limits
                let yMinVal = param.stats.min_actual;
                let yMaxVal = param.stats.max_actual;
                if (param.min !== null) yMinVal = (yMinVal !== null) ? Math.min(yMinVal, param.min) : param.min;
                if (param.max !== null) yMaxVal = (yMaxVal !== null) ? Math.max(yMaxVal, param.max) : param.max;

                let padding = 1;
                if (yMinVal !== null && yMaxVal !== null) {
                    const diff = yMaxVal - yMinVal;
                    padding = diff > 0 ? diff * 0.2 : (yMinVal > 0 ? yMinVal * 0.1 : 1);
                }
                const yMinChart = (yMinVal !== null) ? Math.max(0, Math.floor(yMinVal - padding)) : undefined;
                const yMaxChart = (yMaxVal !== null) ? Math.ceil(yMaxVal + padding) : undefined;

                // Annotations for standard limits (static fallback)
                const yAnnotations = [];
                if (param.min !== null) {
                    yAnnotations.push({
                        y: param.min,
                        borderColor: '#f59e0b',
                        strokeDashArray: 4,
                        borderWidth: 2,
                        label: {
                            borderColor: '#f59e0b',
                            style: { color: '#ffffff', background: '#f59e0b', fontSize: '10.5px', fontWeight: 600 },
                            text: `Min Std: ${param.min} ${param.uom}`,
                            position: 'left'
                        }
                    });
                }
                if (param.max !== null) {
                    yAnnotations.push({
                        y: param.max,
                        borderColor: '#ef4444',
                        strokeDashArray: 4,
                        borderWidth: 2,
                        label: {
                            borderColor: '#ef4444',
                            style: { color: '#ffffff', background: '#ef4444', fontSize: '10.5px', fontWeight: 600 },
                            text: `Maks Std: ${param.max} ${param.uom}`,
                            position: 'right'
                        }
                    });
                }

                // Dynamic Standard Lines & Changing Trendline Colors
                let chartSeries = [];
                let chartColors = [];
                let strokeWidths = [];
                let strokeDashArrays = [];

                if (param.has_standard_change && param.period_series && param.period_series.length > 1) {
                    const periodColors = ['#4338ca', '#0ea5e9', '#8b5cf6', '#059669'];
                    param.period_series.forEach((ps, pIdx) => {
                        chartSeries.push({
                            name: ps.name,
                            data: ps.data
                        });
                        chartColors.push(periodColors[pIdx % periodColors.length]);
                        strokeWidths.push(2.5);
                        strokeDashArrays.push(0);
                    });

                    if (param.min !== null || (param.min_series && param.min_series.some(v => v !== null))) {
                        chartSeries.push({
                            name: 'Standar Min (Dinamis)',
                            data: param.min_series
                        });
                        chartColors.push('#f59e0b');
                        strokeWidths.push(2);
                        strokeDashArrays.push(4);
                    }
                    if (param.max !== null || (param.max_series && param.max_series.some(v => v !== null))) {
                        chartSeries.push({
                            name: 'Standar Maks (Dinamis)',
                            data: param.max_series
                        });
                        chartColors.push('#ef4444');
                        strokeWidths.push(2);
                        strokeDashArrays.push(4);
                    }
                } else {
                    chartSeries.push({
                        name: `Hasil Lab ${param.parameter}`,
                        data: param.values
                    });
                    chartColors.push('#4338ca');
                    strokeWidths.push(2.5);
                    strokeDashArrays.push(0);
                }

                // Annotations on X-axis jika ada titik perubahan standar mutu
                const xAnnotations = [];
                if (param.has_standard_change && param.change_points && param.change_points.length > 0) {
                    param.change_points.forEach(cp => {
                        xAnnotations.push({
                            x: cp.spb,
                            borderColor: '#8b5cf6',
                            strokeDashArray: 3,
                            borderWidth: 2,
                            label: {
                                borderColor: '#8b5cf6',
                                style: { color: '#ffffff', background: '#8b5cf6', fontSize: '9.5px', fontWeight: 600 },
                                text: `Revisi Std: ${cp.new_std_label}`,
                                orientation: 'vertical',
                                offsetY: 0
                            }
                        });
                    });
                }

                const isMobile = window.innerWidth < 768;
                const isTablet = window.innerWidth >= 768 && window.innerWidth < 992;
                const chartHeight = isMobile ? 220 : (isTablet ? 240 : 260);

                const options = {
                    series: chartSeries,
                    chart: {
                        type: 'line',
                        height: chartHeight,
                        toolbar: { show: false },
                        animations: { enabled: true, easing: 'easeinout', speed: 600 }
                    },
                    responsive: [
                        {
                            breakpoint: 992,
                            options: {
                                chart: { height: 230 },
                                xaxis: {
                                    tickAmount: 8,
                                    labels: {
                                        rotate: -40,
                                        style: { fontSize: '10px' }
                                    }
                                }
                            }
                        },
                        {
                            breakpoint: 576,
                            options: {
                                chart: { height: 200 },
                                xaxis: {
                                    tickAmount: 5,
                                    labels: {
                                        rotate: -45,
                                        style: { fontSize: '9px' }
                                    }
                                }
                            }
                        }
                    ],
                    stroke: {
                        curve: 'straight',
                        width: strokeWidths,
                        dashArray: strokeDashArrays
                    },
                    colors: chartColors,
                    markers: {
                        size: isMobile ? 4 : 5,
                        strokeWidth: 2,
                        strokeColors: '#ffffff',
                        hover: { size: 7 },
                        discrete: points.map((pt, pIdx) => ({
                            seriesIndex: (param.has_standard_change && param.period_series && param.period_series.length > 1) ? (pt.period_index || 0) : 0,
                            dataPointIndex: pIdx,
                            fillColor: pt.is_compliant ? '#10b981' : '#ef4444',
                            strokeColor: '#ffffff',
                            size: isMobile ? 4 : 5
                        }))
                    },
                    xaxis: {
                        categories: param.categories,
                        tickAmount: isMobile ? 5 : (isTablet ? 8 : undefined),
                        labels: {
                            rotate: -35,
                            trim: true,
                            maxHeight: 50,
                            style: { fontSize: isMobile ? '9.5px' : '10.5px', fontWeight: 600 }
                        },
                        title: { text: 'No. SPB / Batch Kedatangan', style: { fontSize: isMobile ? '10px' : '11px', color: '#64748b' } }
                    },
                    yaxis: {
                        min: yMinChart,
                        max: yMaxChart,
                        title: {
                            text: param.uom ? `${param.parameter} (${param.uom})` : param.parameter,
                            style: { fontSize: '11.5px', fontWeight: 600 }
                        },
                        labels: {
                            formatter: function(val) {
                                return typeof val === 'number' ? (Number.isInteger(val) ? val : val.toFixed(1)) : val;
                            }
                        }
                    },
                    annotations: {
                        yaxis: param.has_standard_change ? [] : yAnnotations,
                        xaxis: xAnnotations
                    },
                    grid: {
                        borderColor: '#f1f5f9',
                        strokeDashArray: 3
                    },
                    tooltip: {
                        custom: function({ series, seriesIndex, dataPointIndex }) {
                            const pt = points[dataPointIndex];
                            if (!pt) return '';
                            const isGood = pt.is_compliant;
                            const statusBadge = isGood
                                ? '<span class="badge bg-success-subtle text-success py-1 px-2"><i class="ri-checkbox-circle-fill me-1"></i>Sesuai Standar</span>'
                                : '<span class="badge bg-danger-subtle text-danger py-1 px-2"><i class="ri-alert-fill me-1"></i>Menyimpang (Out of Spec)</span>';

                            return `
                                <div class="p-2.5 bg-white shadow border rounded" style="font-size: 12px; min-width: 200px;">
                                    <div class="fw-bold text-dark border-bottom pb-1 mb-1.5">
                                        SPB: <span class="text-primary font-monospace">${pt.spb}</span>
                                    </div>
                                    <div class="text-muted small">Pemasok: <strong>${pt.supplier}</strong></div>
                                    <div class="text-muted small">Tgl Masuk: ${pt.full_date || pt.date}</div>
                                    <div class="mt-2 pt-1.5 border-top d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Hasil Uji Lab:</span>
                                        <strong class="fs-6 ${isGood ? 'text-success' : 'text-danger'}">${pt.formatted}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center small text-muted mt-1">
                                        <span>Standar Berlaku:</span>
                                        <span class="badge bg-light text-dark border">${pt.effective_std_label || param.standard_label}</span>
                                    </div>
                                    ${pt.is_std_change ? `
                                        <div class="badge bg-purple-subtle text-purple border my-1 py-1 px-2 d-block text-truncate">
                                            <i class="ri-git-commit-line me-1"></i>Titik Perubahan Standar Mutu
                                        </div>
                                    ` : ''}
                                    <div class="mt-2 pt-1.5 border-top text-center">
                                        ${statusBadge}
                                    </div>
                                </div>
                            `;
                        }
                    }
                };

                const chartElem = document.querySelector(`#${chartId}`);
                if (chartElem) {
                    const chart = new ApexCharts(chartElem, options);
                    chart.render();
                    qualityChartsMap[chartId] = chart;
                }
            });

            // Populate Collapsible Log Table
            let logRows = '';
            if (data.recent_transactions && data.recent_transactions.length > 0) {
                data.recent_transactions.forEach(t => {
                    let dispBadge = '<span class="badge bg-light text-muted">Pending</span>';
                    const dLower = t.disposisi.toLowerCase();
                    if ((dLower.includes('release') || dLower.includes('diterima')) && !dLower.includes('bersyarat')) dispBadge = '<span class="badge bg-success-subtle text-success">Release</span>';
                    else if (dLower.includes('bersyarat')) dispBadge = '<span class="badge bg-warning-subtle text-warning">Diterima Bersyarat</span>';
                    else if (dLower.includes('reject') || dLower.includes('tolak')) dispBadge = '<span class="badge bg-danger-subtle text-danger">Reject</span>';

                    logRows += `
                        <tr>
                            <td class="fw-semibold text-dark">${t.date}</td>
                            <td class="font-monospace fw-bold text-primary">${t.no_spb}</td>
                            <td>${t.lot_batch}</td>
                            <td>${t.supplier}</td>
                            <td class="fw-semibold">${t.jumlah}</td>
                            <td>${dispBadge}</td>
                            <td class="text-center text-nowrap">
                                <a href="${t.analisa_url}" class="btn btn-sm btn-light border py-0 px-2" title="Form Analisa"><i class="ri-flask-line text-success"></i></a>
                                <a href="${t.detail_url}" class="btn btn-sm btn-light border py-0 px-2 ms-1" title="Detail"><i class="ri-eye-line text-primary"></i></a>
                            </td>
                        </tr>
                    `;
                });
            } else {
                logRows = '<tr><td colspan="7" class="text-center py-3 text-muted">Tidak ada catatan transaksi untuk bahan ini</td></tr>';
            }
            $('#materialTxTableBody').html(logRows);
        }

        // Mode Layar Penuh untuk Screenshot Grafik
        (function() {
            function syncGulaChartsHeightForFullscreen() {
                const isFs = document.body.classList.contains('dashboard-fullscreen-mode');
                const overviewCharts = [gulaSupplierBarChart, gulaDisposisiPieChart, gulaGrupPieChart, gulaKristalBarChart];
                const histCharts = [histPhChart, histBrixChart, histKotoranChart, histKaChart];
                const otCharts = [otPhUnderChart, otPhOverChart, otKaOverChart, otPhOver7Chart, otKot1014Chart, otKotOver14Chart];

                overviewCharts.forEach(c => { if (c && c.updateOptions) c.updateOptions({ chart: { height: isFs ? 175 : 210 } }, false, false); });
                histCharts.forEach(c => { if (c && c.updateOptions) c.updateOptions({ chart: { height: isFs ? 155 : 195 } }, false, false); });
                otCharts.forEach(c => { if (c && c.updateOptions) c.updateOptions({ chart: { height: isFs ? 130 : 155 } }, false, false); });
                if (genericDispChart && genericDispChart.updateOptions) genericDispChart.updateOptions({ chart: { height: isFs ? 135 : 210 } }, false, false);
                if (genericSupChart && genericSupChart.updateOptions) genericSupChart.updateOptions({ chart: { height: isFs ? 145 : 225 } }, false, false);
                genericHistCharts.forEach(c => { if (c && c.updateOptions) c.updateOptions({ chart: { height: isFs ? 110 : 190 } }, false, false); });
                window.dispatchEvent(new Event('resize'));
            }

            function enterDashboardFullscreen() {
                document.body.classList.add('dashboard-fullscreen-mode');
                const el = document.documentElement;
                if (el.requestFullscreen) {
                    el.requestFullscreen().catch(() => {});
                }
                setTimeout(syncGulaChartsHeightForFullscreen, 150);
            }

            function exitDashboardFullscreen() {
                document.body.classList.remove('dashboard-fullscreen-mode');
                if (document.fullscreenElement && document.exitFullscreen) {
                    document.exitFullscreen().catch(() => {});
                }
                setTimeout(syncGulaChartsHeightForFullscreen, 150);
            }

            $(document).on('click', '#btnDashboardFullscreen', function() {
                enterDashboardFullscreen();
                const target = document.getElementById('gulaAnalyticsSection');
                if (target) target.scrollIntoView({ behavior: 'auto', block: 'start' });
            });

            $(document).on('click', '#btnExitDashboardFullscreen', exitDashboardFullscreen);

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && document.body.classList.contains('dashboard-fullscreen-mode')) {
                    exitDashboardFullscreen();
                }
            });

            document.addEventListener('fullscreenchange', function() {
                if (!document.fullscreenElement && document.body.classList.contains('dashboard-fullscreen-mode')) {
                    document.body.classList.remove('dashboard-fullscreen-mode');
                    setTimeout(syncGulaChartsHeightForFullscreen, 150);
                }
            });
        })();
    </script>
@endsection
