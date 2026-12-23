<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Portfolio\Http\Requests\EducationRequest;
use Modules\Portfolio\Services\EducationService;

class EducationController extends Controller
{
    public function __construct(
        protected EducationService $educationService
    ) {}

    public function index()
    {
        $userId = Auth::user()->userId;

        return Inertia::render('Educations', [
            'educations' => $this->educationService->getAll($userId),
            'nextSortOrder' => $this->educationService->getNextSortOrder($userId),
        ]);
    }

    public function store(EducationRequest $request)
    {
        $this->educationService->save(
            Auth::user()->userId,
            $request->validated()
        );

        return back();
    }

    public function update(EducationRequest $request, int $id)
    {
        $this->educationService->save(
            Auth::user()->userId,
            $request->validated(),
            $id
        );

        return back();
    }

    public function destroy(int $id)
    {
        $this->educationService->delete(
            Auth::user()->userId,
            $id
        );

        return back();
    }
}
