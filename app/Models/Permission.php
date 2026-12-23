<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'section',
        'description',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(RbacRole::class, 'rbac_role_permission', 'permission_id', 'role_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'rbac_user_permission', 'permission_id', 'user_id');
    }
}
