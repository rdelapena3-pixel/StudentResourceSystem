<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function __construct(
        protected ResourceService $resourceService
    ) {}

    public function index()
    {
        $resources = $this->resourceService->getAllResources();
        return view('Admin.Resources', compact('resources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'status'      => 'required|string',
        ]);

        $this->resourceService->createResource($validated);
        return redirect()->route('admin.resources.index')->with('success', 'Resource added!');
    }

    public function show($id)
    {
        $resource = $this->resourceService->getResourceById($id);
        return view('Admin.ResourceShow', compact('resource'));
    }

    public function edit($id)
    {
        $resource = $this->resourceService->getResourceById($id);
        return view('Admin.ResourceEdit', compact('resource'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'status'      => 'required|string',
        ]);

        $this->resourceService->updateResource($id, $validated);
        return redirect()->route('admin.resources.index')->with('success', 'Resource updated!');
    }

    public function destroy($id)
    {
        $this->resourceService->deleteResource($id);
        return redirect()->route('admin.resources.index')->with('success', 'Resource deleted!');
    }
}
