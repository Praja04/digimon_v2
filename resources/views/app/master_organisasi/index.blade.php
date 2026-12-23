@extends('layouts.component.main')

@section('title', 'Master Organisasi')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Master Organisasi</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Master Data</a></li>
                            <li class="breadcrumb-item active">Master Organisasi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom pb-0">
                <ul class="nav nav-tabs nav-tabs-custom card-header-tabs" id="orgTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="tabDeptLink" data-bs-toggle="tab" href="#tabDepartemen" role="tab">
                            <i class="mdi mdi-office-building-outline me-1"></i> Master Departemen
                            <span class="badge bg-soft-primary text-primary ms-1">{{ $departemens->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tabBagianLink" data-bs-toggle="tab" href="#tabBagian" role="tab">
                            <i class="mdi mdi-account-group-outline me-1"></i> Master Bagian
                            <span class="badge bg-soft-info text-info ms-1">{{ $bagians->count() }}</span>
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tabJabatanLink" data-bs-toggle="tab" href="#tabJabatan" role="tab">
                            <i class="mdi mdi-badge-account-horizontal-outline me-1"></i> Master Jabatan
                            <span class="badge bg-soft-success text-success ms-1">{{ $jabatans->count() }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">
                    {{-- TAB 1: MASTER DEPARTEMEN --}}
                    <div class="tab-pane fade show active" id="tabDepartemen" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="mb-1 fw-semibold">Daftar Departemen Perusahaan</h5>
                                <p class="text-muted mb-0 fs-12">Kode departemen digunakan sebagai kode dokumen otomatis (misal: QCB, PRD, ITE).</p>
                            </div>
                            <button type="button" class="btn btn-primary" id="btnAddDept">
                                <i class="mdi mdi-plus-circle-outline me-1"></i> Tambah Departemen
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableDepartemen" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th style="width: 130px;">Kode Singkatan</th>
                                        <th>Nama Departemen</th>
                                        <th style="width: 130px;">Jumlah Bagian</th>
                                        <th>Deskripsi</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 110px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($departemens as $idx => $dept)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>
                                                <span class="badge bg-primary px-2 py-1">{{ $dept->kode }}</span>
                                            </td>
                                            <td class="fw-semibold">{{ $dept->nama }}</td>
                                            <td>
                                                <a href="javascript:void(0);" class="text-info fw-medium btn-filter-dept" data-dept-id="{{ $dept->id }}">
                                                    {{ $dept->bagians_count }} Bagian
                                                </a>
                                            </td>
                                            <td class="text-muted">{{ $dept->deskripsi ?: '-' }}</td>
                                            <td>
                                                @if ($dept->is_active)
                                                    <span class="badge bg-soft-success text-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-soft-danger text-danger">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-soft-warning btn-edit-dept me-1"
                                                    data-id="{{ $dept->id }}"
                                                    data-kode="{{ $dept->kode }}"
                                                    data-nama="{{ $dept->nama }}"
                                                    data-deskripsi="{{ $dept->deskripsi }}"
                                                    data-active="{{ $dept->is_active ? 1 : 0 }}"
                                                    title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-soft-danger btn-delete-org"
                                                    data-url="{{ route('master-organisasi.departemen.destroy', $dept->id) }}"
                                                    data-label="departemen {{ $dept->nama }}"
                                                    title="Hapus">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB 2: MASTER BAGIAN --}}
                    <div class="tab-pane fade" id="tabBagian" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="mb-1 fw-semibold">Daftar Bagian (Sub-Departemen)</h5>
                                <p class="text-muted mb-0 fs-12">Aturan SPV dan Matrix Approval dapat disesuaikan hingga level bagian ini.</p>
                            </div>
                            <button type="button" class="btn btn-info text-white" id="btnAddBagian">
                                <i class="mdi mdi-plus-circle-outline me-1"></i> Tambah Bagian Baru
                            </button>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 d-flex align-items-center gap-2">
                                <label class="form-label mb-0 text-muted text-nowrap">Filter Dept:</label>
                                <select id="filterDeptBagian" class="form-select form-select-sm">
                                    <option value="">Semua Departemen</option>
                                    @foreach ($departemens as $dept)
                                        <option value="{{ $dept->nama }}">{{ $dept->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableBagian" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th>Departemen Induk</th>
                                        <th style="width: 120px;">Kode Bagian</th>
                                        <th>Nama Bagian</th>
                                        <th>Deskripsi</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 110px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bagians as $idx => $bagian)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>
                                                <span class="badge border border-primary text-primary bg-soft-primary">
                                                    {{ $bagian->departemen?->nama ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="fw-bold">{{ $bagian->kode }}</td>
                                            <td class="fw-semibold">{{ $bagian->nama }}</td>
                                            <td class="text-muted">{{ $bagian->deskripsi ?: '-' }}</td>
                                            <td>
                                                @if ($bagian->is_active)
                                                    <span class="badge bg-soft-success text-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-soft-danger text-danger">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-soft-warning btn-edit-bagian me-1"
                                                    data-id="{{ $bagian->id }}"
                                                    data-departemen-id="{{ $bagian->departemen_id }}"
                                                    data-kode="{{ $bagian->kode }}"
                                                    data-nama="{{ $bagian->nama }}"
                                                    data-deskripsi="{{ $bagian->deskripsi }}"
                                                    data-active="{{ $bagian->is_active ? 1 : 0 }}"
                                                    title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-soft-danger btn-delete-org"
                                                    data-url="{{ route('master-organisasi.bagian.destroy', $bagian->id) }}"
                                                    data-label="bagian {{ $bagian->nama }}"
                                                    title="Hapus">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB 3: MASTER JABATAN --}}
                    <div class="tab-pane fade" id="tabJabatan" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="mb-1 fw-semibold">Daftar Jabatan &amp; Hierarki</h5>
                                <p class="text-muted mb-0 fs-12">Tingkat hierarki jabatan menentukan hak persetujuan approval dokumen.</p>
                            </div>
                            <button type="button" class="btn btn-success" id="btnAddJabatan">
                                <i class="mdi mdi-plus-circle-outline me-1"></i> Tambah Jabatan Baru
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableJabatan" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No</th>
                                        <th style="width: 100px;">Kode</th>
                                        <th>Nama Jabatan</th>
                                        <th>Deskripsi</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 110px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jabatans as $idx => $jabatan)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td class="fw-bold">{{ $jabatan->kode }}</td>
                                            <td class="fw-semibold">{{ $jabatan->nama }}</td>
                                            <td class="text-muted">{{ $jabatan->deskripsi ?: '-' }}</td>
                                            <td>
                                                @if ($jabatan->is_active)
                                                    <span class="badge bg-soft-success text-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-soft-danger text-danger">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-soft-warning btn-edit-jabatan me-1"
                                                    data-id="{{ $jabatan->id }}"
                                                    data-kode="{{ $jabatan->kode }}"
                                                    data-nama="{{ $jabatan->nama }}"
                                                    data-legacy-role="{{ $jabatan->legacy_role_id }}"
                                                    data-deskripsi="{{ $jabatan->deskripsi }}"
                                                    data-active="{{ $jabatan->is_active ? 1 : 0 }}"
                                                    title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-soft-danger btn-delete-org"
                                                    data-url="{{ route('master-organisasi.jabatan.destroy', $jabatan->id) }}"
                                                    data-label="jabatan {{ $jabatan->nama }}"
                                                    title="Hapus">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DEPARTEMEN --}}
