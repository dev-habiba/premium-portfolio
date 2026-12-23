<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Portfolio\Http\Requests\ExperienceRequest;
use Modules\Portfolio\Services\ExperienceService;

class ExperienceController extends Controller
{
    public function __construct(
        protected ExperienceService $experienceService
    ) {}

    public function index()
    {
        $userId = Auth::user()->userId;

        return Inertia::render('Experiences', [
            'experiences' => $this->experienceService->getAll($userId),
            'nextSortOrder' => $this->experienceService->getNextSortOrder($userId),
        ]);
    }

    public function store(ExperienceRequest $request)
    {
        $this->experienceService->save(
            Auth::user()->userId,
            $request->validated()
        );

        return back();
    }

    public function update(ExperienceRequest $request, int $id)
    {
        $this->experienceService->save(
            Auth::user()->userId,
            $request->validated(),
            $id
        );

        return back();
    }

    public function destroy(int $id)
    {
        $this->experienceService->delete(
            Auth::user()->userId,
            $id
        );

        return back();
    }
}
