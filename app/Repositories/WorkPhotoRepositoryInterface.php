<?php

namespace App\Repositories;

use App\Models\WorkPhoto;

interface WorkPhotoRepositoryInterface
{
    public function create(array $attributes): WorkPhoto;

    public function update(WorkPhoto $photo, array $attributes): WorkPhoto;

    public function delete(WorkPhoto $photo): void;
}