<div class="modal fade" id="modalDepartemen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formDepartemen" class="modal-content">
            @csrf
            <input type="hidden" name="id" id="dept_id">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDeptTitle">Tambah Departemen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Singkatan <span class="text-danger">*</span></label>
                    <input type="text" name="kode" id="dept_kode" class="form-control text-uppercase" maxlength="20" placeholder="Misal: QCB, PRD, ITE" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Departemen <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="dept_nama" class="form-control" maxlength="150" placeholder="Contoh: Quality Control (QC)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="dept_deskripsi" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="dept_active" name="is_active" value="1" checked>
                    <label class="form-check-label" for="dept_active">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL BAGIAN --}}
<div class="modal fade" id="modalBagian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formBagian" class="modal-content">
            @csrf
            <input type="hidden" name="id" id="bagian_id">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBagianTitle">Tambah Bagian Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Departemen Induk <span class="text-danger">*</span></label>
                    <select name="departemen_id" id="bagian_departemen_id" class="form-select" required>
                        <option value="">Pilih Departemen</option>
                        @foreach ($departemens as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kode Bagian <span class="text-danger">*</span></label>
                    <input type="text" name="kode" id="bagian_kode" class="form-control text-uppercase" maxlength="20" placeholder="Misal: QCRM, QCPM, QCLAB" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Bagian <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="bagian_nama" class="form-control" maxlength="150" placeholder="Contoh: QC RM" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="bagian_deskripsi" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="bagian_active" name="is_active" value="1" checked>
                    <label class="form-check-label" for="bagian_active">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-info text-white">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL JABATAN --}}
<div class="modal fade" id="modalJabatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formJabatan" class="modal-content">
            @csrf
            <input type="hidden" name="id" id="jabatan_id">
            <div class="modal-header">
                <h5 class="modal-title" id="modalJabatanTitle">Tambah Jabatan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="kode" id="jabatan_kode" class="form-control text-uppercase" maxlength="20" placeholder="Misal: SPV, FRM, OPR" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="nama" id="jabatan_nama" class="form-control" maxlength="150" placeholder="Contoh: Supervisor" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mapping Hak Akses Sistem (Opsional)</label>
                    <select name="legacy_role_id" id="jabatan_legacy_role" class="form-select">
                        <option value="">-- Sesuai Nama Jabatan --</option>
                        <option value="0">0 - Head Of Department</option>
                        <option value="1">1 - Supervisor</option>
                        <option value="2">2 - Foreman</option>
                        <option value="3">3 - Analis Kimia</option>
                        <option value="4">4 - Analis Mikro</option>
                        <option value="5">5 - Analis RM</option>
                        <option value="6">6 - Analis Field</option>
                        <option value="7">7 - Operator</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="jabatan_deskripsi" class="form-control" rows="2" maxlength="500"></textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="jabatan_active" name="is_active" value="1" checked>
                    <label class="form-check-label" for="jabatan_active">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    const dtLang = {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        zeroRecords: 'Data tidak ditemukan',
        paginate: { previous: 'Sebelumnya', next: 'Selanjutnya' }
    };

    const dtDept = $('#tableDepartemen').DataTable({ language: dtLang, pageLength: 10 });
    const dtBagian = $('#tableBagian').DataTable({ language: dtLang, pageLength: 10 });
    const dtJabatan = $('#tableJabatan').DataTable({ language: dtLang, pageLength: 10 });

    // Persist active tab via URL hash
    const hash = window.location.hash;
    if (hash) {
        const trigger = document.querySelector(`#orgTabs a[href="${hash}"]`);
        if (trigger) new bootstrap.Tab(trigger).show();
    }
    $('#orgTabs a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        history.replaceState(null, null, e.target.getAttribute('href'));
    });

    // Filter Dept on Master Bagian
    $('#filterDeptBagian').on('change', function () {
        dtBagian.column(1).search($(this).val()).draw();
    });

    // Click "X Bagian" on Departemen table -> switch to Master Bagian filtered by that dept
    $(document).on('click', '.btn-filter-dept', function () {
        const deptName = $(this).closest('tr').find('td').eq(2).text().trim();
        new bootstrap.Tab(document.getElementById('tabBagianLink')).show();
        $('#filterDeptBagian').val(deptName).trigger('change');
    });

    function submitOrgForm(formSelector, url, modalSelector) {
        $(formSelector).on('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    $(modalSelector).modal('hide');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function (xhr) {
                    const errors = xhr.responseJSON?.errors;
                    const msg = errors ? Object.values(errors).flat().join('\n') : (xhr.responseJSON?.message || 'Gagal menyimpan data.');
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                }
            });
        });
    }

    submitOrgForm('#formDepartemen', "{{ route('master-organisasi.departemen.store') }}", '#modalDepartemen');
    submitOrgForm('#formBagian', "{{ route('master-organisasi.bagian.store') }}", '#modalBagian');
    submitOrgForm('#formJabatan', "{{ route('master-organisasi.jabatan.store') }}", '#modalJabatan');

    // Add & Edit Departemen
    $('#btnAddDept').on('click', function () {
        $('#formDepartemen')[0].reset();
        $('#dept_id').val('');
        $('#dept_active').prop('checked', true);
        $('#modalDeptTitle').text('Tambah Departemen');
        $('#modalDepartemen').modal('show');
    });

    $(document).on('click', '.btn-edit-dept', function () {
        $('#dept_id').val($(this).data('id'));
        $('#dept_kode').val($(this).data('kode'));
        $('#dept_nama').val($(this).data('nama'));
        $('#dept_deskripsi').val($(this).data('deskripsi'));
        $('#dept_active').prop('checked', $(this).data('active') == 1);
        $('#modalDeptTitle').text('Edit Departemen');
        $('#modalDepartemen').modal('show');
    });

    // Add & Edit Bagian
    $('#btnAddBagian').on('click', function () {
        $('#formBagian')[0].reset();
        $('#bagian_id').val('');
        $('#bagian_active').prop('checked', true);
        $('#modalBagianTitle').text('Tambah Bagian Baru');
        $('#modalBagian').modal('show');
    });

    $(document).on('click', '.btn-edit-bagian', function () {
        $('#bagian_id').val($(this).data('id'));
        $('#bagian_departemen_id').val($(this).data('departemen-id'));
        $('#bagian_kode').val($(this).data('kode'));
        $('#bagian_nama').val($(this).data('nama'));
        $('#bagian_deskripsi').val($(this).data('deskripsi'));
        $('#bagian_active').prop('checked', $(this).data('active') == 1);
        $('#modalBagianTitle').text('Edit Bagian');
        $('#modalBagian').modal('show');
    });

    // Add & Edit Jabatan
    $('#btnAddJabatan').on('click', function () {
        $('#formJabatan')[0].reset();
        $('#jabatan_id').val('');
        $('#jabatan_active').prop('checked', true);
        $('#modalJabatanTitle').text('Tambah Jabatan Baru');
        $('#modalJabatan').modal('show');
    });

    $(document).on('click', '.btn-edit-jabatan', function () {
        $('#jabatan_id').val($(this).data('id'));
        $('#jabatan_kode').val($(this).data('kode'));
        $('#jabatan_nama').val($(this).data('nama'));
        $('#jabatan_legacy_role').val($(this).data('legacy-role') ?? '');
        $('#jabatan_deskripsi').val($(this).data('deskripsi'));
        $('#jabatan_active').prop('checked', $(this).data('active') == 1);
        $('#modalJabatanTitle').text('Edit Jabatan');
        $('#modalJabatan').modal('show');
    });

    // Delete
    $(document).on('click', '.btn-delete-org', function () {
        const url = $(this).data('url');
        const label = $(this).data('label');
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Data?',
            text: `Yakin ingin menghapus ${label}?`,
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                url: url,
                method: 'DELETE',
                data: { _token: "{{ csrf_token() }}" },
                success: function (res) {
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1300, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function (xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus data.' });
                }
            });
        });
    });
});
</script>
@endsection
