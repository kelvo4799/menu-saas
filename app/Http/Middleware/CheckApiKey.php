<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ApiKey;
use Illuminate\Support\Facades\Hash;

class CheckApiKey
{
    public function handle($request, Closure $next, $ability = null)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'API token required'], 401);
        }

        $apiKey = ApiKey::where('active', true)->get()->first(function ($key) use ($token) {
            return Hash::check($token, $key->key);
        });

        if (!$apiKey) {
            return response()->json(['message' => 'Invalid API token'], 403);
        }

        // Check abilities if specified
        if ($ability && !in_array($ability, $apiKey->abilities)) {
            return response()->json(['message' => 'Insufficient ability'], 403);
        }

        // Set tenant context
        app()->instance('tenant', $apiKey->tenant);

        return $next($request);
    }
}
