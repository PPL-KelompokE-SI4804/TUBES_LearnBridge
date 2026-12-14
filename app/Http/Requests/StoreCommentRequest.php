<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role, ['pelajar', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'discussion_id' => ['required', 'integer', 'exists:discussions,id'],
            'recommended_course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'body' => ['required', 'string', 'min:3', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'discussion_id.required' => 'Pilih topik diskusi tujuan komentar terlebih dahulu.',
            'discussion_id.exists' => 'Topik diskusi yang dipilih tidak ditemukan.',
            'recommended_course_id.exists' => 'Kursus rekomendasi yang dipilih tidak valid.',
            'body.required' => 'Isi komentar wajib diisi.',
            'body.min' => 'Isi komentar minimal 3 karakter.',
            'body.max' => 'Isi komentar maksimal 3000 karakter.',
        ];
    }
}