<?php

namespace App\Http\Requests\AdminDriver;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDriverRequest extends FormRequest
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
            'fname' => ['sometimes','string','max:100'],
            'lname' => ['sometimes','string','max:100'],
            'email' => ['sometimes','email','max:255', \Illuminate\Validation\Rule::unique('drivers','email')->ignore($this->route('id'))],
            'phone' => ['sometimes','string','max:20', \Illuminate\Validation\Rule::unique('drivers','phone')->ignore($this->route('id'))],
            'password' => ['sometimes','string','min:8','max:255','confirmed'],
            'is_available' => ['sometimes','boolean'],
        ];
    }
}