<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CvRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['cv' => ['required', 'file', 'mimes:pdf', 'max:2048']];
    }

    public function messages(): array
    {
        return ['cv.required' => 'File CV wajib dipilih.',
            'cv.mimes' => 'CV harus berformat PDF.',
            'cv.max' => 'Ukuran CV maksimal 2 MB.'];
    }
}