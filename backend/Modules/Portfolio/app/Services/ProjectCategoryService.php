<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Portfolio\Models\ProjectCategory;

class ProjectCategoryService
{
    public function getNextSortOrder(string $userId): int
    {
        return (int) (
            ProjectCategory::where('userId', $userId)
                ->max('sort_order') ?? 0
        ) + 1;
    }


    public function getAll(string $userId)
    {
        return ProjectCategory::where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return ProjectCategory::where('userId', $userId)
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function find(string $userId, int $id): ProjectCategory
    {
        return ProjectCategory::where('userId', $userId)
            ->findOrFail($id);
    }

    public function save(
        string $userId,
        array $data,
        ?int $id = null
    ): ProjectCategory {
        return DB::transaction(function () use ($userId, $data, $id) {

            $category = $id
                ? $this->find($userId, $id)
                : new ProjectCategory();

            $slug = Str::slug($data['name']);

            $originalSlug = $slug;
            $counter = 1;

            while (
                ProjectCategory::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $sortOrder = $data['sort_order'] ?? null;

            if ($sortOrder === null) {
                $sortOrder = ProjectCategory::where('userId', $userId)
                    ->max('sort_order') + 1;
            }

            $category->fill([
                'userId' => $userId,
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'sort_order' => $sortOrder,
                'is_active' => $data['is_active'],
            ]);

            $category->save();

            return $category;
        });
    }

    public function delete(string $userId, int $id): bool
    {
        $category = $this->find($userId, $id);

        return (bool) $category->delete();
    }

}
