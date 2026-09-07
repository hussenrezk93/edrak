<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\AdminCourseController;
use App\Http\Controllers\AdminLessonController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminManualPaymentController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\StudentManualPaymentController;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;

// Public Pages
Route::get('/', fn() => view('home'))->name('home');
Route::get('/faq', fn() => view('faq'))->name('faq');
Route::get('/contact', fn() => view('contact'))->name('contact');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->middleware('guest')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('guest')->name('password.update');

Route::get('/verify-email', fn() => view('verify-email'))->name('verification.notice');

// Courses & Lessons
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

// Student Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/manual-payment/course/{course}', [StudentManualPaymentController::class, 'showCourse'])->name('manual-payment.course.show');
    Route::post('/manual-payment/course/{course}', [StudentManualPaymentController::class, 'storeCourse'])->name('manual-payment.course.store');
    Route::get('/manual-payment/lesson/{lesson}', [StudentManualPaymentController::class, 'showLesson'])->name('manual-payment.lesson.show');
    Route::post('/manual-payment/lesson/{lesson}', [StudentManualPaymentController::class, 'storeLesson'])->name('manual-payment.lesson.store');

    Route::post('/courses/{course}/purchase', [CourseController::class, 'purchase'])->name('courses.purchase');
    Route::post('/lessons/{lesson}/purchase', [LessonController::class, 'purchase'])->name('lessons.purchase');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'studentsCount' => User::where('role', 'student')->count(),
            'teachersCount' => User::where('role', 'teacher')->count(),
            'coursesCount' => Course::count(),
            'lessonsCount' => Lesson::count(),
            'totalRevenue' => Purchase::where('status', 'confirmed')->sum('amount'),
            'pendingPurchasesCount' => Purchase::where('status', 'pending')->count(),
            'confirmedPurchasesCount' => Purchase::where('status', 'confirmed')->count(),
            'latestPurchases' => Purchase::with(['user', 'lesson', 'course'])->latest()->take(8)->get(),
            'latestUsers' => User::latest()->take(8)->get(),
        ]);
    })->name('dashboard');

    // Courses
    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [AdminCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

    // Lessons
    Route::get('/lessons', [AdminLessonController::class, 'index'])->name('lessons.index');
    Route::get('/lessons/create', [AdminLessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [AdminLessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [AdminLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [AdminLessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [AdminLessonController::class, 'destroy'])->name('lessons.destroy');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');

    // Payments Overview
    Route::get('/payments', function (Request $request) {
        $query = Purchase::with(['user', 'lesson', 'course'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('lesson', function ($lq) use ($search) {
                        $lq->where('title_ar', 'like', "%{$search}%")
                            ->orWhere('title_en', 'like', "%{$search}%");
                    })
                    ->orWhereHas('course', function ($cq) use ($search) {
                        $cq->where('title_ar', 'like', "%{$search}%")
                            ->orWhere('title_en', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($method = $request->input('method')) {
            $query->where('payment_method', $method);
        }

        $payments = $query->get();

        return view('admin.payments.index', [
            'payments' => $payments,
            'totalConfirmed' => Purchase::where('status', 'confirmed')->sum('amount'),
            'totalPending' => Purchase::where('status', 'pending')->sum('amount'),
            'failedCount' => Purchase::where('status', 'failed')->count(),
            'confirmedCount' => Purchase::where('status', 'confirmed')->count(),
        ]);
    })->name('payments.index');

    Route::put('/purchases/{purchase}/approve', function (Request $request, Purchase $purchase) {
        $request->merge(['decision' => 'approve']);
        return app(AdminManualPaymentController::class)->decision($request, $purchase);
    })->name('purchases.approve');

    Route::put('/purchases/{purchase}/reject', function (Request $request, Purchase $purchase) {
        $request->merge(['decision' => 'reject']);
        return app(AdminManualPaymentController::class)->decision($request, $purchase);
    })->name('purchases.reject');

    // Manual Payments
    Route::get('/manual-payments', [AdminManualPaymentController::class, 'index'])->name('manual-payments.index');
    Route::put('/manual-payments/{purchase}/decision', [AdminManualPaymentController::class, 'decision'])->name('manual-payments.decision');

    Route::put('/manual-payments/{purchase}/approve', function (Request $request, Purchase $purchase) {
        $request->merge(['decision' => 'approve']);
        return app(AdminManualPaymentController::class)->decision($request, $purchase);
    })->name('manual-payments.approve');

    Route::put('/manual-payments/{purchase}/reject', function (Request $request, Purchase $purchase) {
        $request->merge(['decision' => 'reject']);
        return app(AdminManualPaymentController::class)->decision($request, $purchase);
    })->name('manual-payments.reject');

    // Settings
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
