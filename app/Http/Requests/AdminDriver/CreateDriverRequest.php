<?php

namespace App\Http\Requests\AdminDriver;

use Illuminate\Foundation\Http\FormRequest;

class CreateDriverRequest extends FormRequest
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
            'fname' => ['required','string','max:100'],
            'lname' => ['required','string','max:100'],
            'email' => ['required','email','max:255','unique:drivers,email'],
            'phone' => ['required','string','max:20','unique:drivers,phone'],
            'password' => ['required','string','min:8','max:255','confirmed'],
            'is_available' => ['sometimes','boolean'],
        ];
    }
}
