<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBidangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'nama_bidang' => 'required|string|max:100|unique:bidangs,nama_bidang',
            'deskripsi' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_bidang.required' => 'Nama bidang wajib diisi.',
            'nama_bidang.max' => 'Nama bidang maksimal 100 karakter.',
            'nama_bidang.unique' => 'Nama bidang tersebut sudah tersedia.',
        ];
    }
}
