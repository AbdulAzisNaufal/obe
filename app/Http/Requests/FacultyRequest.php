<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacultyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $facultyId = $this->faculty ? $this->faculty->id : null;
        return [
            'code' => 'required|string|max:50|unique:faculties,code,' . $facultyId,
            'name' => 'required|string|max:255',
        ];
    }
}