@extends('layouts.component.main')

@section('title')
    Daftar Jenis Bahan RM
@endsection

@section('content')

<div class="page-content">
    <div class="container-fluid">

        {{-- PAGE TITLE --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Jenis Bahan RM</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0)">Master Data RM</a>
                            </li>
                            <li class="breadcrumb-item active">Jenis Bahan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        {{-- CONTENT --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h4 class="card-title mb-1">Daftar Jenis Bahan</h4>
                            <p class="text-muted mb-0">Kelola data master Jenis Bahan Raw Material (RM).</p>
                        </div>
                        <button type="button" class="btn btn-primary" id="btnAdd">
                            <i class="mdi mdi-plus-circle-outline me-1"></i>
                            Tambah Data
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped table-hover align-middle w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">No.</th>
                                        <th>Nama Jenis Bahan</th>
                                        <th>Template Form</th>
                                        <th>No. Form</th>
                                        <th>Header Form</th>
                                        <th style="width: 110px;">Supplier</th>
                                        <th style="width: 110px;">Asal Bahan</th>
                                        <th style="width: 110px;">Status</th>
                                        <th style="width: 110px;">Aksi</th>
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
        <div class="modal fade" id="modalJenisBahan" tabindex="-1" aria-labelledby="modalJenisBahanLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalJenisBahanLabel">Tambah Jenis Bahan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="formJenisBahan">
                        <input type="hidden" name="id" id="id">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="nama" class="form-label">
                                    Nama Jenis Bahan <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: GULA TEBU, GARAM, MSG" required>
                                <div class="invalid-feedback" id="errorNama"></div>
                            </div>

                            <div class="mb-3">
                                <label for="template_form" class="form-label">
                                    Template Form Laporan
                                </label>
                                <select class="form-select" id="template_form" name="template_form">
                                    <option value="">-- Otomatis (Berdasarkan Nama) --</option>
                                    <option value="gula">Gula (Tebu / Kelapa / Rafinasi)</option>
                                    <option value="garam">Garam</option>
                                    <option value="skm">Sari Kecap Murni (SKM)</option>
                                    <option value="karamel">Karamel</option>
                                    <option value="gula_cair">Gula Cair / Glukosa / High Fructose</option>
                                    <option value="minor">Minor Ingredient</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="no_form" class="form-label">
                                    Nomor Form (Dokumen)
                                </label>
                                <input type="text" class="form-control font-monospace" id="no_form" name="no_form" placeholder="Contoh: FRM/QRP/01/001/001-01">
                            </div>

                            <div class="mb-3">
                                <label for="header_form" class="form-label">
                                    Header / Judul Form Laporan
                                </label>
                                <input type="text" class="form-control" id="header_form" name="header_form" placeholder="Contoh: HASIL PENGECEKAN FISIK DAN ANALISIS GULA">
                                <small class="text-muted">Otomatis dipakai pada judul laporan &amp; export Excel. Detail material tetap tampil di kolom Nama Bahan.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="statusAktif" value="1" checked>
                                    <label class="form-check-label text-success fw-medium" for="statusAktif">
                                        Aktif
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="statusNonAktif" value="0">
                                    <label class="form-check-label text-danger fw-medium" for="statusNonAktif">
                                        Tidak Aktif
                                    </label>
                                </div>
                                <div class="text-danger small mt-1" id="errorStatus"></div>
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
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const modalElement = document.getElementById('modalJenisBahan');
        const modalJenisBahan = new bootstrap.Modal(modalElement);

        const table = $('#datatable').DataTable({
            processing: true,
            serverSide: false,
            deferRender: true,
            responsive: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('master-jenis-bahan.index') }}",
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'nama', name: 'nama' },
                { data: 'template_form', name: 'template_form' },
                { data: 'no_form', name: 'no_form' },
                { data: 'header_form', name: 'header_form' },
                { data: 'suppliers_count', name: 'suppliers_count', searchable: false },
                { data: 'asal_bahans_count', name: 'asal_bahans_count', searchable: false },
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
                emptyTable: 'Data Jenis Bahan belum tersedia',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Selanjutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        function clearValidation() {
            $('#nama').removeClass('is-invalid');
            $('#errorNama').html('');
            $('#errorStatus').html('');
        }

        function resetForm() {
            $('#formJenisBahan')[0].reset();
            $('#id').val('');
            $('#template_form').val('');
            $('#no_form').val('');
            $('#header_form').val('');
            $('#statusAktif').prop('checked', true);
            clearValidation();
        }

        const defaultTemplatePresets = {
            gula: { no_form: 'FRM/QRP/01/001/001-01', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA' },
            garam: { no_form: 'FRM/QRP/01/002/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GARAM' },
            skm: { no_form: 'FRM/QRP/01/003/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS SARI KECAP MURNI (SKM)' },
            karamel: { no_form: 'FRM/QRP/01/004/001', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS KARAMEL' },
            gula_cair: { no_form: 'FRM/QRP/01/008/001-01', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA CAIR' },
            minor: { no_form: 'FRM/QRP/01/005/001-00', header_form: 'HASIL PENGECEKAN FISIK DAN ANALISIS MINOR INGREDIENT' }
        };

        $('#template_form').on('change', function () {
            const preset = defaultTemplatePresets[$(this).val()];
            if (preset) {
                if (!$('#no_form').val().trim()) $('#no_form').val(preset.no_form);
                if (!$('#header_form').val().trim()) $('#header_form').val(preset.header_form);
            }
        });

        $('#btnAdd').on('click', function () {
            resetForm();
            $('#modalJenisBahanLabel').text('Tambah Jenis Bahan');
            modalJenisBahan.show();
        });

        $(document).on('click', '.btnEdit', function () {
            const id = $(this).data('id');
            resetForm();

            $.ajax({
                url: "{{ url('/master-data-rm/jenis-bahan') }}/" + id + "/edit",
                type: 'GET',
                dataType: 'json',
                beforeSend: function () {
                    Swal.fire({
                        title: 'Memuat...',
                        text: 'Mengambil data jenis bahan',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                },
                success: function (response) {
                    Swal.close();
                    if (response.status) {
                        $('#id').val(response.data.id);
                        $('#nama').val(response.data.nama);
                        $('#template_form').val(response.data.template_form || '');
                        $('#no_form').val(response.data.no_form || '');
                        $('#header_form').val(response.data.header_form || '');
                        if (response.data.status) {
                            $('#statusAktif').prop('checked', true);
                        } else {
                            $('#statusNonAktif').prop('checked', true);
                        }
                        $('#modalJenisBahanLabel').text('Edit Jenis Bahan');
                        modalJenisBahan.show();
                    }
                },
                error: function () {
                    Swal.close();
                    Swal.fire('Error', 'Gagal mengambil data jenis bahan.', 'error');
                }
            });
        });

        $('#formJenisBahan').on('submit', function (e) {
            e.preventDefault();
            clearValidation();

            const formData = $(this).serialize();
            const btnSubmit = $('#btnSubmit');
            const originalBtnText = btnSubmit.html();

            btnSubmit.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: "{{ route('master-jenis-bahan.store') }}",
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function (response) {
                    btnSubmit.prop('disabled', false).html(originalBtnText);
                    if (response.status) {
                        modalJenisBahan.hide();
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function (xhr) {
                    btnSubmit.prop('disabled', false).html(originalBtnText);
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.nama) {
                            $('#nama').addClass('is-invalid');
                            $('#errorNama').text(errors.nama[0]);
                        }
                        if (errors.status) {
                            $('#errorStatus').text(errors.status[0]);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tidak dapat disimpan',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan sistem.'
                        });
                    }
                }
            });
        });

        $(document).on('click', '.btnDelete', function () {
            const id = $(this).data('id');
            const nama = $(this).data('nama');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `Apakah Anda yakin ingin menghapus jenis bahan <strong>${nama}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('/master-data-rm/jenis-bahan') }}/" + id,
                        type: 'DELETE',
                        dataType: 'json',
                        beforeSend: function () {
                            Swal.fire({
                                title: 'Menghapus...',
                                text: 'Mohon tunggu',
                                allowOutsideClick: false,
                                didOpen: () => { Swal.showLoading(); }
                            });
                        },
                        success: function (response) {
                            Swal.close();
                            if (response.status) {
                                table.ajax.reload(null, false);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            }
                        },
                        error: function (xhr) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Tidak dapat dihapus',
                                text: xhr.responseJSON?.message || 'Gagal menghapus data.'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
