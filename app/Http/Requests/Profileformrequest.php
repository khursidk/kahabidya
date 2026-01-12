<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Profileformrequest extends FormRequest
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
        'user_id'=>['required'],
        'name'=>['required'],
        'email'=>['required'],
        'phone'=>['required'],
        'address'=>['required'],
        'youtube_link'=>['nullable','string'],
        'instagram_link'=>['nullable','string'],
        'twitter_link'=>['nullable','string'],
        'linkedin_link'=>['nullable','string'],
        'facebook_link'=>['nullable','string'],
        'telegram_link'=>['nullable','string'],
        'tiktok_link'=>['nullable','string'],
        'quora_link'=>['nullable','string'],
        'whatsup_link'=>['nullable','string'],
        'threads_link'=>['nullable','string'],
        'other_Platform'=>['nullable','string'],
        'other_link'=>['nullable','string'],

    ];
        return $rules;
    }
}
