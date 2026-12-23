<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Core\Models\Media;
use Modules\Portfolio\Http\Requests\AchievementRequest;
use Modules\Portfolio\Services\AchievementService;


class AchievementController extends Controller
{
    public function __construct(
        protected AchievementService $achievementService
    ) {}

    public function index(): Response
    {
        $userId = Auth::user()->userId;

        $achievements = $this->achievementService
            ->getAll($userId)
            ->map(function ($achievement) {

                $achievement->image_url = null;

                if ($achievement->media) {
                    $achievement->image_url = Storage::disk(
                        $achievement->media->disk
                    )->url($achievement->media->file_path);
                }

                return $achievement;
            });

        $media = Media::where('userId', $userId)
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                $item->url = Storage::disk($item->disk)
                    ->url($item->file_path);

                return $item;
            });

        return Inertia::render('Achievements', [
            'achievements' => $achievements,
            'media' => $media,
            'nextSortOrder' => $this->achievementService
                ->getNextSortOrder($userId),
        ]);
    }

    public function store(AchievementRequest $request): RedirectResponse
    {
        $this->achievementService->save(
            $request->validated(),
            Auth::user()->userId
        );

        return back();
    }

    public function update(
        AchievementRequest $request,
        int $achievement
    ): RedirectResponse {
        $userId = Auth::user()->userId;

        $existingAchievement = $this->achievementService
            ->find($userId, $achievement);

        abort_unless($existingAchievement, 404);

        $this->achievementService->save(
            $request->validated(),
            $userId,
            $existingAchievement
        );

        return back();
    }

    public function destroy(int $achievement): RedirectResponse
    {
        $deleted = $this->achievementService->delete(
            Auth::user()->userId,
            $achievement
        );

        abort_unless($deleted, 404);

        return back();
    }
}
