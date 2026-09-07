<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Purchase;
use App\Models\Setting;
use Illuminate\Http\Request;

class StudentManualPaymentController extends Controller
{
    public function showCourse(Course $course)
    {
        $settings = Setting::allAsArray();

        return view('manual-payment', [
            'type' => 'course',
            'item' => $course,
            'title' => $course->title_ar,
            'price' => $course->price,
            'settings' => $settings,
            'action' => route('manual-payment.course.store', $course),
        ]);
    }

    public function storeCourse(Request $request, Course $course)
    {
        $user = auth()->user();

        $alreadyConfirmed = Purchase::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'confirmed')
            ->exists();

        if ($alreadyConfirmed) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'أنت مشتري الكورس ده بالفعل.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:manual,vodafone_cash,instapay,bank_transfer'],
            'payment_reference' => ['required', 'string', 'max:255'],
        ]);

        $purchase = Purchase::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'pending')
            ->first();

        if (!$purchase) {
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'lesson_id' => null,
                'amount' => $course->price,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'],
                'access_expires_at' => null,
            ]);
        } else {
            $purchase->update([
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'],
            ]);
        }

        return $this->redirectToWhatsAppOrPayments($purchase);
    }

    public function showLesson(Lesson $lesson)
    {
        $settings = Setting::allAsArray();

        return view('manual-payment', [
            'type' => 'lesson',
            'item' => $lesson,
            'title' => $lesson->title_ar,
            'price' => $lesson->price,
            'settings' => $settings,
            'action' => route('manual-payment.lesson.store', $lesson),
        ]);
    }

    public function storeLesson(Request $request, Lesson $lesson)
    {
        $user = auth()->user();

        if ($lesson->isOwnedBy($user)) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'أنت مشتري الدرس ده بالفعل.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:manual,vodafone_cash,instapay,bank_transfer'],
            'payment_reference' => ['required', 'string', 'max:255'],
        ]);

        $purchase = Purchase::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->where('status', 'pending')
            ->first();

        if (!$purchase) {
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'course_id' => $lesson->course_id,
                'lesson_id' => $lesson->id,
                'amount' => $lesson->price,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'],
                'access_expires_at' => null,
            ]);
        } else {
            $purchase->update([
                'payment_method' => $validated['payment_method'],
                'payment_reference' => $validated['payment_reference'],
            ]);
        }

        return $this->redirectToWhatsAppOrPayments($purchase);
    }

    private function redirectToWhatsAppOrPayments(Purchase $purchase)
    {
        $settings = Setting::allAsArray();

        $whatsappUrl = $this->buildWhatsAppUrl($settings, $purchase);

        if (!$whatsappUrl) {
            return redirect()
                ->route('payments')
                ->with('error', 'تم تسجيل طلب الدفع، لكن رقم الواتساب غير موجود في الإعدادات.');
        }

        return redirect()->away($whatsappUrl);
    }

    private function buildWhatsAppUrl(array $settings, Purchase $purchase): ?string
    {
        $purchase->load(['user', 'course', 'lesson']);

        $phone = $settings['whatsapp_number'] ?? '';

        $phone = preg_replace('/[^0-9+]/', '', $phone);

        if (!$phone) {
            return null;
        }

        $phone = str_replace('+', '', $phone);

        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        }

        if (str_starts_with($phone, '0')) {
            $phone = '20' . substr($phone, 1);
        }

        $contentTitle = $purchase->lesson->title_ar
            ?? $purchase->course->title_ar
            ?? 'محتوى تعليمي';

        $message = "مرحبًا، أرسلت طلب دفع جديد على منصة إدراك.\n\n"
            . "الاسم: " . ($purchase->user->name ?? '-') . "\n"
            . "الإيميل: " . ($purchase->user->email ?? '-') . "\n"
            . "المحتوى: " . $contentTitle . "\n"
            . "المبلغ: " . number_format($purchase->amount, 2) . " ج.م\n"
            . "طريقة الدفع: " . $purchase->payment_method . "\n"
            . "رقم العملية: " . $purchase->payment_reference . "\n"
            . "رقم الطلب: #" . $purchase->id . "\n\n"
            . "سأرسل صورة إثبات التحويل الآن.";

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}