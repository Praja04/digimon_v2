@extends('layouts.component.main')

@section('title', 'Manajemen User Permission')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">MANAJEMEN USER PERMISSION</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Admin</li>
                            <li class="breadcrumb-item active">Manajemen User Permission</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <h5 class="card-title mb-0 fw-semibold">Daftar User</h5>
                <form method="GET" action="{{ route('admin.users.permissions.index') }}" class="d-flex gap-1">
                    <input type="text" name="search" class="form-control form-control-sm" style="width: 260px;"
                        placeholder="Cari nama, email, atau NIK..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="ri-search-line"></i></button>
                    <a href="{{ route('admin.users.permissions.index') }}" class="btn btn-sm btn-light border"><i class="ri-close-line"></i></a>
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
                                <th>Jabatan / Role</th>
                                <th>Permission Saat Ini</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $idx => $u)
                                @php
                                    $effectiveCount = $u->getAllPermissionNames()->count();
                                    $roleLabel = $u->rbacRoles->pluck('name')->implode(', ') ?: $u->role;
                                @endphp
                                <tr>
                                    <td>{{ $users->firstItem() + $idx }}</td>
                                    <td class="fw-semibold text-dark">{{ $u->name }}</td>
                                    <td>{{ $u->nik ?: '-' }}</td>
                                    <td>{{ $roleLabel }}</td>
                                    <td>
                                        @if($effectiveCount > 0)
                                            <button type="button" class="btn btn-sm btn-info-subtle text-info border border-info-subtle btnSetUserPerm"
                                                data-id="{{ $u->id }}">
                                                <i class="ri-eye-line me-1"></i> Lihat ({{ $effectiveCount }})
                                            </button>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Nothing</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary btnSetUserPerm" data-id="{{ $u->id }}">
                                            <i class="ri-pencil-line me-1"></i> Set Permission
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

{{-- Modal Set User Permission (WPM Style) --}}
<div class="modal fade" id="modalUserPermission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUserPermTitle">Set Permission untuk User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 small mb-2">
                    <i class="ri-information-line me-1"></i>
                    Izin bertanda <strong>(dari Role)</strong> otomatis aktif dari jabatan user. Centang tambahan di bawah berlaku khusus untuk user ini.
                </div>
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control form-control-sm" id="searchUserPerm" placeholder="Cari nama permission...">
                    <button type="button" class="btn btn-sm btn-outline-success text-nowrap" id="btnUserCheckAll">Check All</button>
                    <button type="button" class="btn btn-sm btn-outline-danger text-nowrap" id="btnUserUncheckAll">Uncheck All</button>
                </div>
                <input type="hidden" id="activePermUserId">

                @foreach($groupedPermissions as $section => $perms)
                    <div class="border rounded p-2 mb-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-2">
                            <span class="fw-bold text-primary small text-uppercase">{{ $section }}</span>
                            <span class="badge bg-primary-subtle text-primary">{{ $perms->count() }} PERMS</span>
                        </div>
                        <div class="row g-2">
                            @foreach($perms as $perm)
                                <div class="col-md-4 user-perm-item" data-search="{{ strtolower($perm->name . ' ' . $perm->description) }}">
                                    <div class="form-check">
                                        <input class="form-check-input user-perm-chk" type="checkbox" value="{{ $perm->id }}" id="uperm_{{ $perm->id }}">
                                        <label class="form-check-label small" for="uperm_{{ $perm->id }}">
                                            <strong class="d-block text-dark">{{ $perm->name }}</strong>
                                            <span class="text-muted" style="font-size:11px;">{{ $perm->description }}</span>
                                            <span class="badge bg-light text-primary border d-none role-origin-badge" style="font-size:9px;">dari Role</span>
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
                <button type="button" class="btn btn-primary" id="btnSaveUserPerms">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    const modal = new bootstrap.Modal(document.getElementById('modalUserPermission'));

    $(document).on('click', '.btnSetUserPerm', function() {
        const userId = $(this).data('id');
        $.get(`{{ url('/admin/users') }}/${userId}/permissions`)
            .done(function(res) {
                $('#activePermUserId').val(userId);
                $('#modalUserPermTitle').text(`Set Permission untuk: ${res.user_name} (${res.user_role_label})`);
                $('.user-perm-chk').prop('checked', false).prop('disabled', false);
                $('.role-origin-badge').addClass('d-none');

                (res.role_perm_ids || []).forEach(function(pId) {
                    const $chk = $(`#uperm_${pId}`);
                    $chk.prop('checked', true);
                    $chk.closest('.form-check').find('.role-origin-badge').removeClass('d-none');
                });
                (res.direct_perm_ids || []).forEach(function(pId) {
                    $(`#uperm_${pId}`).prop('checked', true);
                });

                $('#searchUserPerm').val('').trigger('input');
                modal.show();
            })
            .fail(() => Swal.fire('Error', 'Gagal memuat permission user.', 'error'));
    });

    $('#btnUserCheckAll').on('click', () => $('.user-perm-item:visible .user-perm-chk').prop('checked', true));
    $('#btnUserUncheckAll').on('click', () => $('.user-perm-item:visible .user-perm-chk').prop('checked', false));

    $('#searchUserPerm').on('input', function() {
        const q = ($(this).val() || '').toLowerCase();
        $('.user-perm-item').each(function() {
            $(this).toggle($(this).data('search').includes(q));
        });
    });

    $('#btnSaveUserPerms').on('click', function() {
        const userId = $('#activePermUserId').val();
        const directIds = $('.user-perm-chk:checked').filter(function() {
            return $(this).closest('.form-check').find('.role-origin-badge').hasClass('d-none');
        }).map((_, el) => $(el).val()).get();

        $.post(`{{ url('/admin/users') }}/${userId}/permissions`, { permission_ids: directIds })
            .done(function(res) {
                modal.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(() => Swal.fire('Error', 'Gagal menyimpan permission user.', 'error'));
    });
});
</script>
@endsection
