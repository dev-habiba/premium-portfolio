<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Core\Http\Requests\MediaRequest;
use Modules\Core\Services\MediaService;
use Modules\Core\Models\MediaCategory;

class MediaController extends Controller
{
    public function __construct(
        protected MediaService $mediaService
    ) {}

    /**
     * Display all media.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('Media', [
            'media' => $this->mediaService->getAll($userId),
            'categories' => MediaCategory::where('userId', $userId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    /**
     * Store media.
     */
    public function store(MediaRequest $request)
    {
        $this->mediaService->save(
            $request->user()->userId,
            $request->validated()
        );

        return back();
    }

    /**
     * Update media.
     */
    public function update(MediaRequest $request, int $media)
    {
        $this->mediaService->save(
            $request->user()->userId,
            $request->validated(),
            $media
        );

        return back();
    }

    /**
     * Delete media.
     */
    public function destroy(Request $request, int $media)
    {
        $this->mediaService->delete(
            $request->user()->userId,
            $media
        );

        return back();
    }
}
