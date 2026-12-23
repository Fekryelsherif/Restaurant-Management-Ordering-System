<?php

namespace App\Http\Requests\Restaurant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRestaurantRequest extends FormRequest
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
    public function rules()
    {
        return [
            'name' => ['sometimes','string','max:255'],
            'address' => ['sometimes','string','max:1000'],
            'working_hours' => ['sometimes','string','max:255'],
            'logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'phones' => ['sometimes','array','min:1','max:10'],
            'phones.*' => ['required','string','max:20','distinct'],
            'images' => ['nullable','array','max:10'],
            'images.*' => ['image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }
}