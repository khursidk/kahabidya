<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {   $rules=[
        'course_title'=>['required','string'],
        'course_instructor'=>['required','string'],
        'course_language'=>['required','string'],
        'course_period'=>['required','string'],
        'course_acfee'=>['required','string'],
        'course_disfee'=>['required','string'], 
         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
         'description'=>['required'],
         'rating'=>['nullable','string'],
    ];
        return $rules;
    }
}
