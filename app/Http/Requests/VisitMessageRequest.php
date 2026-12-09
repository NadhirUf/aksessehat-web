<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class VisitMessageRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phrase_template_id' => [
                'nullable',
                'integer',
                Rule::exists('phrase_templates', 'id')->where('is_active', true),
            ],
            'body' => ['required_without:phrase_template_id', 'nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phrase_template_id.integer' => 'Pilihan frasa cepat tidak valid.',
            'phrase_template_id.exists' => 'Frasa cepat tidak ditemukan atau tidak aktif.',
            'body.required_without' => 'Tulis isi pesan atau pilih frasa cepat terlebih dahulu.',
            'body.string' => 'Isi pesan harus berupa teks.',
            'body.max' => 'Isi pesan maksimal 2000 karakter.',
        ];
    }
}
