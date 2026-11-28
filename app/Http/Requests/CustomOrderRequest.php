<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CustomOrderRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+62 8\d{2}(?: \d{4} \d{4}|-\d{4}-\d{4})$/'],
            'event_type' => ['required', 'in:wedding,birthday,custom_hamper'],
            'target_date' => ['required', 'date', 'after_or_equal:'.today()->addDays(3)->toDateString()],
            'flavor' => ['required', 'in:dark_chocolate,vanilla,matcha'],
            'portions' => ['required', 'string', 'max:120', 'regex:/\b[1-9]\d*\b/'],
            'description' => ['required', 'string', 'max:2000'],
            'reference_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone number must follow the format +62 812 3456 7890.',
            'portions.regex' => 'Estimated portions or size must include a positive number.',
        ];
    }
}
