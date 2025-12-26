<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait TenantCache
{
    /**
     * Get or create a cached value for a tenant.
     *
     * @param string $keySuffix
     * @param int $minutes
     * @param callable $callback
     * @return mixed
     */
    
    protected function cacheForTenant(string $keySuffix, callable $callback)
   {
       $tenant = app('tenant');
       $cacheKey = "tenant_{$tenant->id}_{$keySuffix}";
   
       // Check if caching is enabled
       if (!config('menu.cache_enabled')) {
           return $callback();
       }
   
       $minutes = config('menu.cache_ttl', 60);
   
       return cache()->remember($cacheKey, $minutes, $callback);
   }


    /**
     * Clear cached value for a tenant.
     *
     * @param string $keySuffix
     */
    protected function forgetTenantCache(string $keySuffix)
    {
        $tenant = app('tenant');
        $cacheKey = "tenant_{$tenant->id}_{$keySuffix}";

        Cache::forget($cacheKey);
    }
}
