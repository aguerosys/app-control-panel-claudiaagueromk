<?php

namespace App\Http\Requests\Admin;

use App\Models\WorkPhoto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => ['nullable', 'image', 'max:5120'],
            'title' => ['nullable', 'string', 'max:255'],
            'alt' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in([WorkPhoto::TYPE_WORK, WorkPhoto::TYPE_PRODUCT])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
        ];
    }
}
