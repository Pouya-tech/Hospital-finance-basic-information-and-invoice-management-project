<?php

namespace App\Http\Requests\Admin;

use Hekmatinasser\Verta\Verta;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $patientId = $this->route('patient')?->id;

        return [
            'full_name' => [
                'required',
                'string',
                'max:150',
            ],

            'national_code' => [
                'required',
                'digits:10',
                Rule::unique('patients', 'national_code')
                    ->ignore($patientId),
            ],

            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'gender' => [
                'required',
                Rule::in(['male', 'female']),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'نام و نام خانوادگی بیمار الزامی است.',
            'full_name.string' => 'نام بیمار باید به‌صورت متن وارد شود.',
            'full_name.max' => 'نام بیمار نمی‌تواند بیشتر از ۱۵۰ کاراکتر باشد.',

            'national_code.required' => 'کد ملی بیمار الزامی است.',
            'national_code.digits' => 'کد ملی باید دقیقاً ۱۰ رقم باشد.',
            'national_code.unique' => 'این کد ملی قبلاً ثبت شده است.',

            'birth_date.date' => 'تاریخ تولد واردشده معتبر نیست.',
            'birth_date.before_or_equal' => 'تاریخ تولد نمی‌تواند بعد از امروز باشد.',

            'gender.required' => 'انتخاب جنسیت بیمار الزامی است.',
            'gender.in' => 'جنسیت انتخاب‌شده معتبر نیست.',

            'phone.string' => 'شماره تلفن باید به‌صورت متن وارد شود.',
            'phone.max' => 'شماره تلفن نمی‌تواند بیشتر از ۲۰ کاراکتر باشد.',

            'address.string' => 'آدرس باید به‌صورت متن وارد شود.',
            'address.max' => 'آدرس نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.',
        ];
    }

    public function prepareForValidation()
    {
      if ($this->filled('birth_date')) {
        try {
               $gregorianDate = Verta::parse($this->input('birth_date'))->toCarbon()->format('Y/m/d');

               $this->merge([
                'birth_date' =>$gregorianDate,
               ]);
        } catch (\Throwable $th) {
            //if format was wrong,let the validation error come from laravel
        }
      }
    }
    
}