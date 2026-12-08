<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthRequest extends FormRequest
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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'remember' => $this->boolean('remember'),
        ]);
    }


    public function rules(): array
    {
        return [
            'phone' => ['required', 'string'],
            'password'     => ['required', 'string'],
            'remember'     => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'شماره تلفن الزامی میباشد',
            'password.required' => 'رمز عبور الزامی میباشد',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone' => 'شماره تلفن',
            'password' => 'رمز عبور',
            'remember' => 'مرا به خاطر بسپار',
        ];
    }
}