<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class SidebarPermission extends Model
{
    protected $fillable = ['role', 'view_name', 'status'];

    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role');
    }
}
