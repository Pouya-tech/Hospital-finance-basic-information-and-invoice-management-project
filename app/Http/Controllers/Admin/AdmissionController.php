<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admission;
use App\Models\Insurance;
use App\Models\Patient;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DischargeAdmissionRequest;
use App\Http\Requests\Admin\StoreAdmissionRequest;
use App\Http\Requests\Admin\StoreAdmissionServiceRequest;
use App\Http\Requests\Admin\StoreSurgeryDoctorRequest;
use App\Http\Requests\Admin\UpdateAdmissionRequest;
use App\Http\Requests\Admin\StoreSurgeryRequest;
use App\Models\AdmissionService;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Surgery;
use App\Models\SurgeryDoctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $admissions = Admission::query()
            ->with(['patient', 'insurance'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->search($request->input('search'));
            })
            ->paginate(10)
            ->withQueryString(); // این متد باعث می‌شود وقتی صفحه ۲ را می‌زنی، عبارت جستجو پاک نشود

        return view('admin.admissions.index', compact('admissions'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patients = Patient::orderBy('full_name')->get();

        $insurances = Insurance::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.admissions.create', compact('patients', 'insurances'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdmissionRequest $request)
    {
        Admission::create([
            ...$request->validated(),
            'status' => 'admitted',
        ]);

        return redirect()
            ->route('admin.admissions.index')
            ->with('success', 'پرونده بستری با موفقیت ثبت شد.');
    }




    /**
     * Display the specified resource.
     */
    public function show(Admission $admission)
    {

        $admission->load([
            'patient',
            'insurance',
            'services.service',
        ]);


        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        $admissionServices = $admission->services;

        $admissionSurgeries = $admission->surgeries()
            ->with('surgeryDoctors.doctor.specialty')
            ->latest('surgeried_at')
            ->get();

        $doctors = Doctor::query()
            ->where('is_active', true)
            ->with('specialty')
            ->orderBy('full_name')
            ->get();

        return view('admin.admissions.show', compact(
            'admission',
            'services',
            'admissionServices',
            'admissionSurgeries',
            'doctors'
        ));
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admission $admission)
    {
        $patients = Patient::all();
        $insurances = Insurance::all();

        return view('admin.admissions.edit', compact('admission', 'patients', 'insurances'));
    }

    /**
     * delete the specified resource from storage.
     */

    public function destroy(Admission $admission)
    {
        if ($admission->services()->exists() || $admission->surgeries()->exists()) {
            return redirect()
                ->route('admin.admissions.show', $admission)
                ->with('error', 'پرونده‌ای که خدمت یا جراحی دارد قابل حذف نیست.');
        }

        $admission->delete();

        return redirect()
            ->route('admin.admissions.index')
            ->with('success', 'پرونده با موفقیت حذف شد.');
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdmissionRequest $request, Admission $admission)
    {
        $admission->update($request->validated());

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'پرونده بستری با موفقیت ویرایش شد.');
    }


    /**
     * discharge the specified patient from storage
     */

    public function discharge(DischargeAdmissionRequest $request, Admission $admission)
    {
        if ($admission->surgeries()->whereDoesntHave('surgeryDoctors')->exists()) {
            return redirect()
                ->route('admin.admissions.show', $admission)
                ->with('error', 'هنوز پزشکی برای جراحی ثبت نشده است.');
        }

        $admission->update([
            'discharged_at' => $request->validated('discharged_at'),
            'status'        => 'discharged',
        ]);

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'بیمار با موفقیت ترخیص شد.');
    }

    public function reopen(Admission $admission)
    {
        $admission->update([
            'status'        => 'admitted',
            'discharged_at' => null,
        ]);

        return back()->with('success', 'پرونده با موفقیت مجدداً باز شد.');
    }

    public function storeService(StoreAdmissionServiceRequest $request, Admission $admission)
    {

        if ($admission->status === 'discharged') {
            return back()->with('error', 'امکان ثبت خدمت روی پرونده ترخیص‌شده وجود ندارد.');
        }

        $service = Service::findOrFail($request->validated('service_id'));
        $quantity = (int) $request->validated('quantity');
        $unitPrice = (int) $service->base_price;
        $totalPrice = $unitPrice * $quantity;

        $admission->services()->create([
            'service_id'   => $service->id,
            'quantity'     => $quantity,
            'unit_price'   => $unitPrice,
            'total_price'  => $totalPrice,
            'performed_at' => $request->validated('performed_at'),
        ]);

        return back()->with('success', 'خدمت با موفقیت به پرونده افزوده شد.');
    }

    public function storeSurgery(StoreSurgeryRequest $request, Admission $admission)
    {
        if ($admission->status === 'discharged') {
            return back()->with('error', 'امکان ثبت جراحی روی پرونده ترخیص‌شده وجود ندارد.');
        }

        $basePrice = (float) $request->validated('base_price');

        // در ابتدا چون پزشکی نیست، سهم بیمارستان برابر کل مبلغ مبناست (100%)
        $admission->surgeries()->create([
            'title'                   => $request->validated('title'),
            'base_price'              => $basePrice,
            'is_covered_by_insurance' => (bool) $request->validated('is_covered_by_insurance'),
            'surgeried_at'            => $request->validated('surgeried_at'),
            'description'             => $request->validated('description'),
            'hospital_share'          => $basePrice,
        ]);

        return redirect()
            ->route('admin.admissions.show', $admission)
            ->with('success', 'جراحی با موفقیت ثبت شد اکنون میتوانید پزشک اضافه کنید.');
    }

    public function destroyService(Admission $admission, AdmissionService $admissionService)
    {
        // we shoudnt be able to delete service from a discharged admission
        if ($admission->status === 'discharged') {
            return back()->with('error', 'امکان حذف خدمت از پرونده ترخیص‌شده وجود ندارد.');
        }

        // reasuring that the service belongs to this admission
        if ($admissionService->admission_id !== $admission->id) {
            return back()->with('error', 'خدمت انتخاب‌شده نامعتبر است.');
        }

        $admissionService->delete();

        return back()->with('success', 'خدمت با موفقیت از پرونده حذف شد.');
    }

    public function storeSurgeryDoctor(StoreSurgeryDoctorRequest $request, Surgery $surgery)
    {
        $doctor = $request->validatedDoctor;
        $doctorSharePercent = (float) $doctor->specialty->share_percent;

        DB::transaction(function () use ($surgery, $doctor, $doctorSharePercent) {
            $shareAmount = round(($surgery->base_price * $doctorSharePercent) / 100, 2);

            $surgery->surgeryDoctors()->create([
                'doctor_id'     => $doctor->id,
                'share_percent' => $doctorSharePercent,
                'share_amount'  => $shareAmount,
                'invoiced_at'   => null,
            ]);

            // به‌روزرسانی سهم بیمارستان
            $totalDoctorsAmount = (float) $surgery->surgeryDoctors()->sum('share_amount');
            $surgery->update([
                'hospital_share' => round($surgery->base_price - $totalDoctorsAmount, 2),
            ]);
        });

        return back()->with('success', "پزشک {$doctor->full_name} با موفقیت به جراحی اضافه شد.");
    }



    public function destroySurgeryDoctor(Surgery $surgery, SurgeryDoctor $surgeryDoctor)
    {
        if ($surgery->admission->status === 'discharged') {
            return back()->with('error', 'امکان ویرایش پرونده ترخیص‌شده وجود ندارد.');
        }

        DB::transaction(function () use ($surgery, $surgeryDoctor) {
            $surgeryDoctor->delete();

            // بازنویسی سهم بیمارستان پس از حذف پزشک
            $totalDoctorsAmount = (float) $surgery->surgeryDoctors()->sum('share_amount');
            $surgery->update([
                'hospital_share' => round($surgery->base_price - $totalDoctorsAmount, 2),
            ]);
        });

        return back()->with('success', 'پزشک با موفقیت از این جراحی حذف شد.');
    }

    public function destroySurgery(Surgery $surgery)
    {
        if ($surgery->admission->status === 'discharged') {
            return back()->with('error', 'امکان ویرایش پرونده ترخیص‌شده وجود ندارد.');
        }

        $surgery->delete();

        return back()->with('success', 'جراحی با موفقیت حذف شد.');
    }
}