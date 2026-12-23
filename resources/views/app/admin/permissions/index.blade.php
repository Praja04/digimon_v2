@extends('layouts.component.main')

@section('title', 'Manajemen Permission')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">MANAJEMEN PERMISSION</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Admin</li>
                            <li class="breadcrumb-item active">Manajemen Permission</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="card-title mb-0 fw-semibold">Daftar Permission</h5>
                    <span class="badge bg-primary-subtle text-primary">{{ $totalCount }}</span>
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="btnAddPermission">
                    <i class="ri-add-line me-1"></i> Add Permission
                </button>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('admin.permissions.index') }}" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control form-control-sm"
                            placeholder="Cari nama permission, section, atau deskripsi..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="section" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all">Semua Section</option>
                            @foreach($sections as $sec)
                                <option value="{{ $sec }}" {{ request('section') === $sec ? 'selected' : '' }}>{{ $sec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach([15, 30, 50, 100] as $pp)
                                <option value="{{ $pp }}" {{ (int)$perPage === $pp ? 'selected' : '' }}>{{ $pp }} / hal</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="ri-search-line"></i></button>
                        <a href="{{ route('admin.permissions.index') }}" class="btn btn-sm btn-light border"><i class="ri-refresh-line"></i></a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>Nama Permission</th>
                                <th>Section</th>
                                <th>Deskripsi</th>
                                <th>Dibuat</th>
                                <th style="width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $idx => $perm)
                                <tr>
                                    <td>{{ $permissions->firstItem() + $idx }}</td>
                                    <td><code class="text-danger">{{ $perm->name }}</code></td>
                                    <td><span class="text-primary fw-medium">{{ $perm->section }}</span></td>
                                    <td class="text-muted">{{ $perm->description ?: '-' }}</td>
                                    <td class="small text-muted">{{ $perm->created_at?->format('d M Y, H.i') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info btnEditPerm"
                                            data-id="{{ $perm->id }}"
                                            data-name="{{ $perm->name }}"
                                            data-section="{{ $perm->section }}"
                                            data-description="{{ $perm->description }}">
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger btnDeletePerm"
                                            data-id="{{ $perm->id }}" data-name="{{ $perm->name }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data permission.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $permissions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Add / Edit Permission --}}
<div class="modal fade" id="modalPermission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPermissionTitle">Tambah Permission Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPermission">
                <input type="hidden" id="permId" name="id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Permission <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="permName" name="name" placeholder="rm-incoming-input" required>
                            <small class="text-muted">(unik, lowercase-with-dash)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Section <span class="text-danger">*</span></label>
                            <select class="form-select" id="permSection" name="section" style="width: 100%;" required>
                                <option value=""></option>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec }}">{{ $sec }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Pilih section yang ada atau ketik nama baru lalu tekan Enter</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <input type="text" class="form-control" id="permDescription" name="description" placeholder="Deskripsi aktivitas...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    const modal = new bootstrap.Modal(document.getElementById('modalPermission'));

    $('#permSection').select2({
        dropdownParent: $('#modalPermission'),
        tags: true,
        allowClear: true,
        placeholder: 'Pilih atau ketik section baru...',
        width: '100%'
    });

    $('#btnAddPermission').on('click', function() {
        $('#formPermission')[0].reset();
        $('#permId').val('');
        $('#permSection').val(null).trigger('change');
        $('#modalPermissionTitle').text('Tambah Permission Baru');
        modal.show();
    });

    $(document).on('click', '.btnEditPerm', function() {
        $('#permId').val($(this).data('id'));
        $('#permName').val($(this).data('name'));
        const secVal = $(this).data('section') || '';
        if (secVal && $('#permSection option[value="' + secVal.replace(/"/g, '\\"') + '"]').length === 0) {
            $('#permSection').append(new Option(secVal, secVal, true, true)).trigger('change');
        } else {
            $('#permSection').val(secVal).trigger('change');
        }
        $('#permDescription').val($(this).data('description'));
        $('#modalPermissionTitle').text('Edit Permission');
        modal.show();
    });

    $('#formPermission').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('admin.permissions.store') }}", $(this).serialize())
            .done(function(res) {
                modal.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(function(xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal menyimpan permission.';
                Swal.fire('Error', msg, 'error');
            });
    });

    $(document).on('click', '.btnDeletePerm', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        Swal.fire({
            title: 'Hapus Permission?',
            html: `Hapus <code>${name}</code>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((r) => {
            if (r.isConfirmed) {
                $.ajax({ url: `{{ url('/admin/permissions') }}/${id}`, type: 'DELETE' })
                    .done(() => location.reload())
                    .fail(() => Swal.fire('Error', 'Gagal menghapus permission.', 'error'));
            }
        });
    });
});
</script>
@endsection
