<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\ResourceRequest;
use App\Models\Allocation;

class ReportController extends Controller
{
    public function index()
    {
        $totalOrganizations = Organization::count();
        $totalResources = Resource::count();
        $totalRequests = ResourceRequest::count();
        $totalAllocations = Allocation::count();
        $recentAllocations = Allocation::with('resourceRequest.organization', 'resourceRequest.resource')->latest()->take(5)->get();

        return view('Admin.Reports', compact('totalOrganizations', 'totalResources', 'totalRequests', 'totalAllocations', 'recentAllocations'));
    }
}
