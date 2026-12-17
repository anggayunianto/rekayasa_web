<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLowonganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()->role, ['admin', 'perusahaan']);
    }

    public function rules(): array
    {
        $rules = [
            'bidang_id' => 'required|exists:bidangs,id',
            'judul_lowongan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'jenis_pekerjaan' => 'required|string|max:100',
            'gaji' => 'nullable|numeric|min:0',
            'tanggal_dibuka' => 'required|date',
            'tanggal_ditutup' => 'required|date|after_or_equal:tanggal_dibuka',
            'status' => 'required|in:aktif,nonaktif,ditutup',
        ];

        if ($this->user()->role === 'admin') {
            $rules['perusahaan_id'] = 'required|exists:perusahaans,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'bidang_id.required' => 'Bidang pekerjaan wajib dipilih.',
            'bidang_id.exists' => 'Bidang pekerjaan tidak ditemukan.',
            'judul_lowongan.required' => 'Judul lowongan wajib diisi.',
            'deskripsi.required' => 'Deskripsi pekerjaan wajib diisi.',
            'lokasi.required' => 'Lokasi pekerjaan wajib diisi.',
            'jenis_pekerjaan.required' => 'Jenis pekerjaan wajib dipilih.',
            'gaji.numeric' => 'Gaji harus berupa angka.',
            'tanggal_dibuka.required' => 'Tanggal dibuka wajib diisi.',
            'tanggal_ditutup.after_or_equal' => 'Tanggal penutupan tidak boleh sebelum tanggal dibuka.',
            'perusahaan_id.required' => 'Perusahaan wajib dipilih.',
        ];
    }
}
