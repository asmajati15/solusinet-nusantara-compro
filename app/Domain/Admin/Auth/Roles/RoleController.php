<?php

namespace App\Domain\Admin\Auth\Roles;

use App\Domain\Admin\Auth\Permissions\PermissionRepositoryEloquent;
use App\Domain\Admin\Auth\Roles\Request\StoreRequest;
use App\Domain\Admin\Auth\Roles\Request\UpdateRequest;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $roleRepository;
    protected $permissionRepository;

    /**
     * Construct
     */
    public function __construct(
        RoleRepositoryEloquent $roleRepository, 
        PermissionRepositoryEloquent $permissionRepository
    )
    {
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
    }

    /**
     * Index
     */
    public function index()
    {
        return view('admin.modules.role.index');
    }

    /**
     * Tables
     */
    public function tables(Request $request)
    {
        $requestData['keyword'] = $request->keyword;

        return $this->roleRepository->getCmsTable($requestData);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Store Role');
        $request = $request->validated();

        $request['guard_name'] = 'admin';

        $store = $this->roleRepository->create($request);

        return ['status' => 'success'];
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Role');
        $request = $request->validated();
        $update = $this->roleRepository->update($request['id'], $request);

        return ['status' => 'success'];
    }

    /**
     * Delete
     */
    public function delete(Request $request)
    {
        createLogs('Delete Role');
        $role = $this->roleRepository->find($request->id);
        if (is_null($role)) {
            abort(404);
        }

        $this->roleRepository->delete($request->id);

        return ['status' => 'success'];
    }

    public function permission($id)
    {
        $role = Role::where('id', $id)->firstOrFail();

        $perm = $this->permissionRepository->getWhereNotIn('id', $role->permissions->pluck('id'));

        // dd($perm);

        // dd($role->permissions);

        return view('admin.modules.role.permission',[
            'all_perm' => $perm,
            'role_perm' => $role->permissions->toArray(),
            'role' => $role
        ]);
    }

    public function addpermission(Request $request)
    {
        createLogs('Add Permission to Role');
        
        $role = Role::where('id', $request->id)->firstOrFail();

        $role->givePermissionTo($request->name);

        return response('success', 200)
             ->header('Content-Type', 'application/json');
    }

    public function RemovePermission(Request $request)
    {
        createLogs('Remove Permission from Role');
        
        $role = Role::where('id', $request->id)->firstOrFail();

        $role->revokePermissionTo($request->name);

        return response('success', 200)
             ->header('Content-Type', 'application/json');
    }
}
