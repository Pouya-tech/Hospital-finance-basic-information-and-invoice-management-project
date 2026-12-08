<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SpecialtyRequest;
use App\Models\Specialty;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SpecialtyController extends Controller
{
    public function index(): View
    {
        $specialties = Specialty::latest()->paginate(10);

        return view('admin.specialties.index', compact('specialties'));
    }

    public function create(): View
    {
        return view('admin.specialties.create');
    }

    public function store(SpecialtyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Specialty::create($data);

        return redirect()
            ->route('admin.specialties.index')
            ->with('success', 'تخصص با موفقیت ایجاد شد.');
    }

    public function show(Specialty $specialty): View
    {
        return view('admin.specialties.show', compact('specialty'));
    }

    public function edit(Specialty $specialty): View
    {
        return view('admin.specialties.edit', compact('specialty'));
    }

    public function update(
        SpecialtyRequest $request,
        Specialty $specialty
    ): RedirectResponse {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $specialty->update($data);

        return redirect()
            ->route('admin.specialties.index')
            ->with('success', 'تخصص با موفقیت ویرایش شد.');
    }

    public function destroy(Specialty $specialty): RedirectResponse
    {

        if ($specialty->doctors()->exists()) {
            return redirect()
                ->route('admin.specialties.index')
                ->with('error', 'امکان حذف این تخصص وجود ندارد چون پزشکی به ان متصل میباشد');
        }
        // $specialty->delete();

        return redirect()
            ->route('admin.specialties.index')
            ->with('success', 'تخصص با موفقیت حذف شد.');
    }
}