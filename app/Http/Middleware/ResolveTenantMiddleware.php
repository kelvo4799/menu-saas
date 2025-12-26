<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Example host: tenant-name.yourapp.com
        $host = $request->getHost();

        $parts = explode('.', $host);

        // Adjust this depending on your domain structure
        if (count($parts) < 3) {
            return response()->json([
                'message' => 'Tenant not specified',
            ], 400);
        }

        $subdomain = $parts[0];

        $tenant = Tenant::where('subdomain', $subdomain)
            ->where('status', 'active')
            ->first();

        if (! $tenant) {
            return response()->json([
                'message' => 'Invalid tenant',
            ], 404);
        }

        // Attach tenant to request
        $request->attributes->set('tenant', $tenant);

        // Optional: make it globally accessible
        app()->instance('tenant', $tenant);

        return $next($request);
    }



}
