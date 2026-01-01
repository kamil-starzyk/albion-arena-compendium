<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'image' => 'required|string|max:500',
            'category' => 'required|string|max:100',
            'durability' => 'nullable|integer|min:0',
            'condition' => 'nullable|string|max:100',
            'hp' => 'nullable|integer|min:0',
            'attack' => 'nullable|integer|min:0',
            'defence' => 'nullable|integer|min:0',
            'condition_usage' => 'nullable|string|max:100',
            'strength_needed' => 'nullable|integer|min:0',
        ];
    }
}
