<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Purchase;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::published()
            ->with(['teacher', 'category', 'lessons'])
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%");
            });
        }

        if ($cat = $request->input('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $cat));
        }

        $courses = $query->get();
        $categories = Category::orderBy('name_en')->get();

        return view('courses', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        $course->load([
            'teacher',
            'category',
            'lessons' => function ($q) {
                $q->where('is_published', true)->orderBy('id');
            }
        ]);

        $owned = false;
        $pending = false;

        if (auth()->check()) {
            $owned = Purchase::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->where('status', 'confirmed')
                ->where(function ($q) {
                    $q->whereNull('access_expires_at')
                        ->orWhere('access_expires_at', '>', now());
                })
                ->exists();

            $pending = Purchase::where('user_id', auth()->id())
                ->where('course_id', $course->id)
                ->where('status', 'pending')
                ->exists();
        }

        return view('course-detail', compact('course', 'owned', 'pending'));
    }

    public function purchase(Course $course)
    {
        return redirect()->route('manual-payment.course.show', $course);
    }
}
