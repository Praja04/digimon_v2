@extends('layouts.component.main')
@section('title', 'Dashboard - Analisis Pelarutan')
@section('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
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

        .bg-soft-info {
            background-color: rgba(13, 202, 240, 0.1);
        }

        .bg-soft-primary {
            background-color: rgba(102, 126, 234, 0.1);
        }

        .apex-charts {
            min-height: 320px;
        }

        .range-btn-group .btn.active {
            background-color: #667eea;
            border-color: #667eea;
            color: #fff;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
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

            <!-- Unified Filter Section -->
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div>
                                    <h5 class="mb-1 text-dark fw-bold">
                                        <i class="ri-filter-3-line text-primary me-2"></i>Filter Data Pelarutan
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
                                        <button class="btn btn-primary btn-sm flex-fill" id="apply-filter">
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

            <!-- Main Analysis Charts Section -->
            <div class="row g-4 mb-4">
                <!-- Pelarutan 1 Chart -->
                <div class="col-xl-6">
                    <div class="card border-0 shadow-lg h-100">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1 text-dark fw-bold">Pelarutan 1 Analysis</h5>
                                    <p class="text-muted mb-0 small">Brix (°Bx) & NaCl (%) monitoring trends</p>
                                </div>
                                <span class="badge bg-soft-primary text-primary px-2 py-1" id="count-pelarutan1">0 data</span>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div id="chart-pelarutan1" class="apex-charts"></div>
                        </div>
                    </div>
                </div>

                <!-- Pelarutan 2 Chart -->
                <div class="col-xl-6">
                    <div class="card border-0 shadow-lg h-100">
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1 text-dark fw-bold">Pelarutan 2 Analysis</h5>
                                    <p class="text-muted mb-0 small">Brix (°Bx) & NaCl (%) monitoring trends</p>
                                </div>
                                <span class="badge bg-soft-info text-info px-2 py-1" id="count-pelarutan2">0 data</span>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div id="chart-pelarutan2" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Disposition Analysis Section -->
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="mb-1 text-dark fw-bold">
                                <i class="ri-pie-chart-line text-warning me-2"></i>Disposition Analysis
                            </h5>
                            <p class="text-muted mb-0">Distribution analysis by disposition types</p>
                        </div>
                        <div class="badge bg-soft-info text-info px-3 py-2">
                            <i class="ri-information-line me-1"></i>Synced with Filter
                        </div>
                    </div>
                    <hr class="my-3">
                </div>

                <!-- Pelarutan 1 Disposition -->
                <div class="col-xl-6 mb-3">
                    <div class="card border-0 shadow-lg h-100 position-relative">
                        <div class="position-absolute top-0 start-0 w-100 bg-gradient-primary rounded-top" style="height: 4px;"></div>
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1 text-dark fw-bold">
                                        <i class="ri-bar-chart-box-line text-primary me-2"></i>Pelarutan 1 Disposition
                                    </h5>
                                    <p class="text-muted mb-0 small">Distribution breakdown analysis</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div id="disposition-pelarutan1" class="apex-charts"></div>
                        </div>
                    </div>
                </div>

                <!-- Pelarutan 2 Disposition -->
                <div class="col-xl-6 mb-3">
                    <div class="card border-0 shadow-lg h-100 position-relative">
                        <div class="position-absolute top-0 start-0 w-100 bg-gradient-success rounded-top" style="height: 4px;"></div>
                        <div class="card-header bg-white border-0 pb-0">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5 class="card-title mb-1 text-dark fw-bold">
                                        <i class="ri-bar-chart-box-line text-success me-2"></i>Pelarutan 2 Disposition
                                    </h5>
                                    <p class="text-muted mb-0 small">Distribution breakdown analysis</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-3">
                            <div id="disposition-pelarutan2" class="apex-charts"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>
    <script>
        $(document).ready(function() {
            let chartInstances = {};
            let selectedRange = 'today';
            let activeRequests = [];
            let requestSeq = 0;

            function getLocalToday() {
                const now = new Date();
                const y = now.getFullYear();
                const m = String(now.getMonth() + 1).padStart(2, '0');
                const d = String(now.getDate()).padStart(2, '0');
                return `${y}-${m}-${d}`;
            }

            function destroyAllCharts() {
                Object.keys(chartInstances).forEach(key => {
                    if (chartInstances[key]) {
                        try { chartInstances[key].destroy(); } catch (e) {}
                        delete chartInstances[key];
                    }
                });
            }

            function showLoading(selector) {
                $(selector).html(`
                    <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                `);
            }

            function buildQueryString() {
                const params = new URLSearchParams();
                params.set('range', selectedRange);

                if (selectedRange === 'custom') {
                    const start = $('#start_date').val();
                    const end = $('#end_date').val();
                    const shift = $('#shift').val();
                    if (start) params.set('start_date', start);
                    if (end) params.set('end_date', end);
                    if (shift) params.set('shift', shift);
                }

                const variant = $('#variant').val();
                if (variant) params.set('variant', variant);

                return params.toString();
            }

            function updateFilterBadge(meta) {
                if (!meta) return;
                let text = '';
                if (meta.range === 'today') {
                    text = `Hari Ini (${meta.start_date})`;
                } else if (meta.range === '7d') {
                    text = `7 Hari Terakhir (${meta.start_date} s/d ${meta.end_date})`;
                } else if (meta.range === '30d') {
                    text = `30 Hari Terakhir (${meta.start_date} s/d ${meta.end_date})`;
                } else {
                    text = `${meta.start_date || '-'} s/d ${meta.end_date || '-'}`;
                    if (meta.shift) {
                        text += ` • Shift ${meta.shift}`;
                    }
                }
                $('#active-filter-badge').html(`<i class="ri-calendar-check-line me-1"></i>${text}`);
            }

            function loadAll() {
                // Batalkan request sebelumnya agar respons lama tidak menimpa hasil terbaru
                activeRequests.forEach(req => {
                    if (req && req.readyState !== 4) {
                        req.abort();
                    }
                });
                activeRequests = [];
                const currentSeq = ++requestSeq;

                destroyAllCharts();
                $('#count-pelarutan1').text('Loading...');
                $('#count-pelarutan2').text('Loading...');
                showLoading('#chart-pelarutan1');
                showLoading('#chart-pelarutan2');
                showLoading('#disposition-pelarutan1');
                showLoading('#disposition-pelarutan2');

                const qs = buildQueryString();
                const analisaUrl = "{{ route('api.dashboard.pelarutan.analisa') }}" + (qs ? `?${qs}` : '');
                const dispUrl = "{{ route('api.dashboard.pelarutan.analisa.disposisi') }}" + (qs ? `?${qs}` : '');

                const p1 = $.ajax({ url: analisaUrl, dataType: 'json', cache: false })
                    .done(function(response) {
                        if (currentSeq !== requestSeq) return;
                        updateFilterBadge(response.meta);
                        const d1 = response.pelarutan1 || [];
                        const d2 = response.pelarutan2 || [];
                        $('#count-pelarutan1').text(`${d1.length} data`);
                        $('#count-pelarutan2').text(`${d2.length} data`);
                        renderChart('#chart-pelarutan1', d1, 'PELARUTAN 1');
                        renderChart('#chart-pelarutan2', d2, 'PELARUTAN 2');
                    })
                    .fail(function(xhr, status) {
                        if (status === 'abort' || currentSeq !== requestSeq) return;
                        console.error('Error fetching pelarutan chart data:', xhr);
                        const errHtml = `
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="ri-error-warning-line me-2"></i>
                                <div>Error loading chart data. Please try again.</div>
                            </div>`;
                        $('#chart-pelarutan1').html(errHtml);
                        $('#chart-pelarutan2').html(errHtml);
                    });

                const p2 = $.ajax({ url: dispUrl, dataType: 'json', cache: false })
                    .done(function(response) {
                        if (currentSeq !== requestSeq) return;
                        renderDispositionChart('#disposition-pelarutan1', response.pelarutan1, 'PELARUTAN 1');
                        renderDispositionChart('#disposition-pelarutan2', response.pelarutan2, 'PELARUTAN 2');
                    })
                    .fail(function(xhr, status) {
                        if (status === 'abort' || currentSeq !== requestSeq) return;
                        console.error('Error fetching pelarutan disposition data:', xhr);
                        const errHtml = `
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="ri-error-warning-line me-2"></i>
                                <div>Error loading disposition data. Please try again.</div>
                            </div>`;
                        $('#disposition-pelarutan1').html(errHtml);
                        $('#disposition-pelarutan2').html(errHtml);
                    });

                activeRequests.push(p1, p2);
                return $.when(p1, p2);
            }

            function renderChart(selector, data, title) {
                if (chartInstances[selector]) {
                    chartInstances[selector].destroy();
                    delete chartInstances[selector];
                }

                if (!data || !Array.isArray(data) || data.length === 0) {
                    $(selector).html(`
                        <div class="alert alert-info d-flex align-items-center justify-content-center" role="alert" style="height:300px;">
                            <i class="ri-information-line me-2"></i>
                            <div>No ${title} data available for the selected filters.</div>
                        </div>
                    `);
                    return;
                }

                const categories = data.map(item =>
                    `Batch ${item.batch_number} - ${item.variant || '-'} (PO: ${item.po_number || '-'})`
                );
                const brixSeries = data.map(item => item.brix !== null && item.brix !== undefined ? parseFloat(item.brix) : null);
                const naclSeries = data.map(item => item.nacl !== null && item.nacl !== undefined ? parseFloat(item.nacl) : null);
                const metaData = data.map(item => ({
                    po: item.po_number || '-',
                    variant: item.variant || '-',
                    batch: item.batch_number || '-',
                    created_at: item.created_at || '-',
                    shift: item.shift ? `Shift ${item.shift}` : '-',
                    disposition: item.disposition || '-',
                    label: `Batch ${item.batch_number} - ${item.variant || '-'} (PO: ${item.po_number || '-'})`
                }));

                const options = {
                    chart: {
                        type: 'line',
                        height: 350,
                        toolbar: {
                            show: true,
                            tools: {
                                download: true,
                                selection: false,
                                zoom: true,
                                zoomin: true,
                                zoomout: true,
                                pan: false,
                                reset: true
                            }
                        },
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 600
                        }
                    },
                    series: [{
                        name: 'Brix (°Bx)',
                        data: brixSeries,
                        color: '#667eea'
                    }, {
                        name: 'NaCl (%)',
                        data: naclSeries,
                        color: '#11998e'
                    }],
                    xaxis: {
                        categories: categories,
                        type: 'category',
                        labels: {
                            rotate: -45,
                            trim: true,
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },
                    yaxis: [{
                        title: {
                            text: 'Brix (°Bx)',
                            style: {
                                fontWeight: 600,
                                color: '#667eea'
                            }
                        },
                        labels: {
                            formatter: val => val !== null && val !== undefined ? val.toFixed(2) : '-'
                        }
                    }, {
                        opposite: true,
                        title: {
                            text: 'NaCl (%)',
                            style: {
                                fontWeight: 600,
                                color: '#11998e'
                            }
                        },
                        labels: {
                            formatter: val => val !== null && val !== undefined ? val.toFixed(2) : '-'
                        }
                    }],
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    markers: {
                        size: 5,
                        hover: {
                            size: 7
                        }
                    },
                    grid: {
                        borderColor: '#f1f1f1',
                        strokeDashArray: 3
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        fontWeight: 600
                    },
                    title: {
                        text: `${title} Brix & NaCl Analysis`,
                        align: 'left',
                        style: {
                            fontSize: '16px',
                            fontWeight: 700,
                            color: '#2d3748'
                        }
                    },
                    tooltip: {
                        shared: true,
                        custom: function({ series, dataPointIndex }) {
                            if (dataPointIndex < 0 || !metaData[dataPointIndex]) return '';

                            const brix = series[0][dataPointIndex];
                            const nacl = series[1][dataPointIndex];
                            const meta = metaData[dataPointIndex];
                            const brixText = (brix !== null && brix !== undefined) ? `${Number(brix).toFixed(2)} °Bx` : '-';
                            const naclText = (nacl !== null && nacl !== undefined) ? `${Number(nacl).toFixed(2)} %` : '-';

                            return `
                                <div class="apex-tooltip p-3 bg-white shadow-lg border-0 rounded">
                                    <div class="fw-bold text-dark mb-2">${meta.label}</div>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="rounded me-2" style="width: 12px; height: 12px; background:#667eea;"></div>
                                        <span class="small">Brix: <strong>${brixText}</strong></span>
                                    </div>
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="rounded me-2" style="width: 12px; height: 12px; background:#11998e;"></div>
                                        <span class="small">NaCl: <strong>${naclText}</strong></span>
                                    </div>
                                    <div class="small text-muted mt-2 pt-2 border-top">
                                        <div>PO: ${meta.po}</div>
                                        <div>Variant: ${meta.variant}</div>
                                        <div>Disposisi: ${meta.disposition}</div>
                                        <div>Shift: ${meta.shift}</div>
                                        <div>Waktu: ${meta.created_at}</div>
                                    </div>
                                </div>
                            `;
                        }
                    }
                };

                $(selector).html('');
                chartInstances[selector] = new ApexCharts(document.querySelector(selector), options);
                chartInstances[selector].render();
            }

            function renderDispositionChart(selector, data, title) {
                if (chartInstances[selector]) {
                    chartInstances[selector].destroy();
                    delete chartInstances[selector];
                }

                if (!data || Object.keys(data).length === 0) {
                    $(selector).html(`
                        <div class="alert alert-info d-flex align-items-center justify-content-center" role="alert" style="height:300px;">
                            <i class="ri-information-line me-2"></i>
                            <div>No ${title} disposition data available for the selected filters.</div>
                        </div>
                    `);
                    return;
                }

                const labels = Object.keys(data);
                const series = Object.values(data);
                const total = series.reduce((a, b) => a + b, 0);

                const colorMap = {
                    'Release': '#28a745',
                    'RELEASE': '#28a745',
                    'Adjustment': '#17a2b8',
                    'ADJUSTMENT': '#17a2b8',
                    'Reject': '#fc8181',
                    'REJECT': '#fc8181',
                    'Hold': '#f6ad55',
                    'HOLD': '#f6ad55',
                    'Resampling': '#667eea',
                    'RESAMPLING': '#667eea',
                    'Rework': '#9f7aea',
                    'REWORK': '#9f7aea',
                    'Pending': '#63b3ed',
                    'PENDING': '#63b3ed'
                };

                const colors = labels.map(label => colorMap[label] || '#48bb78');

                const options = {
                    chart: {
                        type: 'pie',
                        height: 360,
                        toolbar: { show: true, tools: { download: true } }
                    },
                    series: series,
                    labels: labels,
                    colors: colors,
                    legend: {
                        show: true,
                        position: 'bottom',
                        horizontalAlign: 'center',
                        fontSize: '14px',
                        fontWeight: 600,
                        formatter: function(seriesName, opts) {
                            const value = opts.w.globals.series[opts.seriesIndex];
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${seriesName}: ${value} (${percentage}%)`;
                        }
                    },
                    title: {
                        text: `${title} Disposition Distribution (Total: ${total})`,
                        align: 'left',
                        style: {
                            fontSize: '16px',
                            fontWeight: 700,
                            color: '#2d3748'
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: val => `${val.toFixed(1)}%`,
                        style: { fontSize: '13px', fontWeight: 700, colors: ['#fff'] }
                    },
                    stroke: { show: true, width: 2, colors: ['#fff'] },
                    tooltip: {
                        enabled: true,
                        theme: 'light',
                        custom: function({ series, seriesIndex, w }) {
                            const label = w.globals.labels[seriesIndex];
                            const value = series[seriesIndex];
                            const percentage = ((value / total) * 100).toFixed(1);
                            const color = w.config.colors[seriesIndex];

                            return `
                                <div style="padding: 12px 16px; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 190px;">
                                    <div style="display:flex;align-items:center;margin-bottom:8px;border-bottom:1px solid #e2e8f0;padding-bottom:6px;">
                                        <div style="width:14px;height:14px;border-radius:4px;background:${color};margin-right:8px;"></div>
                                        <span style="font-weight:700;color:#2d3748;">${label}</span>
                                    </div>
                                    <div style="font-size:13px;color:#4a5568;">
                                        <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                            <span>Total Count:</span><strong>${value}</strong>
                                        </div>
                                        <div style="display:flex;justify-content:space-between;">
                                            <span>Percentage:</span><strong>${percentage}%</strong>
                                        </div>
                                    </div>
                                    <div style="margin-top:6px;padding-top:6px;border-top:1px solid #e2e8f0;font-size:12px;color:#718096;">
                                        Total Items: ${total}
                                    </div>
                                </div>
                            `;
                        }
                    }
                };

                $(selector).html('');
                chartInstances[selector] = new ApexCharts(document.querySelector(selector), options);
                chartInstances[selector].render();
            }

            // Toggle range buttons
            $('.range-btn').on('click', function() {
                $('.range-btn').removeClass('active');
                $(this).addClass('active');
                selectedRange = $(this).data('range');

                if (selectedRange === 'custom') {
                    $('.custom-filter-field').removeClass('d-none');
                    if (!$('#start_date').val()) {
                        const today = getLocalToday();
                        $('#start_date').val(today);
                        $('#end_date').val(today);
                    }
                    loadAll();
                } else {
                    $('.custom-filter-field').addClass('d-none');
                    $('#shift').val('');
                    loadAll();
                }
            });

            // Apply filter
            $('#apply-filter').on('click', function() {
                const $btn = $(this);
                const original = $btn.html();
                $btn.html('<i class="ri-loader-4-line spin me-1"></i>Loading...').prop('disabled', true);
                loadAll().always(() => {
                    $btn.html(original).prop('disabled', false);
                });
            });

            // Reset filter
            $('#reset-filter').on('click', function() {
                selectedRange = 'today';
                $('.range-btn').removeClass('active');
                $('.range-btn[data-range="today"]').addClass('active');
                $('.custom-filter-field').addClass('d-none');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#shift').val('');
                $('#variant').val('');
                loadAll();
            });

            // Initial load (default 7 hari terakhir)
            loadAll();
        });
    </script>
@endsection
