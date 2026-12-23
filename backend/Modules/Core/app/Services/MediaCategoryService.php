<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Core\Models\MediaCategory;
use Illuminate\Database\Eloquent\Collection;

class MediaCategoryService
{
    /**
     * Get all categories for a user.
     */
    public function getAll(string $userId): Collection
    {
        return MediaCategory::where('userId', $userId)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get active categories.
     */
    public function getActive(string $userId): Collection
    {
        return MediaCategory::where('userId', $userId)
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Find a category.
     */
    public function find(string $userId, int $id): MediaCategory
    {
        return MediaCategory::where('userId', $userId)
            ->findOrFail($id);
    }

    /**
     * Save category.
     */
    public function save(
        string $userId,
        array $payload,
        ?int $id = null
    ): MediaCategory {
        return DB::transaction(function () use ($userId, $payload, $id) {

            $category = $id !== null
                ? MediaCategory::where('userId', $userId)->findOrFail($id)
                : new MediaCategory();

            $baseSlug = Str::slug($payload['name']);

            $slug = $baseSlug;
            $counter = 1;

            while (
                MediaCategory::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when(
                        $id !== null,
                        fn ($query) => $query->where('id', '!=', $id)
                    )
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . ++$counter;
            }

            $sortOrder = $payload['sort_order']
                ?? (
                    MediaCategory::where('userId', $userId)
                        ->max('sort_order') + 1
                );

            $category->fill([
                'userId' => $userId,
                'name' => $payload['name'],
                'slug' => $slug,
                'description' => $payload['description'] ?? null,
                'sort_order' => $sortOrder,
                'is_active' => $payload['is_active'],
            ]);

            $category->save();

            return $category->refresh();
        });
    }

    /**
     * Delete category.
     */
    public function delete(string $userId, int $id): bool
    {
        $category = MediaCategory::where('userId', $userId)
            ->findOrFail($id);

        return (bool) $category->delete();
    }
}
