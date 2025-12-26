<?php

namespace App\Http\Controllers\Api;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return Menu::where('tenant_id', app('tenant')->id)->get();
    }

    public function store(Request $request)
    {
        $this->authorize('create', Menu::class);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $menu = Menu::create([
            'tenant_id' => app('tenant')->id,
            ...$data,
        ]);

        return response()->json($menu, 201);
    }

    public function update(Request $request, string $id)
    {
        $menu = Menu::where('tenant_id', app('tenant')->id)
            ->findOrFail($id);

        $this->authorize('update', $menu);

        $data = $request->validate([
            'name' => 'string|max:255',
            'is_active' => 'boolean',
        ]);

        $menu->update($data);

        return response()->json($menu);
    }

    public function destroy(string $id)
    {
        $menu = Menu::where('tenant_id', app('tenant')->id)
            ->findOrFail($id);

        $this->authorize('delete', $menu);

        $menu->delete();

        return response()->noContent();
    }
}
