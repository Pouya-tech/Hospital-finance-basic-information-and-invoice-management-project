<?php

namespace App\Http\Requests\Admin;

use App\Models\Doctor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSurgeryDoctorRequest extends FormRequest
{
    /**
     * نگه‌داری مدل پزشک بعد از اعتبارسنجی تا کنترلر مجدد کوئری نزند
     */
    public ?Doctor $validatedDoctor = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.required' => 'انتخاب پزشک الزامی است.',
            'doctor_id.integer'  => 'شناسه پزشک نامعتبر است.',
            'doctor_id.exists'   => 'پزشک انتخاب‌شده در سیستم وجود ندارد.',
        ];
    }

    /**
     * اعتبارسنجی‌های منطقی بعد از قوانین پایه
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // خواندن مدل جراحی مستقیماً از روت ({surgery})
            $surgery = $this->route('surgery');

            if (!$surgery) {
                $validator->errors()->add('doctor_id', 'جراحی مورد نظر یافت نشد.');
                return;
            }

            // ۱. بررسی وضعیت پرونده
            if ($surgery->admission?->status === 'discharged') {
                $validator->errors()->add('doctor_id', 'امکان تغییر پزشکان جراحی روی پرونده ترخیص‌شده وجود ندارد.');
                return;
            }

            // ۲. بررسی فعال بودن و داشتن تخصص
            $doctor = Doctor::query()
                ->with('specialty')
                ->find($this->input('doctor_id'));

            if (!$doctor || !$doctor->is_active) {
                $validator->errors()->add('doctor_id', 'پزشک انتخاب‌شده غیرفعال است.');
                return;
            }

            if (!$doctor->specialty) {
                $validator->errors()->add('doctor_id', "تخصص پزشک {$doctor->full_name} تعیین نشده است.");
                return;
            }

            // ۳. عدم ثبت تکراری در این جراحی
            $isDuplicate = $surgery->surgeryDoctors()
                ->where('doctor_id', $doctor->id)
                ->exists();

            if ($isDuplicate) {
                $validator->errors()->add('doctor_id', 'این پزشک قبلاً به این جراحی اضافه شده است.');
                return;
            }

            // ۴. بررسی سقف ۱۰۰٪
            $currentTotalPercent = (float) $surgery->surgeryDoctors()->sum('share_percent');
            $doctorSharePercent = (float) $doctor->specialty->share_percent;

            if (($currentTotalPercent + $doctorSharePercent) > 100) {
                $validator->errors()->add('doctor_id', 'مجموع درصد سهم تخصص پزشکان نمی‌تواند از ۱۰۰٪ بیشتر شود.');
                return;
            }

            // ذخیره برای دسترسی آسان در کنترلر بدون کوئری اضافی
            $this->validatedDoctor = $doctor;
        });
    }
}