<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkPhoto extends Model
{
    public const TYPE_WORK = 'work';
    public const TYPE_PRODUCT = 'product';

    protected $fillable = [
        'title',
        'alt',
        'image_path',
        'type',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'sort_order' => 'int',
    ];
}
