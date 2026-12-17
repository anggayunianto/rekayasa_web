<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'pelamar';
    }

    public function rules(): array
    {
        return [
            'lowongan_id' => 'required|exists:lowongans,id',
            'cv' => 'required|file|mimes:pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'lowongan_id.required' => 'Lowongan pekerjaan wajib dipilih.',
            'lowongan_id.exists' => 'Lowongan pekerjaan tidak ditemukan.',
            'cv.required' => 'File CV wajib diunggah.',
            'cv.file' => 'File CV tidak valid.',
            'cv.mimes' => 'CV harus menggunakan format PDF.',
            'cv.max' => 'Ukuran CV maksimal 2 MB.',
        ];
    }
}
