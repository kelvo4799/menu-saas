<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    /**
     * User can view menus belonging to their tenant
     */
    public function view(User $user, Menu $menu): bool
    {
        return $user->tenant_id === $menu->tenant_id;
    }

    /**
     * User can create menus (owner & admin)
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['owner', 'admin']);
    }

    /**
     * User can update menus (owner, admin, editor)
     */
    public function update(User $user, Menu $menu): bool
    {
        return $user->tenant_id === $menu->tenant_id
            && in_array($user->role, ['owner', 'admin', 'editor']);
    }

    /**
     * User can delete menus (owner only)
     */
    public function delete(User $user, Menu $menu): bool
    {
        return $user->tenant_id === $menu->tenant_id
            && $user->role === 'owner';
    }
}

