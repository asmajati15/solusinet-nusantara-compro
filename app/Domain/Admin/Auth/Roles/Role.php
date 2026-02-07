<?php

namespace App\Domain\Admin\Auth\Roles;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    /**
     * Table Name
     * @var string
     */
    protected $table = "admin_roles";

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
