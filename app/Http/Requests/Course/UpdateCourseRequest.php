<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'name' => 'sometimes|required|string|max:255',
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'code')->ignore($course->id),
            ],
            'description' => 'sometimes|nullable|string|max:1000',
            'duration' => 'sometimes|required|integer|min:1',
            'fee' => 'sometimes|required|numeric|min:0',
            'difficulty' => 'sometimes|required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean',
        ];
    }
}