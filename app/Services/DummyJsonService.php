<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DummyJsonService
{
    public function getProducts(int $limit = 10): array
    {
        $baseUrl = rtrim(config('services.dummyjson.base_url'), '/');

        try {
            return Cache::remember("dummyjson_products_{$limit}", now()->addMinutes(10), function () use ($baseUrl, $limit) {
                $response = Http::withoutVerifying()
                    ->connectTimeout(15)
                    ->timeout(20)
                    ->retry(2, 200, throw: false)
                    ->get("{$baseUrl}/products", [
                        'limit' => $limit,
                    ]);

                if ($response->failed()) {
                    return [
                        'success' => false,
                        'status'  => 502,
                        'message' => 'Failed to retrieve product data from external API.',
                    ];
                }

                $products = collect($response->json('products', []))
                    ->take($limit)
                    ->map(fn ($item) => [
                        'id'    => $item['id'] ?? null,
                        'name'  => $item['title'] ?? 'Unknown Product',
                        'price' => $item['price'] ?? 0,
                    ])
                    ->values()
                    ->all();

                return [
                    'success' => true,
                    'status'  => 200,
                    'data'    => $products,
                ];
            });
        } catch (ConnectionException $e) {
            Log::error('DummyJSON connection failure: ' . $e->getMessage());

            return [
                'success' => false,
                'status'  => 503,
                'message' => 'External product service is currently unreachable.',
            ];
        }
    }
}
