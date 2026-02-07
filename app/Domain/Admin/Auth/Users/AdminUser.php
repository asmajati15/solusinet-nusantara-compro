<?php

namespace App\Domain\Admin\Auth\Users;

use App\Domain\Admin\Auth\Roles\Role;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Spatie\Permission\Traits\HasRoles;

class AdminUser extends Authenticatable
{
    use HasRoles;
    use Notifiable;

    /**
     * Table
     *
     * @var string
     */
    protected $table = "admin_users";

    /**
     * Primary Key
     *
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ["password", "remember_token"];

    /**
     * Roles
     */
    public function oldRoles()
    {
        return $this->belongsToMany(Role::class, 'admin_model_has_roles', 'model_id', 'role_id');
    }

    /**
     * Fillable Mask Assignment
     *
     * @var array
     */
    public $fillable = [
        'username',
        'email',
        'password',
        'name',
        'remember_token'
    ];
}
