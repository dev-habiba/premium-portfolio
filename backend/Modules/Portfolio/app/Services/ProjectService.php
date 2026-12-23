<?php

namespace Modules\Portfolio\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Portfolio\Models\Project;
use Modules\Portfolio\Models\ProjectImage;
use Modules\Portfolio\Models\Skill;;

class ProjectService
{
    public function getAll(string $userId)
    {
        return Project::with([
                'category',
                'thumbnail',
                'skills',
                'images.media',
            ])
            ->where('userId', $userId)
            ->orderBy('sort_order')
            ->latest('id')
            ->get();
    }

    public function getPublished(string $userId)
    {
        return Project::with([
                'category',
                'thumbnail',
                'skills',
                'images.media',
            ])
            ->where('userId', $userId)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return (int) Project::where('userId', $userId)
            ->max('sort_order') + 1;
    }

    public function find(int $id, string $userId): Project
    {
        return Project::where('userId', $userId)
            ->with(['category', 'thumbnail', 'skills', 'images.media'])
            ->findOrFail($id);
    }

    public function save(array $data, string $userId, ?int $id = null): Project
    {
        return DB::transaction(function () use ($data, $userId, $id) {

            // Extract relationship data
            $skillIds = $data['skills'] ?? [];
            $images = $data['images'] ?? [];

            unset($data['skills'], $data['images']);

            // Find or create project
            $project = $id
                ? $this->find($id, $userId)
                : new Project();

            // Generate unique slug
            $slug = Str::slug($data['title']);

            $baseSlug = $slug;
            $counter = 1;

            while (
                Project::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $data['userId'] = $userId;
            $data['slug'] = $slug;

            $data['sort_order'] = $data['sort_order']
                ?? $this->getNextSortOrder($userId);

            // Save main project
            $project->fill($data);
            $project->save();

            // Save Project Skills
            $skillSyncData = [];

            foreach ($skillIds as $skillId) {
                $skillSyncData[$skillId] = [
                    'userId' => $userId,
                ];
            }

            $project->skills()->sync($skillSyncData);

            // Save Project Images
            $mediaIds = [];

            foreach ($images as $imageData) {
                $mediaId = (int) $imageData['media_id'];

                $mediaIds[] = $mediaId;

                $projectImage = $project->images()
                    ->firstOrNew([
                        'media_id' => $mediaId,
                    ]);

                $projectImage->userId = $userId;
                $projectImage->media_id = $mediaId;
                $projectImage->caption = $imageData['caption'] ?? null;
                $projectImage->sort_order = $imageData['sort_order'] ?? 0;

                $projectImage->save();
            }

            // Remove images no longer selected
            if (count($mediaIds)) {
                $project->images()
                    ->whereNotIn('media_id', $mediaIds)
                    ->delete();
            } else {
                $project->images()->delete();
            }

            return $project->load([
                'category',
                'thumbnail',
                'skills',
                'images.media',
            ]);
        });
    }

    public function delete(int $id, string $userId): bool
    {
        $project = $this->find($id, $userId);

        // Database cascade deletes project_skill and project_images.
        // Original Media Library files remain untouched.
        return (bool) $project->delete();
    }
}
