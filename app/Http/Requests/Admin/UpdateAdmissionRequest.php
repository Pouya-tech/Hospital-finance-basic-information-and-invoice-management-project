<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdmissionRequest extends FormRequest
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
            'patient_id'   => ['required', 'exists:patients,id'],
            'insurance_id' => ['nullable', 'exists:insurances,id'],
            'admitted_at'  => ['required', 'date'],
            'description'  => ['nullable', 'string', 'max:1000'],
        ];
    }
    public function messages(): array
    {
        return [
            'patient_id.required' => 'انتخاب بیمار الزامی است.',
            'patient_id.exists'   => 'بیمار انتخاب‌شده معتبر نیست.',

            'insurance_id.exists' => 'بیمه انتخاب‌شده معتبر نیست.',

            'admitted_at.required' => 'وارد کردن تاریخ و ساعت پذیرش الزامی است.',
            'admitted_at.date'     => 'تاریخ و ساعت پذیرش معتبر نیست.',

            'description.string' => 'توضیحات باید به‌صورت متن وارد شود.',
            'description.max'    => 'توضیحات نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ];
    }
}