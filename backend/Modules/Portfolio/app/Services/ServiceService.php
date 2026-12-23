<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Portfolio\Models\Service;

class ServiceService
{
    public function getAll(string $userId)
    {
        return Service::with('image')
            ->where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Service::with('image')
            ->where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Service::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(string $userId, int $id): ?Service
    {
        return Service::with('image')
            ->where('userId', $userId)
            ->find($id);
    }

    public function save(
        array $data,
        string $userId,
        ?Service $service = null
    ): Service {
        return DB::transaction(function () use ($data, $userId, $service) {

            $data['userId'] = $userId;

            $slug = !empty($data['slug'])
                ? Str::slug($data['slug'])
                : Str::slug($data['title']);

            $originalSlug = $slug;
            $counter = 1;

            while (
                Service::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when($service, fn ($query) => $query->where('id', '!=', $service->id))
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $data['slug'] = $slug;
            $data['sort_order'] = $data['sort_order'] ?? 0;

            if (!$service) {
                $service = new Service();
            }

            $service->fill($data);
            $service->save();

            return $service->refresh()->load('image');
        });
    }

    public function delete(string $userId, int $id): bool
    {
        $service = $this->find($userId, $id);

        if (!$service) {
            return false;
        }

        return $service->delete();
    }
}
