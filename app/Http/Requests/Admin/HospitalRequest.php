<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HospitalRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'facilities' => ['nullable', 'array'],
            'facilities.*.name' => ['nullable', 'string', 'max:255'],
            'facilities.*.is_available' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama rumah sakit wajib diisi.',
            'name.string' => 'Nama rumah sakit harus berupa teks.',
            'name.max' => 'Nama rumah sakit maksimal 255 karakter.',
            'address.required' => 'Alamat rumah sakit wajib diisi.',
            'address.string' => 'Alamat rumah sakit harus berupa teks.',
            'address.max' => 'Alamat rumah sakit maksimal 255 karakter.',
            'city.required' => 'Kota rumah sakit wajib diisi.',
            'city.string' => 'Kota rumah sakit harus berupa teks.',
            'city.max' => 'Kota rumah sakit maksimal 255 karakter.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'latitude.numeric' => 'Garis lintang (latitude) harus berupa angka.',
            'latitude.between' => 'Garis lintang (latitude) harus antara -90 dan 90.',
            'longitude.numeric' => 'Garis bujur (longitude) harus berupa angka.',
            'longitude.between' => 'Garis bujur (longitude) harus antara -180 dan 180.',
            'facilities.array' => 'Format fasilitas tidak valid.',
            'facilities.*.name.string' => 'Nama fasilitas harus berupa teks.',
            'facilities.*.name.max' => 'Nama fasilitas maksimal 255 karakter.',
            'facilities.*.is_available.boolean' => 'Status ketersediaan fasilitas tidak valid.',
        ];
    }
}
