<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Frontend\Http\Requests\BlogCategoryRequest;
use Modules\Frontend\Services\BlogCategoryService;

class BlogCategoryController extends Controller
{
    public function __construct(
        protected BlogCategoryService $blogCategoryService
    ) {}

    public function index(): Response
    {
        $userId = Auth::user()->userId;

        return Inertia::render('BlogCategories', [
            'blogCategories' => $this->blogCategoryService->getAll($userId),
            'nextSortOrder' => $this->blogCategoryService->getNextSortOrder($userId),
        ]);
    }

    public function store(BlogCategoryRequest $request): RedirectResponse
    {
        $this->blogCategoryService->save(
            Auth::user()->userId,
            $request->validated()
        );

        return back();
    }

    public function update(
        BlogCategoryRequest $request,
        int $id
    ): RedirectResponse {
        $this->blogCategoryService->save(
            Auth::user()->userId,
            $request->validated(),
            $id
        );

        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->blogCategoryService->delete(
            Auth::user()->userId,
            $id
        );

        return back();
    }
}
