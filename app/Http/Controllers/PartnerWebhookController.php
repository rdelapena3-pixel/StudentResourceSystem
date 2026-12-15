<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PartnerWebhookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $secret = config('services.partner_webhook.secret');
        $providedSignature = $request->header('X-Signature');

        if (!$providedSignature || !$secret) {
            return response()->json(['error' => 'Missing webhook signature.'], 401);
        }

        $rawPayload = $request->getContent();
        $expectedSignature = hash_hmac('sha256', $rawPayload, $secret);

        if (!hash_equals($expectedSignature, $providedSignature)) {
            Log::warning('Invalid webhook signature received.');
            return response()->json(['error' => 'Invalid webhook signature.'], 401);
        }

        Log::info('Partner webhook processed successfully.', $request->all());

        return response()->json([
            'status'  => 'received',
            'event'   => $request->input('event', 'unknown'),
            'message' => 'Webhook verified and processed.',
        ], 202);
    }
}
