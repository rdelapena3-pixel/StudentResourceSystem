<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\OrganizationService;
use App\Services\ResourceRequestService;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class MyRequestsController extends Controller
{
    public function __construct(
        protected ResourceRequestService $requestService,
        protected ResourceService $resourceService,
        protected OrganizationService $organizationService
    ) {}

    public function index()
    {
        $myRequests = $this->requestService->getUserRequests(auth()->id());
        $resources = $this->resourceService->getAllResources();
        $organizations = $this->organizationService->getAllOrganizations();

        return view('User.requests', compact('myRequests', 'resources', 'organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_name'     => 'required|string|max:255',
            'school_id'          => 'required|string|max:100',
            'address'            => 'required|string|max:255',
            'organization_id'    => 'required|exists:organizations,id',
            'resource_id'        => 'required|exists:resources,id',
            'quantity_requested' => 'required|integer|min:1',
            'date_needed'        => 'required|date',
        ]);

        $this->requestService->createRequest($validated, auth()->id());

        return redirect()->route('user.requests.index')->with('success', 'Resource request submitted successfully!');
    }

    public function show($id)
    {
        $resourceRequest = $this->requestService->getUserRequestById($id, auth()->id());
        return view('User.requestShow', compact('resourceRequest'));
    }

    public function edit($id)
    {
        $resourceRequest = $this->requestService->getEditableUserRequest($id, auth()->id());
        $resources = $this->resourceService->getAllResources();
        $organizations = $this->organizationService->getAllOrganizations();

        return view('User.requestEdit', compact('resourceRequest', 'resources', 'organizations'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'requester_name'     => 'required|string|max:255',
            'school_id'          => 'required|string|max:100',
            'address'            => 'required|string|max:255',
            'organization_id'    => 'required|exists:organizations,id',
            'resource_id'        => 'required|exists:resources,id',
            'quantity_requested' => 'required|integer|min:1',
            'date_needed'        => 'required|date',
        ]);

        $this->requestService->updateUserRequest($id, auth()->id(), $validated);

        return redirect()->route('user.requests.index')->with('success', 'Resource request updated successfully!');
    }

    public function destroy($id)
    {
        $this->requestService->deleteUserRequest($id, auth()->id());

        return redirect()->route('user.requests.index')->with('success', 'Resource request deleted successfully!');
    }
}
