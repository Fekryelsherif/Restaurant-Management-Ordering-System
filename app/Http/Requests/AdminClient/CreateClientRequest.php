<?php

namespace App\Http\Requests\AdminClient;

use Illuminate\Foundation\Http\FormRequest;

class CreateClientRequest extends FormRequest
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
            'fname'=>'required|string|max:255',
            'lname'=>'required |string|max:255',
            'email'=>'required|unique:users|email',
            'phone'=>'required|string|max:20|unique:users|phone',
            'password'=>'required|string|min:8|confirmed',
        ];
    }
}
