<?php

namespace App\Domain\Admin\Content;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    /**
     * Index
     */
    public function index()
    {
        return view('admin.modules.dashboard.index');
    }
    
}
