<?php

namespace App\Http\Requests\Admin;

use App\Models\PhraseTemplate;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhraseTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', 'string', Rule::in(array_keys(PhraseTemplate::CATEGORIES))],
            'text' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Kategori frasa wajib dipilih.',
            'category.string' => 'Kategori frasa harus berupa teks.',
            'category.in' => 'Pilihan kategori frasa tidak valid.',
            'text.required' => 'Teks frasa cepat wajib diisi.',
            'text.string' => 'Teks frasa cepat harus berupa teks.',
            'text.max' => 'Teks frasa cepat maksimal 255 karakter.',
            'is_active.required' => 'Status aktif frasa wajib dipilih.',
            'is_active.boolean' => 'Status aktif frasa tidak valid.',
        ];
    }
}
