<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdmissionServiceRequest extends FormRequest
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
            'service_id'   => ['required', 'exists:services,id'],
            'quantity'     => ['required', 'integer', 'min:1', 'max:100'],
            'performed_at' => ['required', 'date'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'service_id'   => 'خدمت',
            'quantity'     => 'تعداد',
            'performed_at' => 'تاریخ انجام خدمت',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_id.required'   => 'انتخاب :attribute الزامی است.',
            'service_id.exists'     => ':attribute انتخاب‌شده معتبر نمی‌باشد.',
            'quantity.required'     => 'وارد کردن :attribute الزامی است.',
            'quantity.integer'      => ':attribute باید یک عدد صحیح باشد.',
            'quantity.min'          => ':attribute باید حداقل :min باشد.',
            'quantity.max'          => ':attribute نمی‌تواند بیشتر از :max باشد.',
            'performed_at.required' => 'وارد کردن :attribute الزامی است.',
            'performed_at.date'     => 'فرمت :attribute معتبر نیست.',
        ];
    }
}