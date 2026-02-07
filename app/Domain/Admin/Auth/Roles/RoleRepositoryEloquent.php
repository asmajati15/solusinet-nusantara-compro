<?php 

namespace App\Domain\Admin\Auth\Roles;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB; 

class RoleRepositoryEloquent extends EloquentRepository
{
	/**
	 * Construct 
	 * 
	 * @param Role $model 
	 */
	public function __construct(Role $model)
	{
		$this->model = $model; 
	}

    /**
     * Get CMS Table
     */
    public function getCmsTable($requestData)
    {
        $datatables = $this->model->query();

        $datatables = $datatables->select([
            'admin_roles.id', 
            'admin_roles.name',
            DB::raw('(
                SELECT 
                COUNT(admin_users.id) as total 
                FROM admin_users
                    JOIN admin_model_has_roles 
                        ON admin_users.id = admin_model_has_roles.model_id
                    WHERE admin_model_has_roles.role_id = admin_roles.id
            ) as total')
        ]);

        if (isset($requestData['keyword']))
            $datatables = $datatables->where('name', 'like', '%'.$requestData['keyword'].'%'); 
        
        $datatables = $datatables->orderBy('id','asc'); 
        $datatables = $datatables->paginate(10); 
        $datatables = $datatables->toArray(); 

        return $datatables; 
    }
}