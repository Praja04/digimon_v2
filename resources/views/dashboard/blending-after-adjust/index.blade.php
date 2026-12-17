@extends('layouts.component.main')
@section('title', 'Dashboard - Analisis Blending After Adjust')
@section('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        }

        .bg-gradient-danger {
            background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);
        }

        .card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border-radius: 12px;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12) !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .bg-soft-primary { background-color: rgba(102, 126, 234, 0.1); }
        .bg-soft-info { background-color: rgba(23, 162, 184, 0.1); }
        .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
        .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); }
        .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
        .bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); }

        .apex-charts {
            min-height: 300px;
        }

        .range-btn-group .btn.active {
            background-color: #667eea;
            border-color: #667eea;
            color: #fff;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .spin {
            animation: spin 1s linear infinite;
        }
    </style>
@endsection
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
                                <li class="breadcrumb-item active">@yield('title')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Advanced Filter Section -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div>
                                    <h5 class="mb-1 text-dark fw-bold">
                                        <i class="ri-filter-3-line text-primary me-2"></i>Filter Data Blending After Adjust
                                    </h5>
                                    <p class="text-muted mb-0 small">Pilih rentang waktu (7 hari, 30 hari, atau Custom + Shift) dan Variant</p>
                                </div>
                                <div class="badge bg-soft-primary text-primary px-3 py-2" id="active-filter-badge">
                                    <i class="ri-calendar-check-line me-1"></i>Hari Ini
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5 col-lg-4">
                                    <label class="form-label fw-semibold small">
                                        <i class="ri-time-line me-1"></i>Rentang Waktu
                                    </label>
                                    <div class="btn-group w-100 range-btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary btn-sm range-btn active" data-range="today">Hari Ini</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm range-btn" data-range="7d">7 Hari</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm range-btn" data-range="30d">30 Hari</button>
                                        <button type="button" class="btn btn-outline-primary btn-sm range-btn" data-range="custom">Custom</button>
                                    </div>
                                </div>

                                <div class="col-md-4 col-lg-2 custom-filter-field d-none">
                                    <label for="start_date" class="form-label fw-semibold small">
                                        <i class="ri-calendar-line me-1"></i>Start Date
                                    </label>
                                    <input type="date" id="start_date" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 col-lg-2 custom-filter-field d-none">
                                    <label for="end_date" class="form-label fw-semibold small">
                                        <i class="ri-calendar-line me-1"></i>End Date
                                    </label>
                                    <input type="date" id="end_date" class="form-control form-control-sm">
                                </div>

                                <div class="col-md-4 col-lg-2 custom-filter-field d-none">
                                    <label for="shift" class="form-label fw-semibold small">
                                        <i class="ri-user-time-line me-1"></i>Shift
                                    </label>
                                    <select id="shift" class="form-select form-select-sm">
                                        <option value="">Semua Shift</option>
                                        <option value="1">Shift 1</option>
                                        <option value="2">Shift 2</option>
                                        <option value="3">Shift 3</option>
                                    </select>
                                </div>

                                <div class="col-md-4 col-lg-2">
                                    <label for="variant" class="form-label fw-semibold small">
                                        <i class="ri-flask-line me-1"></i>Variant
                                    </label>
                                    <select id="variant" class="form-select form-select-sm">
                                        <option value="">-- All Variants --</option>
                                        @foreach ($variants as $v)
                                            <option value="{{ $v }}">{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 col-lg-3 ms-auto">
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-outline-secondary btn-sm flex-fill" id="reset-filter">
                                            <i class="ri-refresh-line me-1"></i>Reset
                                        </button>
                                        <button class="btn btn-primary btn-sm flex-fill" id="filter-data">
                                            <i class="ri-search-line me-1"></i>Apply Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 small text-muted custom-filter-field d-none">
                                <i class="ri-information-line me-1"></i>
                                Jadwal Shift: Senin–Jumat 8 jam (Shift 1: 06:00–14:00, Shift 2: 14:00–22:00, Shift 3: 22:00–06:00) &bull; Sabtu 5 jam (Shift 1: 06:00–11:00, Shift 2: 11:00–16:00, Shift 3: 16:00–21:00).
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Disposition / Hasil Analysis Section -->
            <div class="row g-4 mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-lg position-relative">
                        <div class="position-absolute top-0 start-0 w-100 bg-gradient-warning rounded-top" style="height: 4px;"></div>
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div>
                                    <h5 class="mb-1 text-dark fw-bold">
                                        <i class="ri-bar-chart-box-line text-warning me-2"></i>Hasil Analysis After Adjustment
                                    </h5>
                                    <p class="text-muted mb-0 small">Distribution breakdown by hasil types after adjustment</p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-soft-secondary text-secondary px-3 py-2 d-none" id="without-hasil-badge"></span>
                                    <div class="badge bg-soft-warning text-warning px-3 py-2">
                                        <i class="ri-pie-chart-line me-1"></i>Summary View
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div id="chart-disposition-blending" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parameter Analysis Section -->
            <div class="row g-4">
                <div class="col-12 mb-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="mb-1 text-dark fw-bold">
                                <i class="ri-line-chart-line text-success me-2"></i>Parameter Trend Analysis After Adjustment
                            </h5>
                            <p class="text-muted mb-0">Detailed analysis of blending parameters after adjustment over time</p>
                        </div>
                        <div class="badge bg-soft-success text-success px-3 py-2" id="total-records-badge">
                            <i class="ri-trending-up-line me-1"></i>0 records
                        </div>
                    </div>
                    <hr class="my-3">
                </div>

                @php
                    $parameters = [
                        'volume' => ['name' => 'Volume', 'icon' => 'ri-water-flash-line', 'color' => 'primary'],
                        'eb'     => ['name' => 'EB',     'icon' => 'ri-microscope-line',  'color' => 'info'],
                        'tpc'    => ['name' => 'TPC',    'icon' => 'ri-test-tube-line',   'color' => 'success'],
                        'ym'     => ['name' => 'YM',     'icon' => 'ri-virus-line',       'color' => 'danger'],
                    ];
                @endphp

                @foreach ($parameters as $param => $config)
                    <div class="col-xl-6 mb-4">
                        <div class="card border-0 shadow-lg h-100 position-relative">
                            <div class="position-absolute top-0 start-0 w-100 bg-gradient-{{ $config['color'] }} rounded-top" style="height: 4px;"></div>
                            <div class="card-header bg-white border-0 pb-0">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="card-title mb-1 text-dark fw-bold">
                                            <i class="{{ $config['icon'] }} text-{{ $config['color'] }} me-2"></i>{{ $config['name'] }} Analysis (After Adjust)
                                        </h6>
                                        <p class="text-muted mb-0 small">Monitoring {{ strtolower($config['name']) }} parameter trends after adjustment</p>
                                    </div>
                                    <div class="badge bg-soft-{{ $config['color'] }} text-{{ $config['color'] }} px-2 py-1 small">
                                        {{ strtoupper($param) }}
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-3">
                                <div id="chart-{{ $param }}" class="apex-charts"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const $start = document.getElementById("start_date");
            const $end = document.getElementById("end_date");
            const $shift = document.getElementById("shift");
            const $variant = document.getElementById("variant");
            const $btnFilter = document.getElementById("filter-data");
            const $btnReset = document.getElementById("reset-filter");
            const $filterBadge = document.getElementById("active-filter-badge");
            const $withoutHasilBadge = document.getElementById("without-hasil-badge");
            const $totalRecordsBadge = document.getElementById("total-records-badge");

            let selectedRange = "today";
            let chartDisposition = null;
            let paramCharts = {};
            let activeAbortController = null;
            let requestSeq = 0;

            function getLocalToday() {
                const now = new Date();
                const y = now.getFullYear();
                const m = String(now.getMonth() + 1).padStart(2, "0");
                const d = String(now.getDate()).padStart(2, "0");
                return `${y}-${m}-${d}`;
            }

            function destroyAllCharts() {
                if (chartDisposition) {
                    try { chartDisposition.destroy(); } catch (e) {}
                    chartDisposition = null;
                }
                Object.keys(paramCharts).forEach(key => {
                    if (paramCharts[key]) {
                        try { paramCharts[key].destroy(); } catch (e) {}
                        paramCharts[key] = null;
                    }
                });
            }

            function showLoading(selector) {
                const el = document.querySelector(selector);
                if (el) {
                    el.innerHTML = `
                        <div class="d-flex justify-content-center align-items-center" style="height: 280px;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    `;
                }
            }

            function getParams() {
                const params = new URLSearchParams();
                params.set("range", selectedRange);

                if (selectedRange === "custom") {
                    if ($start.value) params.set("start_date", $start.value);
                    if ($end.value) params.set("end_date", $end.value);
                    if ($shift.value) params.set("shift", $shift.value);
                }

                if ($variant.value) params.set("variant", $variant.value);
                return params.toString();
            }

            function updateFilterBadge(meta) {
                if (!meta) return;
                let text = "";
                if (meta.range === "today") {
                    text = `Hari Ini (${meta.start_date})`;
                } else if (meta.range === "7d") {
                    text = `7 Hari Terakhir (${meta.start_date} s/d ${meta.end_date})`;
                } else if (meta.range === "30d") {
                    text = `30 Hari Terakhir (${meta.start_date} s/d ${meta.end_date})`;
                } else {
                    text = `${meta.start_date || "-"} s/d ${meta.end_date || "-"}`;
                    if (meta.shift) text += ` • Shift ${meta.shift}`;
                }
                $filterBadge.innerHTML = `<i class="ri-calendar-check-line me-1"></i>${text}`;
            }

            async function loadDisposition(signal, seq) {
                const container = document.querySelector("#chart-disposition-blending");
                showLoading("#chart-disposition-blending");

                try {
                    const url = "{{ route('api.dashboard.blending-after-adjust.analisa.disposisi') }}?" + getParams();
                    const res = await fetch(url, { signal, cache: "no-store" });
                    if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);

                    const data = await res.json();
                    if (seq !== requestSeq) return;
                    updateFilterBadge(data.meta);

                    if (data.without_hasil && data.without_hasil > 0) {
                        $withoutHasilBadge.textContent = `${data.without_hasil} belum ada hasil`;
                        $withoutHasilBadge.classList.remove("d-none");
                    } else {
                        $withoutHasilBadge.classList.add("d-none");
                    }

                    const dispositionData = data.disposition_summary || {};
                    const labels = Object.keys(dispositionData);
                    const series = Object.values(dispositionData);

                    if (series.length === 0 || series.every(v => v === 0)) {
                        container.innerHTML = `
                            <div class="alert alert-info d-flex align-items-center justify-content-center" role="alert" style="height:280px;">
                                <i class="ri-information-line me-2"></i>
                                <div>Tidak ada data hasil untuk filter yang dipilih.</div>
                            </div>
                        `;
                        return;
                    }

                    const colorMap = {
                        'OK': '#28a745',
                        'Release': '#28a745',
                        'RELEASE': '#28a745',
                        'NOT OK': '#dc3545',
                        'Reject': '#dc3545',
                        'REJECT': '#dc3545',
                        'Hold': '#ffc107',
                        'HOLD': '#ffc107',
                        'Adjustment': '#17a2b8',
                        'Resampling': '#6f42c1'
                    };

                    const colors = labels.map(label => colorMap[label] || '#667eea');
                    const total = series.reduce((a, b) => a + b, 0);

                    const options = {
                        series: series,
                        chart: {
                            type: "donut",
                            height: 350,
                            toolbar: { show: true, tools: { download: true } }
                        },
                        labels: labels,
                        colors: colors,
                        legend: {
                            position: "bottom",
                            horizontalAlign: "center",
                            fontSize: "14px",
                            fontWeight: 600,
                            formatter: function(seriesName, opts) {
                                const value = opts.w.globals.series[opts.seriesIndex];
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${seriesName}: ${value} (${percentage}%)`;
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: val => `${val.toFixed(1)}%`,
                            style: { fontSize: "13px", fontWeight: 700, colors: ["#fff"] }
                        },
                        plotOptions: {
                            pie: {
                                expandOnClick: true,
                                donut: {
                                    size: "65%",
                                    labels: {
                                        show: true,
                                        total: {
                                            show: true,
                                            label: "Total Batches",
                                            fontSize: "15px",
                                            fontWeight: 600,
                                            color: "#2d3748",
                                            formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                        },
                                        value: {
                                            show: true,
                                            fontSize: "24px",
                                            fontWeight: 700,
                                            color: "#2d3748"
                                        }
                                    }
                                }
                            }
                        },
                        stroke: { show: true, width: 2, colors: ["#fff"] }
                    };

                    container.innerHTML = "";
                    chartDisposition = new ApexCharts(container, options);
                    chartDisposition.render();
                } catch (err) {
                    if (err.name === "AbortError" || seq !== requestSeq) return;
                    console.error("Error loading disposition:", err);
                    container.innerHTML = `
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="ri-error-warning-line me-2"></i>
                            <div>Error loading hasil data. Please try again.</div>
                        </div>
                    `;
                }
            }

            async function loadParameters(signal, seq) {
                const params = ["volume", "eb", "tpc", "ym"];
                params.forEach(param => showLoading(`#chart-${param}`));

                try {
                    const url = "{{ route('api.dashboard.blending-after-adjust.analisa') }}?" + getParams();
                    const res = await fetch(url, { signal, cache: "no-store" });
                    if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);

                    const data = await res.json();
                    if (seq !== requestSeq) return;
                    updateFilterBadge(data.meta);

                    const blendingData = data.blending_after_adjust || [];
                    $totalRecordsBadge.innerHTML = `<i class="ri-trending-up-line me-1"></i>${blendingData.length} records`;

                    blendingData.sort((a, b) => new Date(a.created_at) - new Date(b.created_at));

                    params.forEach(param => {
                        const el = document.querySelector(`#chart-${param}`);
                        if (!el) return;

                        const nonEmptyData = blendingData.filter(item =>
                            item[param] !== null && item[param] !== undefined && String(item[param]).trim() !== ""
                        );

                        if (nonEmptyData.length === 0) {
                            el.innerHTML = `
                                <div class="alert alert-info d-flex align-items-center justify-content-center" role="alert" style="height:280px;">
                                    <i class="ri-information-line me-2"></i>
                                    <div>Tidak ada data untuk parameter ${param.toUpperCase()}.</div>
                                </div>
                            `;
                            return;
                        }

                        const allNumeric = nonEmptyData.every(item => /^-?\d+(\.\d+)?$/.test(String(item[param]).trim()));

                        if (!allNumeric) {
                            const counts = {};
                            nonEmptyData.forEach(item => {
                                const key = String(item[param]).trim();
                                counts[key] = (counts[key] || 0) + 1;
                            });

                            const barOptions = {
                                series: [{ name: "Jumlah", data: Object.values(counts) }],
                                chart: {
                                    type: "bar",
                                    height: 280,
                                    zoom: { enabled: true, type: "x" },
                                    toolbar: {
                                        show: true,
                                        tools: {
                                            download: true,
                                            selection: true,
                                            zoom: true,
                                            zoomin: true,
                                            zoomout: true,
                                            pan: false,
                                            reset: true
                                        }
                                    }
                                },
                                plotOptions: { bar: { borderRadius: 6, columnWidth: "45%" } },
                                colors: ["#667eea"],
                                xaxis: { categories: Object.keys(counts) },
                                yaxis: {
                                    title: { text: "Jumlah Data", style: { fontWeight: 600 } },
                                    labels: { formatter: val => Math.round(val) }
                                },
                                dataLabels: { enabled: true },
                                grid: { borderColor: "#f1f1f1", strokeDashArray: 3 }
                            };

                            el.innerHTML = "";
                            paramCharts[param] = new ApexCharts(el, barOptions);
                            paramCharts[param].render();
                            return;
                        }

                        const seriesData = nonEmptyData.map(item => [
                            new Date(item.created_at).getTime(),
                            parseFloat(item[param])
                        ]);

                        const lineOptions = {
                            series: [{
                                name: param.toUpperCase(),
                                data: seriesData
                            }],
                            chart: {
                                type: "line",
                                height: 280,
                                zoom: { enabled: true, type: "x" },
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true,
                                        selection: true,
                                        zoom: true,
                                        zoomin: true,
                                        zoomout: true,
                                        pan: false,
                                        reset: true
                                    }
                                }
                            },
                            stroke: { curve: "smooth", width: 3 },
                            xaxis: {
                                type: "datetime",
                                labels: {
                                    datetimeFormatter: {
                                        year: "yyyy",
                                        month: "MMM yyyy",
                                        day: "dd MMM",
                                        hour: "HH:mm"
                                    }
                                }
                            },
                            yaxis: {
                                labels: { formatter: val => val != null ? val.toFixed(2) : "-" },
                                title: { text: param.toUpperCase(), style: { fontWeight: 600 } }
                            },
                            markers: { size: 5, hover: { size: 7 } },
                            grid: { borderColor: "#f1f1f1", strokeDashArray: 3 },
                            tooltip: {
                                x: { format: "dd MMM yyyy HH:mm" },
                                custom: function({ series, seriesIndex, dataPointIndex }) {
                                    const item = nonEmptyData[dataPointIndex];
                                    if (!item) return "";

                                    const value = series[seriesIndex][dataPointIndex];
                                    const date = new Date(item.created_at).toLocaleString("id-ID");

                                    return `
                                        <div class="p-3 bg-white shadow-lg border-0 rounded" style="min-width: 220px;">
                                            <div class="fw-bold text-dark mb-2 pb-2 border-bottom">
                                                ${param.toUpperCase()}: <span class="text-primary">${Number(value).toFixed(2)}</span>
                                            </div>
                                            <div class="small text-muted">
                                                <div class="mb-1"><strong>Variant:</strong> ${item.variant || "-"}</div>
                                                <div class="mb-1"><strong>PO:</strong> ${item.po_number || "-"}</div>
                                                <div class="mb-1"><strong>Batch:</strong> ${item.batch_range || "-"}</div>
                                                <div class="mb-1"><strong>No. Blending:</strong> ${item.nomor_blending || "-"}</div>
                                                <div class="mb-1"><strong>Shift:</strong> ${item.shift ? "Shift " + item.shift : "-"}</div>
                                                <div class="mb-1"><strong>Hasil:</strong>
                                                    <span class="badge bg-${item.hasil === 'OK' ? 'success' : item.hasil === 'NOT OK' ? 'danger' : 'warning'} badge-sm">
                                                        ${item.hasil || "-"}
                                                    </span>
                                                </div>
                                                <div class="mt-2 pt-2 border-top"><strong>Date:</strong> ${date}</div>
                                            </div>
                                        </div>
                                    `;
                                }
                            }
                        };

                        el.innerHTML = "";
                        paramCharts[param] = new ApexCharts(el, lineOptions);
                        paramCharts[param].render();
                    });
                } catch (err) {
                    if (err.name === "AbortError" || seq !== requestSeq) return;
                    console.error("Error loading parameters:", err);
                    params.forEach(param => {
                        const el = document.querySelector(`#chart-${param}`);
                        if (el) {
                            el.innerHTML = `
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <i class="ri-error-warning-line me-2"></i>
                                    <div>Error loading ${param.toUpperCase()} data.</div>
                                </div>
                            `;
                        }
                    });
                }
            }

            async function loadAll() {
                if (activeAbortController) {
                    activeAbortController.abort();
                }
                destroyAllCharts();
                $totalRecordsBadge.innerHTML = '<i class="ri-loader-4-line spin me-1"></i>Loading...';
                $withoutHasilBadge.classList.add("d-none");
                activeAbortController = new AbortController();
                const seq = ++requestSeq;
                await Promise.all([
                    loadDisposition(activeAbortController.signal, seq),
                    loadParameters(activeAbortController.signal, seq)
                ]);
            }

            document.querySelectorAll(".range-btn").forEach(btn => {
                btn.addEventListener("click", function() {
                    document.querySelectorAll(".range-btn").forEach(b => b.classList.remove("active"));
                    this.classList.add("active");
                    selectedRange = this.dataset.range;

                    const customFields = document.querySelectorAll(".custom-filter-field");
                    if (selectedRange === "custom") {
                        customFields.forEach(el => el.classList.remove("d-none"));
                        if (!$start.value) {
                            const today = getLocalToday();
                            $start.value = today;
                            $end.value = today;
                        }
                        loadAll();
                    } else {
                        customFields.forEach(el => el.classList.add("d-none"));
                        $shift.value = "";
                        loadAll();
                    }
                });
            });

            $btnFilter.addEventListener("click", async function() {
                const original = this.innerHTML;
                this.innerHTML = '<i class="ri-loader-4-line spin me-1"></i>Loading...';
                this.disabled = true;
                await loadAll();
                this.innerHTML = original;
                this.disabled = false;
            });

            $btnReset.addEventListener("click", async function() {
                selectedRange = "today";
                document.querySelectorAll(".range-btn").forEach(b => b.classList.remove("active"));
                document.querySelector('.range-btn[data-range="today"]').classList.add("active");
                document.querySelectorAll(".custom-filter-field").forEach(el => el.classList.add("d-none"));
                $start.value = "";
                $end.value = "";
                $shift.value = "";
                $variant.value = "";
                await loadAll();
            });

            loadAll();
        });
    </script>
@endsection
