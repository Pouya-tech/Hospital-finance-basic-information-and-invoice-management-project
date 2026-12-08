<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DoctorRequest;
use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(): View
    {
        // Use eager loading to prevent the N+1 query problem
        $doctors = Doctor::with('specialty')->latest()->paginate(10);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        // Fetch only active specialties for assignment to the new doctor
        $specialties = Specialty::active()->orderBy('name')->get();

        return view('admin.doctors.create', compact('specialties'));
    }

    public function store(DoctorRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Doctor::create($data);

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'اطلاعات پزشک با موفقیت ثبت شد.');
    }

    public function edit(Doctor $doctor): View
    {
        $specialties = Specialty::active()->orderBy('name')->get();

        return view('admin.doctors.edit', compact('doctor', 'specialties'));
    }

    public function update(DoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $doctor->update($data);

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'اطلاعات پزشک با موفقیت ویرایش شد.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        // TODO: Add check for related settlements/appointments once those tables are added
        $doctor->delete();

        return redirect()
            ->route('admin.doctors.index')
            ->with('success', 'پزشک با موفقیت حذف شد.');
    }
}