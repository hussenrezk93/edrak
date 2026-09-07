<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::allAsArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'platform_name_ar' => ['nullable', 'string', 'max:255'],
            'platform_name_en' => ['nullable', 'string', 'max:255'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'support_phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'vodafone_number' => ['nullable', 'string', 'max:50'],
            'instapay_handle' => ['nullable', 'string', 'max:255'],
            'payment_instructions_ar' => ['nullable', 'string'],
            'payment_instructions_en' => ['nullable', 'string'],
            'maintenance_mode' => ['nullable', 'in:0,1'],
        ]);

        $settings = [
            'platform_name_ar' => $validated['platform_name_ar'] ?? '',
            'platform_name_en' => $validated['platform_name_en'] ?? '',
            'support_email' => $validated['support_email'] ?? '',
            'support_phone' => $validated['support_phone'] ?? '',
            'whatsapp_number' => $validated['whatsapp_number'] ?? '',
            'vodafone_number' => $validated['vodafone_number'] ?? '',
            'instapay_handle' => $validated['instapay_handle'] ?? '',
            'payment_instructions_ar' => $validated['payment_instructions_ar'] ?? '',
            'payment_instructions_en' => $validated['payment_instructions_en'] ?? '',
            'maintenance_mode' => $request->input('maintenance_mode', '0'),
        ];

        Setting::setMany($settings);

        return back()->with('success', 'تم حفظ الإعدادات بنجاح.');
    }
}