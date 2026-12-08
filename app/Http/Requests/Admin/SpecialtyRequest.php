<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpecialtyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $specialtyId = $this->route('specialty')?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('specialties', 'name')->ignore($specialtyId),
            ],
            'share_percent' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'decimal:0,2',
            ],
            'is_active' => ['nullable', 'boolean'],
        ];
    }


    public function attributes(): array
    {
        return [
            'name' => 'نام تخصص',
            'share_percent' => 'درصد سهم',
            'is_active' => 'وضعیت فعال بودن',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'وارد کردن نام تخصص الزامی است.',
            'name.unique' => 'این نام تخصص قبلاً ثبت شده است.',
            'name.string' => 'نام تخصص باید متنی باشد.',
            'name.max' => 'نام تخصص نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'share_percent.required' => 'وارد کردن درصد سهم الزامی است.',
            'share_percent.numeric' => 'درصد سهم باید عددی باشد.',
            'share_percent.min' => 'درصد سهم نمی‌تواند کمتر از صفر باشد.',
            'share_percent.max' => 'درصد سهم نمی‌تواند بیشتر از ۱۰۰ باشد.',

            'is_active.boolean' => 'مقدار وضعیت تخصص معتبر نیست.',
        ];
    }
}