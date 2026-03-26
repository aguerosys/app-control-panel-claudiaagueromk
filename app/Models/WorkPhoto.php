<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkPhoto extends Model
{
    protected $fillable = [
        'title',
        'alt',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'int',
    ];
}
