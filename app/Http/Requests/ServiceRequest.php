<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
         'service_title'=>['required','string'],
         'tag'=>['required','string'],
         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
         'description'=>['required'],
        'ref_link'=>['nullable','url'], 
        'address'=>['nullable','string'],
        'rating'=>['nullable','string'],

    ];
        return $rules;
    }
}
