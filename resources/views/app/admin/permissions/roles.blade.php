@extends('layouts.component.main')

@section('title', 'Manajemen Roles')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">MANAJEMEN ROLES</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Admin</li>
                            <li class="breadcrumb-item active">Roles</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center gap-2">
                    <h5 class="card-title mb-0 fw-semibold">Daftar Roles</h5>
                    <span class="badge bg-primary-subtle text-primary">{{ $roles->count() }}</span>
                </div>
                <button type="button" class="btn btn-primary btn-sm" id="btnAddRole">
                    <i class="ri-add-line me-1"></i> Add Role
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>Nama Role</th>
                                <th>Deskripsi</th>
                                <th>Jumlah User</th>
                                <th>Permission</th>
                                <th style="width: 240px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $idx => $role)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="fw-semibold text-dark">{{ $role->name }}</td>
                                    <td class="text-muted small">{{ $role->description ?: '-' }}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $role->users_count }} user</span></td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            {{ $role->permissions_count }} Permissions
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary btnSetRolePerms"
                                            data-id="{{ $role->id }}"
                                            data-name="{{ $role->name }}"
                                            data-perms='@json($role->permissions->pluck("id"))'>
                                            <i class="ri-shield-check-line me-1"></i> Set Permission
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info btnEditRole"
                                            data-id="{{ $role->id }}"
                                            data-name="{{ $role->name }}"
                                            data-description="{{ $role->description }}">
                                            Edit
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

{{-- Modal Add / Edit Role --}}
<div class="modal fade" id="modalRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRoleTitle">Tambah Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRole">
                <input type="hidden" id="roleId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Role <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="roleName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <input type="text" class="form-control" id="roleDescription" name="description">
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

{{-- Modal Set Role Permissions --}}
<div class="modal fade" id="modalRolePermissions" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRolePermsTitle">Set Permission Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control form-control-sm" id="searchRolePerm" placeholder="Cari nama permission...">
                    <button type="button" class="btn btn-sm btn-outline-success text-nowrap" id="btnRoleCheckAll">Check All</button>
                    <button type="button" class="btn btn-sm btn-outline-danger text-nowrap" id="btnRoleUncheckAll">Uncheck All</button>
                </div>
                <input type="hidden" id="activeRoleId">

                @foreach($groupedPermissions as $section => $perms)
                    <div class="border rounded p-2 mb-3 perm-section-group">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                            <span class="fw-bold text-primary small text-uppercase">{{ $section }}</span>
                            <span class="badge bg-primary-subtle text-primary">{{ $perms->count() }} PERMS</span>
                        </div>
                        <div class="row g-2">
                            @foreach($perms as $perm)
                                <div class="col-md-4 perm-item" data-search="{{ strtolower($perm->name . ' ' . $perm->description) }}">
                                    <div class="form-check">
                                        <input class="form-check-input role-perm-chk" type="checkbox" value="{{ $perm->id }}" id="rperm_{{ $perm->id }}">
                                        <label class="form-check-label small" for="rperm_{{ $perm->id }}">
                                            <strong class="d-block text-dark">{{ $perm->name }}</strong>
                                            <span class="text-muted" style="font-size:11px;">{{ $perm->description }}</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSaveRolePerms">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    const modalRole = new bootstrap.Modal(document.getElementById('modalRole'));
    const modalPerms = new bootstrap.Modal(document.getElementById('modalRolePermissions'));

    $('#btnAddRole').on('click', function() {
        $('#formRole')[0].reset();
        $('#roleId').val('');
        $('#modalRoleTitle').text('Tambah Role Baru');
        modalRole.show();
    });

    $(document).on('click', '.btnEditRole', function() {
        $('#roleId').val($(this).data('id'));
        $('#roleName').val($(this).data('name'));
        $('#roleDescription').val($(this).data('description'));
        $('#modalRoleTitle').text('Edit Role');
        modalRole.show();
    });

    $('#formRole').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('admin.roles.store') }}", $(this).serialize())
            .done((res) => {
                modalRole.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail((xhr) => Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menyimpan role.', 'error'));
    });

    $(document).on('click', '.btnSetRolePerms', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const perms = $(this).data('perms') || [];

        $('#activeRoleId').val(id);
        $('#modalRolePermsTitle').text(`Set Permission untuk Role: ${name}`);
        $('.role-perm-chk').prop('checked', false);
        perms.forEach((pId) => $(`#rperm_${pId}`).prop('checked', true));
        $('#searchRolePerm').val('').trigger('input');
        modalPerms.show();
    });

    $('#btnRoleCheckAll').on('click', () => $('.perm-item:visible .role-perm-chk').prop('checked', true));
    $('#btnRoleUncheckAll').on('click', () => $('.perm-item:visible .role-perm-chk').prop('checked', false));

    $('#searchRolePerm').on('input', function() {
        const q = ($(this).val() || '').toLowerCase();
        $('.perm-item').each(function() {
            $(this).toggle($(this).data('search').includes(q));
        });
    });

    $('#btnSaveRolePerms').on('click', function() {
        const id = $('#activeRoleId').val();
        const ids = $('.role-perm-chk:checked').map((_, el) => $(el).val()).get();
        $.post(`{{ url('/admin/roles') }}/${id}/permissions`, { permission_ids: ids })
            .done((res) => {
                modalPerms.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(() => Swal.fire('Error', 'Gagal menyimpan permission role.', 'error'));
    });
});
</script>
@endsection
