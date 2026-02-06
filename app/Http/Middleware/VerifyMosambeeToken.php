<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VerifyMosambeeToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     $providedToken = $request->bearerToken();
    //     $validToken = config('app.mosambee_api_token');

    //     if (!$providedToken || $providedToken !== $validToken) {
    //         return response()->json(['message' => 'Unauthorized'], 401);
    //     }

    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next)
    {
        $mosambeeKey = config('services.mosambee.key');
        $mosambeeCode = config('services.mosambee.code');

        // Validate merchant code
        //$merchantCode = $request->input('merchant_code');
        $merchantCode = $request->header('X-Merchant-Code'); // Or $request->input('merchant_code')
        if ($merchantCode !== $mosambeeCode) {
            Log::warning('Mosambee merchant code mismatch', [
                'received' => $merchantCode,
                'expected' => $mosambeeCode,
            ]);
            return response()->json(['error' => 'Unauthorized merchant'], 401);
        }

        // Validate signature
        $signature = $request->header('X-Signature'); // Replace with actual
        $payload   = $request->getContent();

        $expectedSignature = hash_hmac('sha256', $payload, $mosambeeKey);

        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('Mosambee signature mismatch', [
                'received' => $signature,
                'expected' => $expectedSignature,
            ]);
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
