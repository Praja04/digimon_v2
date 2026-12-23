<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RbacRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 15 Roles sesuai sheet "List Hak Akses"
        $rolesData = [
            ['name' => 'Head of Dept', 'legacy_role_id' => 0, 'description' => 'Head Of Departement (Akses Penuh)'],
            ['name' => 'Supervisor RMPM', 'legacy_role_id' => 1, 'description' => 'Supervisor RMPM (Mba Hesti)'],
            ['name' => 'Supervisor', 'legacy_role_id' => 1, 'description' => 'Supervisor Proses/Lab/Retail (Mba Fina)'],
            ['name' => 'Foreman Proses', 'legacy_role_id' => 2, 'description' => 'Foreman Area Proses Masak'],
            ['name' => 'Foreman Lab', 'legacy_role_id' => 2, 'description' => 'Foreman Laboratorium'],
            ['name' => 'Foreman RM', 'legacy_role_id' => 2, 'description' => 'Foreman Raw Material'],
            ['name' => 'Foreman Field RM', 'legacy_role_id' => 6, 'description' => 'Foreman Field Raw Material'],
            ['name' => 'Foreman PM', 'legacy_role_id' => 2, 'description' => 'Foreman Packaging Material'],
            ['name' => 'Foreman Retail', 'legacy_role_id' => 2, 'description' => 'Foreman Retail'],
            ['name' => 'Analis Kimia', 'legacy_role_id' => 3, 'description' => 'Analis Kimia Lab'],
            ['name' => 'Analis Mikro', 'legacy_role_id' => 4, 'description' => 'Analis Mikrobiologi Lab'],
            ['name' => 'Field Proses', 'legacy_role_id' => 6, 'description' => 'QC Field Area Proses'],
            ['name' => 'Field PM', 'legacy_role_id' => 6, 'description' => 'QC Field Packaging Material'],
            ['name' => 'Field Retail', 'legacy_role_id' => 6, 'description' => 'QC Field Retail'],
            ['name' => 'Operator', 'legacy_role_id' => 7, 'description' => 'Operator Produksi'],
        ];

        $roleMap = [];
        foreach ($rolesData as $r) {
            $role = RbacRole::updateOrCreate(
                ['slug' => Str::slug($r['name'])],
                [
                    'name' => $r['name'],
                    'legacy_role_id' => $r['legacy_role_id'],
                    'description' => $r['description'],
                ]
            );
            $roleMap[$r['name']] = $role;
        }

        // 2. Permissions sesuai sheet "List Aktivitas" (nama slug lowercase-with-dash seperti WPM)
        $permissionsData = [
            // RM
            ['name' => 'rm-incoming-input', 'section' => 'RM', 'description' => 'Input Data Incoming RM (konek dengan data VMS)'],
            ['name' => 'rm-sampling-input', 'section' => 'RM', 'description' => 'Input & Update data sampling (mobil, dokumen, kemasan, fisik RM)'],
            ['name' => 'rm-sampling-konfirmasi-jam', 'section' => 'RM', 'description' => 'Konfirmasi jam selesai sampling ke-1 & ke-2'],
            ['name' => 'rm-sampling-gross-weight', 'section' => 'RM', 'description' => 'Input & simpan draft data gross weight RM'],
            ['name' => 'rm-analisis-input', 'section' => 'RM', 'description' => 'Input, simpan draft, simpan final data analisis RM'],
            ['name' => 'rm-analisis-disposisi-field', 'section' => 'RM', 'description' => 'Disposisi Foreman Field RM (Kecuali Gula Kelapa & Gula Tebu)'],
            ['name' => 'rm-analisis-disposisi-foreman', 'section' => 'RM', 'description' => 'Disposisi Foreman RM (Kecuali Gula Kelapa & Gula Tebu)'],
            ['name' => 'rm-analisis-konfirmasi-jam', 'section' => 'RM', 'description' => 'Konfirmasi jam selesai analisis RM'],
            ['name' => 'rm-analisis-disposisi-spv', 'section' => 'RM', 'description' => 'Disposisi SPV RMPM (termasuk Gula Kelapa & Gula Tebu)'],
            ['name' => 'rm-analisis-cetak-kode', 'section' => 'RM', 'description' => 'Akses Cetak Kode Sampel RM'],
            ['name' => 'rm-analisis-export', 'section' => 'RM', 'description' => 'Edit Standar BPS, download, dan cetak laporan RM'],
            ['name' => 'rm-master-edit', 'section' => 'RM', 'description' => 'Edit semua data RM (incoming, sampling, hasil analisis, disposisi)'],
            ['name' => 'rm-masterdata', 'section' => 'RM', 'description' => 'Manajemen Masterdata RM (tambah, hapus, edit data & status)'],

            // PM
            ['name' => 'pm-incoming-input', 'section' => 'PM', 'description' => 'Input, edit, hapus data incoming PM'],
            ['name' => 'pm-inner-outer-sampling', 'section' => 'PM', 'description' => 'Input & Update data sampling PM Inner/Outer'],
            ['name' => 'pm-inner-outer-input', 'section' => 'PM', 'description' => 'Input, simpan draft, final pemeriksaan PM Inner/Outer'],
            ['name' => 'pm-inner-outer-export', 'section' => 'PM', 'description' => 'Download & cetak laporan PM Inner/Outer'],
            ['name' => 'pm-karton-sampling', 'section' => 'PM', 'description' => 'Input & Update data sampling PM Karton'],
            ['name' => 'pm-karton-bct', 'section' => 'PM', 'description' => 'Input, simpan draft, final pemeriksaan BCT PM Karton'],
            ['name' => 'pm-karton-berat', 'section' => 'PM', 'description' => 'Input, simpan draft, final pemeriksaan Berat PM Karton'],
            ['name' => 'pm-karton-fisik', 'section' => 'PM', 'description' => 'Input, simpan draft, final pemeriksaan Kondisi Fisik PM Karton'],
            ['name' => 'pm-karton-export', 'section' => 'PM', 'description' => 'Download & cetak laporan PM Karton'],
            ['name' => 'pm-pouch-sampling', 'section' => 'PM', 'description' => 'Input & Update data sampling PM Pouch'],
            ['name' => 'pm-pouch-input', 'section' => 'PM', 'description' => 'Input, simpan draft, final pemeriksaan PM Pouch'],
            ['name' => 'pm-pouch-export', 'section' => 'PM', 'description' => 'Download & cetak laporan PM Pouch'],
            ['name' => 'pm-master-edit', 'section' => 'PM', 'description' => 'Edit semua data PM (incoming, sampling, hasil analisis, disposisi)'],
            ['name' => 'pm-masterdata', 'section' => 'PM', 'description' => 'Manajemen Masterdata PM (tambah, hapus, edit data & status)'],

            // Lab
            ['name' => 'lab-scan-kode', 'section' => 'Lab', 'description' => 'Akses menu scan kode (barcode/QR) sampel'],
            ['name' => 'lab-pelarutan-1-detail', 'section' => 'Lab', 'description' => 'Lihat detail proses & formulasi Pelarutan 1'],
            ['name' => 'lab-pelarutan-1-input', 'section' => 'Lab', 'description' => 'Input hasil analisis, status, qty adjustment & catatan Pelarutan 1'],
            ['name' => 'lab-pelarutan-1-disposisi', 'section' => 'Lab', 'description' => 'Edit hasil & input disposisi Pelarutan 1'],
            ['name' => 'lab-pelarutan-2-detail', 'section' => 'Lab', 'description' => 'Lihat detail proses & formulasi Pelarutan 2'],
            ['name' => 'lab-pelarutan-2-input', 'section' => 'Lab', 'description' => 'Input hasil analisis, status, qty adjustment & catatan Pelarutan 2'],
            ['name' => 'lab-pelarutan-2-disposisi', 'section' => 'Lab', 'description' => 'Edit hasil & input disposisi Pelarutan 2'],
            ['name' => 'lab-pelarutan-laporan', 'section' => 'Lab', 'description' => 'Export & tracing laporan Pelarutan'],
            ['name' => 'lab-blending-awal-detail', 'section' => 'Lab', 'description' => 'Lihat detail proses & formulasi Blending Awal'],
            ['name' => 'lab-blending-awal-input', 'section' => 'Lab', 'description' => 'Input hasil analisis, status, qty adjustment & catatan Blending Awal'],
            ['name' => 'lab-blending-awal-disposisi', 'section' => 'Lab', 'description' => 'Edit hasil & input disposisi Blending Awal'],
            ['name' => 'lab-blending-adj-detail', 'section' => 'Lab', 'description' => 'Lihat detail proses Blending After Adjust'],
            ['name' => 'lab-blending-adj-input', 'section' => 'Lab', 'description' => 'Input hasil analisis mikro Blending After Adjust'],
            ['name' => 'lab-blending-adj-disposisi', 'section' => 'Lab', 'description' => 'Edit hasil & input disposisi Blending After Adjust'],
            ['name' => 'lab-blending-laporan', 'section' => 'Lab', 'description' => 'Export & tracing laporan Blending'],
            ['name' => 'lab-pasteurisasi-detail', 'section' => 'Lab', 'description' => 'Lihat detail Turun Blending, After Cooling & Monitoring Storage'],
            ['name' => 'lab-pasteurisasi-input', 'section' => 'Lab', 'description' => 'Input hasil analisis Pasteurisasi & Storage'],
            ['name' => 'lab-pasteurisasi-disposisi', 'section' => 'Lab', 'description' => 'Edit hasil & input disposisi Pasteurisasi & Storage'],
            ['name' => 'lab-pasteurisasi-laporan', 'section' => 'Lab', 'description' => 'Export & tracing laporan Pasteurisasi & Storage'],

            // Proses & Field
            ['name' => 'proses-blending-adj-cetak', 'section' => 'Proses', 'description' => 'Mencetak kode sampel mikro Blending After Adjust'],
            ['name' => 'proses-monitoring-storage-input', 'section' => 'Proses', 'description' => 'Input informasi sampel monitoring storage'],
            ['name' => 'proses-monitoring-storage-cetak', 'section' => 'Proses', 'description' => 'Cetak kode sampel monitoring storage'],
            ['name' => 'proses-storage-before-use-input', 'section' => 'Proses', 'description' => 'Tambah data monitoring storage before use'],
            ['name' => 'proses-scan-kempu', 'section' => 'Proses', 'description' => 'Scan barcode & monitoring kempu'],

            // Dashboard (sesuai list terbaru)
            ['name' => 'dashboard-masak', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Proses Masak (Proses Masak, Keseluruhan, Pelarutan, Blending, Turun Blending, Pasteurisasi)'],
            ['name' => 'dashboard-storage', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Monitoring Storage (Storage, Storage Mikro, On Going Mikro)'],
            ['name' => 'dashboard-retail', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Filling Retail (Press Test, Timbangan Retail, BDKT, Analisa Abnormal, Ranking Mesin)'],
            ['name' => 'dashboard-shelf-life', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Shelf Life'],
            ['name' => 'dashboard-rm', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Raw Material (RM)'],
            ['name' => 'dashboard-pm', 'section' => 'Dashboard', 'description' => 'Melihat dashboard Packaging Material (PM)'],
            ['name' => 'master-pengguna', 'section' => 'Master Data', 'description' => 'Manajemen data pengguna (Tambah & Edit)'],
            ['name' => 'master-permissions', 'section' => 'Master Data', 'description' => 'Manajemen Permissions, Roles, dan Hak Akses User'],
            ['name' => 'master-warna', 'section' => 'Master Data', 'description' => 'Manajemen Master Data Warna'],
        ];

        // Hapus permission dashboard lama yang sudah diganti oleh 6 permission baru
        Permission::whereIn('name', ['rm-dashboard', 'pm-dashboard', 'dashboard-proses-masak', 'dashboard-retail-fg'])->delete();

        $permMap = [];
        foreach ($permissionsData as $p) {
            $perm = Permission::updateOrCreate(
                ['name' => $p['name']],
                ['section' => $p['section'], 'description' => $p['description']]
            );
            $permMap[$p['name']] = $perm->id;
        }

        // 3. Matriks Role -> Permissions sesuai "List Otorisasi"
        $allPermIds = array_values($permMap);
        $ids = fn(array $names) => array_values(array_filter(array_map(fn($n) => $permMap[$n] ?? null, $names)));

        $rolePermissions = [
            'Head of Dept' => $allPermIds,
            'Supervisor RMPM' => $ids([
                'rm-incoming-input', 'rm-sampling-input', 'rm-sampling-konfirmasi-jam', 'rm-sampling-gross-weight',
                'rm-analisis-input', 'rm-analisis-disposisi-spv', 'rm-analisis-konfirmasi-jam', 'rm-analisis-cetak-kode',
                'rm-analisis-export', 'rm-master-edit', 'rm-masterdata', 'dashboard-rm',
                'pm-incoming-input', 'pm-inner-outer-sampling', 'pm-inner-outer-input', 'pm-inner-outer-export',
                'pm-karton-sampling', 'pm-karton-bct', 'pm-karton-berat', 'pm-karton-fisik', 'pm-karton-export',
                'pm-pouch-sampling', 'pm-pouch-input', 'pm-pouch-export', 'pm-master-edit', 'pm-masterdata', 'dashboard-pm',
                'master-pengguna', 'master-permissions',
            ]),
            'Supervisor' => $ids([
                'dashboard-masak', 'dashboard-storage', 'dashboard-retail', 'dashboard-shelf-life',
                'lab-scan-kode', 'lab-pelarutan-1-detail', 'lab-pelarutan-1-input', 'lab-pelarutan-1-disposisi',
                'lab-pelarutan-2-detail', 'lab-pelarutan-2-input', 'lab-pelarutan-2-disposisi', 'lab-pelarutan-laporan',
                'lab-blending-awal-detail', 'lab-blending-awal-input', 'lab-blending-awal-disposisi',
                'lab-blending-adj-detail', 'lab-blending-adj-disposisi', 'lab-blending-laporan',
                'lab-pasteurisasi-detail', 'lab-pasteurisasi-input', 'lab-pasteurisasi-disposisi', 'lab-pasteurisasi-laporan',
                'proses-scan-kempu', 'master-pengguna', 'master-permissions', 'master-warna',
            ]),
            'Foreman RM' => $ids([
                'rm-analisis-input', 'rm-analisis-disposisi-foreman', 'rm-analisis-konfirmasi-jam',
                'rm-analisis-cetak-kode', 'rm-analisis-export', 'rm-masterdata', 'dashboard-rm',
            ]),
            'Foreman Field RM' => $ids([
                'rm-incoming-input', 'rm-sampling-input', 'rm-sampling-konfirmasi-jam', 'rm-sampling-gross-weight',
                'rm-analisis-disposisi-field', 'rm-analisis-cetak-kode', 'rm-analisis-export', 'rm-masterdata', 'dashboard-rm',
            ]),
            'Foreman PM' => $ids([
                'pm-incoming-input', 'pm-inner-outer-sampling', 'pm-inner-outer-input', 'pm-inner-outer-export',
                'pm-karton-sampling', 'pm-karton-bct', 'pm-karton-berat', 'pm-karton-fisik', 'pm-karton-export',
                'pm-pouch-sampling', 'pm-pouch-input', 'pm-pouch-export', 'pm-masterdata', 'dashboard-pm', 'proses-scan-kempu',
            ]),
            'Field PM' => $ids([
                'pm-incoming-input', 'pm-inner-outer-sampling', 'pm-inner-outer-input',
                'pm-karton-sampling', 'pm-karton-bct', 'pm-karton-berat', 'pm-karton-fisik',
                'pm-pouch-sampling', 'pm-pouch-input', 'proses-scan-kempu',
            ]),
            'Foreman Proses' => $ids([
                'dashboard-masak', 'dashboard-storage', 'lab-pelarutan-1-detail', 'lab-pelarutan-1-input', 'lab-pelarutan-2-detail', 'lab-pelarutan-2-input',
                'lab-pelarutan-laporan', 'lab-blending-awal-detail', 'lab-blending-awal-input', 'lab-blending-laporan',
                'lab-pasteurisasi-detail', 'lab-pasteurisasi-input', 'lab-pasteurisasi-laporan',
                'proses-monitoring-storage-input', 'proses-monitoring-storage-cetak', 'proses-scan-kempu',
            ]),
            'Foreman Lab' => $ids([
                'dashboard-masak', 'dashboard-storage', 'lab-scan-kode',
                'lab-pelarutan-1-detail', 'lab-pelarutan-1-input', 'lab-pelarutan-1-disposisi',
                'lab-pelarutan-2-detail', 'lab-pelarutan-2-input', 'lab-pelarutan-2-disposisi', 'lab-pelarutan-laporan',
                'lab-blending-awal-detail', 'lab-blending-awal-input', 'lab-blending-awal-disposisi',
                'lab-blending-adj-detail', 'lab-blending-adj-input', 'lab-blending-adj-disposisi', 'lab-blending-laporan',
                'lab-pasteurisasi-detail', 'lab-pasteurisasi-input', 'lab-pasteurisasi-disposisi', 'lab-pasteurisasi-laporan',
                'master-warna',
            ]),
            'Foreman Retail' => $ids(['dashboard-masak', 'dashboard-storage', 'dashboard-retail']),
            'Analis Kimia' => $ids([
                'lab-scan-kode', 'lab-pelarutan-1-detail', 'lab-pelarutan-1-input',
                'lab-pelarutan-2-detail', 'lab-pelarutan-2-input', 'lab-blending-awal-detail', 'lab-blending-awal-input',
                'lab-pasteurisasi-detail', 'lab-pasteurisasi-input', 'proses-storage-before-use-input',
            ]),
            'Analis Mikro' => $ids(['lab-scan-kode', 'lab-blending-adj-detail', 'lab-blending-adj-input', 'lab-pasteurisasi-detail']),
            'Field Proses' => $ids(['proses-blending-adj-cetak', 'proses-monitoring-storage-input', 'proses-monitoring-storage-cetak', 'proses-storage-before-use-input', 'proses-scan-kempu']),
            'Field Retail' => $ids(['dashboard-retail']),
            'Operator' => $ids([]),
        ];

        foreach ($rolePermissions as $roleName => $pIds) {
            if (isset($roleMap[$roleName])) {
                $roleMap[$roleName]->permissions()->syncWithoutDetaching($pIds);
            }
        }

        // 4. Sinkronkan user yang sudah ada ke rbac_user_role berdasarkan role & bagian/nama
        foreach (User::all() as $user) {
            if ($user->rbacRoles()->exists()) {
                continue;
            }
            $targetRoleName = $this->inferRbacRoleName($user);
            if ($targetRoleName && isset($roleMap[$targetRoleName])) {
                $user->rbacRoles()->attach($roleMap[$targetRoleName]->id);
            }
        }
    }

    private function inferRbacRoleName(User $user): ?string
    {
        $role = strtolower(trim((string) ($user->role ?? '')));
        $bagian = strtolower(trim((string) ($user->bagian ?? '')));
        $name = strtolower(trim((string) ($user->name ?? '')));
        $email = strtolower(trim((string) ($user->email ?? '')));
        $ctx = "{$bagian} {$name} {$email}";

        if ($role === 'head of dapartement') return 'Head of Dept';
        if ($role === 'supervisor') {
            return preg_match('/\b(rm|pm|rmpm|hesti)\b/i', $ctx) ? 'Supervisor RMPM' : 'Supervisor';
        }
        if ($role === 'foreman') {
            if (str_contains($ctx, 'field') && str_contains($ctx, 'rm')) return 'Foreman Field RM';
            if (preg_match('/\brm\b/i', $ctx)) return 'Foreman RM';
            if (preg_match('/\bpm\b|locita/i', $ctx)) return 'Foreman PM';
            if (str_contains($ctx, 'retail')) return 'Foreman Retail';
            if (str_contains($ctx, 'lab')) return 'Foreman Lab';
            return 'Foreman Proses';
        }
        if ($role === 'analis kimia') return 'Analis Kimia';
        if ($role === 'analis mikro') return 'Analis Mikro';
        if ($role === 'analis rm') return 'Foreman RM';
        if ($role === 'analis field') {
            if (preg_match('/\brm\b/i', $ctx)) return 'Foreman Field RM';
            if (preg_match('/\bpm\b/i', $ctx)) return 'Field PM';
            if (str_contains($ctx, 'retail')) return 'Field Retail';
            return 'Field Proses';
        }
        return 'Operator';
    }
}
