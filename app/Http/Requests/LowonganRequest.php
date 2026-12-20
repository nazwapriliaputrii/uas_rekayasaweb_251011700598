<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LowonganRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'bidang_id' => ['required', 'exists:bidang,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'jenis' => ['required', 'in:kerja,magang'],
            'batas_waktu' => ['required', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'exists' => ':attribute tidak valid.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute harus berupa tanggal.',
            'after' => ':attribute harus setelah waktu sekarang.',
        ];
    }

    public function attributes(): array
    {
        return ['bidang_id' => 'Bidang', 'judul' => 'Judul', 'deskripsi' => 'Deskripsi',
            'jenis' => 'Jenis', 'batas_waktu' => 'Batas waktu'];
    }
}