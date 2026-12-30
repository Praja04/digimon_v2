<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">

        <!-- Dark Logo -->
        <a href="{{ route('homepage.index') }}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/icon-utility/kecap.png') }}" alt="Logo" height="22">
            </span>

            <span class="logo-lg">
                <img src="{{ asset('assets/images/icon-utility/kecap.png') }}" alt="Logo" height="90">
            </span>
        </a>

        <!-- Light Logo -->
        <a href="{{ route('homepage.index') }}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('assets/images/icon-utility/kecap.png') }}" alt="Logo" height="22">
            </span>

            <span class="logo-lg">
                <img src="{{ asset('assets/images/icon-utility/kecap.png') }}" alt="Logo" height="90">
            </span>
        </a>

        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>

    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu"></div>

            @php
                $userRole = auth()->user()->role;

                $showDashboardSection = in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true);

                $showMainMenuSection = in_array(
                    $userRole,
                    [
                        'Head Of Dapartement',
                        'Supervisor',
                        'Foreman',
                        'Analis RM',
                        'Analis Kimia',
                        'Analis Mikro',
                        'Analis Field',
                        'Helper',
                    ],
                    true,
                );

                $showMasterDataSection = in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true);

                $dashboardActive = request()->routeIs('dashboard.*');
                $scanKempuActive = request()->routeIs('scan-kempu.*');

                $retailFinishGoodActive = request()->routeIs([
                    'dashboard.press-test-mesin.index',
                    'dashboard.timbangan-retail.*',
                ]);

                $timbanganRetailActive = request()->routeIs('dashboard.timbangan-retail.*');

                $dashboardRmpmActive = request()->routeIs(['dashboard.rm.*', 'dashboard.pm.*', 'dashboard.rmpm.*']);

                $masterDataPmActive = request()->routeIs([
                    'jenis-incoming.*',
                    'jenis-material.*',
                    'supplier.*',
                    'sampling-status.*',
                    'uom.*',
                    'recommendation.*',
                    'nonconformity-type.*',
                ]);

                $masterDataRmActive = request()->routeIs([
                    'master-jenis-bahan.*',
                    'master-form-rm.*',
                    'master-group-rm.*',
                    'master-supplier-rm.*',
                    'master-asal-bahan.*',
                    'master-glassware.*',
                    'master-standar-rm.*',
                    'master-warna-rm.*',
                    'master-aroma-rm.*',
                    'master-organo-rm.*',
                    'master-fisik-rm.*',
                    'master-parameter-rm.*',
                ]);
            @endphp

            <ul class="navbar-nav" id="navbar-nav">

                {{-- ===================================================== --}}
                {{-- DASHBOARD --}}
                {{-- ===================================================== --}}
                @if ($showDashboardSection && auth()->user()?->hasAnyPermission(['dashboard-masak', 'dashboard-storage', 'dashboard-rm', 'dashboard-pm', 'dashboard-shelf-life', 'dashboard-retail']))
                    <li class="menu-title">
                        <span data-key="t-menu">
                            Dashboard
                        </span>
                    </li>

                    <li class="nav-item">

                        <a class="nav-link menu-link {{ $dashboardActive ? 'active' : '' }}" href="#Dashboards"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="{{ $dashboardActive ? 'true' : 'false' }}" aria-controls="Dashboards">
                            <i class="mdi mdi-monitor-dashboard"></i>

                            <span data-key="t-dashboards">
                                Dashboard
                            </span>
                        </a>

                        <div id="Dashboards" class="collapse menu-dropdown {{ $dashboardActive ? 'show' : '' }}">
                            <ul class="nav nav-sm flex-column">

                                {{-- HIDE: Menu Proses Masak saja (route & controller tetap aktif)
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.proses-masak.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.proses-masak.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-chef-hat"></i>
                                        Proses Masak
                                    </a>
                                </li>
                                END HIDE --}}

                                @if (auth()->user()?->hasPermission('dashboard-masak'))
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.proses-masak-keseluruhan.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.proses-masak-keseluruhan.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-chart-box-outline"></i>
                                        Proses Masak (Keseluruhan)
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.pelarutan.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.pelarutan.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-flask"></i>
                                        Pelarutan
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.blending-awal.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.blending-awal.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-blender"></i>
                                        Blending Awal
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.blending-after-adjust.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.blending-after-adjust.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-blender-outline"></i>
                                        Blending After Adjust
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.monitoring-turun-blending.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.monitoring-turun-blending.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-chart-line"></i>
                                        Monitoring Turun Blending
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.monitoring-pasteurisasi.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.monitoring-pasteurisasi.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-thermometer"></i>
                                        Monitoring Pasteurisasi
                                    </a>
                                </li>
                                @endif

                                @if (auth()->user()?->hasPermission('dashboard-storage'))
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.monitoring-storage-kimia.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.monitoring-storage-kimia.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-database"></i>
                                        Monitoring Storage
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.monitoring-storage-mikro.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.monitoring-storage-mikro.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-bacteria"></i>
                                        Monitoring Storage Mikro
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('dashboard.monitoring-on-going-mikro.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.monitoring-on-going-mikro.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-bacteria-outline"></i>
                                        Monitoring On Going Mikro
                                    </a>
                                </li>
                                @endif

                                {{-- RMPM (SUB-COLLAPSE DI DASHBOARD) --}}
                                @if (auth()->user()?->hasAnyPermission(['dashboard-rm', 'dashboard-pm']))
                                <li class="nav-item">
                                    <a class="nav-link {{ $dashboardRmpmActive ? 'active' : '' }}"
                                        href="#DashboardRmpm" data-bs-toggle="collapse" role="button"
                                        aria-expanded="{{ $dashboardRmpmActive ? 'true' : 'false' }}"
                                        aria-controls="DashboardRmpm">
                                        <i class="mdi mdi-chemical-weapon"></i>
                                        RMPM
                                    </a>

                                    <div id="DashboardRmpm"
                                        class="collapse menu-dropdown {{ $dashboardRmpmActive ? 'show' : '' }}">
                                        <ul class="nav nav-sm flex-column">
                                            @if (auth()->user()?->hasPermission('dashboard-rm'))
                                            <li class="nav-item">
                                                <a href="{{ route('dashboard.rm.index') }}"
                                                    class="nav-link {{ request()->routeIs('dashboard.rm.index') ? 'active' : '' }}">
                                                    <i class="mdi mdi-flask-outline"></i>
                                                    Raw Material (RM)
                                                </a>
                                            </li>
                                            @endif

                                            @if (auth()->user()?->hasPermission('dashboard-pm'))
                                            <li class="nav-item">
                                                <a href="{{ route('dashboard.pm.index') }}"
                                                    class="nav-link {{ request()->routeIs('dashboard.pm.index') ? 'active' : '' }}">
                                                    <i class="mdi mdi-package-variant-closed"></i>
                                                    Packaging Material (PM)
                                                </a>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </li>
                                @endif

                                @if (auth()->user()?->hasPermission('dashboard-shelf-life'))
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.shelf-life.index') }}"
                                        class="nav-link {{ request()->routeIs('dashboard.shelf-life.index') ? 'active' : '' }}">
                                        <i class="mdi mdi-calendar-clock"></i>
                                        Shelf Life
                                    </a>
                                </li>
                                @endif

                                {{-- RETAIL FINISH GOOD --}}
                                @if (auth()->user()?->hasPermission('dashboard-retail'))
                                <li class="nav-item">

                                    <a class="nav-link menu-link {{ $retailFinishGoodActive ? 'active' : '' }}"
                                        href="#RetailFG" data-bs-toggle="collapse" role="button"
                                        aria-expanded="{{ $retailFinishGoodActive ? 'true' : 'false' }}"
                                        aria-controls="RetailFG">
                                        <i class="mdi mdi-package-variant-closed"></i>

                                        <span>
                                            Retail Finish Good
                                        </span>
                                    </a>

                                    <div id="RetailFG"
                                        class="collapse menu-dropdown {{ $retailFinishGoodActive ? 'show' : '' }}">
                                        <ul class="nav nav-sm flex-column">

                                            <li class="nav-item">
                                                <a href="{{ route('dashboard.press-test-mesin.index') }}"
                                                    class="nav-link {{ request()->routeIs('dashboard.press-test-mesin.index') ? 'active' : '' }}">
                                                    <i class="mdi mdi-clipboard-text-play-outline"></i>
                                                    Press Test
                                                </a>
                                            </li>

                                            {{-- TIMBANGAN RETAIL --}}
                                            <li class="nav-item">

                                                <a class="nav-link {{ $timbanganRetailActive ? 'active' : '' }}"
                                                    href="#TimbanganRetail" data-bs-toggle="collapse" role="button"
                                                    aria-expanded="{{ $timbanganRetailActive ? 'true' : 'false' }}"
                                                    aria-controls="TimbanganRetail">
                                                    <i class="mdi mdi-scale-bathroom"></i>
                                                    Timbangan Retail
                                                </a>

                                                <div id="TimbanganRetail"
                                                    class="collapse menu-dropdown {{ $timbanganRetailActive ? 'show' : '' }}">
                                                    <ul class="nav nav-sm flex-column">

                                                        <li class="nav-item">
                                                            <a href="{{ route('dashboard.timbangan-retail.index') }}"
                                                                class="nav-link {{ request()->routeIs('dashboard.timbangan-retail.index') ? 'active' : '' }}">
                                                                <i class="mdi mdi-view-dashboard-outline"></i>
                                                                Dashboard
                                                            </a>
                                                        </li>

                                                        <li class="nav-item">
                                                            <a href="{{ route('dashboard.timbangan-retail.bdkt') }}"
                                                                class="nav-link {{ request()->routeIs('dashboard.timbangan-retail.bdkt') ? 'active' : '' }}">
                                                                <i class="mdi mdi-view-dashboard-variant-outline"></i>
                                                                Dashboard BDKT
                                                            </a>
                                                        </li>

                                                        <li class="nav-item">
                                                            <a href="{{ route('dashboard.timbangan-retail.analisa') }}"
                                                                class="nav-link {{ request()->routeIs('dashboard.timbangan-retail.analisa') ? 'active' : '' }}">
                                                                <i class="mdi mdi-chart-bell-curve-cumulative"></i>
                                                                Analisa Abnormal
                                                            </a>
                                                        </li>

                                                        <li class="nav-item">
                                                            <a href="{{ route('dashboard.timbangan-retail.mesin-ranking') }}"
                                                                class="nav-link {{ request()->routeIs('dashboard.timbangan-retail.mesin-ranking') ? 'active' : '' }}">
                                                                <i class="mdi mdi-television-play"></i>
                                                                Ranking Mesin (TV Mode)
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </div>

                                            </li>

                                        </ul>
                                    </div>

                                </li>
                                @endif

                            </ul>
                        </div>

                    </li>
                @endif

                {{-- ===================================================== --}}
                {{-- MENU UTAMA --}}
                {{-- ===================================================== --}}
                @if ($showMainMenuSection)

                    <li class="menu-title">
                        <span data-key="t-menu">
                            Menu
                        </span>
                    </li>

                    {{-- RMPM --}}
                    @if (auth()->user()?->hasAnyPermission(['rm-incoming-input', 'rm-sampling-input', 'rm-sampling-konfirmasi-jam', 'rm-sampling-gross-weight', 'rm-analisis-input', 'rm-analisis-disposisi-field', 'rm-analisis-disposisi-foreman', 'rm-analisis-disposisi-spv', 'rm-analisis-cetak-kode', 'rm-analisis-export', 'rm-master-edit', 'rm-masterdata', 'pm-incoming-input', 'pm-inner-outer-sampling', 'pm-inner-outer-input', 'pm-inner-outer-export', 'pm-karton-sampling', 'pm-karton-bct', 'pm-karton-berat', 'pm-karton-fisik', 'pm-karton-export', 'pm-pouch-sampling', 'pm-pouch-input', 'pm-pouch-export', 'pm-master-edit', 'pm-masterdata']))
                        <li class="nav-item">
                            <a href="{{ route('rmpm.index') }}"
                                class="nav-link menu-link {{ request()->routeIs(['rmpm.*', 'doc-rm.*']) ? 'active' : '' }}">
                                <i class="mdi mdi-puzzle-outline"></i>

                                <span data-key="t-widgets">
                                    RMPM
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- PELARUTAN --}}
                    @if (auth()->user()?->hasAnyPermission(['lab-pelarutan-1-detail', 'lab-pelarutan-1-input', 'lab-pelarutan-1-disposisi', 'lab-pelarutan-2-detail', 'lab-pelarutan-2-input', 'lab-pelarutan-2-disposisi', 'lab-pelarutan-laporan']))
                        <li class="nav-item">
                            <a href="{{ route('pelarutan-1.menu') }}"
                                class="nav-link menu-link {{ request()->routeIs([
                                    'pelarutan-1.menu',
                                    'pelarutan-1.index',
                                    'pelarutan-1.show',
                                    'pelarutan-1.show_batch',
                                    'pelarutan-2.index',
                                    'pelarutan-2.show',
                                    'pelarutan-2.show_batch',
                                ])
                                    ? 'active'
                                    : '' }}">
                                <i class="mdi mdi-flask-outline"></i>

                                <span>
                                    Pelarutan
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- BLENDING --}}
                    @if (auth()->user()?->hasAnyPermission(['lab-blending-awal-detail', 'lab-blending-awal-input', 'lab-blending-awal-disposisi', 'lab-blending-adj-detail', 'lab-blending-adj-input', 'lab-blending-adj-disposisi', 'lab-blending-laporan', 'proses-blending-adj-cetak']))
                        <li class="nav-item">
                            <a href="{{ route('analisa.blending-awal.menu') }}"
                                class="nav-link menu-link {{ request()->routeIs([
                                    'analisa.blending-awal.menu',
                                    'analisa.blending-awal.index',
                                    'analisa.blending-awal.show',
                                    'analisa.blending-awal.show_batch',
                                    'analisa.blending-awal-mikro.index',
                                    'analisa.blending-awal-mikro.show',
                                    'analisa.blending-awal-mikro.show_batch',
                                ])
                                    ? 'active'
                                    : '' }}">
                                <i class="mdi mdi-blender-software"></i>

                                <span>
                                    Blending
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- MONITORING --}}
                    @if (auth()->user()?->hasAnyPermission(['lab-pasteurisasi-detail', 'lab-pasteurisasi-input', 'lab-pasteurisasi-disposisi', 'lab-pasteurisasi-laporan', 'proses-monitoring-storage-input', 'proses-monitoring-storage-cetak', 'proses-storage-before-use-input']))
                        <li class="nav-item">
                            <a href="{{ route('analisa.monitoring-turun-blending.menu') }}"
                                class="nav-link menu-link {{ request()->routeIs([
                                    'monitoring-storage-kimia.index',
                                    'monitoring-storage-kimia.show',
                                    'analisa.monitoring-turun-blending.menu',
                                    'analisa.monitoring-turun-blending.index',
                                    'analisa.monitoring-turun-blending.show',
                                    'analisa.monitoring-turun-blending.show_batch',
                                    'analisa.monitoring-pasteurisasi.index',
                                    'analisa.monitoring-pasteurisasi.show',
                                    'analisa.monitoring-pasteurisasi.show_batch',
                                    'analisa.monitoring-storage-kimia.index',
                                    'analisa.monitoring-storage-kimia.show',
                                    'analisa.monitoring-storage-kimia.show_batch',
                                    'analisa.monitoring-storage-mikro.index',
                                    'analisa.monitoring-storage-mikro.show',
                                    'analisa.monitoring-storage-mikro.show_batch',
                                    'monitoring-storage-before-use.index',
                                    'monitoring-storage-before-use.analisa',
                                ])
                                    ? 'active'
                                    : '' }}">
                                <i class="mdi mdi-thermometer"></i>

                                <span>
                                    Monitoring Pasteurisasi & Storage
                                </span>
                            </a>
                        </li>
                    @endif

                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Analis Kimia', 'Analis Mikro'], true) || auth()->user()?->hasAnyPermission(['dashboard-retail', 'dashboard-masak']))
                        <li class="nav-item">
                            <a href="{{ route('monitoring-daily-tank.menu') }}"
                                class="nav-link menu-link {{ request()->routeIs([
                                    'monitoring-daily-tank.menu',
                                    'monitoring-daily-tank.index',
                                    'monitoring-daily-tank.show',
                                    'analisa.monitoring-daily-tank-mikro.show',
                                    'analisa.monitoring-daily-tank-kimia.show',
                                    'monitoring-ongoing-kimia.index',
                                    'monitoring-ongoing-mikro.index',
                                    'monitoring-ongoing-kimia.show',
                                    'monitoring-ongoing-kimia.analisa',
                                    'monitoring-ongoing-mikro.analisa',
                                ])
                                    ? 'active'
                                    : '' }}">
                                <i class="mdi mdi-bottle-wine"></i>

                                <span>
                                    Monitoring Filling
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- SHELF LIFE --}}
                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Helper', 'Analis Kimia', 'Analis Mikro'], true) || auth()->user()?->hasAnyPermission(['dashboard-shelf-life', 'dashboard-retail', 'dashboard-masak']))
                        <li class="nav-item">
                            <a href="{{ route('shelf-life.index') }}"
                                class="nav-link menu-link {{ request()->routeIs([
                                    'shelf-life.index',
                                    'shelf-life.sample.index',
                                    'shelf-life.sample.show',
                                    'shelf-life.checksheet.index',
                                    'shelf-life.analysis-kimia.index',
                                    'shelf-life.analysis-kimia.show',
                                    'shelf-life.analysis-mikro.index',
                                    'shelf-life.analysis-mikro.show',
                                    'shelf-life.result.index',
                                ])
                                    ? 'active'
                                    : '' }}">
                                <i class="mdi mdi-calendar-clock"></i>

                                <span data-key="t-widgets">
                                    Shelf Life
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- PRESS TEST DATA --}}
                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Helper'], true) || auth()->user()?->hasAnyPermission(['dashboard-retail', 'dashboard-masak']))
                        <li class="nav-item">
                            <a href="{{ route('press-test-data.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('press-test-data.index') ? 'active' : '' }}">
                                <i class="mdi mdi-clipboard-text-play-outline"></i>

                                <span data-key="t-widgets">
                                    Press Test Data
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- SCAN --}}
                    @if (in_array($userRole, ['Analis Kimia', 'Analis Mikro', 'Analis RM'], true))
                        <li class="nav-item">
                            <a href="{{ route('scan.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('scan.*') ? 'active' : '' }}">
                                <i class="mdi mdi-barcode-scan"></i>

                                <span data-key="t-scan">
                                    Scan
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- SCAN KEMPU --}}
                    @if (auth()->user()?->hasPermission('proses-scan-kempu'))
                        <li class="nav-item">
                            <a class="nav-link menu-link {{ $scanKempuActive ? 'active' : '' }}" href="#ScanKempu"
                                data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $scanKempuActive ? 'true' : 'false' }}" aria-controls="ScanKempu">
                                <i class="mdi mdi-qrcode-scan"></i>
                                <span data-key="t-ScanKempu">Scan Kempu</span>
                            </a>
                            <div id="ScanKempu" class="collapse menu-dropdown {{ $scanKempuActive ? 'show' : '' }}">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('http://10.11.10.130:8087/api/kempu/dashboard') }}"
                                            target="_blank"
                                            class="nav-link {{ request()->routeIs('http://10.11.10.130:8087/api/kempu/dashboard') ? 'active' : '' }}">
                                            <i class="mdi mdi-chart-line"></i>
                                            Dashboard Monitoring Kempu
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('scan-kempu.report') }}"
                                            class="nav-link {{ request()->routeIs('scan-kempu.report') || request()->routeIs('scan-kempu.dashboard') || request()->routeIs('scan-kempu.index') ? 'active' : '' }}">
                                            <i class="mdi mdi-file-chart-outline"></i>
                                            Report
                                        </a>
                                    </li>
                                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Foreman', 'Analis RM', 'Analis Field'], true))
                                        <li class="nav-item">
                                            <a href="{{ route('scan-kempu.pm.index') }}"
                                                class="nav-link {{ request()->routeIs('scan-kempu.pm.*') ? 'active' : '' }}">
                                                <i class="mdi mdi-package-variant"></i>
                                                QC PM
                                            </a>
                                        </li>
                                    @endif

                                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Foreman', 'Analis Field'], true))
                                        <li class="nav-item">
                                            <a href="{{ route('scan-kempu.proses.index') }}"
                                                class="nav-link {{ request()->routeIs('scan-kempu.proses.*') || (request()->routeIs('scan-kempu.scan') && in_array(request()->route('type'), ['qc-proses', 'qc-pre-cuci', 'qc-after-filling', 'qc-retur'])) ? 'active' : '' }}">
                                                <i class="mdi mdi-archive-check-outline"></i>
                                                QC Proses
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>
                    @endif

                    {{-- NOTIFIKASI --}}
                    @if (in_array($userRole, ['Head Of Dapartement', 'Supervisor', 'Foreman'], true))
                        <li class="nav-item">
                            <a href="{{ route('notifications.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                                <i class="mdi mdi-bell"></i>

                                <span data-key="t-widgets">
                                    Notifikasi
                                </span>
                            </a>
                        </li>
                    @endif

                @endif

                {{-- MTC SIPIL --}}
                @include('layouts.component.sidebar.mtc_sipil')

                {{-- ===================================================== --}}
                {{-- PROFILE --}}
                {{-- ===================================================== --}}
                <li class="nav-item">
                    <a href="{{ route('profile.index') }}"
                        class="nav-link menu-link {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                        <i class="mdi mdi-account"></i>

                        <span data-key="t-profile">
                            Profile
                        </span>
                    </a>
                </li>

                {{-- ===================================================== --}}
                {{-- MASTER DATA --}}
                {{-- ===================================================== --}}
                @if ($showMasterDataSection)

                    <li class="menu-title">
                        <i class="ri-more-fill"></i>

                        <span data-key="t-pages">
                            Master Data
                        </span>
                    </li>

                    {{-- PENGGUNA & MASTER ORGANISASI & PERMISSIONS --}}
                    @if (auth()->user()?->hasPermission('master-pengguna'))
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="mdi mdi-account-group"></i>

                                <span data-key="t-users">
                                    Pengguna
                                </span>
                            </a>
                        </li>
                    @endif

                    @if ($userRole === 'Head Of Dapartement')
                        <li class="nav-item">
                            <a href="{{ route('master-organisasi.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('master-organisasi.*') ? 'active' : '' }}">
                                <i class="mdi mdi-sitemap"></i>

                                <span>
                                    Master Organisasi
                                </span>
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()?->hasPermission('master-permissions'))
                        <li class="nav-item">
                            @php
                                $isPermMenuActive = request()->routeIs('admin.permissions.*') || request()->routeIs('admin.roles.*') || request()->routeIs('admin.users.*');
                            @endphp
                            <a class="nav-link menu-link {{ $isPermMenuActive ? 'active' : 'collapsed' }}"
                                href="#sidebarPermissions" data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $isPermMenuActive ? 'true' : 'false' }}" aria-controls="sidebarPermissions">
                                <i class="ri-shield-keyhole-line"></i>
                                <span>Permissions</span>
                            </a>
                            <div class="collapse menu-dropdown {{ $isPermMenuActive ? 'show' : '' }}" id="sidebarPermissions">
                                <ul class="nav nav-sm flex-column">
                                    @if ($userRole === 'Head Of Dapartement')
                                        <li class="nav-item">
                                            <a href="{{ route('admin.permissions.index') }}"
                                                class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                                                Permissions
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ route('admin.roles.index') }}"
                                                class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                                Roles
                                            </a>
                                        </li>
                                    @endif
                                    <li class="nav-item">
                                        <a href="{{ route('admin.users.permissions.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.users.permissions.*') ? 'active' : '' }}">
                                            Users Permissions
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.users.roles.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.users.roles.*') ? 'active' : '' }}">
                                            Users Roles
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif

                    {{-- WARNA --}}
                    @if (auth()->user()?->hasPermission('master-warna'))
                        <li class="nav-item">
                            <a href="{{ route('colors.index') }}"
                                class="nav-link menu-link {{ request()->routeIs('colors.*') ? 'active' : '' }}">
                                <i class="mdi mdi-palette"></i>

                                <span data-key="t-colors">
                                    Warna
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- MASTER DATA PM --}}
                    @if (auth()->user()?->hasPermission('pm-masterdata'))
                        <li class="nav-item">

                            <a href="#sidebarMasterDataPm"
                                class="nav-link menu-link {{ $masterDataPmActive ? 'active' : '' }}"
                                data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $masterDataPmActive ? 'true' : 'false' }}"
                                aria-controls="sidebarMasterDataPm">
                                <i class="mdi mdi-package-variant-closed"></i>

                                <span>
                                    Master Data PM
                                </span>
                            </a>

                            <div id="sidebarMasterDataPm"
                                class="collapse menu-dropdown {{ $masterDataPmActive ? 'show' : '' }}">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{ Route::has('jenis-incoming.index') ? route('jenis-incoming.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('jenis-incoming.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-package-variant"></i>
                                            Jenis Incoming
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('jenis-material.index') ? route('jenis-material.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('jenis-material.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-layers-outline"></i>
                                            Jenis Material
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('supplier.index') ? route('supplier.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-truck-delivery-outline"></i>
                                            Supplier
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('sampling-status.index') ? route('sampling-status.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('sampling-status.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-checkbox-marked-circle-outline"></i>
                                            Status Sampling
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('uom.index') ? route('uom.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('uom.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-scale-balance"></i>
                                            UOM
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('recommendation.index') ? route('recommendation.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('recommendation.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-clipboard-check-outline"></i>
                                            Rekomendasi
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('nonconformity-type.index') ? route('nonconformity-type.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('nonconformity-type.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-alert-circle-outline"></i>
                                            Jenis Ketidaksesuaian
                                        </a>
                                    </li>

                                </ul>
                            </div>

                        </li>
                    @endif

                    {{-- MASTER DATA RM --}}
                    @if (auth()->user()?->hasPermission('rm-masterdata'))
                        <li class="nav-item">

                            <a href="#sidebarMasterDataRm"
                                class="nav-link menu-link {{ $masterDataRmActive ? 'active' : '' }}"
                                data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $masterDataRmActive ? 'true' : 'false' }}"
                                aria-controls="sidebarMasterDataRm">
                                <i class="mdi mdi-beaker-outline"></i>

                                <span>
                                    Master Data RM
                                </span>
                            </a>

                            <div id="sidebarMasterDataRm"
                                class="collapse menu-dropdown {{ $masterDataRmActive ? 'show' : '' }}">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-jenis-bahan.index') ? route('master-jenis-bahan.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-jenis-bahan.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-format-list-bulleted-type"></i>
                                            Jenis Bahan
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-group-rm.index') ? route('master-group-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-group-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-group"></i>
                                            Master Group
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-supplier-rm.index') ? route('master-supplier-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-supplier-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-factory"></i>
                                            Supplier / Manufactur
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-asal-bahan.index') ? route('master-asal-bahan.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-asal-bahan.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-earth"></i>
                                            Asal Bahan
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-glassware.index') ? route('master-glassware.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-glassware.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-flask-round-bottom"></i>
                                            Glassware
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-standar-rm.index') ? route('master-standar-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-standar-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-clipboard-text-outline"></i>
                                            Standar Mutu
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-form-rm.index') ? route('master-form-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-form-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-file-document-edit-outline"></i>
                                            Form Laporan
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-warna-rm.index') ? route('master-warna-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-warna-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-palette-outline"></i>
                                            Warna
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-aroma-rm.index') ? route('master-aroma-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-aroma-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-scent"></i>
                                            Aroma
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-organo-rm.index') ? route('master-organo-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-organo-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-food-apple-outline"></i>
                                            Organo (Rasa)
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ Route::has('master-fisik-rm.index') ? route('master-fisik-rm.index') : '#' }}"
                                            class="nav-link {{ request()->routeIs('master-fisik-rm.*') ? 'active' : '' }}">
                                            <i class="mdi mdi-cube-outline"></i>
                                            Fisik
                                        </a>
                                    </li>

                                </ul>
                            </div>

                        </li>
                    @endif

                @endif

            </ul>

        </div>
    </div>

    <div class="sidebar-background"></div>

</div>
<!-- Left Sidebar End -->
