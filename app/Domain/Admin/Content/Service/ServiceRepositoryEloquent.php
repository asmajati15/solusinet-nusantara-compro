<?php

namespace App\Domain\Admin\Content\Service;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class ServiceRepositoryEloquent extends EloquentRepository
{
	/**
	 * Construct
	 *
	 * @param Service $model
	 */
	public function __construct(Service $model)
	{
		$this->model = $model;
	}

    /**
     * Get CMS Table
     */
    public function getCmsTable($request)
    {
        $data = $this->model->query();

        if (isset($request['keyword'])) {
            $data = $data->where(function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request['keyword'].'%');
            });
        }

        return $data->latest()->paginate(10)->toArray();
    }

    public function findDetail($id)
    {
        $data = $this->model->query()->where('id', $id)->first();

        if (is_null($data)) {
          return null;
        }

        return $data;
    }

    /**
     * Find For Edit
     */
    public function findForEdit($id)
    {
        $data = $this->model->query()->where('id', $id)->first();

        if ($data) {
            return $data->toArray();
        }
    }

    public function getAll() {
        return $this->model->query()->get();
    }
}
