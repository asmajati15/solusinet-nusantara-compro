<?php

namespace App\Domain\Admin\Auth\Users;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class AdminUserRepositoryEloquent extends EloquentRepository 
{
	/**
	 * Construct
	 *
	 * @param AdminUserModel $model
	 */
	public function __construct(AdminUser $model)
	{
		$this->model = $model;
	}

    /**
     * Get CMS Table
     */
    public function getCmsTables($request)
    {
        $datatables = $this->model->select([
            'admin_users.id',
            'admin_users.name',
            'admin_users.email',
            'admin_users.username',
        ]);

        $datatables = $datatables->with(['roles' => function ($query) {
            $query->select(['id', 'name']);
        }]);

        if (isset($request['keyword'])) {
            $datatables = $datatables->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request['keyword'].'%');
                $query->orWhere('email', 'like', '%'.$request['keyword'].'%');
                $query->orWhere('username', 'like', '%'.$request['keyword'].'%');
            });
        }

        $datatables = $datatables->latest();
        $datatables = $datatables->orderBy('id', 'DESC');
        $datatables = $datatables->paginate(10);

        return $datatables;
    }
    
    /**
	 * Create
	 *
	 * @param  array
	 * @return array
	 */
	public function create($data)
	{
		$adminUser = $this->model->create($data);
        $adminUser->assignRole($data['role']);

        return $adminUser->toArray();
	}
}
