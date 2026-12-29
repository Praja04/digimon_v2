@extends('layouts.component.main')

@section('title', 'Pengguna')

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            {{-- PAGE TITLE --}}
            <div class="row">
                <div class="col-12">

                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                        <h4 class="mb-sm-0">
                            @yield('title')
                        </h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item">
                                    <a href="javascript:void(0);">
                                        Master Data
                                    </a>
                                </li>

                                <li class="breadcrumb-item active">
                                    @yield('title')
                                </li>
                            </ol>
                        </div>

                    </div>

                </div>
            </div>

            {{-- TOOLBAR (WPM STYLE) --}}
            <div class="row mb-3 align-items-center g-2">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="mdi mdi-magnify"></i>
                        </span>
                        <input type="text" id="gridSearchInput" class="form-control border-start-0"
                            placeholder="Cari nama, email, NIK, bagian...">
                    </div>
                </div>
                <div class="col-md-7 col-lg-8 d-flex justify-content-md-end align-items-center gap-2 flex-wrap">
                    <button type="button" class="btn btn-primary" id="btnStatistikUsers">
                        <i class="mdi mdi-chart-bar me-1"></i> Statistik Users
                    </button>
                    <div class="btn-group" role="group" aria-label="Tampilan">
                        <button type="button" class="btn btn-primary active" id="btnViewGrid" title="Tampilan Grid">
                            <i class="mdi mdi-view-grid"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnViewList" title="Tampilan List">
                            <i class="mdi mdi-format-list-bulleted"></i>
                        </button>
                    </div>
                    <button type="button" id="btnAdd" class="btn btn-success">
                        <i class="mdi mdi-plus me-1"></i> Tambah Pengguna
                    </button>
                </div>
            </div>

            {{-- GRID VIEW --}}
            <div id="usersGridWrapper">
                <div class="row g-3" id="usersGridContainer"></div>
                <div id="usersGridEmpty" class="text-center text-muted py-5 d-none">
                    <i class="mdi mdi-account-search-outline fs-1 d-block mb-2"></i>
                    Pengguna tidak ditemukan.
                </div>
            </div>

            {{-- LIST VIEW (DATATABLE) --}}
            <div class="row d-none" id="usersListWrapper">
                <div class="col-lg-12">

                    <div class="card">

                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">
                                Daftar @yield('title')
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table
                                    id="datatable"
                                    class="table table-hover nowrap align-middle"
                                    style="width: 100%;"
                                >
                                    <thead>
                                        <tr>
                                            <th style="width: 60px;">
                                                #
                                            </th>

                                            <th style="width: 80px;">
                                                Foto
                                            </th>

                                            <th>
                                                Nama
                                            </th>

                                            <th>
                                                NIK
                                            </th>

                                            <th>
                                                Email
                                            </th>

                                            <th>
                                                Jabatan
                                            </th>

                                            <th>
                                                Departemen
                                            </th>

                                            <th>
                                                Bagian
                                            </th>

                                            <th>
                                                Status
                                            </th>

                                            <th style="width: 170px;">
                                                Aksi
                                            </th>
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

    {{-- MODAL STATISTIK USERS --}}
    <div class="modal fade" id="modalStatistikUsers" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="mdi mdi-chart-bar me-1 text-primary"></i> Statistik Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="statistikUsersBody"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- MODAL TAMBAH / EDIT PENGGUNA --}}
    {{-- ====================================================== --}}
    <div
        id="modal"
        class="modal fade"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <form
                    id="form"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="modal-header">

                        <h4
                            class="modal-title"
                            id="modalLabel"
                        ></h4>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>

                    <div class="modal-body">

                        {{-- USER ID --}}
                        <input
                            type="hidden"
                            name="id"
                            id="id"
                        >

                        {{-- NAMA LENGKAP --}}
                        <div class="mb-3">

                            <label
                                for="name"
                                class="form-label"
                            >
                                Nama Lengkap
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                maxlength="255"
                                autocomplete="name"
                                autofocus
                            >

                            <small class="text-danger errorName"></small>

                        </div>

                        {{-- NIK KARYAWAN --}}
                        <div class="mb-3">

                            <label
                                for="nik"
                                class="form-label"
                            >
                                NIK Karyawan
                            </label>

                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                class="form-control"
                                maxlength="50"
                                autocomplete="off"
                            >

                            <small class="text-danger errorNik"></small>

                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label"
                            >
                                Email
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                maxlength="255"
                                autocomplete="email"
                            >

                            <small class="text-danger errorEmail"></small>

                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label"
                            >
                                Password

                                <span
                                    id="passwordRequiredMark"
                                    class="text-danger"
                                >
                                    *
                                </span>
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                >

                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="btn btn-outline-secondary"
                                    tabindex="-1"
                                    title="Tampilkan password"
                                >
                                    <i class="mdi mdi-eye-outline"></i>
                                </button>

                            </div>

                            <small
                                id="passwordHelp"
                                class="text-muted"
                            >
                                Password wajib diisi untuk pengguna baru.
                            </small>

                            <br>

                            <small class="text-danger errorPassword"></small>

                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="mb-3">

                            <label
                                for="password_confirmation"
                                class="form-label"
                            >
                                Konfirmasi Password

                                <span
                                    id="passwordConfirmationRequiredMark"
                                    class="text-danger"
                                >
                                    *
                                </span>
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                >

                                <button
                                    type="button"
                                    id="togglePasswordConfirmation"
                                    class="btn btn-outline-secondary"
                                    tabindex="-1"
                                    title="Tampilkan konfirmasi password"
                                >
                                    <i class="mdi mdi-eye-outline"></i>
                                </button>

                            </div>

                            <small class="text-danger errorPasswordConfirmation"></small>

                        </div>

                        {{-- JABATAN --}}
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Jabatan
                                <span class="text-danger">*</span>
                            </label>
                            <select id="role" name="role" class="form-select">
                                <option value="">Pilih Jabatan</option>
                                @foreach ($jabatans as $jabatan)
                                    <option value="{{ $jabatan->legacy_role_id !== null && $jabatan->legacy_role_id !== '' ? $jabatan->legacy_role_id : $jabatan->nama }}">
                                        {{ $jabatan->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-danger errorRole"></small>
                        </div>

                        {{-- DEPARTEMEN --}}
                        <div class="mb-3">
                            <label for="departemen" class="form-label">
                                Departemen
                                <span class="text-danger">*</span>
                            </label>
                            <select id="departemen" name="departemen" class="form-select">
                                <option value="">Pilih Departemen</option>
                                @foreach ($departemens as $dept)
                                    <option value="{{ $dept->nama }}">{{ $dept->nama }}</option>
                                @endforeach
                            </select>
                            <small class="text-danger errorDepartemen"></small>
                        </div>

                        {{-- BAGIAN --}}
                        <div class="mb-3">
                            <label for="bagian" class="form-label">
                                Bagian
                                <span class="text-danger">*</span>
                            </label>
                            <select id="bagian" name="bagian" class="form-select">
                                <option value="">Pilih Bagian</option>
                                @foreach ($bagians as $bagian)
                                    <option value="{{ $bagian->nama }}" data-departemen="{{ $bagian->departemen?->nama ?? '' }}">
                                        {{ $bagian->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-danger errorBagian"></small>
                        </div>

                        {{-- STATUS AKUN --}}
                        <div class="mb-3">
                            <label for="is_active" class="form-label">
                                Status Akun
                            </label>
                            <select id="is_active" name="is_active" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>

                        {{-- UPLOAD PHOTO --}}
                        <div class="mb-3">

                            <label
                                for="photo"
                                class="form-label"
                            >
                                Upload Foto
                            </label>

                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp"
                            >

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>

                            <br>

                            <small class="text-danger errorPhoto"></small>
                        </div>

                        {{-- TANDA TANGAN DIGITAL --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0">Tanda Tangan Digital (Opsional)</label>
                                <button type="button" id="btnClearUserSignature" class="btn btn-sm btn-outline-danger">
                                    <i class="mdi mdi-eraser me-1"></i> Ulangi / Hapus TTD
                                </button>
                            </div>
                            <input type="hidden" name="signature_data" id="userSignatureData">
                            <input type="hidden" name="clear_signature" id="userClearSignature" value="0">

                            <div class="border rounded bg-white p-1">
                                <canvas id="userSignatureCanvas" width="520" height="140" style="width: 100%; height: 140px; cursor: crosshair; touch-action: none; display: block;"></canvas>
                            </div>
                            <small class="text-muted">Gunakan mouse atau sentuhan jari untuk menggambar tanda tangan langsung di kotak atas.</small>
                        </div>

                        {{-- PREVIEW GAMBAR & PREVIEW TANDA TANGAN (2 KOLOM) --}}
                        <div class="row g-3 mt-2 pt-3 border-top text-center">
                            <div class="col-6">
                                <div class="fw-semibold small mb-2 text-dark">Preview Gambar</div>
                                <div id="photoPreviewWrapper" class="d-inline-flex align-items-center justify-content-center border rounded bg-light p-2" style="width: 130px; height: 130px;">
                                    <img
                                        id="photoPreview"
                                        src=""
                                        alt="Preview foto pengguna"
                                        class="d-none rounded"
                                        style="max-width: 100%; max-height: 100%; object-fit: cover;"
                                    >
                                    <span id="photoPreviewEmpty" class="text-muted small">Belum ada foto</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="fw-semibold small mb-2 text-dark">Preview Tanda Tangan</div>
                                <div id="userSignaturePreviewWrapper" class="d-inline-flex align-items-center justify-content-center border rounded bg-light p-2" style="width: 100%; max-width: 220px; height: 130px;">
                                    <img
                                        id="userSignaturePreview"
                                        src=""
                                        alt="Preview TTD Pengguna"
                                        class="d-none"
                                        style="max-width: 100%; max-height: 100%; object-fit: contain; background: #fff; border-radius: 4px;"
                                    >
                                    <span id="userSignaturePreviewEmpty" class="text-muted small">Belum ada tanda tangan</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal"
                        >
                            Tutup
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="save"
                        >
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

@endsection

@section('scripts')

    <script>
        $(document).ready(function () {

            const modalElement = $('#modal');
            const formElement = document.getElementById('form');
            const defaultPhoto = "{{ asset('assets/images/users/avatar-default.png') }}";
            let usersGridData = @json($usersList);

            function getRoleBadgeClass(role) {
                const r = (role || '').toLowerCase();
                if (r.includes('head') || r.includes('dept')) return 'bg-danger';
                if (r.includes('supervisor')) return 'bg-success';
                if (r.includes('foreman')) return 'bg-primary';
                if (r.includes('analis')) return 'bg-info';
                return 'bg-secondary';
            }

            function escapeHtml(text) {
                return String(text ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderUsersGrid() {
                const keyword = ($('#gridSearchInput').val() || '').toLowerCase().trim();
                const filtered = usersGridData.filter(function (u) {
                    if (!keyword) return true;
                    const haystack = [u.name, u.email, u.nik, u.role, u.departemen, u.bagian]
                        .map(v => String(v || '').toLowerCase())
                        .join(' ');
                    return haystack.includes(keyword);
                });

                const $container = $('#usersGridContainer');
                $container.empty();

                if (filtered.length === 0) {
                    $('#usersGridEmpty').removeClass('d-none');
                    return;
                }
                $('#usersGridEmpty').addClass('d-none');

                filtered.forEach(function (u) {
                    const badgeCls = getRoleBadgeClass(u.role);
                    const subText = [u.departemen, u.bagian].filter(Boolean).join(' • ') || '-';
                    const isDefaultSvg = String(u.photo || '').startsWith('data:image/svg+xml');
                    const photoHtml = isDefaultSvg
                        ? `<div class="d-flex align-items-center justify-content-center w-100 h-100" style="background: #f1f3f7;">
                               <img src="${escapeHtml(u.photo)}" alt="${escapeHtml(u.name)}"
                                   style="width: 105px; height: 105px; border-radius: 50%; object-fit: contain;">
                           </div>`
                        : `<img src="${escapeHtml(u.photo)}" alt="${escapeHtml(u.name)}"
                               style="width: 100%; height: 100%; object-fit: cover; object-position: center;">`;
                    const cardHtml = `
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="card h-100 shadow-sm border-0 overflow-hidden">
                                <div class="bg-light" style="height: 210px; overflow: hidden;">
                                    ${photoHtml}
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h6 class="fw-semibold mb-0 text-truncate" title="${escapeHtml(u.name)}">${escapeHtml(u.name)}</h6>
                                        <span class="fs-12 fw-medium flex-shrink-0 ${u.is_active !== false ? 'text-success' : 'text-danger'}">${u.is_active !== false ? 'Aktif' : 'Nonaktif'}</span>
                                    </div>
                                    <div class="mb-2">
                                        <span class="badge ${badgeCls}">${escapeHtml(u.role || '-')}</span>
                                    </div>
                                    <div class="text-muted fs-12 mb-1 text-truncate" title="${escapeHtml(u.email)}">${escapeHtml(u.email)}</div>
                                    <div class="text-muted fs-12 mb-1">${escapeHtml(u.nik || '-')}</div>
                                    <div class="text-muted fs-12 mb-3 text-truncate" title="${escapeHtml(subText)}">${escapeHtml(subText)}</div>
                                    <div class="mt-auto d-flex align-items-center gap-2 pt-2 border-top">
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnEdit" data-id="${u.id}">
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnDelete" data-id="${u.id}">
                                            Delete
                                        </button>
                                        <div class="form-check form-switch mb-0 ms-auto">
                                            <input class="form-check-input switch-toggle-user-status" type="checkbox" role="switch" style="cursor: pointer; width: 2.2em; height: 1.15em;" data-id="${u.id}" ${u.is_active !== false ? 'checked' : ''} title="Aktifkan / Nonaktifkan Akun">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    $container.append(cardHtml);
                });
            }

            function refreshUsersGrid() {
                $.getJSON("{{ route('users.index') }}", { cards: 1 }, function (res) {
                    if (res && Array.isArray(res.data)) {
                        usersGridData = res.data;
                        renderUsersGrid();
                    }
                });
            }

            renderUsersGrid();

            $('#gridSearchInput').on('input', function () {
                renderUsersGrid();
                if (!$('#usersListWrapper').hasClass('d-none')) {
                    table.search($(this).val()).draw();
                }
            });

            $('#btnViewGrid').on('click', function () {
                $(this).addClass('btn-primary active').removeClass('btn-outline-secondary');
                $('#btnViewList').removeClass('btn-primary active').addClass('btn-outline-secondary');
                $('#usersGridWrapper').removeClass('d-none');
                $('#usersListWrapper').addClass('d-none');
            });

            $('#btnViewList').on('click', function () {
                $(this).addClass('btn-primary active').removeClass('btn-outline-secondary');
                $('#btnViewGrid').removeClass('btn-primary active').addClass('btn-outline-secondary');
                $('#usersListWrapper').removeClass('d-none');
                $('#usersGridWrapper').addClass('d-none');
                table.columns.adjust().draw();
            });

            $('#btnStatistikUsers').on('click', function () {
                const byRole = {};
                const byBagian = {};
                usersGridData.forEach(function (u) {
                    const r = u.role || 'Lainnya';
                    const b = u.bagian || 'Belum Diisi';
                    byRole[r] = (byRole[r] || 0) + 1;
                    byBagian[b] = (byBagian[b] || 0) + 1;
                });

                const renderGroup = (title, obj, badgeClass) => {
                    const items = Object.entries(obj).sort((a, b) => b[1] - a[1])
                        .map(([k, v]) => `<div class="d-flex justify-content-between py-1 border-bottom"><span>${escapeHtml(k)}</span><span class="badge ${badgeClass}">${v}</span></div>`)
                        .join('');
                    return `<div class="col-md-6"><h6 class="fw-semibold mb-2">${title}</h6>${items || '<p class="text-muted">-</p>'}</div>`;
                };

                $('#statistikUsersBody').html(`
                    <div class="alert alert-primary d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Total Pengguna Terdaftar (Selain Akun Aktif)</span>
                        <span class="fs-5 fw-bold">${usersGridData.length}</span>
                    </div>
                    <div class="row g-3">
                        ${renderGroup('Berdasarkan Jabatan', byRole, 'bg-primary')}
                        ${renderGroup('Berdasarkan Bagian', byBagian, 'bg-info')}
                    </div>
                `);
                $('#modalStatistikUsers').modal('show');
            });

            /*
             * Select2
             */
            $('.select2').select2({
                placeholder: '-- Pilih Opsi --',
                dropdownParent: modalElement,
                width: '100%'
            });

            /*
             * CSRF AJAX
             */
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /*
             * DataTable
             */
            const table = $('#datatable').DataTable({
                processing: true,
                serverSide: false,
                deferRender: true,
                ajax: "{{ route('users.index') }}",

                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'photo',
                        name: 'photo',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'nik',
                        name: 'nik'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'departemen',
                        name: 'departemen'
                    },
                    {
                        data: 'bagian',
                        name: 'bagian'
                    },
                    {
                        data: 'status',
                        name: 'is_active',
                        className: 'text-center'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],

                language: {
                    processing: 'Memuat data...',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data pengguna',
                    paginate: {
                        first: 'Pertama',
                        last: 'Terakhir',
                        next: 'Selanjutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });

            /*
             * Membersihkan pesan validasi.
             */
            function clearValidationErrors() {
                $('#name').removeClass('is-invalid');
                $('#nik').removeClass('is-invalid');
                $('#departemen').removeClass('is-invalid');
                $('#bagian').removeClass('is-invalid');
                $('#email').removeClass('is-invalid');
                $('#password').removeClass('is-invalid');
                $('#password_confirmation').removeClass('is-invalid');
                $('#role').removeClass('is-invalid');
                $('#photo').removeClass('is-invalid');

                $('.errorName').html('');
                $('.errorNik').html('');
                $('.errorDepartemen').html('');
                $('.errorBagian').html('');
                $('.errorEmail').html('');
                $('.errorPassword').html('');
                $('.errorPasswordConfirmation').html('');
                $('.errorRole').html('');
                $('.errorPhoto').html('');
            }

            /*
             * Membersihkan preview foto.
             */
            function clearPhotoPreview() {
                $('#photoPreview').attr('src', '').addClass('d-none');
                $('#photoPreviewEmpty').removeClass('d-none');
            }

            /*
             * Menampilkan preview foto.
             */
            function showPhotoPreview(photoUrl) {
                if (!photoUrl) {
                    clearPhotoPreview();
                    return;
                }

                $('#photoPreview').attr('src', photoUrl).removeClass('d-none');
                $('#photoPreviewEmpty').addClass('d-none');
            }

            function filterBagianByDepartemen(deptVal) {
                $('#bagian option').each(function () {
                    const optDept = $(this).data('departemen');
                    if (!optDept || !deptVal || optDept === deptVal) {
                        $(this).show().prop('disabled', false);
                    } else {
                        $(this).hide().prop('disabled', true);
                    }
                });
            }

            $('#departemen').on('change.filterBagian', function () {
                const deptVal = $(this).val();
                filterBagianByDepartemen(deptVal);
                const selectedOpt = $('#bagian option:selected');
                if (selectedOpt.length && selectedOpt.prop('disabled')) {
                    $('#bagian').val('');
                }
            });

            function setSelectWithFallback(selector, value) {
                const val = value ?? '';
                const $el = $(selector);
                if (val !== '' && $el.find('option').filter(function () { return $(this).val() === val; }).length === 0) {
                    $el.append($('<option>', { value: val, text: val }));
                }
                $el.val(val);
            }

            /*
             * Reset canvas TTD Pengguna.
             */
            const sigCanvas = document.getElementById('userSignatureCanvas');
            const sigCtx = sigCanvas ? sigCanvas.getContext('2d') : null;
            let isDrawingSig = false;
            let hasDrawnSig = false;

            function resetUserSignatureCanvas(clearSavedPreview = true) {
                if (sigCtx && sigCanvas) {
                    sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
                }
                hasDrawnSig = false;
                $('#userSignatureData').val('');
                if (clearSavedPreview) {
                    $('#userSignaturePreview').attr('src', '').addClass('d-none');
                    $('#userSignaturePreviewEmpty').removeClass('d-none');
                    $('#userClearSignature').val('0');
                }
            }

            if (sigCanvas && sigCtx) {
                const getCanvasPos = (evt) => {
                    const rect = sigCanvas.getBoundingClientRect();
                    const clientX = evt.touches ? evt.touches[0].clientX : evt.clientX;
                    const clientY = evt.touches ? evt.touches[0].clientY : evt.clientY;
                    return {
                        x: (clientX - rect.left) * (sigCanvas.width / rect.width),
                        y: (clientY - rect.top) * (sigCanvas.height / rect.height)
                    };
                };

                const startSig = (evt) => {
                    evt.preventDefault();
                    isDrawingSig = true;
                    const pos = getCanvasPos(evt);
                    sigCtx.beginPath();
                    sigCtx.moveTo(pos.x, pos.y);
                    sigCtx.lineWidth = 2.2;
                    sigCtx.lineCap = 'round';
                    sigCtx.lineJoin = 'round';
                    sigCtx.strokeStyle = '#111827';
                };

                const moveSig = (evt) => {
                    if (!isDrawingSig) return;
                    evt.preventDefault();
                    const pos = getCanvasPos(evt);
                    sigCtx.lineTo(pos.x, pos.y);
                    sigCtx.stroke();
                    hasDrawnSig = true;
                };

                const endSig = () => {
                    if (!isDrawingSig) return;
                    isDrawingSig = false;
                    if (hasDrawnSig) {
                        const dataUrl = sigCanvas.toDataURL('image/png');
                        $('#userSignatureData').val(dataUrl);
                        $('#userClearSignature').val('0');
                        $('#userSignaturePreview').attr('src', dataUrl).removeClass('d-none');
                        $('#userSignaturePreviewEmpty').addClass('d-none');
                    }
                };

                sigCanvas.addEventListener('mousedown', startSig);
                sigCanvas.addEventListener('mousemove', moveSig);
                window.addEventListener('mouseup', endSig);
                sigCanvas.addEventListener('touchstart', startSig, { passive: false });
                sigCanvas.addEventListener('touchmove', moveSig, { passive: false });
                window.addEventListener('touchend', endSig);
            }

            $('#btnClearUserSignature').on('click', function () {
                resetUserSignatureCanvas(true);
                if ($('#id').val()) {
                    $('#userClearSignature').val('1');
                }
            });

            /*
             * Reset form untuk Tambah Pengguna.
             */
            function prepareCreateForm() {
                formElement.reset();

                $('#id').val('');
                $('#role').val('').trigger('change');
                $('#departemen').val('').trigger('change');
                $('#bagian').val('').trigger('change');
                $('#is_active').val('1');
                resetUserSignatureCanvas(true);

                $('#password')
                    .prop('required', true);

                $('#password_confirmation')
                    .prop('required', true);

                $('#passwordRequiredMark')
                    .removeClass('d-none');

                $('#passwordConfirmationRequiredMark')
                    .removeClass('d-none');

                $('#passwordHelp')
                    .text('Password wajib diisi untuk pengguna baru.');

                $('#modalLabel')
                    .text('Tambah Pengguna');

                clearValidationErrors();
                clearPhotoPreview();
            }

            /*
             * Reset form untuk Edit Pengguna.
             */
            function prepareEditForm() {
                formElement.reset();

                $('#role').val('').trigger('change');

                $('#password')
                    .prop('required', false)
                    .val('');

                $('#password_confirmation')
                    .prop('required', false)
                    .val('');

                $('#passwordRequiredMark')
                    .addClass('d-none');

                $('#passwordConfirmationRequiredMark')
                    .addClass('d-none');

                $('#passwordHelp')
                    .text('Kosongkan password jika tidak ingin mengubahnya.');

                $('#modalLabel')
                    .text('Edit Pengguna');

                clearValidationErrors();
                clearPhotoPreview();
            }

            /*
             * Tombol Tambah.
             */
            $('body').on('click', '#btnAdd', function () {
                prepareCreateForm();

                modalElement.modal('show');
            });

            /*
             * Tombol Edit.
             */
            function handleUserStatusToggle(id) {
                if (!id) return;

                $.ajax({
                    url: `{{ url('pengguna') }}/${id}/toggle-status`,
                    type: 'PATCH',
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function () {
                        if (typeof table !== 'undefined') table.ajax.reload(null, false);
                        refreshUsersGrid();
                    },
                    error: function (xhr) {
                        alert(xhr.responseJSON?.message || 'Gagal mengubah status akun.');
                        refreshUsersGrid();
                    }
                });
            }

            $('body').on('click', '.btn-toggle-user-status', function () {
                handleUserStatusToggle($(this).data('id'));
            });

            $('body').on('change', '.switch-toggle-user-status', function () {
                handleUserStatusToggle($(this).data('id'));
            });

            $('body').on('click', '#btnEdit', function () {
                const id = $(this).data('id');

                prepareEditForm();

                $.ajax({
                    type: 'GET',
                    url: "{{ route('users.edit', '') }}/" + id,
                    dataType: 'json',

                    beforeSend: function () {
                        Swal.fire({
                            title: 'Memuat data...',
                            allowOutsideClick: false,
                            didOpen: function () {
                                Swal.showLoading();
                            }
                        });
                    },

                    success: function (response) {
                        Swal.close();

                        /*
                         * Mendukung response controller:
                         *
                         * { data: {...} }
                         *
                         * maupun response lama:
                         *
                         * { id, name, email, role }
                         */
                        const user = response.data ?? response;

                        $('#id').val(user.id ?? '');
                        $('#name').val(user.name ?? '');
                        $('#nik').val(user.nik ?? '');
                        setSelectWithFallback('#departemen', user.departemen);
                        filterBagianByDepartemen(user.departemen ?? '');
                        setSelectWithFallback('#bagian', user.bagian);
                        $('#email').val(user.email ?? '');
                        $('#role').val(user.role ?? '');
                        $('#is_active').val(user.is_active === false || user.is_active === 0 ? '0' : '1');

                        if (user.photo) {
                            showPhotoPreview(user.photo);
                        } else {
                            clearPhotoPreview();
                        }

                        resetUserSignatureCanvas(true);
                        if (user.signature_url) {
                            $('#userSignaturePreview').attr('src', user.signature_url).removeClass('d-none');
                            $('#userSignaturePreviewEmpty').addClass('d-none');
                        }

                        modalElement.modal('show');
                    },

                    error: function (xhr) {
                        Swal.close();

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text:
                                xhr.responseJSON?.message
                                ?? 'Data pengguna gagal dimuat.'
                        });
                    }
                });
            });

            /*
             * Preview foto.
             */
            $('#photo').on('change', function (event) {
                clearValidationErrors();

                const file = event.target.files[0];

                if (!file) {
                    clearPhotoPreview();
                    return;
                }

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    $(this).val('');

                    $('#photo')
                        .addClass('is-invalid');

                    $('.errorPhoto')
                        .html('Gunakan file JPG, JPEG, PNG, atau WEBP.');

                    clearPhotoPreview();

                    return;
                }

                const maximumSize = 2 * 1024 * 1024;

                if (file.size > maximumSize) {
                    $(this).val('');

                    $('#photo')
                        .addClass('is-invalid');

                    $('.errorPhoto')
                        .html('Ukuran foto maksimal 2 MB.');

                    clearPhotoPreview();

                    return;
                }

                const reader = new FileReader();

                reader.onload = function (loadEvent) {
                    showPhotoPreview(loadEvent.target.result);
                };

                reader.readAsDataURL(file);
            });

            /*
             * Toggle password.
             */
            $('#togglePassword').on('click', function () {
                const passwordInput = $('#password');
                const icon = $(this).find('i');

                const showPassword =
                    passwordInput.attr('type') === 'password';

                passwordInput.attr(
                    'type',
                    showPassword ? 'text' : 'password'
                );

                icon.toggleClass(
                    'mdi-eye-outline',
                    !showPassword
                );

                icon.toggleClass(
                    'mdi-eye-off-outline',
                    showPassword
                );
            });

            /*
             * Toggle konfirmasi password.
             */
            $('#togglePasswordConfirmation').on('click', function () {
                const confirmationInput = $('#password_confirmation');
                const icon = $(this).find('i');

                const showPassword =
                    confirmationInput.attr('type') === 'password';

                confirmationInput.attr(
                    'type',
                    showPassword ? 'text' : 'password'
                );

                icon.toggleClass(
                    'mdi-eye-outline',
                    !showPassword
                );

                icon.toggleClass(
                    'mdi-eye-off-outline',
                    showPassword
                );
            });

            /*
             * Submit Tambah / Edit.
             *
             * Wajib memakai FormData agar file foto ikut terkirim.
             */
            $('#form').on('submit', function (event) {
                event.preventDefault();

                clearValidationErrors();

                const formData = new FormData(formElement);

                $.ajax({
                    url: "{{ route('users.store') }}",
                    type: 'POST',
                    data: formData,
                    dataType: 'json',

                    /*
                     * Wajib untuk upload file.
                     */
                    processData: false,
                    contentType: false,

                    beforeSend: function () {
                        $('#save')
                            .prop('disabled', true)
                            .html(
                                '<i class="mdi mdi-loading mdi-spin me-2"></i> Proses...'
                            );
                    },

                    complete: function () {
                        $('#save')
                            .prop('disabled', false)
                            .text('Simpan');
                    },

                    success: function (response) {
                        modalElement.modal('hide');

                        formElement.reset();

                        $('#id').val('');
                        $('#role').val('').trigger('change');

                        clearPhotoPreview();
                        clearValidationErrors();

                        table.ajax.reload(null, false);
                        refreshUsersGrid();

                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: response.message
                        });
                    },

                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors =
                                xhr.responseJSON?.errors ?? {};

                            if (errors.name) {
                                $('#name').addClass('is-invalid');

                                $('.errorName')
                                    .html(errors.name.join('<br>'));
                            }

                            if (errors.nik) {
                                $('#nik').addClass('is-invalid');

                                $('.errorNik')
                                    .html(errors.nik.join('<br>'));
                            }

                            if (errors.email) {
                                $('#email').addClass('is-invalid');

                                $('.errorEmail')
                                    .html(errors.email.join('<br>'));
                            }

                            if (errors.password) {
                                $('#password').addClass('is-invalid');

                                $('.errorPassword')
                                    .html(errors.password.join('<br>'));
                            }

                            if (errors.password_confirmation) {
                                $('#password_confirmation')
                                    .addClass('is-invalid');

                                $('.errorPasswordConfirmation')
                                    .html(
                                        errors.password_confirmation.join('<br>')
                                    );
                            }

                            if (errors.role) {
                                $('#role').addClass('is-invalid');

                                $('.errorRole')
                                    .html(errors.role.join('<br>'));
                            }

                            if (errors.departemen) {
                                $('#departemen').addClass('is-invalid');

                                $('.errorDepartemen')
                                    .html(errors.departemen.join('<br>'));
                            }

                            if (errors.bagian) {
                                $('#bagian').addClass('is-invalid');

                                $('.errorBagian')
                                    .html(errors.bagian.join('<br>'));
                            }

                            if (errors.photo) {
                                $('#photo').addClass('is-invalid');

                                $('.errorPhoto')
                                    .html(errors.photo.join('<br>'));
                            }

                            return;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan',
                            text:
                                xhr.responseJSON?.message
                                ?? 'Terjadi kesalahan, silakan coba lagi.'
                        });
                    }
                });
            });

            /*
             * Tombol Hapus.
             */
            $('body').on('click', '#btnDelete', function () {
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data dan foto pengguna akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        type: 'DELETE',
                        url: "{{ url('/pengguna') }}/" + id,
                        dataType: 'json',
                        data: {
                            id: id
                        },

                        success: function (response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: response.message
                            });

                            table.ajax.reload(null, false);
                        refreshUsersGrid();
                        },

                        error: function (xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text:
                                    xhr.responseJSON?.message
                                    ?? 'Data pengguna gagal dihapus.'
                            });
                        }
                    });
                });
            });

            /*
             * Bersihkan modal ketika ditutup.
             */
            modalElement.on('hidden.bs.modal', function () {
                formElement.reset();

                $('#id').val('');
                $('#role').val('').trigger('change');
                $('#departemen').val('').trigger('change');
                $('#bagian').val('').trigger('change');
                $('#is_active').val('1');

                $('#password')
                    .attr('type', 'password');

                $('#password_confirmation')
                    .attr('type', 'password');

                $('#togglePassword i')
                    .removeClass('mdi-eye-off-outline')
                    .addClass('mdi-eye-outline');

                $('#togglePasswordConfirmation i')
                    .removeClass('mdi-eye-off-outline')
                    .addClass('mdi-eye-outline');

                clearPhotoPreview();
                resetUserSignatureCanvas(true);
                clearValidationErrors();
            });

        });
    </script>

@endsection