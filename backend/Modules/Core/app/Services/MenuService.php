<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Core\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

class MenuService
{
    /**
     * Get all menus with submenus.
     */
    public function getAll(string $userId): Collection
    {
        return Menu::where('userId', $userId)
            ->whereNull('parent_id')
            ->with([
                'children' => fn ($query) => $query
                    ->where('userId', $userId)
                    ->orderBy('sort_order'),
            ])
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Find a menu.
     */
    public function find(string $userId, int $id): Menu
    {
        return Menu::where('userId', $userId)
            ->with('children')
            ->findOrFail($id);
    }

    /**
     * Create or update menu.
     */
    public function save(
        string $userId,
        array $payload,
        ?int $id = null
    ): Menu {
        return DB::transaction(function () use (
            $userId,
            $payload,
            $id
        ) {
            $oldParentId = null;

            if ($id !== null) {
                $menu = Menu::where('userId', $userId)
                    ->findOrFail($id);

                $oldParentId = $menu->parent_id;
            } else {
                $menu = new Menu();
            }

            $parentId = $payload['parent_id'] ?? null;

            if ($parentId !== null) {
                $parent = Menu::where('userId', $userId)
                    ->whereNull('parent_id')
                    ->find($parentId);

                if (!$parent) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'Invalid parent menu selected.',
                    ]);
                }

                if ($id !== null && $id === (int) $parentId) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'A menu cannot be its own parent.',
                    ]);
                }
            }

            $menu->fill([
                ...$payload,
                'userId' => $userId,
            ]);

            $menu->save();

            // Update old parent status.
            if ($oldParentId && $oldParentId !== $parentId) {
                Menu::where('userId', $userId)
                    ->whereKey($oldParentId)
                    ->update([
                        'has_children' => Menu::where('userId', $userId)
                            ->where('parent_id', $oldParentId)
                            ->exists(),
                    ]);
            }

            // Update new parent status.
            if ($parentId !== null) {
                Menu::where('userId', $userId)
                    ->whereKey($parentId)
                    ->update(['has_children' => true]);
            }

            // Update this menu's child status.
            $menu->update([
                'has_children' => Menu::where('userId', $userId)
                    ->where('parent_id', $menu->id)
                    ->exists(),
            ]);

            return $menu->refresh();
        });
    }

    /**
     * Delete menu.
     */
    public function delete(string $userId, int $id): bool
    {
        return DB::transaction(function () use ($userId, $id) {
            $menu = Menu::where('userId', $userId)
                ->findOrFail($id);

            $parentId = $menu->parent_id;

            $deleted = (bool) $menu->delete();

            if ($parentId) {
                Menu::where('userId', $userId)
                    ->whereKey($parentId)
                    ->update([
                        'has_children' => Menu::where('userId', $userId)
                            ->where('parent_id', $parentId)
                            ->exists(),
                    ]);
            }

            return $deleted;
        });
    }
}
