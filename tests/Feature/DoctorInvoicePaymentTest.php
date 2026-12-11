<?php

namespace Tests\Feature;

use App\Models\DoctorInvoice;
use Tests\TestCase;

class DoctorInvoicePaymentTest extends TestCase
{
    /**
     * تست عدم امکان ثبت پرداخت برای صورتحساب تسویه‌شده (مانده صفر)
     */
    public function test_cannot_pay_settled_doctor_invoice(): void
    {
        // دریافت همان صورتحساب شماره ۱ که تسویه‌اش کردیم
        $invoice = DoctorInvoice::findOrFail(1);

        // تلاش برای ارسال پرداخت ۵۰۰ هزار تومانی به روت پرداخت
        $response = $this->post(route('admin.doctor-invoices.payments.store', $invoice), [
            'amount'         => 500000,
            'payment_method' => 'card',
            'tracking_code'  => 'TEST-FAIL-OVERPAY',
        ]);

        // انتظار داریم اعتبارسنجی رد شود و خطای سقف مبلغ برگردد
        $response->assertSessionHasErrors(['amount']);
    }
}