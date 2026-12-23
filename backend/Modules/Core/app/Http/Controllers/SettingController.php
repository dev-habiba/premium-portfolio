<?php

namespace Modules\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Core\Http\Requests\SettingRequest;
use Modules\Core\Services\SettingService;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    /**
     * Display all settings.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('Settings', [
            'settings' => $this->settingService->getAll($userId),
        ]);
    }

    /**
     * Store a new setting.
     */
    public function store(SettingRequest $request)
    {
        $userId = $request->user()->userId;

        $validated = $request->validated();

        $this->settingService->save($userId, $validated);
    }

    /**
     * Show edit setting page.
     */
    public function edit(Request $request, int $id)
    {
        $userId = $request->user()->userId;

        $setting = $this->settingService->find($userId, $id);

        abort_if(!$setting, 404);
    }

    /**
     * Update an existing setting.
     */
    public function update(SettingRequest $request, int $id)
    {
        $userId = $request->user()->userId;

        $setting = $this->settingService->find($userId, $id);

        abort_if(!$setting, 404);

        $validated = $request->validated();

        $this->settingService->save(
            $userId,
            $validated,
            $id
        );
    }

    /**
     * Delete a setting.
     */
    public function destroy(Request $request, int $id)
    {
        $userId = $request->user()->userId;

        $this->settingService->delete($userId, $id);
    }
}
