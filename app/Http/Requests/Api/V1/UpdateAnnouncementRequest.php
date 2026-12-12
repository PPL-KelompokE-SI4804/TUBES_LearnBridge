<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['institusi', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:180',
            'body' => 'sometimes|required|string',
            'audience' => 'sometimes|required|in:all,pelajar,institusi',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'sometimes|boolean',
        ];
    }
}
