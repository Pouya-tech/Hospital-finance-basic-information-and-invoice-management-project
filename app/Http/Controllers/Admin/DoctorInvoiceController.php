<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDoctorInvoicePaymentRequest;
use App\Http\Requests\Admin\StoreDoctorInvoiceRequest;
use App\Models\Doctor;
use App\Models\DoctorInvoice;
use App\Models\SurgeryDoctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DoctorInvoiceController extends Controller
{
    /**
     * لیست صورتحساب‌های صادرشده برای پزشکان
     */
    public function index()
    {
        $invoices = DoctorInvoice::with(['doctor.specialty', 'payments'])
            ->latest('issued_at')
            ->paginate(15);

        return view('admin.doctor-invoices.index', compact('invoices'));
    }

    /**
     * فرم انتخاب پزشک و مشاهده سهم‌های جراحیِ صورتحساب‌نشده
     */
    public function create(Request $request)
    {
        $doctors = Doctor::active()->with('specialty')->orderBy('full_name')->get();
        $selectedDoctor = null;
        $uninvoicedShares = collect();

        if ($request->filled('doctor_id')) {
            $selectedDoctor = Doctor::with('specialty')->findOrFail($request->doctor_id);

            $uninvoicedShares = $selectedDoctor->uninvoicedSurgeryDoctors()
                ->with(['surgery.admission.patient'])
                ->latest()
                ->get();
        }

        return view('admin.doctor-invoices.create', compact('doctors', 'selectedDoctor', 'uninvoicedShares'));
    }

    /**
     * صدور نهایی صورتحساب پزشک
     */
    public function store(StoreDoctorInvoiceRequest $request)
    {
        $invoice = DB::transaction(function () use ($request) {
            // دریافت سهم‌های انتخاب‌شده با قفل برای جلوگیری از تداخل همزمان
            $shares = SurgeryDoctor::where('doctor_id', $request->doctor_id)
                ->whereIn('id', $request->surgery_doctor_ids)
                ->whereNull('invoiced_at')
                ->lockForUpdate()
                ->get();

            if ($shares->count() !== count($request->surgery_doctor_ids)) {
                throw ValidationException::withMessages([
                    'surgery_doctor_ids' => 'برخی از سهم‌های انتخاب‌شده نامعتبر هستند یا قبلاً برای آن‌ها صورتحساب صادر شده است.',
                ]);
            }

            $totalAmount = $shares->sum('share_amount');
            $now = now();

            // ۱. ثبت صورتحساب اصلی
            $doctorInvoice = DoctorInvoice::create([
                'doctor_id'    => $request->doctor_id,
                'total_amount' => $totalAmount,
                'issued_at'    => $now,
            ]);

            // ۲. ثبت اقلام صورتحساب
            $items = $shares->map(function ($share) {
                return [
                    'surgery_doctor_id' => $share->id,
                    'amount'            => $share->share_amount,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
            })->toArray();

            $doctorInvoice->items()->createMany($items);

            // ۳. علامت‌گذاری سهم‌ها به عنوان صورتحساب‌شده
            SurgeryDoctor::whereIn('id', $shares->pluck('id'))
                ->update(['invoiced_at' => $now]);

            return $doctorInvoice;
        });

        return redirect()
            ->route('admin.doctor-invoices.show', $invoice)
            ->with('success', 'صورتحساب پزشک با موفقیت صادر شد.');
    }

    /**
     * نمایش جزئیات صورتحساب پزشک، اقلام و پرداختی‌ها
     */
    public function show(DoctorInvoice $doctorInvoice)
    {
        $doctorInvoice->load([
            'doctor.specialty',
            'items.surgeryDoctor.surgery.admission.patient',
            'payments' => fn($q) => $q->latest('paid_at'),
        ]);

        return view('admin.doctor-invoices.show', compact('doctorInvoice'));
    }

    /**
     * ثبت واریزی / پرداخت بیمارستان به پزشک
     */
    public function storePayment(StoreDoctorInvoicePaymentRequest $request, DoctorInvoice $doctorInvoice)
    {
        $validated = $request->validated();
        $validated['paid_at'] = now();

        $doctorInvoice->payments()->create($validated);

        return back()->with('success', 'پرداخت با موفقیت ثبت شد.');
    }
}