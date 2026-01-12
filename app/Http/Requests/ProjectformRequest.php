<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectformRequest extends FormRequest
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
    {
        $rules=[
             
            'name' => ['required','string'],
            'tag' => ['required','string'],
            'description' => ['required'],
            'ref_link' => ['nullable','string'],
            'status' => ['required','string'],
            'category' => ['required','string'],
            'start_date' => ['nullable','string'],
            'end_date' => ['nullable'],
            'address' => ['nullable','string'],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            
                    ];
                    return $rules;
    }
}
