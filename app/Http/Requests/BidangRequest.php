<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BidangRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['nama' => ['required', 'string', 'max:255',
            Rule::unique('bidang', 'nama')->ignore($this->route('bidang'))]];
    }

    public function messages(): array
    {
        return ['nama.required' => 'Nama bidang wajib diisi.',
            'nama.max' => 'Nama bidang maksimal :max karakter.',
            'nama.unique' => 'Nama bidang sudah ada.'];
    }
}