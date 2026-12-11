<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorInvoiceRequest extends FormRequest
{
    /**
     * تعیین دسترسی برای ارسال این درخواست
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قوانین اعتبارسنجی صدور صورتحساب پزشک
     */
    public function rules(): array
    {
        return [
            'doctor_id'              => ['required', 'exists:doctors,id'],
            'surgery_doctor_ids'     => ['required', 'array', 'min:1'],
            'surgery_doctor_ids.*'   => ['required', 'integer', 'exists:surgery_doctors,id'],
            'notes'                  => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * پیام‌های خطای اعتبارسنجی
     */
    public function messages(): array
    {
        return [
            'doctor_id.required'            => 'انتخاب پزشک الزامی است.',
            'doctor_id.exists'              => 'پزشک انتخاب‌شده نامعتبر است.',
            'surgery_doctor_ids.required'   => 'حداقل یک سهم جراحی برای صدور صورتحساب باید انتخاب شود.',
            'surgery_doctor_ids.array'      => 'فرمت موارد انتخابی جراحی نامعتبر است.',
            'surgery_doctor_ids.min'        => 'حداقل باید یک جراحی انتخاب کنید.',
            'surgery_doctor_ids.*.exists'   => 'یکی از رکوردهای جراحی انتخاب‌شده نامعتبر است.',
            'notes.max'                     => 'توضیحات نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ];
    }
}