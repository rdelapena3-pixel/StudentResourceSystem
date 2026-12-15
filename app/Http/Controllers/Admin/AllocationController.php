<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AllocationService;
use App\Services\ResourceRequestService;
use Illuminate\Http\Request;

class AllocationController extends Controller
{
    public function __construct(
        protected AllocationService $allocationService,
        protected ResourceRequestService $requestService
    ) {}

    public function index()
    {
        $allocations = $this->allocationService->getAllAllocations();
        $requests = $this->requestService->getApprovedRequests();

        return view('Admin.Allocations', compact('allocations', 'requests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resource_request_id' => 'required|exists:resource_requests,id',
            'date_allocated'      => 'required|date',
            'return_date'         => 'nullable|date',
            'remarks'             => 'nullable|string',
        ]);

        $this->allocationService->createAllocation($validated);

        return redirect()->route('admin.allocations.index')->with('success', 'Resource allocated and user notified!');
    }

    public function show($id)
    {
        $allocation = $this->allocationService->getAllocationById($id);
        return view('Admin.AllocationShow', compact('allocation'));
    }

    public function edit($id)
    {
        $allocation = $this->allocationService->getAllocationById($id);
        $requests = $this->requestService->getAllRequests();

        return view('Admin.AllocationEdit', compact('allocation', 'requests'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'resource_request_id' => 'required|exists:resource_requests,id',
            'date_allocated'      => 'required|date',
            'return_date'         => 'nullable|date',
            'remarks'             => 'nullable|string',
        ]);

        $this->allocationService->updateAllocation($id, $validated);

        return redirect()->route('admin.allocations.index')->with('success', 'Allocation updated successfully!');
    }

    public function destroy($id)
    {
        $this->allocationService->deleteAllocation($id);
        return redirect()->route('admin.allocations.index')->with('success', 'Allocation deleted successfully!');
    }
}
