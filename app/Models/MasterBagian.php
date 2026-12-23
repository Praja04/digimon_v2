<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterBagian extends Model
{
    protected $table = 'master_bagians';

    protected $fillable = [
        'departemen_id',
        'kode',
        'nama',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(MasterDepartemen::class, 'departemen_id');
    }
}
