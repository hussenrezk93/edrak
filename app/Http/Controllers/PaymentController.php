<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $payments = $user->purchases()
            ->with(['lesson', 'course'])
            ->latest()
            ->get();

        $totalPaid = $payments
            ->where('status', 'confirmed')
            ->sum('amount');

        $pendingCount = $payments->where('status', 'pending')->count();
        $failedCount = $payments->where('status', 'failed')->count();

        $settings = Setting::allAsArray();

        return view('payments', compact(
            'user',
            'payments',
            'totalPaid',
            'pendingCount',
            'failedCount',
            'settings'
        ));
    }
}
