<?php

namespace Modules\Frontend\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Core\Models\Media;
use Modules\Frontend\Models\BlogCategory;
use Modules\Frontend\Models\BlogPost;
use Modules\Frontend\Models\Tag;

class BlogPostService
{
    private function userId(): string
    {
        return Auth::user()->userId;
    }

    public function getAll()
    {
        return BlogPost::with([
            'category:id,name',
            'thumbnail:id,file_name,file_path,disk',
            'tags:id,name,slug',
        ])
            ->where('userId', $this->userId())
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getCategories()
    {
        return BlogCategory::where('userId', $this->userId())
            ->orderBy('sort_order')
            ->get(['id', 'name']);
    }

    public function getTags()
    {
        return Tag::where('userId', $this->userId())
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function getMedia()
    {
        return Media::where('userId', $this->userId())
            ->where('mime_type', 'like', 'image/%')
            ->latest('id')
            ->get()
            ->map(function ($media) {
                return [
                    'id' => $media->id,
                    'original_name' => $media->original_name,
                    'file_path' => $media->file_path,
                    'url' => Storage::disk($media->disk)
                        ->url($media->file_path),
                ];
            });
    }

    public function getNextSortOrder(): int
    {
        return (int) BlogPost::where('userId', $this->userId())
            ->max('sort_order') + 1;
    }

    public function find(int $id): BlogPost
    {
        return BlogPost::with([
            'category',
            'thumbnail',
            'tags',
        ])
            ->where('userId', $this->userId())
            ->findOrFail($id);
    }

    public function save(array $data, ?int $id = null): BlogPost
    {
        return DB::transaction(function () use ($data, $id) {

            $post = $id
                ? $this->find($id)
                : new BlogPost();

            $userId = $this->userId();

            // Verify category ownership.
            if (!empty($data['category_id'])) {
                abort_unless(
                    BlogCategory::where('userId', $userId)
                        ->where('id', $data['category_id'])
                        ->exists(),
                    422,
                    'Invalid blog category.'
                );
            }

            // Verify thumbnail ownership.
            if (!empty($data['thumbnail_id'])) {
                abort_unless(
                    Media::where('userId', $userId)
                        ->where('id', $data['thumbnail_id'])
                        ->where('mime_type', 'like', 'image/%')
                        ->exists(),
                    422,
                    'Invalid thumbnail.'
                );
            }

            // Verify selected tags belong to current user.
            $tagIds = array_values(array_unique(
                array_map('intval', $data['tags'] ?? [])
            ));

            if (count($tagIds) > 0) {
                $validTagCount = Tag::where('userId', $userId)
                    ->whereIn('id', $tagIds)
                    ->count();

                abort_unless(
                    $validTagCount === count($tagIds),
                    422,
                    'One or more selected tags are invalid.'
                );
            }

            // Generate unique slug.
            $slug = !empty($data['slug'])
                ? Str::slug($data['slug'])
                : Str::slug($data['title']);

            $originalSlug = $slug;
            $counter = 1;

            while (
                BlogPost::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when(
                        $id,
                        fn ($query) => $query->where('id', '!=', $id)
                    )
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $post->fill([
                'userId' => $userId,
                'category_id' => $data['category_id'] ?? null,
                'thumbnail_id' => $data['thumbnail_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'excerpt' => $data['excerpt'] ?? null,
                'content' => $data['content'],
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'status' => $data['status'],
                'is_featured' => $data['is_featured'],
                'sort_order' => $data['sort_order'],
                'published_at' => $data['published_at'] ?? null,
            ]);

            $post->save();

            // Sync tags with userId in pivot table.
            $post->tags()->syncWithPivotValues(
                $tagIds,
                ['userId' => $userId]
            );

            return $post;
        });
    }

    public function delete(int $id): void
    {
        $post = $this->find($id);

        DB::transaction(function () use ($post) {
            $post->tags()->detach();
            $post->delete();
        });
    }
}
