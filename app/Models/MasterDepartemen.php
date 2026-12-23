<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterDepartemen extends Model
{
    protected $table = 'master_departemens';

    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function bagians(): HasMany
    {
        return $this->hasMany(MasterBagian::class, 'departemen_id');
    }
}
