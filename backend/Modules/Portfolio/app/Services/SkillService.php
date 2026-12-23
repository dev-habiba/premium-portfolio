<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Portfolio\Models\Skill;

class SkillService
{
    public function getAll(string $userId)
    {
        return Skill::where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Skill::where('userId', $userId)
            ->active()
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return (int) (
            Skill::where('userId', $userId)
                ->max('sort_order') ?? 0
        ) + 1;
    }

    public function find(string $userId, int $id): Skill
    {
        return Skill::where('userId', $userId)
            ->findOrFail($id);
    }

    public function save(
        string $userId,
        array $data,
        ?int $id = null
    ): Skill {
        return DB::transaction(function () use ($userId, $data, $id) {

            $skill = $id
                ? $this->find($userId, $id)
                : new Skill();

            // Generate unique slug
            $originalSlug = Str::slug($data['name']);
            $slug = $originalSlug;
            $counter = 1;

            while (
                Skill::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when(
                        $id,
                        fn ($query) => $query->where('id', '!=', $id)
                    )
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            // Automatic Sort Order
            $sortOrder = $data['sort_order'] ?? null;

            if ($sortOrder === null) {
                $sortOrder = $this->getNextSortOrder($userId);
            }

            $skill->fill([
                'userId' => $userId,
                'name' => $data['name'],
                'slug' => $slug,
                'category' => $data['category'] ?? null,
                'icon' => $data['icon'] ?? null,
                'proficiency' => $data['proficiency'] ?? null,
                'sort_order' => $sortOrder,
                'is_featured' => $data['is_featured'],
                'is_active' => $data['is_active'],
            ]);

            $skill->save();

            return $skill;
        });
    }

    public function delete(string $userId, int $id): bool
    {
        $skill = $this->find($userId, $id);

        return (bool) $skill->delete();
    }
}
