<?php

namespace App\Repositories;

use App\Models\WorkPhoto;

class EloquentWorkPhotoRepository implements WorkPhotoRepositoryInterface
{
    public function create(array $attributes): WorkPhoto
    {
        return WorkPhoto::create($attributes);
    }

    public function update(WorkPhoto $photo, array $attributes): WorkPhoto
    {
        $photo->fill($attributes);
        $photo->save();

        return $photo;
    }

    public function delete(WorkPhoto $photo): void
    {
        $photo->delete();
    }
}
