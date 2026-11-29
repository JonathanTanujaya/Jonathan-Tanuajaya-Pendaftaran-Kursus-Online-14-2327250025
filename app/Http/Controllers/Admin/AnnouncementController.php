<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class AnnouncementController extends Controller
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    public function index(): View
    {
        $announcements = Announcement::with('admin')
            ->latest()
            ->paginate(15);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $newImagePath = $request->hasFile('image')
            ? $this->fileUploadService->storePublicImage($request->file('image'), 'announcements')
            : null;

        try {
            DB::transaction(function () use ($request, $newImagePath): void {
                Announcement::create([
                    'admin_id' => $request->user()->id,
                    'title' => $request->validated('title'),
                    'content' => $request->validated('content'),
                    'image_path' => $newImagePath,
                ]);
            });
        } catch (Throwable $e) {
            $this->fileUploadService->delete('public', $newImagePath);
            throw $e;
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $oldImagePath = $announcement->image_path;
        $newImagePath = $request->hasFile('image')
            ? $this->fileUploadService->storePublicImage($request->file('image'), 'announcements')
            : null;

        try {
            DB::transaction(function () use ($request, $announcement, $newImagePath): void {
                $announcement->update([
                    'title' => $request->validated('title'),
                    'content' => $request->validated('content'),
                    'image_path' => $newImagePath ?? $announcement->image_path,
                ]);
            });
        } catch (Throwable $e) {
            $this->fileUploadService->delete('public', $newImagePath);
            throw $e;
        }

        if ($newImagePath !== null && $oldImagePath !== null) {
            $this->fileUploadService->delete('public', $oldImagePath);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $imagePath = $announcement->image_path;

        $announcement->delete();
        $this->fileUploadService->delete('public', $imagePath);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
