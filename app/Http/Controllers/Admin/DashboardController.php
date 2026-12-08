<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Http\Request;
use App\Models\PatientInvoice;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalAdmissions = Admission::count();

        $remainingAmount = PatientInvoice::whereIn('status', ['unpaid', 'partial'])
            ->get()
            ->sum(fn($invoice) => $invoice->remainingAmount());

        $settledCount = PatientInvoice::where('status', 'paid')
            ->whereDate('updated_at', today())
            ->count();

        $latestAdmissions = Admission::with('patient')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalAdmissions',
            'settledCount',
            'latestAdmissions',
            'remainingAmount'
        ));
    }
}