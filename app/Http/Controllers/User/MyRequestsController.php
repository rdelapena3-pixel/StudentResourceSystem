<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceRequest;
use App\Models\Organization;
use Illuminate\Http\Request;

class MyRequestsController extends Controller
{
    public function index()
    {
        $resources = Resource::all();
        $myRequests = ResourceRequest::with('resource')->get();
        return view('User.requests', compact('resources', 'myRequests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'quantity_requested' => 'required|integer|min:1',
            'date_needed' => 'required|date',
        ]);

        $organization = Organization::first();

        if (!$organization) {
            return redirect()->back()->with('error', 'Please create an organization in the admin panel first before requesting.');
        }

        ResourceRequest::create([
            'organization_id' => $organization->id,
            'resource_id' => $request->resource_id,
            'quantity_requested' => $request->quantity_requested,
            'date_needed' => $request->date_needed,
            'status' => 'Pending',
        ]);

        return redirect()->route('user.requests.index')->with('success', 'Resource requested successfully!');
    }

    public function destroy($id)
    {
        $request = ResourceRequest::where('id', $id)->where('status', 'Pending')->first();

        if ($request) {
            $request->delete();
        }

        return redirect()->route('user.requests.index')->with('success', 'Request cancelled successfully!');
    }
}
