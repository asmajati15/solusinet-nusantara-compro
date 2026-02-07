<?php

namespace App\Domain\Admin\Auth\Permissions;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    /**
     * Table Name
     * @var string
     */
    protected $table = "admin_permissions";

    /**
     * Primary Key
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * Fillable
     */
    public $fillable = ['name', 'guard_name']; 
}
