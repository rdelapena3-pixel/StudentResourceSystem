<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceRequest;
use App\Models\Organization;
use App\Models\Resource;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index()
    {
        $requests = ResourceRequest::with(['organization', 'resource'])->latest()->get();
        $organizations = Organization::all();
        $resources = Resource::all();
        return view('Admin.Requests', compact('requests', 'organizations', 'resources'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'resource_id' => 'required|exists:resources,id',
            'quantity_requested' => 'required|integer|min:1',
            'date_needed' => 'required|date',
            'status' => 'required|string',
        ]);

        ResourceRequest::create($request->all());

        return redirect()->route('admin.requests.index')->with('success', 'Request created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Approved,Rejected,Pending',
        ]);

        $resourceRequest = ResourceRequest::findOrFail($id);
        $resourceRequest->status = $request->status;
        $resourceRequest->save();

        return redirect()->route('admin.requests.index')->with('success', 'Request status updated to ' . $request->status . '!');
    }

    public function destroy($id)
    {
        ResourceRequest::findOrFail($id)->delete();
        return redirect()->route('admin.requests.index')->with('success', 'Request deleted successfully!');
    }
}
