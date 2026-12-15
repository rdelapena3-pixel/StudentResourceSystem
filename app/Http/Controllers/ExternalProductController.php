<?php

namespace App\Http\Controllers;

use App\Services\DummyJsonService;
use Illuminate\Http\JsonResponse;

class ExternalProductController extends Controller
{
    public function __construct(
        protected DummyJsonService $dummyJsonService
    ) {}

    public function index(): JsonResponse
    {
        $result = $this->dummyJsonService->getProducts(10);

        if (!$result['success']) {
            return response()->json([
                'error' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'count'    => count($result['data']),
            'products' => $result['data'],
        ], 200);
    }
}
