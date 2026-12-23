<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Core\Models\Media;
use Modules\Portfolio\Http\Requests\ServiceRequest;
use Modules\Portfolio\Services\ServiceService;


class ServiceController extends Controller
{
    public function __construct(
        protected ServiceService $serviceService
    ) {}

    public function index(): Response
    {
        $userId = Auth::user()->userId;

        $services = $this->serviceService->getAll($userId)
            ->map(function ($service) {
                $service->image_url = $service->image
                    ? Storage::disk($service->image->disk)
                        ->url($service->image->file_path)
                    : null;

                return $service;
            });

        $media = Media::where('userId', $userId)
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                $item->url = Storage::disk($item->disk)
                    ->url($item->file_path);

                return $item;
            });

        return Inertia::render('Services', [
            'services' => $services,
            'media' => $media,
            'nextSortOrder' => $this->serviceService
                ->getNextSortOrder($userId),
        ]);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $this->serviceService->save(
            $request->validated(),
            Auth::user()->userId
        );

        return back();
    }

    public function update(
        ServiceRequest $request,
        int $service
    ): RedirectResponse {
        $userId = Auth::user()->userId;

        $existingService = $this->serviceService->find(
            $userId,
            $service
        );

        abort_if(!$existingService, 404);

        $this->serviceService->save(
            $request->validated(),
            $userId,
            $existingService
        );

        return back();
    }

    public function destroy(int $service): RedirectResponse
    {
        $deleted = $this->serviceService->delete(
            Auth::user()->userId,
            $service
        );

        abort_if(!$deleted, 404);

        return back();
    }
}
