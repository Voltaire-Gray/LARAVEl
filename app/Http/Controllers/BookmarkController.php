<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Services\SpaceApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookmarkController extends Controller
{
    public function index(Request $request, SpaceApiService $spaceApi): Response
    {
        $section = $request->string('section')->toString();
        if (!array_key_exists($section, SpaceApiService::SECTIONS)) {
            $section = 'launch-orbit';
        }

        $page = max(1, $request->integer('page', 1));
        $userId = $request->user()->id;

        $bookmarks = Bookmark::where('user_id', $userId)
            ->latest()
            ->get();

        return Inertia::render('Space/Index', [
            'sections' => SpaceApiService::SECTIONS,
            'activeSection' => $section,
            'page' => $page,
            'items' => $spaceApi->getSectionItems($section, $page),
            'bookmarks' => $bookmarks,
            'bookmarkedIds' => $bookmarks->pluck('nasa_id')->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nasa_id' => ['required', 'string', 'max:255'],
            'section' => ['required', 'string', 'in:launch-orbit,planetary-neighbors,deep-space'],
            'title' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:2000'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        Bookmark::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'nasa_id' => $data['nasa_id'],
            ],
            [
                'section' => $data['section'],
                'title' => $data['title'],
                'image_url' => $data['image_url'] ?? null,
                'note' => $data['note'] ?? null,
            ]
        );

        return back();
    }

    public function update(Request $request, Bookmark $bookmark): RedirectResponse
    {
        abort_unless($bookmark->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $bookmark->update(['note' => $data['note'] ?? null]);

        return back();
    }

    public function destroy(Request $request, Bookmark $bookmark): RedirectResponse
    {
        abort_unless($bookmark->user_id === $request->user()->id, 403);

        $bookmark->delete();

        return back();
    }
}