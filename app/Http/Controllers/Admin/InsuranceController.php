<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InsuranceRequest;
use App\Models\Insurance;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InsuranceController extends Controller
{
    public function index(Request $request): View
    {
        $insurances = Insurance::query()
            ->filterSearch($request->input('search'))
            ->filterStatus($request->input('status'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.insurances.index', compact('insurances'));
    }

    public function create(): View
    {
        return view('admin.insurances.create');
    }

    public function store(InsuranceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Insurance::create($data);

        return redirect()
            ->route('admin.insurances.index')
            ->with('success', 'بیمه با موفقیت ثبت شد.');
    }

    public function edit(Insurance $insurance): View
    {
        return view('admin.insurances.edit', compact('insurance'));
    }

    public function update(
        InsuranceRequest $request,
        Insurance $insurance
    ): RedirectResponse {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $insurance->update($data);

        return redirect()
            ->route('admin.insurances.index')
            ->with('success', 'اطلاعات بیمه با موفقیت ویرایش شد.');
    }

    public function destroy(Insurance $insurance): RedirectResponse
    {
        $insurance->delete();

        return redirect()
            ->route('admin.insurances.index')
            ->with('success', 'بیمه با موفقیت حذف شد.');
    }
}