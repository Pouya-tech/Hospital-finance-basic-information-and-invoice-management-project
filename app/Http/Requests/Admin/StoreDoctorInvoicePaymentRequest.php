<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorInvoicePaymentRequest extends FormRequest
{
    /**
     * بررسی دسترسی کاربر
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قوانین اعتبارسنجی ثبت واریزی پزشک
     */
    public function rules(): array
    {
        // دریافت مدل صورتحساب از پارامتر روت
        $doctorInvoice = $this->route('doctorInvoice');
        $remaining = $doctorInvoice ? $doctorInvoice->remainingAmount() : 0;

        return [
            'amount'         => ['required', 'numeric', 'min:1', 'max:' . $remaining],
            'payment_method' => ['required', 'in:cash,card,bank_transfer,cheque'],
            'tracking_code'  => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * پیام‌های خطای سفارشی
     */
    public function messages(): array
    {
        return [
            'amount.required'         => 'وارد کردن مبلغ پرداختی الزامی است.',
            'amount.numeric'          => 'مبلغ پرداختی باید به صورت عدد باشد.',
            'amount.min'              => 'مبلغ پرداختی باید حداقل ۱ باشد.',
            'amount.max'              => 'مبلغ پرداختی نمی‌تواند بیشتر از مانده طلب صورتحساب باشد.',
            'payment_method.required' => 'انتخاب روش پرداخت الزامی است.',
            'payment_method.in'       => 'روش پرداخت انتخاب‌شده نامعتبر است.',
            'tracking_code.max'       => 'شماره پیگیری نمی‌تواند بیشتر از ۱۰۰ کاراکتر باشد.',
        ];
    }
}