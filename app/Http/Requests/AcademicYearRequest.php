<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sementara di-true, nanti kita batasi hanya untuk Admin
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50', // cth: "2023/2024"
            'semester' => 'required|string|in:odd,even,short',
            'is_active' => 'boolean'
        ];
    }
}