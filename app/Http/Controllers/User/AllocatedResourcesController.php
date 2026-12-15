<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\AllocationService;

class AllocatedResourcesController extends Controller
{
    public function __construct(
        protected AllocationService $allocationService
    ) {}

    public function index()
    {
        $myAllocations = $this->allocationService->getUserAllocations(auth()->id());
        return view('User.allocations', compact('myAllocations'));
    }
}
