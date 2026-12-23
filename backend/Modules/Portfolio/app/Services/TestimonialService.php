<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Modules\Portfolio\Models\Testimonial;

class TestimonialService
{
    public function getAll(string $userId)
    {
        return Testimonial::with('clientImage')
            ->where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Testimonial::with('clientImage')
            ->where('userId', $userId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Testimonial::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(string $userId, int $id): ?Testimonial
    {
        return Testimonial::with('clientImage')
            ->where('userId', $userId)
            ->find($id);
    }

    public function save(
        array $data,
        string $userId,
        ?Testimonial $testimonial = null
    ): Testimonial {
        return DB::transaction(function () use ($data, $userId, $testimonial) {
            $testimonial ??= new Testimonial();

            $data['userId'] = $userId;
            $data['sort_order'] = $data['sort_order'] ?? 0;

            $testimonial->fill($data);
            $testimonial->save();

            return $testimonial->refresh()->load('clientImage');
        });
    }

    public function delete(string $userId, int $id): bool
    {
        $testimonial = $this->find($userId, $id);

        if (!$testimonial) {
            return false;
        }

        // Media Library-এর image delete করা হবে না।
        return (bool) $testimonial->delete();
    }
}
