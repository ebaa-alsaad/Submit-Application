<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contact_email'   => ['required', 'email', 'max:255'],
            'contact_phone'   => ['required', 'string', 'regex:/^\+\d{8,15}$/'],
            'date_of_birth'   => ['nullable', 'date', 'before:today'],
            'gender'          => ['nullable', Rule::in(['male', 'female', 'other'])],
            'country'         => ['nullable', 'string'],
            'comments'        => ['nullable', 'string'],
            'files'           => ['nullable', 'array'],
            'files.*'         => ['file', 'mimes:jpg,jpeg,png,gif,pdf', 'max:5120'],
        ];
    }

    public function messages()
    {
        return [
            'contact_phone.regex' => 'Phone must be in international format, e.g. +1234567890',
        ];
    }
}
