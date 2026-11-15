<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\ResourceRequest;
use App\Models\Allocation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrganizations = Organization::count();
        $totalResources = Resource::count();
        $totalRequests = ResourceRequest::count();
        $totalAllocations = Allocation::count();

        $organizations = Organization::all();
        $recentRequests = ResourceRequest::with(['organization', 'resource'])->latest()->take(5)->get();

        return view('Admin.Dashboard', compact(
            'totalOrganizations',
            'totalResources',
            'totalRequests',
            'totalAllocations',
            'organizations',
            'recentRequests'
        ));
    }
}
