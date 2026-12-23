<?php

namespace App\Support;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class NotificationScope
{
    public const SUB_DEPT_PROSES = 'proses';
    public const SUB_DEPT_RM = 'rm';
    public const SUB_DEPT_PM = 'pm';

    public const ALL_SUB_DEPTS = [
        self::SUB_DEPT_PROSES,
        self::SUB_DEPT_RM,
        self::SUB_DEPT_PM,
    ];

    private static ?bool $hasColumnCache = null;

    public static function hasSubDeptColumn(): bool
    {
        if (self::$hasColumnCache === null) {
            try {
                self::$hasColumnCache = Schema::hasColumn('notifications', 'sub_dept');
            } catch (\Throwable $e) {
                self::$hasColumnCache = false;
            }
        }

        return self::$hasColumnCache;
    }

    /**
     * Tentukan daftar sub-dept notifikasi yang berhak diterima oleh user.
     *
     * @return array<int, string>
     */
    public static function userSubDepts(?User $user): array
    {
        if (!$user) {
            return [];
        }

        $bagian = strtolower(trim((string) ($user->bagian ?? '')));
        $role = strtolower(trim((string) ($user->role ?? '')));

        $matched = [];

        if ($bagian !== '') {
            if (preg_match('/\b(rm|raw\s*material)\b/i', $bagian)) {
                $matched[] = self::SUB_DEPT_RM;
            }
            if (preg_match('/\b(pm|packaging)\b/i', $bagian)) {
                $matched[] = self::SUB_DEPT_PM;
            }
            if (preg_match('/\b(proses|qc\s*dalem|dalem|lab|kimia|mikro|pelarutan|blending|pasteurisasi|filling)\b/i', $bagian)) {
                $matched[] = self::SUB_DEPT_PROSES;
            }
        }

        if (!empty($matched)) {
            return array_values(array_unique($matched));
        }

        // Fallback berdasarkan role jika kolom bagian belum diisi
        if (in_array($role, ['analis rm', 'analis field'], true)) {
            return [self::SUB_DEPT_RM];
        }

        if (in_array($role, ['analis kimia', 'analis mikro'], true)) {
            return [self::SUB_DEPT_PROSES];
        }

        // Head Of Dapartement tanpa bagian spesifik menerima semua jalur
        if ($role === 'head of dapartement') {
            return self::ALL_SUB_DEPTS;
        }

        // Default Supervisor/Foreman tanpa bagian spesifik -> QC Dalem (Proses)
        return [self::SUB_DEPT_PROSES];
    }

    public static function userMatchesSubDept(?User $user, ?string $subDept): bool
    {
        $normalized = self::normalizeSubDept($subDept);
        return in_array($normalized, self::userSubDepts($user), true);
    }

    public static function normalizeSubDept(?string $subDept): string
    {
        $val = strtolower(trim((string) $subDept));

        return match ($val) {
            self::SUB_DEPT_RM, 'raw', 'raw_material' => self::SUB_DEPT_RM,
            self::SUB_DEPT_PM, 'packaging' => self::SUB_DEPT_PM,
            default => self::SUB_DEPT_PROSES,
        };
    }

    public static function inferFromNotification(Notification $notification): string
    {
        if (!empty($notification->sub_dept)) {
            return self::normalizeSubDept($notification->sub_dept);
        }

        $haystack = strtolower(trim(($notification->process ?? '') . ' ' . ($notification->redirect ?? '')));

        if (preg_match('/\b(pm|packaging|karton|pouch|kemasan)\b/i', $haystack)) {
            return self::SUB_DEPT_PM;
        }

        if (preg_match('/\b(rm|rmpm|raw\s*material|gula|garam)\b/i', $haystack)) {
            return self::SUB_DEPT_RM;
        }

        return self::SUB_DEPT_PROSES;
    }
}
