<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePetugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'hospital_id' => ['required', 'integer', 'exists:hospitals,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama petugas wajib diisi.',
            'email.required' => 'Email petugas wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'hospital_id.required' => 'Pilih rumah sakit untuk petugas.',
            'hospital_id.exists' => 'Rumah sakit yang dipilih tidak ditemukan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ];
    }

    /** @return array{name: string, email: string, hospital_id: int, password: string} */
    public function petugasData(): array
    {
        return $this->safe()->only(['name', 'email', 'hospital_id', 'password']);
    }
}
