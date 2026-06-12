<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkPhoto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkPhotoController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in([WorkPhoto::TYPE_WORK, WorkPhoto::TYPE_PRODUCT])],
        ]);

        $photos = WorkPhoto::query()
            ->where('is_active', true)
            ->when(isset($validated['type']), function ($query) use ($validated) {
                $query->where('type', $validated['type']);
            })
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $baseUrl = $request->getSchemeAndHttpHost();

        return response()->json([
            'data' => $photos->map(function (WorkPhoto $photo) {
                return [
                    'id' => $photo->id,
                    'title' => $photo->title,
                    'alt' => $photo->alt,
                    'type' => $photo->type,
                    'sort_order' => $photo->sort_order,
                    'url' => '/storage/'.$photo->image_path,
                ];
            })->map(function (array $item) use ($baseUrl) {
                $item['url'] = $baseUrl.$item['url'];
                return $item;
            }),
        ]);
    }
}
