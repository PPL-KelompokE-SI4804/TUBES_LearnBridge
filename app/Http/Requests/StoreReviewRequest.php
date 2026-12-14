<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role, ['pelajar', 'admin'], true);
    }

    public function rules(): array
    {
        $programType = (string) $this->input('program_type', 'course');
        $targetTable = $programType === 'bootcamp' ? 'bootcamps' : 'courses';

        return [
            'program_type' => ['required', 'in:course,bootcamp'],
            'program_id' => ['required', 'integer', Rule::exists($targetTable, 'id')],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'program_type.required' => 'Jenis program wajib dipilih.',
            'program_type.in' => 'Jenis program tidak valid.',
            'program_id.required' => 'Pilih kursus atau bootcamp yang ingin diulas.',
            'program_id.exists' => 'Program yang dipilih tidak ditemukan.',
            'rating.required' => 'Pilih nilai rating bintang 1 sampai 5.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'body.required' => 'Isi ulasan wajib diisi.',
            'body.min' => 'Isi ulasan minimal 5 karakter.',
            'body.max' => 'Isi ulasan maksimal 2000 karakter.',
        ];
    }
}