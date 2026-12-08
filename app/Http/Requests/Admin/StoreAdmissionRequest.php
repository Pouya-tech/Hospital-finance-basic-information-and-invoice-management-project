<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdmissionRequest extends FormRequest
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
            'patient_id'       => ['required', 'exists:patients,id'],
            'insurance_id'     => ['nullable', 'exists:insurances,id'],
            'admission_number' => ['required', 'string', 'max:50', 'unique:admissions,admission_number'],
            'admitted_at'      => ['required', 'date'],
            'description'      => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'patient_id.required'          => 'انتخاب بیمار الزامی است.',
            'patient_id.exists'            => 'بیمار انتخاب‌شده معتبر نیست.',
            'insurance_id.exists'          => 'بیمه انتخاب‌شده معتبر نیست.',
            'admission_number.required'    => 'شماره پرونده الزامی است.',
            'admission_number.string'      => 'شماره پرونده باید متنی باشد.',
            'admission_number.max'         => 'شماره پرونده نباید بیشتر از ۵۰ کاراکتر باشد.',
            'admission_number.unique'      => 'این شماره پرونده قبلاً ثبت شده است.',
            'admitted_at.required'         => 'تاریخ و ساعت پذیرش الزامی است.',
            'admitted_at.date'             => 'فرمت تاریخ و ساعت پذیرش معتبر نیست.',
            'description.string'           => 'توضیحات باید متنی باشد.',
            'description.max'              => 'توضیحات نباید بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ];
    }
}