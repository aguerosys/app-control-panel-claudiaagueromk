<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreWorkPhotoRequest;
use App\Http\Requests\Admin\UpdateWorkPhotoRequest;
use App\Models\WorkPhoto;
use App\Repositories\WorkPhotoRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class WorkPhotoController extends Controller
{
    public function __construct(
        private readonly WorkPhotoRepositoryInterface $workPhotos,
    ) {
    }

    public function index()
    {
        $photos = WorkPhoto::query()
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.work-photos.index', compact('photos'));
    }

    public function create()
    {
        return view('admin.work-photos.create');
    }

    public function store(StoreWorkPhotoRequest $request)
    {
        $validated = $request->validated();

        $path = $request->file('image')->store('work-photos', 'public');

        $this->workPhotos->create($this->attributesFromValidated($validated, $path));

        return redirect()->route('admin.work-photos.index');
    }

    public function edit(WorkPhoto $work_photo)
    {
        return view('admin.work-photos.edit', ['photo' => $work_photo]);
    }

    public function update(UpdateWorkPhotoRequest $request, WorkPhoto $work_photo)
    {
        $validated = $request->validated();

        $newPath = null;
        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('work-photos', 'public');
            Storage::disk('public')->delete($work_photo->image_path);
        }

        $this->workPhotos->update($work_photo, $this->attributesFromValidated($validated, $newPath));

        return redirect()->route('admin.work-photos.index');
    }

    public function destroy(WorkPhoto $work_photo)
    {
        Storage::disk('public')->delete($work_photo->image_path);
        $this->workPhotos->delete($work_photo);

        return redirect()->route('admin.work-photos.index');
    }

    private function attributesFromValidated(array $validated, ?string $imagePath = null): array
    {
        $attributes = [
            'title' => $validated['title'] ?? null,
            'alt' => $validated['alt'] ?? null,
            'type' => $validated['type'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => (bool) ((int) ($validated['is_active'] ?? 1)),
        ];

        if ($imagePath !== null) {
            $attributes['image_path'] = $imagePath;
        }

        return $attributes;
    }
}
