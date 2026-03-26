<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WorkPhotoController extends Controller
{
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:5120'],
            'title' => ['nullable', 'string', 'max:255'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $path = $request->file('image')->store('work-photos', 'public');

        WorkPhoto::create([
            'title' => $validated['title'] ?? null,
            'alt' => $validated['alt'] ?? null,
            'image_path' => $path,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => (bool) ((int) ($validated['is_active'] ?? 1)),
        ]);

        return redirect()->route('admin.work-photos.index');
    }

    public function edit(WorkPhoto $work_photo)
    {
        return view('admin.work-photos.edit', ['photo' => $work_photo]);
    }

    public function update(Request $request, WorkPhoto $work_photo)
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'max:5120'],
            'title' => ['nullable', 'string', 'max:255'],
            'alt' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
        ]);

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('work-photos', 'public');
            Storage::disk('public')->delete($work_photo->image_path);
            $work_photo->image_path = $newPath;
        }

        $work_photo->title = $validated['title'] ?? null;
        $work_photo->alt = $validated['alt'] ?? null;
        $work_photo->sort_order = (int) ($validated['sort_order'] ?? 0);
        $work_photo->is_active = (bool) ((int) ($validated['is_active'] ?? 1));
        $work_photo->save();

        return redirect()->route('admin.work-photos.index');
    }

    public function destroy(WorkPhoto $work_photo)
    {
        Storage::disk('public')->delete($work_photo->image_path);
        $work_photo->delete();

        return redirect()->route('admin.work-photos.index');
    }
}
