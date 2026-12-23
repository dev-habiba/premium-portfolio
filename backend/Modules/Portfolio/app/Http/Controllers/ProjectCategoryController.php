<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Portfolio\Http\Requests\ProjectCategoryRequest;
use Modules\Portfolio\Services\ProjectCategoryService;


class ProjectCategoryController extends Controller
{
    public function __construct(
        protected ProjectCategoryService $projectCategoryService
    ) {}

    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('ProjectCategories', [
            'categories' => $this->projectCategoryService->getAll($userId),
            'nextSortOrder' => $this->projectCategoryService->getNextSortOrder($userId),

        ]);
    }

    public function store(ProjectCategoryRequest $request)
    {
        $this->projectCategoryService->save(
            $request->user()->userId,
            $request->validated()
        );

        return back();
    }

    public function update(
        ProjectCategoryRequest $request,
        int $project_category
    ) {
        $this->projectCategoryService->save(
            $request->user()->userId,
            $request->validated(),
            $project_category
        );

        return back();
    }

    public function destroy(
        Request $request,
        int $project_category
    ) {
        $this->projectCategoryService->delete(
            $request->user()->userId,
            $project_category
        );

        return back();
    }
}
