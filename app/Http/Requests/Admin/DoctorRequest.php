<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $doctorId = $this->route('doctor')?->id;

        return [
            'full_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'full_name')
                    ->where('specialty_id', $this->input('specialty_id'))
                    ->ignore($doctorId),
            ],
            'specialty_id' => [
                'required',
                Rule::exists('specialties', 'id')->where('is_active', true),
            ],
            'medical_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('doctors', 'medical_code')->ignore($doctorId),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'نام و نام خانوادگی پزشک الزامی است.',
            'full_name.unique' => 'این نام پزشک قبلاً در همین تخصص ثبت شده است.',
            'specialty_id.required' => 'انتخاب تخصص الزامی است.',
            'specialty_id.exists' => 'تخصص انتخاب‌شده معتبر یا فعال نیست.',
            'medical_code.required' => 'کد نظام پزشکی الزامی است.',
            'medical_code.unique' => 'این کد نظام پزشکی قبلاً ثبت شده است.',
        ];
    }
}