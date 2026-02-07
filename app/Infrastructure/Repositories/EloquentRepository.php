<?php

namespace App\Infrastructure\Repositories;

use Illuminate\Support\Facades\Cache;

class EloquentRepository
{
	/**
	 * Model
	 */
	protected $model;

	/**
	 * Find All
	 *
	 * @return array
	 */
	public function findAll()
	{
		return $this->model->orderBy('id','desc')->get()->toArray();
	}

	/**
	 * Find All with Skip and/or Limit
	 *
	 * @param int $skip (optional)
	 * @param int $limit (optional)
	 * @return array
	 */
	public function findAllWithSkipAndLimit($limit = null, $skip = 0)
	{
		$query = $this->model->orderBy('id', 'desc');
	
		if (!is_null($limit)) {
			$query->limit($limit);
		}
	
		$results = $query->get();
	
		if ($skip !== 0) {
			$results = $results->skip($skip);
		}
	
		return $results->toArray();
	}	
	
	/**
	 * Find All with Pagination
	 *
	 * @return array
	 */
	public function findAllWithPaginate($cacheKeyName, $cacheMinutes, $value)
	{
        $page = request()->has('page') ? request()->get('page') : 1;
		$cacheKey = $cacheKeyName . $value . '_p_' . $page;

        $data = Cache::remember($cacheKey, $cacheMinutes * 60, function () use ($value, $page) {
			return $this->model->orderBy('id','desc')->paginate($value, ['*'], 'page', $page)->toArray();
		});

		return $data;
	}

	/**
	 * Count
	 *
	 * @return integer
	 */
	public function count()
	{
		return $this->model->count();
	}

	/**
	 * Get Where
	 *
	 * @param  mix $column
	 * @param  mix $value
	 * @return mix
	 */
	public function getWhere($column, $value)
	{
		$data = $this->model->query();
		$data = $data->where($column, $value);
		$data = $data->first();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

    public function getWhereMultiple($column)
	{
		$data = $this->model->query();
		$data = $data->where($column);
		$data = $data->first();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

    public function getAllWhere($column, $value)
	{
		$data = $this->model->query();
		$data = $data->where($column, $value);
		$data = $data->get();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

    public function getAllWhereIn($column, $value)
	{
		$data = $this->model->query();
		$data = $data->whereIn($column, $value);
		$data = $data->get();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

	public function getWhereNotIn($column, $value)
	{
		$data = $this->model->query();
		$data = $data->whereNotIn($column, $value);
		$data = $data->get();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

	public function getAllWhereThenIn($whereColumn = null, $whereValue = null, $whereInColumn = null, $whereInValue = null)
	{
		$data = $this->model->query();

		if ($whereColumn && $whereValue) {
			$data = $data->where($whereColumn, $whereValue);
		}

		if ($whereInColumn && $whereInValue) {
			$data = $data->whereIn($whereInColumn, $whereInValue);
		}
		
		$data = $data->orderBy('id','desc')->get();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

	public function getAllWhereThenNotIn($whereColumn = null, $whereValue = null, $whereNotInColumn = null, $whereNotInValue = null)
	{
		$data = $this->model->query();

		if ($whereColumn && $whereValue) {
			$data = $data->where($whereColumn, $whereValue);
		}

		if ($whereNotInColumn && $whereNotInValue) {
			$data = $data->whereNotIn($whereNotInColumn, $whereNotInValue);
		}
		
		$data = $data->orderBy('id','desc')->get();

		if ($data) {
			return $data->toArray();
		}

		return null;
	}

	/**
	 * Find
	 *
	 * @param  mix $id
	 * @return array
	 */
	public function find($id)
	{
		$data = $this->model->find($id);
		if (is_null($data)) {
			return null;
		}

		return $data->toArray();
	}

	/**
	 * Create
	 *
	 * @param  array
	 * @return array
	 */
	public function create($data)
	{
		return $this->model->create($data)->toArray();
	}

	/**
	 * Update
	 *
	 * @param  mix 		$id
	 * @param  array 	$data
	 * @return boolean
	 */
	public function update($id, $data)
	{
		return $this->model->where($this->model->getKeyName(), $id)->update($data);
	}

	/**
	 * Update Where
	 *
	 * @param  string 	$column
	 * @param  mix 		$id
	 * @param  array 	$data
	 * @return boolean
	 */
	public function updateWhere($column, $id, $data)
	{
		return $this->model->where($column, $id)->update($data);
	}

	/**
	 * Update
	 *
	 * @param  mix 		$column
	 * @param  mix 		$value
	 * @param  array 	$data
	 * @return boolean
	 */
	public function updateSpecificColumn($column, $value, $data)
	{
		return $this->model->where($column, $value)->update($data);
	}

	/**
	 * Delete
	 *
	 * @param  mix $id
	 * @return boolean
	 */
	public function delete($id)
	{
		return $this->model->where($this->model->getKeyName(), $id)->delete();
	}

	/**
	 * Delete Where
	 *
	 * @param  string $column
	 * @param  mix $id
	 * @return boolean
	 */
	public function deleteWhere($column, $id)
	{
		return $this->model->where($column, $id)->delete();
	}

    /**
     * Get CMS Table
     */
	public function getCmsTable($requestData)
	{
		return $this->model->paginate((isset($requestData['limit']) ? $requestData['limit'] : 10))->toArray();
	}

	/**
	 * Plucks
	 *
	 * @param  string $value
	 * @param  string $label
	 * @param  array $where
	 * @param  string $q
	 * @return object
	 */
	public function plucks(string $value, string $label, $where=null, $q=null)
	{
		$data = $this->model->query();
	
		if ($where){
			$data->where($where);
		}

		if ($q){
			$data->where($label, 'LIKE','%'.$q.'%');
		}

		return $data->select([$value.' as id', $label.' as text'])->get();
	}
}
