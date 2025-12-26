<?php

namespace App\Http\Controllers\Api;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuCategoryController extends Controller
{
    public function store(Request $request, string $menuId)
    {
        $menu = Menu::where('tenant_id', app('tenant')->id)
            ->findOrFail($menuId);

        $this->authorize('update', $menu);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'integer',
        ]);

        $category = MenuCategory::create([
            'menu_id' => $menu->id,
            ...$data,
        ]);

        return response()->json($category, 201);
    }
}

