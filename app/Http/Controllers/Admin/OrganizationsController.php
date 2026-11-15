<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationsController extends Controller
{
    public function index()
    {
        $organizations = Organization::all();
        return view('Admin.Organizations', compact('organizations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'adviser_name' => 'required|string|max:255',
        ]);

        Organization::create($request->all());
        return redirect()->route('admin.organizations.index');
    }

    public function destroy($id)
    {
        Organization::findOrFail($id)->delete();
        return redirect()->route('admin.organizations.index');
    }
}
