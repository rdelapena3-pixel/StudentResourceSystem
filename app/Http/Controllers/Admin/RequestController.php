<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrganizationService;
use App\Services\ResourceRequestService;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function __construct(
        protected ResourceRequestService $requestService,
        protected OrganizationService $organizationService,
        protected ResourceService $resourceService
    ) {}

    public function index()
    {
        $requests = $this->requestService->getAllRequests();
        $organizations = $this->organizationService->getAllOrganizations();
        $resources = $this->resourceService->getAllResources();

        return view('Admin.Requests', compact('requests', 'organizations', 'resources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id'    => 'required|exists:organizations,id',
            'resource_id'        => 'required|exists:resources,id',
            'requester_name'     => 'required|string|max:255',
            'address'            => 'required|string|max:255',
            'school_id'          => 'required|string|max:50',
            'quantity_requested' => 'required|integer|min:1',
            'date_needed'        => 'required|date',
            'status'             => 'required|string',
        ]);

        $this->requestService->createRequest($validated);

        return redirect()->route('admin.requests.index')->with('success', 'Request created successfully!');
    }

    public function show($id)
    {
        $resourceRequest = $this->requestService->getRequestById($id);
        return view('Admin.RequestShow', compact('resourceRequest'));
    }

    public function edit($id)
    {
        $resourceRequest = $this->requestService->getRequestById($id);
        $organizations = $this->organizationService->getAllOrganizations();
        $resources = $this->resourceService->getAllResources();

        return view('Admin.RequestEdit', compact('resourceRequest', 'organizations', 'resources'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'organization_id'    => 'sometimes|required|exists:organizations,id',
            'resource_id'        => 'sometimes|required|exists:resources,id',
            'requester_name'     => 'sometimes|required|string|max:255',
            'address'            => 'sometimes|required|string|max:255',
            'school_id'          => 'sometimes|required|string|max:50',
            'quantity_requested' => 'sometimes|required|integer|min:1',
            'date_needed'        => 'sometimes|required|date',
            'status'             => 'required|string|in:Approved,Rejected,Pending,Allocated',
            'admin_message'      => 'nullable|string|max:1000',
        ]);

        $this->requestService->updateAdminRequest($id, $validated, $request->input('admin_message'));

        return redirect()->route('admin.requests.index')
            ->with('success', 'Request updated to ' . $request->status . ' and notification sent to the user!');
    }

    public function destroy($id)
    {
        $this->requestService->deleteRequest($id);
        return redirect()->route('admin.requests.index')->with('success', 'Request deleted successfully!');
    }
}
