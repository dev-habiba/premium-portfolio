<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Core\Http\Requests\MediaCategoryRequest;
use Modules\Core\Services\MediaCategoryService;

class MediaCategoryController extends Controller
{
    public function __construct(
        protected MediaCategoryService $mediaCategoryService
    ) {}

    /**
     * Display all categories.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('MediaCategories', [
            'categories' => $this->mediaCategoryService->getAll($userId),
        ]);
    }

    /**
     * Store a new category.
     */
    public function store(MediaCategoryRequest $request)
    {
        $this->mediaCategoryService->save(
            $request->user()->userId,
            $request->validated()
        );

        return back();
    }

    /**
     * Update an existing category.
     */
    public function update(
        MediaCategoryRequest $request,
        int $media_category
    ) {
        $this->mediaCategoryService->save(
            $request->user()->userId,
            $request->validated(),
            $media_category
        );

        return back();
    }

    /**
     * Delete a category.
     */
    public function destroy(
        Request $request,
        int $media_category
    ) {
        $this->mediaCategoryService->delete(
            $request->user()->userId,
            $media_category
        );

        return back();
    }
}
