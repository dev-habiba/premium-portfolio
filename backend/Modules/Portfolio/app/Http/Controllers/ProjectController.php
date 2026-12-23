<?php

namespace Modules\Portfolio\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Modules\Core\Models\Media;
use Modules\Portfolio\Http\Requests\ProjectRequest;
use Modules\Portfolio\Models\ProjectCategory;
use Modules\Portfolio\Services\ProjectService;
use Modules\Portfolio\Models\Skill;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectService $projectService
    ) {}

    public function index()
    {
        $userId = Auth::user()->userId;

        // Media Library Images
        $media = Media::where('userId', $userId)
            ->where('mime_type', 'like', 'image/%')
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'original_name' => $item->original_name,
                    'file_path' => $item->file_path,
                    'alt_text' => $item->alt_text,
                    'url' => Storage::disk($item->disk)
                        ->url($item->file_path),
                ];
            });

        // Project List with Skills and Images
        $projects = $this->projectService->getAll($userId)
            ->map(function ($project) {

                // Thumbnail URL
                if ($project->thumbnail) {
                    $project->thumbnail->url = Storage::disk(
                        $project->thumbnail->disk
                    )->url($project->thumbnail->file_path);
                }

                // Project Gallery Image URLs
                foreach ($project->images as $image) {
                    if ($image->media) {
                        $image->media->url = Storage::disk(
                            $image->media->disk
                        )->url($image->media->file_path);
                    }
                }

                return $project;
            });

        return Inertia::render('Projects', [
            'projects' => $projects,

            'categories' => ProjectCategory::where('userId', $userId)
                ->orderBy('sort_order')
                ->get(['id', 'name']),

            'skills' => Skill::where('userId', $userId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'category', 'icon']),

            'media' => $media,

            'nextSortOrder' => $this->projectService
                ->getNextSortOrder($userId),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        $this->projectService->save(
            $request->validated(),
            Auth::user()->userId
        );

        return back();
    }

    public function update(ProjectRequest $request, int $id)
    {
        $this->projectService->save(
            $request->validated(),
            Auth::user()->userId,
            $id
        );

        return back();
    }

    public function destroy(int $id)
    {
        $this->projectService->delete(
            $id,
            Auth::user()->userId
        );

        return back();
    }
}
