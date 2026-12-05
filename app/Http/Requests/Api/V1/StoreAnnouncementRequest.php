<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['institusi', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:180',
            'body' => 'required|string',
            'audience' => 'sometimes|in:all,pelajar,institusi',
        ];
    }
}
