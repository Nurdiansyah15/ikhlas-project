<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'role_id',
        'feature_id',
        'create',
        'read',
        'update',
        'delete',
        'print',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function feature()
    {
        return $this->belongsTo(Feature::class, 'feature_id');
    }
}
