<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientInvoicePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // دریافت نمونه صورتحساب از روت (Route Model Binding)
        $invoice = $this->route('invoice');
        $remaining = $invoice ? $invoice->remainingAmount() : 0;

        return [
            'amount' => ['required', 'numeric', 'min:1', 'max:' . $remaining],
            'payment_method' => ['required', 'string', 'in:cash,card,online,cheque'],
            'tracking_code' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'وارد کردن مبلغ پرداختی الزامی است.',
            'amount.numeric' => 'مبلغ پرداختی باید به صورت عدد باشد.',
            'amount.min' => 'مبلغ پرداختی باید حداقل ۱ تومان باشد.',
            'amount.max' => 'مبلغ پرداختی نمی‌تواند بیشتر از مانده صورتحساب باشد.',
            'payment_method.required' => 'انتخاب روش پرداخت الزامی است.',
            'payment_method.in' => 'روش پرداخت انتخاب‌شده معتبر نیست.',
        ];
    }
}