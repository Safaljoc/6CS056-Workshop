<?php

namespace App\Http\Requests\Student;

use Illuminate\Validation\Rule;

class UpdateStudentRequest extends StoreStudentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['email'] = [
            'required',
            'email',
            'max:255',
            Rule::unique('students', 'email')->ignore($this->route('student')),
        ];

        return $rules;
    }
}
