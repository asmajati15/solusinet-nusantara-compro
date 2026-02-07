<?php 

namespace App\Domain\Admin\Auth\Permissions;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB; 

class PermissionRepositoryEloquent extends EloquentRepository
{
	/**
	 * Construct 
	 * 
	 * @param Permission $model 
	 */
	public function __construct(Permission $model)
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
            'admin_permissions.id', 
            'admin_permissions.name',
        ]);

        if (isset($requestData['keyword']))
            $datatables = $datatables->where('name', 'like', '%'.$requestData['keyword'].'%'); 
        
        $datatables = $datatables->paginate(10); 
        $datatables = $datatables->toArray(); 

        return $datatables; 
    }
}