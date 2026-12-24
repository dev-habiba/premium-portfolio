<?php

namespace Modules\Frontend\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Frontend\Models\Page;
use Modules\Frontend\Models\PageSection;

class PageService
{
    public function getAll(string $userId)
    {
        return Page::where('userId', $userId)
            ->with('sections')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();
    }

    public function getActive(string $userId)
    {
        return Page::where('userId', $userId)
            ->where('status', 'published')
            ->with([
                'sections' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->orderBy('sort_order')
            ->get();
    }

    public function getNextSortOrder(string $userId): int
    {
        return ((int) Page::where('userId', $userId)
            ->max('sort_order')) + 1;
    }

    public function find(int $id, string $userId): Page
    {
        return Page::where('userId', $userId)
            ->with('sections')
            ->findOrFail($id);
    }

    public function save(
        array $data,
        string $userId,
        ?int $id = null
    ): Page {
        return DB::transaction(function () use ($data, $userId, $id) {

            $sections = $data['page_sections'] ?? null;

            unset($data['page_sections']);

            $page = $id
                ? Page::where('userId', $userId)->findOrFail($id)
                : new Page();

            $data['userId'] = $userId;

            // Generate unique slug per user
            $slug = Str::slug($data['slug'] ?: $data['title']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                Page::where('userId', $userId)
                    ->where('slug', $slug)
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $data['slug'] = $slug;

            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = now();
            }

            if ($data['status'] !== 'published') {
                $data['published_at'] = null;
            }

            $data['sort_order'] ??= 0;

            $page->fill($data);
            $page->save();

            // Sync Page Sections
            if ($sections !== null) {
                $sectionIds = [];

                foreach ($sections as $sectionData) {
                    $sectionId = $sectionData['id'] ?? null;

                    $section = null;

                    if ($sectionId) {
                        $section = PageSection::where('userId', $userId)
                            ->where('page_id', $page->id)
                            ->find($sectionId);
                    }

                    $section ??= new PageSection();

                    $section->fill([
                        'userId' => $userId,
                        'page_id' => $page->id,
                        'section_key' => $sectionData['section_key'],
                        'title' => $sectionData['title'] ?? null,
                        'content' => $sectionData['content'] ?? null,
                        'settings' => $sectionData['settings'] ?? null,
                        'is_active' => $sectionData['is_active'],
                        'sort_order' => $sectionData['sort_order'] ?? 0,
                    ]);

                    $section->save();

                    $sectionIds[] = $section->id;
                }

                // Remove sections deleted from the modal
                $page->sections()
                    ->whereNotIn('id', $sectionIds)
                    ->delete();
            }

            return $page->load('sections');
        });
    }

    public function delete(int $id, string $userId): void
    {
        $page = Page::where('userId', $userId)->findOrFail($id);

        $page->delete();
    }
}
