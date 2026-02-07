<?php

namespace App\Domain\Admin\Content\Gallery;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class GalleryRepositoryEloquent extends EloquentRepository
{
	/**
	 * Construct
	 *
	 * @param Gallery $model
	 */
	public function __construct(Gallery $model)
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
                $query->where('title', 'like', '%'.$request['keyword'].'%')
                      ->orWhere('category', 'like', '%'.$request['keyword'].'%');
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
        return $this->model->query()->where('status', 'Y')->get();
    }
}

