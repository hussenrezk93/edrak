<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminManualPaymentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $manualPayments = Purchase::with(['user', 'lesson', 'course'])
            ->where('status', $status)
            ->whereIn('payment_method', ['manual', 'vodafone_cash', 'instapay', 'bank_transfer'])
            ->latest()
            ->get();

        return view('admin.manual-payments.index', compact('manualPayments'));
    }

    public function decision(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $purchase->load(['lesson', 'course']);

        $data = [];

        if ($validated['decision'] === 'approve') {
            $data['status'] = 'confirmed';

            if (Schema::hasColumn('purchases', 'access_expires_at')) {
                if ($purchase->lesson) {
                    $days = $purchase->lesson->access_days ?: 365;
                    $data['access_expires_at'] = now()->addDays($days);
                } else {
                    // Course access: one year by default.
                    $data['access_expires_at'] = now()->addDays(365);
                }
            }

            $message = 'تم قبول الدفع وفتح المحتوى للطالب.';
        } else {
            $data['status'] = 'failed';

            if (Schema::hasColumn('purchases', 'access_expires_at')) {
                $data['access_expires_at'] = null;
            }

            $message = 'تم رفض الدفع.';
        }

        if (Schema::hasColumn('purchases', 'admin_notes')) {
            $data['admin_notes'] = $validated['admin_notes'] ?? null;
        }

        $purchase->forceFill($data)->save();

        return back()->with('success', $message);
    }
}
