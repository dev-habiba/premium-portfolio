<?php

namespace Modules\Frontend\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Frontend\Models\Tag;

class TagService
{
    private function userId(): string
    {
        return Auth::user()->userId;
    }

    public function getAll()
    {
        return Tag::where('userId', $this->userId())
            ->latest()
            ->get();
    }

    public function getNextSortOrder(): int
    {
        return 1;
    }

    public function find(int $id): Tag
    {
        return Tag::where('userId', $this->userId())
            ->findOrFail($id);
    }

    private function generateUniqueSlug(string $name, ?string $slug = null, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($slug ?: $name);

        if ($baseSlug === '') {
            $baseSlug = 'tag';
        }

        $uniqueSlug = $baseSlug;
        $counter = 1;

        while (
            Tag::where('userId', $this->userId())
                ->where('slug', $uniqueSlug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $uniqueSlug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $uniqueSlug;
    }

    public function save(array $data, ?int $id = null): Tag
    {
        return DB::transaction(function () use ($data, $id) {

            $tag = $id
                ? $this->find($id)
                : new Tag();

            $tag->userId = $this->userId();
            $tag->name = $data['name'];

            $tag->slug = $this->generateUniqueSlug(
                $data['name'],
                $data['slug'] ?? null,
                $id
            );

            $tag->save();

            return $tag;
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $tag = $this->find($id);

            return $tag->delete();
        });
    }
}
