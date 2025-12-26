<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Log;

class LogThrottleHits extends ThrottleRequests
{
    protected function buildResponse(Request $request, int $maxAttempts)
    {
        Log::warning('Throttle hit', [
            'ip' => $request->ip(),
            'url' => $request->fullUrl(),
            'tenant' => app('tenant')->id ?? null,
        ]);

        return parent::buildResponse($request, $maxAttempts);
    }
}

