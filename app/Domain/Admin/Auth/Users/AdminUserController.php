<?php

namespace App\Domain\Admin\Auth\Users;

use App\Http\Controllers\Controller;
use App\Domain\Admin\Auth\Users\Request\StoreRequest;
use App\Domain\Admin\Auth\Users\Request\UpdateRequest;
use App\Domain\Admin\Auth\Users\Request\DeleteRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    protected $adminUserRepository;

    /**
     * Construct
     */
    public function __construct(
        AdminUserRepositoryEloquent $adminUserRepository)
    {        
        $this->adminUserRepository = $adminUserRepository;
    }

    /**
     * Index
     */
    public function index()
    {
        return view('admin.modules.admin-user.index');
    }

    /**
     * Tables
     */
    public function tables(Request $request)
    {
        $requestData['keyword'] = $request->keyword;

        return $this->adminUserRepository->getCmsTables($requestData);
    }

    /**
     * Store
     */
    public function store(StoreRequest $request)
    {
        createLogs('Create Admin Users');
        $request = $request->validated();

        // Get Detail Role
        $role = \Facades\App\Domain\Admin\Auth\Roles\RoleRepositoryEloquent::find($request['role_id']);

        $token = Str::random(64);

        // Add to Request
        $request['role'] = $role['name'];
        $request['password'] = Hash::make($request['password']);
        $request['activate_token'] = $token;

        try {
            Mail::send('admin.email.activate-email', ['token' => $token], function($message) use($request){
                $subject = 'Aktivasi Akun ' . config('app.name');
        
                $message->to($request['email']);
                $message->subject($subject);
            });
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Terdapat Kesalahan Saat Mengirim Email Aktivasi'], 500);
        }
        
        $this->adminUserRepository->create($request);

        return ['status' => 'success'];
    }

    /**
     * Update
     */
    public function update(UpdateRequest $request)
    {
        createLogs('Update Admin Users');
        $request = $request->validated();
        // Get Detail Role
        $role = \Facades\App\Domain\Admin\Auth\Roles\RoleRepositoryEloquent::find($request['role_id']);
        
        // Check Role User
        $user = AdminUser::find($request['id']);

        if (!$user->hasRole($role['name'])) {
            $currentRole = $user->roles->first();
            if ($currentRole) {
                $user->removeRole($currentRole->name);
            }

            $user->assignRole($role['name']);
        }

        unset($request['role_id']);

        $this->adminUserRepository->update($request['id'], $request);

        return ['status' => 'success'];
    }

    /**
     * Delete
     */
    public function delete(DeleteRequest $request)
    {
        createLogs('Delete Admin Users');
        $request = $request->validated();
        // Find User
        $user = AdminUser::find($request['id']);
        // Delete Roles
        if ($user->roles) {
            foreach ($user->roles as $role) {
                $user->removeRole($role->name);
            }
        }
        // Delete User
        $user->delete();

        return ['status' => 'success'];
    }
}
