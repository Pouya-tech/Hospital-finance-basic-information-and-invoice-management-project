<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::query()
            ->search($request->input('search'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(ServiceRequest $request)
    {
        Service::create($request->validated());

        return redirect()->route('admin.services.index')
            ->with('success', 'خدمت جدید با موفقیت ثبت شد.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        return redirect()->route('admin.services.index')
            ->with('success', 'اطلاعات خدمت با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Service $service)
    {
        // در صورت نیاز بعداً در بخش پرونده‌ها بررسی می‌شود که خدمت در فاکتوری استفاده نشده باشد
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'خدمت با موفقیت حذف شد.');
    }
}