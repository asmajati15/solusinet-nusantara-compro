<?php

namespace App\Domain\Admin\Content\Contact;

use App\Infrastructure\Repositories\EloquentRepository;

class ContactRepositoryEloquent extends EloquentRepository
{
    /**
     * Construct
     *
     * @param Contact $model
     */
    public function __construct(Contact $model)
    {
        $this->model = $model;
    }

    public function getCmsTable($filter = [])
    {
        $query = $this->model->newQuery();

        if (!empty($filter['keyword'])) {
            $query->where(function ($q) use ($filter) {
                $q->where('name', 'like', "%{$filter['keyword']}%")
                  ->orWhere('email', 'like', "%{$filter['keyword']}%")
                  ->orWhere('subject', 'like', "%{$filter['keyword']}%");
            });
        }

        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('created_at', 'desc');

        return $query->paginate(10);
    }
}
