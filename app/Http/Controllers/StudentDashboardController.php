<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $purchases = $user->purchases()
            ->with([
                'lesson.teacher',
                'lesson.category',
                'course.teacher',
                'course.category',
            ])
            ->where('status', 'confirmed')
            ->latest()
            ->get();

        $totalPurchases = $purchases->count();

        $lessonsCount = $purchases
            ->whereNotNull('lesson_id')
            ->count();

        $coursesCount = $purchases
            ->whereNotNull('course_id')
            ->count();

        return view('student-dashboard', compact(
            'user',
            'purchases',
            'totalPurchases',
            'lessonsCount',
            'coursesCount'
        ));
    }
}