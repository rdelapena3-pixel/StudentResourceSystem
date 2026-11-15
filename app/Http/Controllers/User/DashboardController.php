<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceRequest;
use App\Models\Allocation;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResources = Resource::count();
        $myRequestsCount = ResourceRequest::count();
        $myAllocationsCount = Allocation::count();

        return view('User.dashboard', compact('totalResources', 'myRequestsCount', 'myAllocationsCount'));
    }
}
