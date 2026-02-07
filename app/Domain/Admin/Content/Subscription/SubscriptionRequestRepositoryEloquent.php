<?php

namespace App\Domain\Admin\Content\Subscription;

use App\Infrastructure\Repositories\EloquentRepository;
use Illuminate\Support\Facades\DB;

class SubscriptionRequestRepositoryEloquent extends EloquentRepository
{
    /**
     * Construct
     *
     * @param SubscriptionRequest $model
     */
    public function __construct(SubscriptionRequest $model)
    {
        $this->model = $model;
    }

    public function getCmsTable($filter = [])
    {
        $query = $this->model->with(['user', 'product']);

        if (!empty($filter['keyword'])) {
            $query->where(function ($q) use ($filter) {
                $q->where('name', 'like', "%{$filter['keyword']}%")
                  ->orWhere('phone', 'like', "%{$filter['keyword']}%")
                  ->orWhere('email', 'like', "%{$filter['keyword']}%")
                  ->orWhere('city', 'like', "%{$filter['keyword']}%");
            });
        }

        if (!empty($filter['status'])) {
            $query->where('status', $filter['status']);
        }

        $query->orderBy('created_at', 'desc');

        return $query->paginate(10);
    }

    public function findDetail($id)
    {
        return $this->model->with(['user', 'product'])->find($id);
    }
}
