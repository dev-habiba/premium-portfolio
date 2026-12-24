<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Frontend\Http\Requests\BlogPostRequest;
use Modules\Frontend\Services\BlogPostService;


class BlogPostController extends Controller
{
    public function __construct(
        protected BlogPostService $blogPostService
    ) {}

    public function index(): Response
    {
        return Inertia::render('BlogPosts', [
            'blogPosts' => $this->blogPostService->getAll(),
            'categories' => $this->blogPostService->getCategories(),
            'tags' => $this->blogPostService->getTags(),
            'media' => $this->blogPostService->getMedia(),
            'nextSortOrder' => $this->blogPostService->getNextSortOrder(),
        ]);
    }

    public function store(BlogPostRequest $request): RedirectResponse
    {
        $this->blogPostService->save($request->validated());

        return back();
    }

    public function update(
        BlogPostRequest $request,
        int $id
    ): RedirectResponse {
        $this->blogPostService->save($request->validated(), $id);

        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->blogPostService->delete($id);

        return back();
    }
}
