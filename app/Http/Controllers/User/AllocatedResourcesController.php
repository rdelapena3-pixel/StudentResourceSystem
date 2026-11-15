<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use Illuminate\Http\Request;

class AllocatedResourcesController extends Controller
{
    public function index()
    {
        $myAllocations = Allocation::with(['resourceRequest.resource'])->get();
        return view('User.allocations', compact('myAllocations'));
    }
}
