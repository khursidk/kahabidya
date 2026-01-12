<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Orderformrequest extends FormRequest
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
        'user_id'=>['nullable'],
        'name'=>['nullable'], 
        'email'=>['nullable'],
        'phone'=>['nullable'],
        'service_id'=>['nullable'],
         'link'=>['nullable','string'],
        'quantity'=>['nullable','string'],
        'amount'=>['nullable','string'],
        'payment'=>['nullable','string'],
        'payment_ref'=>['nullable','string']
     ];
        return $rules;
    }
}
