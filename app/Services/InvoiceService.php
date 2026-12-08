<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\PatientInvoice;
use Exception;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * صدور صورتحساب نهایی برای پرونده بستری
     *
     * @throws Exception
     */
    public function issueInvoice(Admission $admission): PatientInvoice
    {
        // ۱. بررسی شرط ترخیص (طبق سند: فقط پس از ترخیص)
        if (is_null($admission->discharged_at)) {
            throw new Exception('صورتحساب فقط برای پرونده‌های ترخیص‌شده قابل صدور است.');
        }

        // ۲. بررسی وجود صورتحساب قبلی
        if ($admission->invoice()->exists()) {
            throw new Exception('برای این پرونده قبلاً صورتحساب صادر شده است.');
        }

        // بارگذاری رابطه‌ها برای جلوگیری از کوئری اضافه
        $admission->loadMissing(['services', 'surgeries', 'insurance']);

        // ۳. محاسبه مجموع هزینه خدمات
        $servicesTotal = (int) $admission->services->sum('total_price');

        // ۴. محاسبه سهم بیمه (فقط برای خدمات و در صورت داشتن بیمه فعال)
        $insuranceAmount = 0;
        if ($admission->insurance && $admission->insurance->is_active) {
            $coveragePercent = (float) $admission->insurance->coverage_payment;
            // سهم بیمه = (درصد پوشش * مجموع خدمات) / 100
            $insuranceAmount = (int) round(($servicesTotal * $coveragePercent) / 100);

            // جلوگیری از فراتر رفتن سهم بیمه از کل هزینه خدمات
            if ($insuranceAmount > $servicesTotal) {
                $insuranceAmount = $servicesTotal;
            }
        }

        // ۵. سهم بیمار از بخش خدمات
        $patientServicesShare = $servicesTotal - $insuranceAmount;

        // ۶. مجموع هزینه جراحی‌ها (طبق سند: کل جراحی بر عهده بیمار است)
        $surgeryTotal = (int) $admission->surgeries->sum('base_price');

        // ۷. سهم نهایی قابل پرداخت توسط بیمار
        $patientTotalAmount = $patientServicesShare + $surgeryTotal;

        // ۸. شماره صورتحساب یکتا
        $invoiceNumber = 'INV-' . str_pad((string)$admission->id, 6, '0', STR_PAD_LEFT);

        // ۹. ذخیره امن داخل Database Transaction
        return DB::transaction(function () use ($admission, $invoiceNumber, $servicesTotal, $insuranceAmount, $surgeryTotal, $patientTotalAmount) {
            return PatientInvoice::create([
                'admission_id'     => $admission->id,
                'invoice_number'   => $invoiceNumber,
                'services_total'   => $servicesTotal,
                'insurance_amount' => $insuranceAmount,
                'surgery_total'    => $surgeryTotal,
                'patient_amount'   => $patientTotalAmount,
                'status'           => 'unpaid',
                'issued_at'        => now(),
            ]);
        });
    }
}