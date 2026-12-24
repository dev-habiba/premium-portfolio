<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Frontend\Http\Requests\PageRequest;
use Modules\Frontend\Services\PageService;

class PageController extends Controller
{
    public function __construct(
        protected PageService $pageService
    ) {}

    public function index(): Response
    {
        $userId = Auth::user()->userId;

        return Inertia::render('Pages', [
            'pages' => $this->pageService->getAll($userId),

            'nextSortOrder' => $this->pageService
                ->getNextSortOrder($userId),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $this->pageService->save(
            $request->validated(),
            Auth::user()->userId
        );

        return back();
    }

    public function update(
        PageRequest $request,
        int $id
    ): RedirectResponse {
        $this->pageService->save(
            $request->validated(),
            Auth::user()->userId,
            $id
        );

        return back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->pageService->delete(
            $id,
            Auth::user()->userId
        );

        return back();
    }
}
