<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePatientInvoicePaymentRequest;
use App\Models\Admission;
use App\Models\PatientInvoice;
use App\Services\InvoiceService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Http\Request;

use Illuminate\View\View;

class PatientInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = PatientInvoice::with(['admission.patient', 'payments'])
            ->filterSearch($request->input('search'))
            ->filterStatus($request->input('status'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.invoices.index', compact('invoices'));
    }

    /**
     * صدور صورتحساب برای پرونده ترخیص‌شده
     */
    public function store(Admission $admission, InvoiceService $invoiceService): RedirectResponse
    {
        try {
            $invoice = $invoiceService->issueInvoice($admission);

            return redirect()
                ->route('admin.invoices.show', $invoice)
                ->with('success', 'صورتحساب با موفقیت صادر شد.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * نمایش برگه صورتحساب و لیست پرداخت‌های آن
     */
    public function show(PatientInvoice $invoice): View
    {
        // لود کردن پرونده، بیمار، بیمه و پرداخت‌ها
        $invoice->load([
            'admission.patient',
            'admission.insurance',
            'admission.services',
            'admission.surgeries',
            'payments'
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }

    public function storePayment(StorePatientInvoicePaymentRequest $request, PatientInvoice $invoice)
    {
        // در صورتی که صورتحساب از قبل تسویه شده باشد
        if ($invoice->remainingAmount() <= 0) {
            return back()->with('error', 'این صورتحساب قبلاً به‌طور کامل تسویه شده است.');
        }

        $validated = $request->validated();

        // ثبت پرداخت جدید
        $invoice->payments()->create([
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'tracking_code' => $validated['tracking_code'] ?? null,
            'paid_at' => now(),
        ]);

        // به‌روزرسانی وضعیت صورتحساب بر اساس مانده بدهی جدید
        $newRemaining = $invoice->remainingAmount();
        $invoice->update([
            'status' => $newRemaining <= 0 ? 'paid' : 'partial',
        ]);

        return back()->with('success', 'پرداخت با موفقیت ثبت شد.');
    }
}