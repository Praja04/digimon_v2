<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsersRequest;
use App\Models\User;
use App\Models\UserSignature;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class UsersController extends Controller
{
    /**
     * Menampilkan halaman pengguna dan data untuk DataTables.
     */
    public function index(Request $request)
    {
        if ($request->ajax() && $request->boolean('cards')) {
            $users = User::query()
                ->where('id', '!=', auth()->id())
                ->orderBy('name', 'asc')
                ->get()
                ->map(function (User $user): array {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'nik' => $user->nik,
                        'email' => $user->email,
                        'role' => $user->role,
                        'departemen' => $user->departemen,
                        'bagian' => $user->bagian,
                        'is_active' => (bool) ($user->is_active ?? true),
                        'photo' => $this->getUserPhotoUrl($user),
                    ];
                });

            return response()->json(['data' => $users]);
        }

        if ($request->ajax()) {
            $users = User::query()
                ->where('id', '!=', auth()->id())
                ->orderBy('name', 'asc');

            return DataTables::of($users)
                ->addIndexColumn()
                ->editColumn('nik', function (User $user): string {
                    return $user->nik ? e($user->nik) : '-';
                })
                ->editColumn('departemen', function (User $user): string {
                    return $user->departemen ? e($user->departemen) : '-';
                })
                ->editColumn('bagian', function (User $user): string {
                    return $user->bagian ? e($user->bagian) : '-';
                })
                ->addColumn('status', function (User $user): string {
                    $isActive = (bool) ($user->is_active ?? true);
                    $cls = $isActive ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    $lbl = $isActive ? 'Aktif' : 'Tidak Aktif';
                    return '<button type="button" class="btn btn-sm badge ' . $cls . ' border-0 btn-toggle-user-status" data-id="' . $user->id . '" title="Klik untuk ubah status">' . $lbl . '</button>';
                })

                /*
                 * Kolom foto.
                 *
                 * 
                 * Jika foto tersedia, tampilkan file dari storage.
                 * Jika tidak tersedia, tampilkan avatar inisial otomatis.
                 */
                ->addColumn('photo', function (User $user): string {
                    $photoUrl = $this->getUserPhotoUrl($user);

                    return '
                        <img
                            src="' . e($photoUrl) . '"
                            alt="Foto ' . e($user->name) . '"
                            class="rounded-circle border"
                            width="42"
                            height="42"
                            style="
                                width: 42px;
                                height: 42px;
                                min-width: 42px;
                                object-fit: cover;
                                display: block;
                                margin: 0 auto;
                                background-color: #e9ecef;
                            "
                        >
                    ';
                })

                /*
                 * Tombol aksi.
                 */
                ->addColumn('action', function (User $user): string {
                    return '
                        <button
                            type="button"
                            class="btn btn-sm btn-warning me-1"
                            id="btnEdit"
                            data-id="' . $user->id . '"
                        >
                            <span class="mdi mdi-pencil"></span>
                            Edit
                        </button>

                        <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            id="btnDelete"
                            data-id="' . $user->id . '"
                        >
                            <span class="mdi mdi-trash-can"></span>
                            Hapus
                        </button>
                    ';
                })

                ->rawColumns([
                    'photo',
                    'status',
                    'action',
                ])

                ->make(true);
        }

        if (\App\Models\MasterDepartemen::count() === 0 && \App\Models\MasterJabatan::count() === 0) {
            (new \Database\Seeders\MasterOrganisasiSeeder())->run();
        }

        $rbacRoles = \App\Models\RbacRole::orderBy('id')->get();
        $jabatans = \App\Models\MasterJabatan::where('is_active', true)->orderBy('legacy_role_id')->orderBy('nama')->get();
        $departemens = \App\Models\MasterDepartemen::where('is_active', true)->orderBy('nama')->get();
        $bagians = \App\Models\MasterBagian::with('departemen')->where('is_active', true)->orderBy('nama')->get();

        $usersList = User::query()
            ->where('id', '!=', auth()->id())
            ->orderBy('name', 'asc')
            ->get()
            ->map(function (User $user): array {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'email' => $user->email,
                    'role' => $user->role,
                    'departemen' => $user->departemen,
                    'bagian' => $user->bagian,
                    'is_active' => (bool) ($user->is_active ?? true),
                    'photo' => $this->getUserPhotoUrl($user),
                ];
            });

        return view('app.users.index', compact('rbacRoles', 'jabatans', 'departemens', 'bagians', 'usersList'));
    }

    /**
     * Menyimpan pengguna baru atau memperbarui pengguna lama.
     */
    public function store(UsersRequest $request): JsonResponse
    {
        try {
            $isEdit = $request->filled('id');

            if ($isEdit) {
                $user = User::find($request->id);

                if (! $user) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Data pengguna tidak ditemukan.',
                    ], 404);
                }
            } else {
                $user = new User();
            }

            $user->name = trim($request->name);
            $user->nik = $request->filled('nik') ? trim($request->nik) : null;
            $user->departemen = $request->filled('departemen') ? trim($request->departemen) : null;
            $user->bagian = $request->filled('bagian') ? trim($request->bagian) : null;
            $user->email = trim($request->email);
            $user->role = $request->role;
            $user->is_active = $request->has('is_active')
                ? $request->boolean('is_active')
                : ($isEdit ? (bool) ($user->is_active ?? true) : true);

            /*
             * Pengguna baru wajib memiliki password.
             * Saat edit, password hanya diganti jika field diisi.
             */
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            /*
             * Simpan foto baru.
             *
             * Jika sebelumnya sudah ada foto, foto lama akan dihapus.
             */
            if ($request->hasFile('photo')) {
                if (
                    ! empty($user->photo)
                    && Storage::disk('public')->exists($user->photo)
                ) {
                    Storage::disk('public')->delete($user->photo);
                }

                $photo = $request->file('photo');

                $extension = strtolower(
                    $photo->getClientOriginalExtension()
                );

                $fileName = Str::uuid()->toString()
                    . '.'
                    . $extension;

                $user->photo = $photo->storeAs(
                    'users',
                    $fileName,
                    'public'
                );
            }

            $user->save();

            // Simpan atau hapus Tanda Tangan Digital (user_signatures)
            if ($request->boolean('clear_signature')) {
                $existingSig = UserSignature::where('user_id', $user->id)->first();
                $pathToDelete = $existingSig?->signature_path ?: $user->signature;
                if ($pathToDelete && Storage::disk('public')->exists($pathToDelete)) {
                    Storage::disk('public')->delete($pathToDelete);
                }
                UserSignature::where('user_id', $user->id)->delete();
                if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'signature')) {
                    $user->update(['signature' => null]);
                }
            } elseif ($request->filled('signature_data')) {
                $rawSig = (string) $request->input('signature_data');
                if (preg_match('/^data:image\/(png|jpeg|jpg);base64,/', $rawSig, $matches)) {
                    $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                    $base64 = substr($rawSig, strpos($rawSig, ',') + 1);
                    $binary = base64_decode($base64, true);

                    if ($binary !== false) {
                        $filename = 'signatures/ttd_user_' . $user->id . '.' . $ext;
                        Storage::disk('public')->put($filename, $binary);
                        UserSignature::updateOrCreate(
                            ['user_id' => $user->id],
                            ['signature_path' => $filename]
                        );
                        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'signature')) {
                            $user->update(['signature' => $filename]);
                        }
                    }
                }
            }

            // Otomatis konek ke Role Otorisasi (Users Roles) saat tambah/edit user
            if ($request->filled('rbac_role_id')) {
                $user->rbacRoles()->sync([(int) $request->rbac_role_id]);
            } else {
                $inferredSlug = $this->inferRbacSlugForUser($user);
                if ($inferredSlug) {
                    $rbacRole = \App\Models\RbacRole::where('slug', $inferredSlug)->first();
                    if ($rbacRole) {
                        $user->rbacRoles()->syncWithoutDetaching([$rbacRole->id]);
                    }
                }
            }

            return response()->json([
                'status' => 'success',

                'message' => $isEdit
                    ? 'Data pengguna berhasil diperbarui.'
                    : 'Data pengguna berhasil ditambahkan.',

                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'departemen' => $user->departemen,
                    'bagian' => $user->bagian,
                    'email' => $user->email,
                    'role' => $user->getRawOriginal('role'),
                    'is_active' => (bool) ($user->is_active ?? true),
                    'rbac_role_id' => $user->rbacRoles()->value('rbac_roles.id'),
                    'photo' => $this->getUserPhotoUrl($user),
                    'signature_url' => $user->getSignaturePath() ? asset('storage/' . $user->getSignaturePath()) : null,
                ],
            ], $isEdit ? 200 : 201);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan pengguna.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil data pengguna untuk modal edit.
     */
    public function edit(int $id): JsonResponse
    {
        try {
            $user = User::find($id);

            if (! $user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data pengguna tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'status' => 'success',

                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'nik' => $user->nik,
                    'departemen' => $user->departemen,
                    'bagian' => $user->bagian,
                    'email' => $user->email,
                    'role' => $user->getRawOriginal('role'),
                    'is_active' => (bool) ($user->is_active ?? true),
                    'rbac_role_id' => $user->rbacRoles()->value('rbac_roles.id'),
                    'photo' => $this->getUserPhotoUrl($user),
                    'signature_url' => $user->getSignaturePath() ? asset('storage/' . $user->getSignaturePath()) : null,
                ],
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat mengambil data pengguna.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle status aktif / nonaktif pengguna.
     */
    public function toggleStatus(int $id): JsonResponse
    {
        try {
            $user = User::find($id);
            if (! $user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data pengguna tidak ditemukan.',
                ], 404);
            }

            if ($user->id === auth()->id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun yang sedang digunakan tidak dapat dinonaktifkan.',
                ], 422);
            }

            $user->is_active = ! (bool) ($user->is_active ?? true);
            $user->save();

            return response()->json([
                'status' => 'success',
                'message' => $user->is_active
                    ? 'Akun pengguna berhasil diaktifkan.'
                    : 'Akun pengguna berhasil dinonaktifkan.',
                'is_active' => (bool) $user->is_active,
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah status pengguna.',
            ], 500);
        }
    }

    /**
     * Menghapus pengguna dan foto miliknya.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $user = User::find($id);

            if (! $user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data pengguna tidak ditemukan.',
                ], 404);
            }

            if ($user->id === auth()->id()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun yang sedang digunakan tidak dapat dihapus.',
                ], 422);
            }

            if (
                ! empty($user->photo)
                && Storage::disk('public')->exists($user->photo)
            ) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data pengguna berhasil dihapus.',
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghapus pengguna.',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghasilkan URL foto pengguna.
     *
     * Jika file foto tidak tersedia, gunakan avatar SVG dengan
     * inisial nama pengguna. Dengan begitu tidak ada broken image.
     */
    private function getUserPhotoUrl(User $user): string
    {
        if (
            ! empty($user->photo)
            && Storage::disk('public')->exists($user->photo)
        ) {
            return Storage::disk('public')->url($user->photo);
        }

        return $this->generateInitialAvatar($user->name);
    }

    /**
     * Membuat avatar inisial berbentuk SVG Data URI.
     *
     * Contoh:
     * Analis Field -> AF
     * Foreman      -> F
     */
    private function generateInitialAvatar(?string $name): string
    {
        $name = trim((string) $name);

        if ($name === '') {
            $initials = 'U';
        } else {
            $words = preg_split(
                '/\s+/',
                $name,
                -1,
                PREG_SPLIT_NO_EMPTY
            );

            $initials = '';

            foreach (array_slice($words, 0, 2) as $word) {
                $initials .= mb_strtoupper(
                    mb_substr($word, 0, 1)
                );
            }

            if ($initials === '') {
                $initials = 'U';
            }
        }

        $safeInitials = htmlspecialchars(
            $initials,
            ENT_QUOTES,
            'UTF-8'
        );

        $svg = '
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="100"
                height="100"
                viewBox="0 0 100 100"
            >
                <rect
                    width="100"
                    height="100"
                    rx="50"
                    fill="#405189"
                />

                <text
                    x="50"
                    y="53"
                    dominant-baseline="middle"
                    text-anchor="middle"
                    font-family="Arial, sans-serif"
                    font-size="34"
                    font-weight="700"
                    fill="#ffffff"
                >
                    ' . $safeInitials . '
                </text>
            </svg>
        ';

        return 'data:image/svg+xml;base64,'
            . base64_encode($svg);
    }

    private function inferRbacSlugForUser(User $user): ?string
    {
        $role = strtolower(trim((string) ($user->role ?? '')));
        $ctx = strtolower(trim(($user->bagian ?? '') . ' ' . ($user->name ?? '') . ' ' . ($user->email ?? '')));

        if ($role === 'head of dapartement') return 'head-of-dept';
        if ($role === 'supervisor') {
            return preg_match('/\b(rm|pm|rmpm|hesti)\b/i', $ctx) ? 'supervisor-rmpm' : 'supervisor';
        }
        if ($role === 'foreman') {
            if (str_contains($ctx, 'field') && str_contains($ctx, 'rm')) return 'foreman-field-rm';
            if (preg_match('/\brm\b/i', $ctx)) return 'foreman-rm';
            if (preg_match('/\bpm\b|locita/i', $ctx)) return 'foreman-pm';
            if (str_contains($ctx, 'retail')) return 'foreman-retail';
            if (str_contains($ctx, 'lab')) return 'foreman-lab';
            return 'foreman-proses';
        }
        if ($role === 'analis kimia') return 'analis-kimia';
        if ($role === 'analis mikro') return 'analis-mikro';
        if ($role === 'analis rm') return 'foreman-rm';
        if ($role === 'analis field') {
            if (preg_match('/\brm\b/i', $ctx)) return 'foreman-field-rm';
            if (preg_match('/\bpm\b/i', $ctx)) return 'field-pm';
            if (str_contains($ctx, 'retail')) return 'field-retail';
            return 'field-proses';
        }

        return 'operator';
    }
}