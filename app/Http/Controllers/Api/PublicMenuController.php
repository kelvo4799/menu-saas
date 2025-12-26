<?php

namespace App\Http\Controllers\Api;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Traits\TenantCache;

class PublicMenuController extends Controller
{
   use TenantCache;
   
    public function show(Request $request)
    {
        $tenant = app('tenant');

        // Fetch active menus with categories and items
        $menus = $this->cacheForTenant('public_menu', function () {
            return Menu::where('tenant_id', app('tenant')->id)
                ->where('is_active', true)
                ->with(['categories.items'])
                ->get();
        });
        
        return response()->json([
            'success' => true,
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'subdomain' => $tenant->subdomain,
            ],
            'data' => $menus,
        ]);
    }
}

