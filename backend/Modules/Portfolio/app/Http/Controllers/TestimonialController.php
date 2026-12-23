<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Core\Models\Media;
use Modules\Portfolio\Http\Requests\TestimonialRequest;
use Modules\Portfolio\Services\TestimonialService;

class TestimonialController extends Controller
{
    public function __construct(
        protected TestimonialService $testimonialService
    ) {}

    public function index(): Response
    {
        $userId = Auth::user()->userId;

        $testimonials = $this->testimonialService->getAll($userId)
            ->map(function ($testimonial) {
                $testimonial->image_url = $testimonial->clientImage
                    ? Storage::disk($testimonial->clientImage->disk)
                        ->url($testimonial->clientImage->file_path)
                    : null;

                return $testimonial;
            });

        $media = Media::where('userId', $userId)
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                $item->url = Storage::disk($item->disk)
                    ->url($item->file_path);

                return $item;
            });

        return Inertia::render('Testimonials', [
            'testimonials' => $testimonials,
            'media' => $media,
            'nextSortOrder' => $this->testimonialService
                ->getNextSortOrder($userId),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->testimonialService->save(
            $request->validated(),
            Auth::user()->userId
        );

        return back();
    }

    public function update(
        TestimonialRequest $request,
        int $testimonial
    ): RedirectResponse {
        $userId = Auth::user()->userId;

        $existingTestimonial = $this->testimonialService
            ->find($userId, $testimonial);

        abort_if(!$existingTestimonial, 404);

        $this->testimonialService->save(
            $request->validated(),
            $userId,
            $existingTestimonial
        );

        return back();
    }

    public function destroy(int $testimonial): RedirectResponse
    {
        $deleted = $this->testimonialService->delete(
            Auth::user()->userId,
            $testimonial
        );

        abort_if(!$deleted, 404);

        return back();
    }

}
