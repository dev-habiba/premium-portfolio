<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Portfolio\Http\Requests\SkillRequest;
use Modules\Portfolio\Services\SkillService;

class SkillController extends Controller
{
    public function __construct(
        protected SkillService $skillService
    ) {}

    public function index(Request $request)
    {
        $userId = $request->user()->userId;

        return Inertia::render('Skills', [
            'skills' => $this->skillService->getAll($userId),
            'nextSortOrder' => $this->skillService->getNextSortOrder($userId),
        ]);
    }

    public function store(SkillRequest $request)
    {
        $this->skillService->save(
            $request->user()->userId,
            $request->validated()
        );

        return back();
    }

    public function update(
        SkillRequest $request,
        int $skill
    ) {
        $this->skillService->save(
            $request->user()->userId,
            $request->validated(),
            $skill
        );

        return back();
    }

    public function destroy(
        Request $request,
        int $skill
    ) {
        $this->skillService->delete(
            $request->user()->userId,
            $skill
        );

        return back();
    }
}
