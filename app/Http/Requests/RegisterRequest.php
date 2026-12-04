<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'login' => 'required|string|unique:users,login|regex:/^[a-zA-Z0-9]+$/|min:6',
            'password' => 'required|min:8',
            'FIO' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Обязательно',
            'unique' => 'Данное значение уже занято',
            'login.min' => 'Минимальная длина 6',
            'password.min' => 'Минимальная длина 8',
        ];
    }
}
