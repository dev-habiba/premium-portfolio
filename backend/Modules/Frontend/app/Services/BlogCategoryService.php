<?php

namespace Modules\Frontend\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Frontend\Models\BlogCategory;

class BlogCategoryService
{
    public function getAll(string $userId)
    {
        return BlogCategory::where('userId', $userId)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return BlogCategory::where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return (BlogCategory::where('userId', $userId)
            ->max('sort_order') ?? 0) + 1;
    }

    public function find(string $userId, int $id): ?BlogCategory
    {
        return BlogCategory::where('userId', $userId)
            ->find($id);
    }

    public function save(string $userId, array $data, ?int $id = null): BlogCategory
    {
        return DB::transaction(function () use ($userId, $data, $id) {

            $category = $id
                ? $this->find($userId, $id)
                : new BlogCategory();

            if (!$category) {
                abort(404);
            }

            $slug = $data['slug'] ?: Str::slug($data['name']);

            $slug = $this->makeUniqueSlug(
                $userId,
                $slug,
                $id
            );

            $category->fill([
                'userId' => $userId,
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'sort_order' => $data['sort_order'],
                'is_active' => $data['is_active'],
            ]);

            $category->save();

            return $category;
        });
    }

    private function makeUniqueSlug(
        string $userId,
        string $slug,
        ?int $ignoreId = null
    ): string {
        $originalSlug = $slug;
        $counter = 1;

        while (
            BlogCategory::where('userId', $userId)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function delete(string $userId, int $id): bool
    {
        $category = $this->find($userId, $id);

        if (!$category) {
            abort(404);
        }

        return (bool) $category->delete();
    }
}
