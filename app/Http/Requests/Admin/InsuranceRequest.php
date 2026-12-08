<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InsuranceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'unique:insurances,name',
                'string',
                'max:150',
            ],

            'coverage_payment' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'decimal:0,2',
            ],

            'is_active' => [
                'boolean',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام بیمه الزامی است.',
            'name.unique' => 'این بیمه قبلا ثبت شده است',
            'name.string' => 'نام بیمه باید به‌صورت متن وارد شود.',
            'name.max' => 'نام بیمه نمی‌تواند بیشتر از ۱۵۰ کاراکتر باشد.',

            'coverage_payment.required' => 'درصد پوشش بیمه الزامی است.',
            'coverage_payment.numeric' => 'درصد پوشش بیمه باید عدد باشد.',
            'coverage_payment.min' => 'درصد پوشش بیمه نمی‌تواند کمتر از ۰ باشد.',
            'coverage_payment.max' => 'درصد پوشش بیمه نمی‌تواند بیشتر از ۱۰۰ باشد.',
            'coverage_payment.decimal' => 'درصد پوشش بیمه حداکثر می‌تواند دو رقم اعشار داشته باشد.',

            'is_active.boolean' => 'وضعیت بیمه معتبر نیست.',

            'description.string' => 'توضیحات باید به‌صورت متن وارد شود.',
            'description.max' => 'توضیحات نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ];
    }
}