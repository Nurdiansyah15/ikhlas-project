<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'parent_id',
        'is_active',
    ];

    public function permissions()
    {
        return $this->hasMany(Permission::class, 'feature_id');
    }
}
