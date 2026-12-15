<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrganizationService;
use Illuminate\Http\Request;

class OrganizationsController extends Controller
{
    public function __construct(
        protected OrganizationService $organizationService
    ) {}

    public function index()
    {
        $organizations = $this->organizationService->getAllOrganizations();
        return view('Admin.Organizations', compact('organizations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'adviser_name' => 'required|string|max:255',
        ]);

        $this->organizationService->createOrganization($validated);
        return redirect()->route('admin.organizations.index')->with('success', 'Organization added!');
    }

    public function show($id)
    {
        $organization = $this->organizationService->getOrganizationById($id);
        return view('Admin.OrganizationShow', compact('organization'));
    }

    public function edit($id)
    {
        $organization = $this->organizationService->getOrganizationById($id);
        return view('Admin.OrganizationEdit', compact('organization'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'description'  => 'nullable|string',
            'adviser_name' => 'required|string|max:255',
        ]);

        $this->organizationService->updateOrganization($id, $validated);
        return redirect()->route('admin.organizations.index')->with('success', 'Organization updated!');
    }

    public function destroy($id)
    {
        $this->organizationService->deleteOrganization($id);
        return redirect()->route('admin.organizations.index')->with('success', 'Organization deleted!');
    }
}
