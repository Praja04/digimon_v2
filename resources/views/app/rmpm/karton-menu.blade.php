@extends('layouts.component.main')

@section('title')
    Menu Karton
@endsection

@section('content')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">

                <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                    <div>
                        <h4 class="mb-sm-0">
                            Daftar Sampling Karton
                        </h4>

                        <p class="text-muted mb-0 mt-1">
                            Daftar SPB Karton dari Input Incoming.
                        </p>
                    </div>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">

                            <li class="breadcrumb-item">
                                <a href="{{ route('rmpm.pm') }}">
                                    Packaging Material
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                Karton
                            </li>

                        </ol>
                    </div>

                </div>

            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">

                <div class="d-flex justify-content-end">

                    <div class="back-action-card">

                        <div class="back-action-icon">
                            <i class="mdi mdi-package-variant-closed"></i>
                        </div>

                        <div class="back-action-content">
                            <strong>
                                Packaging Material
                            </strong>

                            <small>
                                Kembali ke halaman utama PM
                            </small>
                        </div>

                        <a
                            href="{{ route('rmpm.pm') }}"
                            class="btn btn-primary px-4"
                        >
                            <i class="mdi mdi-arrow-left me-1"></i>
                            Kembali
                        </a>

                    </div>

                </div>

            </div>
        </div>

        <div class="row">
            <div class="col-12">

                <div class="card border-0 shadow-sm list-card">

                    <div class="card-header bg-transparent border-bottom">

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

                            <div>
                                <h4 class="card-title mb-1">
                                    Daftar Sampling Karton
                                </h4>

                                <p class="text-muted mb-0">
                                    Data otomatis berasal dari Input Incoming.
                                </p>
                            </div>

                            <span
                                id="kartonDataCount"
                                class="badge bg-primary-subtle text-primary px-3 py-2"
                            >
                                {{ $incomings->total() }} Data
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <form
                            id="kartonFilterForm"
                            method="GET"
                            action="{{ route('rmpm.pm.karton') }}"
                            class="row g-3 mb-4"
                        >

                            <div class="col-xl-8 col-md-8">

                                <label class="form-label">
                                    Pencarian
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    value="{{ request('search') }}"
                                    placeholder="Cari No. SPB atau jenis material..."
                                >

                            </div>

                            <div class="col-xl-2 col-md-4">

                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select"
                                >
                                    <option value="">
                                        Semua status
                                    </option>

                                    <option
                                        value="Belum Sampling"
                                        @selected(
                                            request('status')
                                            === 'Belum Sampling'
                                        )
                                    >
                                        Belum Sampling
                                    </option>

                                    <option
                                        value="Sudah Sampling"
                                        @selected(
                                            request('status')
                                            === 'Sudah Sampling'
                                        )
                                    >
                                        Sudah Sampling
                                    </option>
                                </select>

                            </div>

                            <div class="col-xl-2 col-md-12 d-flex align-items-end gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary flex-grow-1"
                                >
                                    <i class="mdi mdi-magnify me-1"></i>
                                    Filter
                                </button>

                                <a
                                    href="{{ route('rmpm.pm.karton') }}"
                                    id="kartonResetFilter"
                                    class="btn btn-light"
                                    title="Reset filter"
                                >
                                    <i class="mdi mdi-refresh"></i>
                                </a>

                            </div>

                        </form>

                        <div id="kartonResultArea">

                            <div class="table-responsive">

                                <table class="table table-bordered table-hover align-middle">

                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 70px;">
                                                No.
                                            </th>

                                            <th>No. SPB</th>
                                            <th>Jenis Incoming</th>
                                            <th>Jenis Material</th>

                                            <th style="width: 190px;">
                                                Action
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse ($incomings as $incoming)

                                            @php
                                                $statusName =
                                                    $incoming
                                                        ->samplingStatus
                                                        ?->nama
                                                    ?? 'Belum Sampling';

                                                $statusLower =
                                                    strtolower(
                                                        $statusName
                                                    );

                                                $sudahSampling =
                                                    str_contains(
                                                        $statusLower,
                                                        'sudah'
                                                    )
                                                    ||
                                                    str_contains(
                                                        $statusLower,
                                                        'selesai'
                                                    );
                                            @endphp

                                            <tr>
                                                <td>
                                                    {{
                                                        $incomings
                                                            ->firstItem()
                                                        + $loop->index
                                                    }}
                                                </td>

                                                <td>
                                                    <strong>
                                                        {{ $incoming->no_spb }}
                                                    </strong>
                                                </td>

                                                <td>
                                                    {{
                                                        $incoming
                                                            ->jenisIncoming
                                                            ?->nama
                                                        ?? '-'
                                                    }}
                                                </td>

                                                <td>
                                                    {{
                                                        $incoming
                                                            ->jenisMaterial
                                                            ?->nama
                                                        ?? '-'
                                                    }}
                                                </td>

                                                <td class="text-nowrap">
                                                    @if ($sudahSampling)

                                                        <div class="d-inline-flex align-items-center flex-nowrap gap-1">
                                                            <a
                                                                href="{{ route(
                                                                    'doc-pm.index',
                                                                    ['id' => $incoming->id, 'type' => 'karton']
                                                                ) }}"
                                                                class="btn btn-success btn-sm d-inline-flex align-items-center gap-1 text-nowrap"
                                                                title="Export / Form Laporan PM"
                                                            >
                                                                <i class="mdi mdi-file-document-outline"></i>
                                                                <span>Export</span>
                                                            </a>

                                                            <a
                                                                href="{{ route(
                                                                    'rmpm.pm.karton.display',
                                                                    $incoming
                                                                ) }}"
                                                                class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 text-nowrap"
                                                                title="Buka menu pemeriksaan Karton"
                                                            >
                                                                <i class="mdi mdi-view-dashboard-outline me-1"></i>
                                                                Menu Pemeriksaan
                                                            </a>
                                                        </div>

                                                    @else

                                                        <a
                                                            href="{{ route(
                                                                'rmpm.pm.karton.display',
                                                                $incoming
                                                            ) }}"
                                                            class="btn btn-primary btn-sm"
                                                            title="Buka menu pemeriksaan Karton"
                                                        >
                                                            <i class="mdi mdi-view-dashboard-outline me-1"></i>
                                                            Menu Pemeriksaan
                                                        </a>

                                                    @endif
                                                </td>
                                            </tr>

                                        @empty

                                            <tr>
                                                <td
                                                    colspan="5"
                                                    class="text-center py-5"
                                                >
                                                    <div class="empty-state-icon">
                                                        <i class="mdi mdi-package-variant-closed"></i>
                                                    </div>

                                                    <h5 class="mt-3 mb-1">
                                                        Belum ada data Karton
                                                    </h5>

                                                    <p class="text-muted mb-0">
                                                        Buat SPB Karton melalui Input Incoming terlebih dahulu.
                                                    </p>
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                            <div class="mt-3">
                                {{ $incomings->links() }}
                            </div>

                        </div>

                    </div>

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
        background: #fff7ed;
        color: #f97316;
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

    .list-card {
        overflow: hidden;
        border-radius: 16px;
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

    .karton-loading {
        position: relative;
        min-height: 160px;
        opacity: 0.55;
        pointer-events: none;
    }

    .karton-loading::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 38px;
        height: 38px;
        margin: -19px 0 0 -19px;
        border: 4px solid #e2e8f0;
        border-top-color: #4f46e5;
        border-radius: 50%;
        animation: kartonSpin 0.8s linear infinite;
        z-index: 20;
    }

    @keyframes kartonSpin {
        to {
            transform: rotate(360deg);
        }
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
</style>

@endsection

@section('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const filterForm = document.getElementById(
            'kartonFilterForm'
        );

        const resetButton = document.getElementById(
            'kartonResetFilter'
        );

        const baseUrl = @json(
            route('rmpm.pm.karton')
        );

        let activeRequest = null;
        let searchTimer = null;

        function getResultArea() {
            return document.getElementById(
                'kartonResultArea'
            );
        }

        function setLoading(loading) {
            const resultArea = getResultArea();

            if (!resultArea) {
                return;
            }

            resultArea.classList.toggle(
                'karton-loading',
                loading
            );

            filterForm
                .querySelectorAll(
                    'input, select, button'
                )
                .forEach(function (element) {
                    element.disabled = loading;
                });

            resetButton.classList.toggle(
                'disabled',
                loading
            );
        }

        function buildUrl() {
            const formData = new FormData(
                filterForm
            );

            const query = new URLSearchParams();

            formData.forEach(
                function (value, key) {
                    const cleanValue =
                        String(value).trim();

                    if (cleanValue !== '') {
                        query.set(
                            key,
                            cleanValue
                        );
                    }
                }
            );

            const queryString =
                query.toString();

            return queryString
                ? `${baseUrl}?${queryString}`
                : baseUrl;
        }

        async function loadTable(
            url,
            pushState = true
        ) {
            if (activeRequest) {
                activeRequest.abort();
            }

            activeRequest =
                new AbortController();

            setLoading(true);

            try {
                const response = await fetch(
                    url,
                    {
                        method: 'GET',

                        headers: {
                            Accept: 'text/html',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        signal:
                            activeRequest.signal
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        'Data Karton gagal dimuat.'
                    );
                }

                const html =
                    await response.text();

                const parser =
                    new DOMParser();

                const nextDocument =
                    parser.parseFromString(
                        html,
                        'text/html'
                    );

                const nextResultArea =
                    nextDocument.getElementById(
                        'kartonResultArea'
                    );

                const nextDataCount =
                    nextDocument.getElementById(
                        'kartonDataCount'
                    );

                if (!nextResultArea) {
                    throw new Error(
                        'Bagian tabel Karton tidak ditemukan.'
                    );
                }

                getResultArea().innerHTML =
                    nextResultArea.innerHTML;

                if (nextDataCount) {
                    document.getElementById(
                        'kartonDataCount'
                    ).textContent =
                        nextDataCount.textContent;
                }

                if (pushState) {
                    window.history.pushState(
                        {},
                        '',
                        url
                    );
                }
            } catch (error) {
                if (
                    error.name === 'AbortError'
                ) {
                    return;
                }

                if (
                    typeof Swal !== 'undefined'
                ) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text:
                            error.message
                            ?? 'Data gagal dimuat.'
                    });
                } else {
                    alert(
                        error.message
                        ?? 'Data gagal dimuat.'
                    );
                }
            } finally {
                activeRequest = null;
                setLoading(false);
            }
        }

        filterForm.addEventListener(
            'submit',
            function (event) {
                event.preventDefault();

                loadTable(
                    buildUrl()
                );
            }
        );

        const searchInput =
            filterForm.querySelector(
                'input[name="search"]'
            );

        searchInput.addEventListener(
            'input',
            function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(
                    function () {
                        loadTable(
                            buildUrl()
                        );
                    },
                    450
                );
            }
        );

        const statusSelect =
            filterForm.querySelector(
                'select[name="status"]'
            );

        statusSelect.addEventListener(
            'change',
            function () {
                loadTable(
                    buildUrl()
                );
            }
        );

        resetButton.addEventListener(
            'click',
            function (event) {
                event.preventDefault();

                filterForm.reset();

                loadTable(
                    baseUrl
                );
            }
        );

        document.addEventListener(
            'click',
            function (event) {
                const paginationLink =
                    event.target.closest(
                        '#kartonResultArea .pagination a'
                    );

                if (!paginationLink) {
                    return;
                }

                event.preventDefault();

                loadTable(
                    paginationLink.href
                );
            }
        );

        window.addEventListener(
            'popstate',
            function () {
                loadTable(
                    window.location.href,
                    false
                );
            }
        );
    }
);
</script>

@endsection

