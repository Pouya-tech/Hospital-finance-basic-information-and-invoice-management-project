<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PatientRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(): View
    {
        $patients = Patient::query()
            ->search(request('search'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function create(): View
    {
        return view('admin.patients.create');
    }

    public function store(PatientRequest $request): RedirectResponse
    {
        Patient::create($request->validated());

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'بیمار با موفقیت ثبت شد.');
    }

    public function edit(Patient $patient): View
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(
        PatientRequest $request,
        Patient $patient
    ): RedirectResponse {
        $patient->update($request->validated());

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'اطلاعات بیمار با موفقیت ویرایش شد.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $patient->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'بیمار با موفقیت حذف شد.');
    }
}