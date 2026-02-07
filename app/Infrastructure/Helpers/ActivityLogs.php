<?php

namespace App\Infrastructure\Helpers;

use App\Domain\Shared\ActivityLogsModel;
use Illuminate\Support\Facades\Auth;

class ActivityLogs
{
    public function create($desc)
    {
        $user = Auth::guard('admin')->user();
        return ActivityLogsModel::create([
            "name" => $user->name,
            "username" => $user->username,
            "email" => $user->email,
            "roles" => "admin",
            "description" => $desc,
        ]);
    }
}
