<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Frontend\Http\Requests\TagRequest;
use Modules\Frontend\Services\TagService;

class TagController extends Controller
{
    public function __construct(
        protected TagService $tagService
    ) {}

    public function index(): Response
    {
        return Inertia::render('Tags', [
            'tags' => $this->tagService->getAll(),
            'nextSortOrder' => $this->tagService->getNextSortOrder(),
        ]);
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $this->tagService->save($request->validated());

        return back();
    }

    public function update(TagRequest $request, int $id): RedirectResponse
    {
        $this->tagService->save($request->validated(), $id);

        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->tagService->delete($id);

        return back();
    }
}
