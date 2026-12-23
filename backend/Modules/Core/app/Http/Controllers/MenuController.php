<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Core\Http\Requests\MenuRequest;
use Modules\Core\Services\MenuService;
use Modules\Core\Models\Menu;
use Inertia\Inertia;

class MenuController extends Controller
{
    public function __construct(
        protected MenuService $menuService
    ) {}

    /**
     * Display menus.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('Menus', [
            'menus' => $this->menuService->getAll($userId),

            'parentMenus' => Menu::where('userId', $userId)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get(['id', 'title', 'sort_order']),
        ]);
    }

    /**
     * Store menu.
     */
    public function store(MenuRequest $request)
    {
        $this->menuService->save(
            $request->user()->userId,
            $request->validated()
        );

        return back();
    }

    /**
     * Update menu.
     */
    public function update(MenuRequest $request, int $id)
    {
        $this->menuService->save(
            $request->user()->userId,
            $request->validated(),
            $id
        );

        return back();
    }

    /**
     * Delete menu.
     */
    public function destroy(Request $request, int $id)
    {
        $this->menuService->delete(
            $request->user()->userId,
            $id
        );

        return back();
    }
}
