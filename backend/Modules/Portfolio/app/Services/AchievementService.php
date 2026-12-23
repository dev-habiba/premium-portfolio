<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Modules\Portfolio\Models\Achievement;

class AchievementService
{
    public function getAll(string $userId)
    {
        return Achievement::with('media')
            ->where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Achievement::with('media')
            ->where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Achievement::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(string $userId, int $id): ?Achievement
    {
        return Achievement::with('media')
            ->where('userId', $userId)
            ->find($id);
    }

    public function save(
        array $data,
        string $userId,
        ?Achievement $achievement = null
    ): Achievement {
        return DB::transaction(function () use ($data, $userId, $achievement) {

            $data['userId'] = $userId;
            $data['sort_order'] = $data['sort_order'] ?? 0;

            if (!$achievement) {
                $achievement = new Achievement();
            }

            $achievement->fill($data);
            $achievement->save();

            return $achievement->refresh()->load('media');
        });
    }

    public function delete(string $userId, int $id): bool
    {
        $achievement = Achievement::where('userId', $userId)
            ->find($id);

        if (!$achievement) {
            return false;
        }

        return $achievement->delete();
    }
}
