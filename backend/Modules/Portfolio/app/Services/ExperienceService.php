<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Modules\Portfolio\Models\Experience;

class ExperienceService
{
    public function getAll(string $userId)
    {
        return Experience::where('userId', $userId)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Experience::where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Experience::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(string $userId, int $id): Experience
    {
        return Experience::where('userId', $userId)
            ->findOrFail($id);
    }

    public function save(string $userId, array $data, ?int $id = null): Experience
    {
        return DB::transaction(function () use ($userId, $data, $id) {
            $experience = $id
                ? $this->find($userId, $id)
                : new Experience();

            if ($id === null) {
                $experience->userId = $userId;
            }

            if (!empty($data['is_current'])) {
                $data['end_date'] = null;
            }

            $experience->fill($data);
            $experience->save();

            return $experience->refresh();
        });
    }

    public function delete(string $userId, int $id): bool
    {
        return $this->find($userId, $id)->delete();
    }
}
