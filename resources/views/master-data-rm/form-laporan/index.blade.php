@extends('layouts.component.main')

@section('title')
    Master Form Laporan RM
@endsection

@section('content')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Master Form Laporan RM</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data RM</a></li>
                            <li class="breadcrumb-item active">Form Laporan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="card-title mb-1">Interlock Form Laporan &amp; Valid Date</h4>
                            <p class="text-muted mb-0">Atur Template, Nomor Form, Header Form, dan Tanggal Berlaku (Valid Date) per Jenis Bahan.</p>
                        </div>
                        <button type="button" class="btn btn-primary" id="btnAdd">
                            <i class="mdi mdi-plus-circle-outline me-1"></i>
                            Tambah / Revisi Form
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped table-hover align-middle w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 55px;">No.</th>
                                        <th>Jenis Bahan</th>
                                        <th>Template Form</th>
                                        <th>Nomor Form</th>
                                        <th>Header Form</th>
                                        <th style="width: 115px;">Valid From</th>
                                        <th style="width: 115px;">Terminated</th>
                                        <th style="width: 130px;">Status</th>
                                        <th style="width: 100px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL FORM --}}
        <div class="modal fade" id="modalFormRm" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFormRmLabel">Tambah / Revisi Form Laporan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="formMasterRm">
                        <input type="hidden" name="id" id="id">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="jenis_bahan_id" class="form-label">Jenis Bahan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="jenis_bahan_id" name="jenis_bahan_id" required>
                                        <option value="">-- Pilih Jenis Bahan --</option>
                                        @foreach($jenisBahans as $jb)
                                            <option value="{{ $jb->id }}">{{ $jb->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="template_form" class="form-label">Template Form <span class="text-danger">*</span></label>
                                    <select class="form-select" id="template_form" name="template_form" required>
                                        <option value="">-- Pilih Template --</option>
                                        <option value="gula">Gula (Tebu / Kelapa / Rafinasi)</option>
                                        <option value="garam">Garam</option>
                                        <option value="skm">Sari Kecap Murni (SKM)</option>
                                        <option value="karamel">Karamel</option>
                                        <option value="gula_cair">Gula Cair / Glukosa / High Fructose</option>
                                        <option value="minor">MSG / ND / Premix</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label for="no_form" class="form-label">Nomor Form <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control font-monospace" id="no_form" name="no_form" placeholder="FRM/QRP/01/001/001-01" required>
                                </div>
                                <div class="col-md-7">
                                    <label for="header_form" class="form-label">Header / Judul Form <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="header_form" name="header_form" placeholder="HASIL PENGECEKAN FISIK DAN ANALISIS GULA" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="valid_from" class="form-label">Valid From (Mulai Berlaku) <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="valid_from" name="valid_from" value="{{ date('Y-m-d') }}" required>
                                    <small class="text-muted">Transaksi mulai tanggal ini akan memakai form ini.</small>
                                </div>
                                <div class="col-md-6">
                                    <label for="terminated_at" class="form-label">Terminated At (Berakhir, Opsional)</label>
                                    <input type="date" class="form-control" id="terminated_at" name="terminated_at">
                                    <small class="text-muted">Kosongkan jika form masih aktif berlaku.</small>
                                </div>
                                <div class="col-12" id="autoTerminateWrapper">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="auto_terminate_old" name="auto_terminate_old" value="1" checked>
                                        <label class="form-check-label small" for="auto_terminate_old">
                                            Otomatis <strong>terminate</strong> form lama milik bahan ini (berakhir H-1 dari Valid From)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Status <span class="text-danger">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="statusAktif" value="1" checked>
                                        <label class="form-check-label text-success fw-medium" for="statusAktif">Aktif</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="statusNonAktif" value="0">
                                        <label class="form-check-label text-danger fw-medium" for="statusNonAktif">Terminated / Nonaktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                <i class="mdi mdi-content-save-outline me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        const modal = new bootstrap.Modal(document.getElementById('modalFormRm'));

        const table = $('#datatable').DataTable({
            processing: true,
            serverSide: false,
            responsive: true,
            autoWidth: false,
            ajax: "{{ route('master-form-rm.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'jenis_bahan_nama', name: 'jenis_bahan_nama' },
                { data: 'template_form', name: 'template_form' },
                { data: 'no_form', name: 'no_form' },
                { data: 'header_form', name: 'header_form' },
                { data: 'valid_from', name: 'valid_from' },
                { data: 'terminated_at', name: 'terminated_at' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                processing: 'Memuat data...',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data form laporan'
            }
        });

        const defaultPresets = {
            gula: { no_form: 'FRM/QRP/01/001/001-01', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA' },
            garam: { no_form: 'FRM/QRP/01/002/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GARAM' },
            skm: { no_form: 'FRM/QRP/01/003/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS SARI KECAP MURNI (SKM)' },
            karamel: { no_form: 'FRM/QRP/01/004/001', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS KARAMEL' },
            gula_cair: { no_form: 'FRM/QRP/01/008/001-01', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA CAIR' },
            minor: { no_form: 'FRM/QRP/01/005/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS MSG / ND / PREMIX' }
        };

        $('#template_form').on('change', function () {
            const p = defaultPresets[$(this).val()];
            if (p) {
                const isNew = !$('#id').val();
                if (isNew || !$('#no_form').val().trim()) $('#no_form').val(p.no_form);
                if (isNew || !$('#header_form').val().trim()) $('#header_form').val(p.header_form);
            }
        });

        $('#btnAdd').on('click', function () {
            $('#formMasterRm')[0].reset();
            $('#id').val('');
            $('#valid_from').val("{{ date('Y-m-d') }}");
            $('#statusAktif').prop('checked', true);
            $('#autoTerminateWrapper').show();
            $('#auto_terminate_old').prop('checked', true);
            $('#modalFormRmLabel').text('Tambah / Revisi Form Laporan');
            modal.show();
        });

        $(document).on('click', '.btnEdit', function () {
            const id = $(this).data('id');
            $.getJSON("{{ url('/master-data-rm/form-laporan') }}/" + id + "/edit", function (res) {
                if (!res.status) return;
                const d = res.data;
                $('#id').val(d.id);
                $('#jenis_bahan_id').val(d.jenis_bahan_id);
                $('#template_form').val(d.template_form);
                $('#no_form').val(d.no_form);
                $('#header_form').val(d.header_form);
                $('#valid_from').val(d.valid_from);
                $('#terminated_at').val(d.terminated_at);
                if (d.status) $('#statusAktif').prop('checked', true);
                else $('#statusNonAktif').prop('checked', true);
                $('#autoTerminateWrapper').hide();
                $('#modalFormRmLabel').text('Edit Form Laporan');
                modal.show();
            });
        });

        $('#formMasterRm').on('submit', function (e) {
            e.preventDefault();
            const btn = $('#btnSubmit');
            const orig = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.post("{{ route('master-form-rm.store') }}", $(this).serialize())
                .done(function (res) {
                    btn.prop('disabled', false).html(orig);
                    modal.hide();
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                })
                .fail(function (xhr) {
                    btn.prop('disabled', false).html(orig);
                    const msg = xhr.responseJSON?.message || 'Gagal menyimpan data form.';
                    Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                });
        });

        $(document).on('click', '.btnDelete', function () {
            const id = $(this).data('id');
            const no = $(this).data('no');
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `Hapus data form <strong>${no}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((r) => {
                if (!r.isConfirmed) return;
                $.ajax({
                    url: "{{ url('/master-data-rm/form-laporan') }}/" + id,
                    type: 'DELETE',
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1500, showConfirmButton: false });
                    },
                    error: function (xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Tidak dapat menghapus data.', 'error');
                    }
                });
            });
        });
    });
</script>
@endsection
