<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdatePasswordRequest extends FormRequest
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
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:7',
                'different:current_password',
                'confirmed',
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'         => 'رمز عبور فعلی الزامی است.',
            'current_password.current_password' => 'رمز عبور فعلی اشتباه است.',
            'password.required'                 => 'رمز عبور جدید الزامی است.',
            'password.min'                      => 'رمز عبور جدید باید حداقل ۸ کاراکتر باشد.',
            'password.different'                => 'رمز عبور جدید نباید مشابه رمز عبور فعلی باشد.',
            'password.confirmed'                => 'تکرار رمز عبور جدید مطابقت ندارد.',
        ];
    }
}