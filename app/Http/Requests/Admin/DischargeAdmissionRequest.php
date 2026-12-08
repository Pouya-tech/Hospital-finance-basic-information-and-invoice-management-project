<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DischargeAdmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $admittedAt = $this->route('admission')?->admitted_at;

        return [
            'discharged_at' => [
                'required',
                'date',
                $admittedAt ? 'after_or_equal:' . $admittedAt->format('Y-m-d H:i:s') : 'after_or_equal:today',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'discharged_at.required'       => 'وارد کردن تاریخ ترخیص الزامی است.',
            'discharged_at.date'           => 'فرمت تاریخ ترخیص نامعتبر است.',
            'discharged_at.after_or_equal' => 'تاریخ ترخیص نمی‌تواند قبل از تاریخ پذیرش بیمار باشد.',
        ];
    }
}