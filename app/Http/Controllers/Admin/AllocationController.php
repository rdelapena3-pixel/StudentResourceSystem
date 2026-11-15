<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\ResourceRequest;
use Illuminate\Http\Request;

class AllocationController extends Controller
{
    public function index()
    {
        $allocations = Allocation::with('resourceRequest.organization', 'resourceRequest.resource')->get();
        $requests = ResourceRequest::with('organization', 'resource')->get();
        return view('Admin.Allocations', compact('allocations', 'requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'resource_request_id' => 'required|exists:resource_requests,id',
            'date_allocated' => 'required|date',
            'return_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        Allocation::create($request->all());
        return redirect()->route('admin.allocations.index');
    }

    public function destroy($id)
    {
        Allocation::findOrFail($id)->delete();
        return redirect()->route('admin.allocations.index');
    }
}
