<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Modules\Portfolio\Models\Education;

class EducationService
{
    public function getAll(string $userId)
    {
        return Education::where('userId', $userId)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Education::where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Education::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(string $userId, int $id): Education
    {
        return Education::where('userId', $userId)
            ->findOrFail($id);
    }

    public function save(
        string $userId,
        array $data,
        ?int $id = null
    ): Education {
        return DB::transaction(function () use ($userId, $data, $id) {

            $education = $id
                ? $this->find($userId, $id)
                : new Education();

            if ($id === null) {
                $education->userId = $userId;
            }

            if (!empty($data['is_current'])) {
                $data['end_date'] = null;
            }

            $education->fill($data);
            $education->save();

            return $education->refresh();
        });
    }

    public function delete(string $userId, int $id): bool
    {
        return $this->find($userId, $id)->delete();
    }
}
