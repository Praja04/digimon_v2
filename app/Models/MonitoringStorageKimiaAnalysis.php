<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringStorageKimiaAnalysis extends Model
{
    protected $table = 'monitoring_storage_kimia_analyses';

    protected $guarded = [];

    public function sample()
    {
        return $this->belongsTo(MonitoringStorageSample::class, 'monitoring_storage_sample_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function color()
    {
        return $this->belongsTo(Color::class);
    }
}
