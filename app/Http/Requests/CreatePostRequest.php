<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\socailmediaPlatforms;
use Illuminate\Validation\Rules\Enum;

class CreatePostRequest extends FormRequest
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
        return [
            'content' => 'required|string',
            'platforms' => 'required|array',
            'platforms.*' => [new Enum(socailmediaPlatforms::class)], // Add more as we add platforms
            'image_url' => 'nullable|url',
            'scheduled_for' => 'nullable|date|after:now',
        ];
    }

    public function messages()
    {
        return [
            'platforms.required' => 'Please select atleast one platform',
            'platforms.*.in' => 'Invalid platform selected'
        ];
    }
}
