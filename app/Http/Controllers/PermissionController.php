<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\RbacRole;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    public function permissionsIndex(Request $request)
    {
        $query = Permission::query()->orderBy('section')->orderBy('name');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('section', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('section') && $request->section !== 'all') {
            $query->where('section', $request->section);
        }

        $perPage = (int) $request->input('per_page', 15);
        if (!in_array($perPage, [15, 30, 50, 100], true)) {
            $perPage = 15;
        }

        $permissions = $query->paginate($perPage)->withQueryString();
        $sections = Permission::select('section')->distinct()->orderBy('section')->pluck('section');
        $totalCount = Permission::count();

        return view('app.admin.permissions.index', compact('permissions', 'sections', 'totalCount', 'perPage'));
    }

    public function storePermission(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $slugName = Str::slug(trim((string) $request->input('name')), '-');
        $request->merge(['name' => $slugName]);

        $validated = $request->validate([
            'name'        => 'required|string|max:120|unique:permissions,name,' . ($id ?: 'NULL'),
            'section'     => 'required|string|max:80',
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama permission wajib diisi.',
            'name.unique'   => 'Nama permission sudah terdaftar.',
            'section.required' => 'Section wajib dipilih/diisi.',
        ]);

        $perm = Permission::updateOrCreate(['id' => $id], $validated);

        return response()->json([
            'status'  => true,
            'message' => $id ? 'Permission berhasil diperbarui.' : 'Permission baru berhasil ditambahkan.',
            'data'    => $perm,
        ]);
    }

    public function destroyPermission($id): JsonResponse
    {
        Permission::findOrFail($id)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Permission berhasil dihapus.',
        ]);
    }

    public function rolesIndex()
    {
        $roles = RbacRole::withCount(['permissions', 'users'])->with('permissions:id,name')->orderBy('id')->get();
        $groupedPermissions = Permission::orderBy('section')->orderBy('name')->get()->groupBy('section');

        return view('app.admin.permissions.roles', compact('roles', 'groupedPermissions'));
    }

    public function storeRole(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $name = trim((string) $request->input('name'));
        $request->merge(['slug' => Str::slug($name)]);

        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:rbac_roles,name,' . ($id ?: 'NULL'),
            'slug'        => 'required|string|max:100|unique:rbac_roles,slug,' . ($id ?: 'NULL'),
            'description' => 'nullable|string|max:255',
        ]);

        $role = RbacRole::updateOrCreate(['id' => $id], $validated);

        return response()->json([
            'status'  => true,
            'message' => $id ? 'Role berhasil diperbarui.' : 'Role baru berhasil ditambahkan.',
            'data'    => $role,
        ]);
    }

    public function destroyRole($id): JsonResponse
    {
        RbacRole::findOrFail($id)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Role berhasil dihapus.',
        ]);
    }

    public function syncRolePermissions(Request $request, $id): JsonResponse
    {
        $role = RbacRole::findOrFail($id);
        $permissionIds = array_filter((array) $request->input('permission_ids', []));
        $role->permissions()->sync($permissionIds);

        return response()->json([
            'status'  => true,
            'message' => "Permission untuk role {$role->name} berhasil diperbarui.",
        ]);
    }

    public function userPermissionsIndex(Request $request)
    {
        $query = User::with(['rbacRoles.permissions', 'directPermissions'])->orderBy('name');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('nik', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $groupedPermissions = Permission::orderBy('section')->orderBy('name')->get()->groupBy('section');

        return view('app.admin.permissions.user-permissions', compact('users', 'groupedPermissions'));
    }

    public function getUserPermissions($id): JsonResponse
    {
        $user = User::with(['rbacRoles.permissions', 'directPermissions'])->findOrFail($id);

        $rolePermIds = $user->rbacRoles->flatMap(fn($r) => $r->permissions->pluck('id'))->unique()->values()->all();
        $grantedDirectIds = $user->directPermissions
            ->filter(fn($p) => !($p->pivot->is_revoked ?? false))
            ->pluck('id')
            ->values()
            ->all();
        $revokedDirectIds = $user->directPermissions
            ->filter(fn($p) => (bool) ($p->pivot->is_revoked ?? false))
            ->pluck('id')
            ->values()
            ->all();

        $effectiveIds = array_values(array_diff(
            array_unique(array_merge($rolePermIds, $grantedDirectIds)),
            $revokedDirectIds
        ));

        return response()->json([
            'status'           => true,
            'user_name'        => $user->name,
            'user_role_label'  => $user->rbacRoles->pluck('name')->implode(', ') ?: $user->role,
            'role_perm_ids'    => $rolePermIds,
            'direct_perm_ids'  => $grantedDirectIds,
            'revoked_perm_ids' => $revokedDirectIds,
            'effective_ids'    => $effectiveIds,
        ]);
    }

    public function syncUserPermissions(Request $request, $id): JsonResponse
    {
        $user = User::with('rbacRoles.permissions')->findOrFail($id);
        $checkedIds = array_values(array_unique(array_map('intval', array_filter((array) $request->input('permission_ids', [])))));
        $rolePermIds = $user->rbacRoles->flatMap(fn($r) => $r->permissions->pluck('id'))->map(fn($v) => (int) $v)->unique()->values()->all();

        $syncPayload = [];
        foreach ($checkedIds as $pid) {
            if (!in_array($pid, $rolePermIds, true)) {
                $syncPayload[$pid] = ['is_revoked' => false];
            }
        }
        foreach ($rolePermIds as $rpid) {
            if (!in_array($rpid, $checkedIds, true)) {
                $syncPayload[$rpid] = ['is_revoked' => true];
            }
        }

        $user->directPermissions()->sync($syncPayload);

        return response()->json([
            'status'  => true,
            'message' => "Permission khusus untuk {$user->name} berhasil disimpan.",
        ]);
    }

    public function userRolesIndex(Request $request)
    {
        $query = User::with('rbacRoles')->orderBy('name');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('nik', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $roles = RbacRole::orderBy('id')->get();

        return view('app.admin.permissions.user-roles', compact('users', 'roles'));
    }

    public function syncUserRoles(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $roleIds = array_filter((array) $request->input('role_ids', []));
        $user->rbacRoles()->sync($roleIds);

        return response()->json([
            'status'  => true,
            'message' => "Role untuk {$user->name} berhasil diperbarui.",
        ]);
    }
}
