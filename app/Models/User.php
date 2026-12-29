<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Notification;
use App\Models\BlendingAwal;
use App\Models\MonitoringTurunBlending;
use App\Models\MonitoringPasteurisasi;
use App\Models\MonitoringStorageKimia;
use App\Models\MonitoringStorageMikro;
use App\Models\KonfirmasiMonitoringStorageMikro;
use App\Models\BlendingAfterAdjustMikro;
use App\Models\KonfirmasiBlendingAfterAdjustMikro;
use App\Models\MonitoringDailyTank;
use App\Models\AnalisaLongTerm;
use App\Models\TransaksiAnalisaRM;
use App\Models\KonfirmasiKedatangan;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nik',
        'departemen',
        'bagian',
        'email',
        'password',
        'role',
        'is_active',
        'image',
        'signature',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    protected function role(): Attribute
    {
        return new Attribute(
            get: fn($value) => ["Head Of Dapartement", "Supervisor", "Foreman", "Analis Kimia", "Analis Mikro", "Analis RM", "Analis Field", "Operator", "Helper"][$value] ?? $value,
        );
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function pelarutan1()
    {
        return $this->hasMany(Pelarutan1::class, 'created_by');
    }

    public function pelarutan2()
    {
        return $this->hasMany(Pelarutan2::class, 'created_by');
    }

    public function blendingAwal()
    {
        return $this->hasMany(BlendingAwal::class, 'created_by');
    }

    public function monitoringTurunBlending()
    {
        return $this->hasMany(MonitoringTurunBlending::class, 'created_by');
    }

    public function monitoringPasteurisasi()
    {
        return $this->hasMany(MonitoringPasteurisasi::class, 'created_by');
    }

    public function monitoringStorageKimia()
    {
        return $this->hasMany(MonitoringStorageKimia::class, 'created_by');
    }

    public function monitoringStorageMikro()
    {
        return $this->hasMany(MonitoringStorageMikro::class, 'created_by');
    }

    public function blendingAfterAdjustMikro()
    {
        return $this->hasMany(BlendingAfterAdjustMikro::class, 'created_by');
    }

    public function monitoringDailyTankMikro()
    {
        return $this->hasMany(MonitoringDailyTank::class, 'qc_analisa');
    }

    public function monitoringDailyTankField()
    {
        return $this->hasMany(MonitoringDailyTank::class, 'qc_field');
    }

    public function analisaSampel()
    {
        return $this->hasMany(TransaksiAnalisaRM::class, 'created_by');
    }

    public function analisaGaramGula()
    {
        return $this->hasMany(TransaksiAnalisaRM::class, 'created_by');
    }

    public function analisaLongTerm()
    {
        return $this->hasMany(AnalisaLongTerm::class, 'created_by');
    }

    public function analisaShortTerm()
    {
        return $this->hasMany(TransaksiAnalisaRM::class, 'created_by');
    }

    public function analisaBahanKering()
    {
        return $this->hasMany(TransaksiAnalisaRM::class, 'created_by');
    }

    public function analisaBahanCair()
    {
        return $this->hasMany(TransaksiAnalisaRM::class, 'created_by');
    }

    public function konfirmasiKedatangan()
    {
        return $this->hasMany(KonfirmasiKedatangan::class, 'diterima_by');
    }

    public function dianalisaBy()
    {
        return $this->hasMany(KonfirmasiKedatangan::class, 'dianalisa_by');
    }

    public function qrScanLogs()
    {
        return $this->hasMany(QRScanLog::class, 'user_id');
    }

    public function rbacRoles()
    {
        return $this->belongsToMany(RbacRole::class, 'rbac_user_role', 'user_id', 'role_id');
    }

    public function directPermissions()
    {
        return $this->belongsToMany(Permission::class, 'rbac_user_permission', 'user_id', 'permission_id')
            ->withPivot('is_revoked');
    }

    /**
     * Gabungan semua nama permission dari Role + Direct User Permission (dikurangi yang di-revoke).
     *
     * @return \Illuminate\Support\Collection<int, string>
     */
    public function getAllPermissionNames()
    {
        $rolePerms = $this->rbacRoles()->with('permissions')->get()
            ->flatMap(fn(RbacRole $role) => $role->permissions->pluck('name'));

        $directRows = $this->directPermissions()->get();
        $grantedPerms = $directRows->filter(fn($p) => !($p->pivot->is_revoked ?? false))->pluck('name');
        $revokedPerms = $directRows->filter(fn($p) => (bool) ($p->pivot->is_revoked ?? false))->pluck('name')->all();

        return $rolePerms
            ->merge($grantedPerms)
            ->unique()
            ->reject(fn($name) => in_array($name, $revokedPerms, true))
            ->values();
    }

    public function hasPermission(string $permissionName): bool
    {
        if (strtolower(trim((string) $this->role)) === 'head of dapartement') {
            return true;
        }

        // Cache per-request di instance model agar tidak query berulang di Blade/Loop
        if (!isset($this->cachedPermissionNames)) {
            try {
                if (!\Illuminate\Support\Facades\Schema::hasTable('permissions')) {
                    return true;
                }
                $this->cachedPermissionNames = $this->getAllPermissionNames()->all();
            } catch (\Throwable $e) {
                return true;
            }
        }

        return in_array($permissionName, $this->cachedPermissionNames, true);
    }

    public function hasAnyPermission(array $permissionNames): bool
    {
        foreach ($permissionNames as $perm) {
            if ($this->hasPermission($perm)) {
                return true;
            }
        }

        return false;
    }

    public function userSignature()
    {
        return $this->hasOne(UserSignature::class, 'user_id');
    }

    public function getSignaturePath(): ?string
    {
        return $this->userSignature?->signature_path ?: ($this->signature ?: null);
    }

    /**
     * Cek apakah user termasuk petugas QC Field RM (Analis Field atau Foreman Field RM).
     */
    public function isQcFieldRm(): bool
    {
        $roleNorm = strtolower(trim((string) ($this->role ?? '')));
        if (in_array($roleNorm, ['analis field', 'qc field'], true)) {
            return true;
        }

        $isSupervisor = in_array($roleNorm, ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept', 'dept head'], true);
        if ($isSupervisor) {
            return false;
        }

        $isFieldByIdentity = $roleNorm === 'foreman' && (
            str_contains(strtolower((string) ($this->name ?? '')), 'field')
            || str_contains(strtolower((string) ($this->bagian ?? '')), 'field')
        );

        if ($isFieldByIdentity) {
            return true;
        }

        return ($this->hasPermission('rm-sampling-konfirmasi-jam') || $this->hasPermission('rm-sampling-gross-weight'))
            && !$this->hasPermission('rm-analisis-input');
    }
}
