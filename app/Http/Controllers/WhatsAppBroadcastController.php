<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsAppBroadcastController extends Controller
{
    public function getStatusBroadcast(Request $request)
    {
        $userId  = $request->query('user_id', 'default');
        $nodeUrl = env('WA_GATEWAY_URL', 'http://127.0.0.1:3001');
        $apiKey  = env('WA_GATEWAY_KEY', '');

        try {
            $response = Http::timeout(8)
                ->withHeaders(['x-api-key' => $apiKey])
                ->get("{$nodeUrl}/status/{$userId}");

            if ($response->successful()) {
                $payload = $response->json();
                return response()->json([
                    'status' => $payload['status'] ?? 'INITIALIZING',
                    'qr'     => $payload['qr'] ?? null,
                ]);
            }

            return response()->json([
                'status' => 'OFFLINE',
                'qr'     => null,
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'OFFLINE',
                'qr'     => null,
            ], 500);
        }
    }
}
