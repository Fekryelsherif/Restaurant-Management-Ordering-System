<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'fname' => ['required','string','max:100'],
            'lname' => ['required','string','max:100'],
            'email' => ['required','email','max:255','unique:users,email'],
            'phone' => ['required','string','max:20','unique:users,phone'],
            'password' => ['required','string','min:8','max:255','confirmed'],
            'role' => ['prohibited'],
        ];
    }
}