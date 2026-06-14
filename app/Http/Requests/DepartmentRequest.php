<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $departmentId = $this->department ? $this->department->id : null;
        return [
            'faculty_id' => 'required|exists:faculties,id',
            'code' => 'required|string|max:50|unique:departments,code,' . $departmentId,
            'name' => 'required|string|max:255',
        ];
    }
}