<?php

namespace App\Domain\Admin\Auth\Permissions;

use App\Domain\Admin\Auth\Permissions\Request\StoreRequest;
use App\Domain\Admin\Auth\Permissions\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    protected $permissionRepository;

    /**
     * Construct
     */
    public function __construct(PermissionRepositoryEloquent $AdminPermissionRepository)
    {
        $this->permissionRepository = $AdminPermissionRepository;
    }

    /**
     * Index
     */
    public function index()
    {
        // dd(Auth::user())
        return view('admin.modules.permission.index');
    }

    /**
     * Tables
     */
    public function tables(Request $request)
    {
        $requestData['keyword'] = $request->keyword;

        return $this->permissionRepository->getCmsTable($requestData);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Store Permission');
        $request = $request->validated();

        $request['guard_name'] = 'admin';

        $store = $this->permissionRepository->create($request);

        return ['status' => 'success'];
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Permission');
        $request = $request->validated();
        $update = $this->permissionRepository->update($request['id'], $request);

        return ['status' => 'success'];
    }

    /**
     * Delete
     */
    public function delete(Request $request)
    {
        createLogs('Delete Permission');
        $role = $this->permissionRepository->find($request->id);
        if (is_null($role)) {
            abort(404);
        }

        $this->permissionRepository->delete($request->id);

        return ['status' => 'success'];
    }
}
