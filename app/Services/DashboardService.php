<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\ResourceRequest;

class DashboardService
{
    public function getAdminDashboardData(): array
    {
        return [
            'totalOrganizations' => Organization::count(),
            'totalResources'     => Resource::count(),
            'totalRequests'      => ResourceRequest::count(),
            'totalAllocations'   => Allocation::count(),
            'organizations'      => Organization::all(),
            'recentRequests'     => ResourceRequest::with(['organization', 'resource'])->latest()->take(5)->get(),
        ];
    }

    public function getUserDashboardData(int $userId): array
    {
        return [
            'totalOrganizations' => Organization::count(),
            'totalResources'     => Resource::count(),
            'myRequestsCount'    => ResourceRequest::where('user_id', $userId)->count(),
            'myAllocationsCount' => Allocation::whereHas('resourceRequest', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count(),
            'availableResources' => Resource::where('quantity', '>', 0)->get(),
            'myRecentRequests'   => ResourceRequest::with('resource')
                ->where('user_id', $userId)
                ->latest()
                ->take(5)
                ->get(),
        ];
    }

    public function getReportData(): array
    {
        return [
            'totalOrganizations' => Organization::count(),
            'totalResources'     => Resource::count(),
            'totalRequests'      => ResourceRequest::count(),
            'totalAllocations'   => Allocation::count(),
            'recentAllocations'  => Allocation::with('resourceRequest.organization', 'resourceRequest.resource')
                ->latest()
                ->take(5)
                ->get(),
        ];
    }
}
