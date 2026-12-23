<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSignature extends Model
{
    protected $table = 'user_signatures';

    protected $fillable = [
        'user_id',
        'signature_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function resolveUrlByName(?string $name): ?string
    {
        $clean = trim((string) $name);
        if ($clean === '' || $clean === '-' || str_contains($clean, '...')) {
            return null;
        }

        $user = User::with('userSignature')
            ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($clean)])
            ->first();

        $path = $user?->getSignaturePath();
        return $path ? asset('storage/' . $path) : null;
    }
}
