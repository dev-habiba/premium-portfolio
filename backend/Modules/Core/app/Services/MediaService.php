<?php

namespace Modules\Core\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Core\Models\Media;
use Modules\Core\Models\MediaCategory;
use Illuminate\Support\Collection;

class MediaService
{
    /**
     * Get all media for a user.
     */
    public function getAll(string $userId): Collection
    {
        return Media::with('category')
            ->where('userId', $userId)
            ->latest()
            ->get();
    }

    /**
     * Get media by category.
     */
    public function getByCategory(
        string $userId,
        int $categoryId
    ): Collection {
        return Media::with('category')
            ->where('userId', $userId)
            ->where('category_id', $categoryId)
            ->latest()
            ->get();
    }

    /**
     * Find a media by ID.
     */
    public function find(string $userId, int $id): Media
    {
        return Media::with('category')
            ->where('userId', $userId)
            ->findOrFail($id);
    }

    /**
     * Save and Update media.
     */
    public function save(
        string $userId,
        array $data,
        ?int $id = null
    ): Media {
        return DB::transaction(function () use ($userId, $data, $id) {

            $media = $id
                ? Media::where('userId', $userId)->findOrFail($id)
                : new Media();

            // Verify category belongs to the logged-in user.
            if (!empty($data['category_id'])) {
                MediaCategory::where('userId', $userId)
                    ->findOrFail($data['category_id']);
            }

            $oldFilePath = $media->exists
                ? $media->file_path
                : null;

            $oldDisk = $media->exists
                ? $media->disk
                : 'public';

            if (isset($data['file']) && $data['file'] instanceof UploadedFile) {
                $file = $data['file'];

                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                $filePath = $file->storeAs(
                    "media/{$userId}",
                    $fileName,
                    'public'
                );

                $data['original_name'] = $file->getClientOriginalName();
                $data['file_name'] = $fileName;
                $data['disk'] = 'public';
                $data['file_path'] = $filePath;
                $data['mime_type'] = $file->getMimeType();
                $data['extension'] = $file->getClientOriginalExtension();
                $data['file_size'] = $file->getSize();
            }

            unset($data['file']);

            $data['userId'] = $userId;

            $media->fill($data);
            $media->save();

            // Delete previous file after successful replacement.
            if (
                $oldFilePath &&
                isset($filePath) &&
                $oldFilePath !== $filePath
            ) {
                Storage::disk($oldDisk)->delete($oldFilePath);
            }

            return $media->load('category');
        });
    }

    /**
     * Delete media and its physical file.
     */
    public function delete(string $userId, int $id): bool
    {
        return DB::transaction(function () use ($userId, $id) {

            $media = Media::where('userId', $userId)
                ->findOrFail($id);

            $disk = $media->disk;
            $filePath = $media->file_path;

            $deleted = (bool) $media->delete();

            if ($deleted && $filePath) {
                Storage::disk($disk)->delete($filePath);
            }

            return $deleted;
        });
    }
}
