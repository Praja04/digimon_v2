@extends('layouts.component.main')

@section('title', 'Manajemen User Roles')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">MANAJEMEN USER ROLES</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Admin</li>
                            <li class="breadcrumb-item active">Users Roles</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <h5 class="card-title mb-0 fw-semibold">Daftar User &amp; Role</h5>
                <form method="GET" action="{{ route('admin.users.roles.index') }}" class="d-flex gap-1">
                    <input type="text" name="search" class="form-control form-control-sm" style="width: 260px;"
                        placeholder="Cari nama, email, atau NIK..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="ri-search-line"></i></button>
                    <a href="{{ route('admin.users.roles.index') }}" class="btn btn-sm btn-light border"><i class="ri-close-line"></i></a>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 55px;">No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Email</th>
                                <th>Role Saat Ini</th>
                                <th style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $idx => $u)
                                <tr>
                                    <td>{{ $users->firstItem() + $idx }}</td>
                                    <td class="fw-semibold text-dark">{{ $u->name }}</td>
                                    <td>{{ $u->nik ?: '-' }}</td>
                                    <td class="small text-muted">{{ $u->email }}</td>
                                    <td>
                                        @forelse($u->rbacRoles as $r)
                                            <span class="badge bg-primary-subtle text-primary me-1">{{ $r->name }}</span>
                                        @empty
                                            <span class="badge bg-secondary-subtle text-secondary">{{ $u->role }}</span>
                                        @endforelse
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary btnSetUserRoles"
                                            data-id="{{ $u->id }}"
                                            data-name="{{ $u->name }}"
                                            data-roles='@json($u->rbacRoles->pluck("id"))'>
                                            <i class="ri-user-settings-line me-1"></i> Set Role
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Set User Roles --}}
<div class="modal fade" id="modalUserRoles" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUserRolesTitle">Set Role User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="activeRoleUserId">
                <div class="row g-2">
                    @foreach($roles as $role)
                        <div class="col-md-6">
                            <div class="form-check border rounded p-2">
                                <input class="form-check-input user-role-chk" type="checkbox" value="{{ $role->id }}" id="urole_{{ $role->id }}">
                                <label class="form-check-label small fw-semibold" for="urole_{{ $role->id }}">
                                    {{ $role->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnSaveUserRoles">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    const modal = new bootstrap.Modal(document.getElementById('modalUserRoles'));

    $(document).on('click', '.btnSetUserRoles', function() {
        const userId = $(this).data('id');
        const name = $(this).data('name');
        const roleIds = $(this).data('roles') || [];

        $('#activeRoleUserId').val(userId);
        $('#modalUserRolesTitle').text(`Set Role untuk: ${name}`);
        $('.user-role-chk').prop('checked', false);
        roleIds.forEach((rId) => $(`#urole_${rId}`).prop('checked', true));
        modal.show();
    });

    $('#btnSaveUserRoles').on('click', function() {
        const userId = $('#activeRoleUserId').val();
        const ids = $('.user-role-chk:checked').map((_, el) => $(el).val()).get();

        $.post(`{{ url('/admin/users') }}/${userId}/roles`, { role_ids: ids })
            .done((res) => {
                modal.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(() => Swal.fire('Error', 'Gagal menyimpan role user.', 'error'));
    });
});
</script>
@endsection
