<?php

namespace Modules\Core\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Modules\Core\Models\Setting;
use Illuminate\Support\Collection;
use Throwable;

class SettingService
{
    /**
     * Get all settings for a user.
     */
    public function getAll(string $userId): Collection
    {
        return Setting::where('userId', $userId)
            ->orderBy('group_name')
            ->orderBy('setting_key')
            ->get();
    }

    /**
     * Get settings by group.
     */
    public function getByGroup(
        string $userId,
        string $groupName
    ): Collection {
        return Setting::where('userId', $userId)
            ->where('group_name', $groupName)
            ->orderBy('setting_key')
            ->get();
    }

    /**
     * Find a single setting.
     */
    public function find(
        string $userId,
        int $id
    ): ?Setting {
        return Setting::where('userId', $userId)
            ->find($id);
    }

    /**
     * Create or update a setting.
     */
    
    public function save(
        string $userId,
        array $payload,
        ?int $id = null
    ): Setting {
        $uploadedImage = $payload['image'] ?? null;

        unset($payload['image']);

        $oldImage = null;
        $newImage = null;

        if ($id !== null) {
            $setting = Setting::where('userId', $userId)
                ->findOrFail($id);

            if ($setting->type === 'image') {
                $oldImage = $setting->setting_value;
            }
        }

        try {
            $result = DB::transaction(function () use (
                $userId,
                $payload,
                $id,
                $uploadedImage,
                &$newImage
            ) {
                if ($id !== null) {
                    $setting = Setting::where('userId', $userId)
                        ->findOrFail($id);

                    if ($uploadedImage instanceof UploadedFile) {
                        $newImage = $uploadedImage->store(
                            "settings/{$userId}",
                            'public'
                        );

                        $payload['setting_value'] = $newImage;
                    }

                    $setting->update($payload);

                    return $setting->refresh();
                }

                if ($uploadedImage instanceof UploadedFile) {
                    $newImage = $uploadedImage->store(
                        "settings/{$userId}",
                        'public'
                    );

                    $payload['setting_value'] = $newImage;
                }

                return Setting::create([
                    ...$payload,
                    'userId' => $userId,
                ]);
            });

            // Delete old image after successful update.
            if (
                $newImage &&
                $oldImage &&
                $oldImage !== $newImage
            ) {
                Storage::disk('public')->delete($oldImage);
            }

            return $result;

        } catch (Throwable $exception) {
            // Delete newly uploaded image if database operation fails.
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }
    }


    /**
     * Delete a setting.
     */
    public function delete(
        string $userId,
        int $id
    ): bool {
        $setting = Setting::where('userId', $userId)
            ->findOrFail($id);

        $imagePath = $setting->type === 'image'
            ? $setting->setting_value
            : null;

        $deleted = DB::transaction(function () use ($setting) {
            return (bool) $setting->delete();
        });

        if ($deleted && $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return $deleted;
    }

    /**
     * Get public settings.
     */
    public function getPublicSettings(string $userId): Collection
    {
        return Setting::where('userId', $userId)
            ->where('is_public', true)
            ->orderBy('group_name')
            ->orderBy('setting_key')
            ->get();
    }
}
