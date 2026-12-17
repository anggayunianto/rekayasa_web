<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() &&
            in_array($this->user()->role, ['admin', 'perusahaan']);
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:menunggu,diproses,diterima,ditolak',
            'catatan' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran tidak valid.',
        ];
    }
}
