<?php

namespace App\Http\Controllers\Api;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request, string $categoryId)
    {
        $category = MenuCategory::whereHas('menu', function ($q) {
            $q->where('tenant_id', app('tenant')->id);
        })->findOrFail($categoryId);

        $this->authorize('update', $category->menu);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'available' => 'boolean',
        ]);

        $item = MenuItem::create([
            'category_id' => $category->id,
            ...$data,
        ]);

        return response()->json($item, 201);
    }
}

