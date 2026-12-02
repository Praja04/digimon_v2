<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalisaRmLogger extends Model
{
    use HasFactory;

    protected $table = 'analisa_rm_loggers';

    protected $fillable = [
        'id_identitas',
        'user_id',
        'user_name',
        'user_role',
        'kategori',
        'action',
        'disposisi',
        'group',
        'keterangan',
        'parameter_summary',
        'raw_details',
    ];

    protected $casts = [
        'parameter_summary' => 'array',
        'raw_details'       => 'array',
    ];

    public function identitas(): BelongsTo
    {
        return $this->belongsTo(IdentitasRM::class, 'id_identitas');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
