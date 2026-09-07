<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\Request;

class AdminLessonController extends Controller
{
    public function index(Request $request)
    {
        $query = Lesson::with(['teacher', 'category', 'course'])
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%");
            });
        }

        if ($course = $request->input('course')) {
            $query->where('course_id', $course);
        }

        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }

        if ($status = $request->input('status')) {
            if ($status === 'published') {
                $query->where('is_published', true);
            }

            if ($status === 'draft') {
                $query->where('is_published', false);
            }
        }

        $lessons = $query->get();

        $courses = Course::orderBy('title_ar')->get();
        $categories = Category::orderBy('name_ar')->get();

        return view('admin.lessons.index', compact(
            'lessons',
            'courses',
            'categories'
        ));
    }

    public function create()
    {
        $teachers = User::whereIn('role', ['teacher', 'admin'])
            ->orderBy('name')
            ->get();

        $courses = Course::orderBy('title_ar')->get();
        $categories = Category::orderBy('name_ar')->get();

        return view('admin.lessons.create', compact(
            'teachers',
            'courses',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],

            'teacher_id' => ['required', 'exists:users,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'category_id' => ['nullable', 'exists:categories,id'],

            'price' => ['required', 'numeric', 'min:0'],
            'video_url' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'access_days' => ['nullable', 'integer', 'min:1'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'thumbnail' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['course_id'] = $validated['course_id'] ?: null;
        $validated['category_id'] = $validated['category_id'] ?: null;
        $validated['duration_minutes'] = $validated['duration_minutes'] ?? 0;
        $validated['access_days'] = $validated['access_days'] ?? 365;
        $validated['is_published'] = $request->boolean('is_published');

        Lesson::create($validated);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', 'تم إضافة الدرس بنجاح.');
    }

    public function edit(Lesson $lesson)
    {
        $teachers = User::whereIn('role', ['teacher', 'admin'])
            ->orderBy('name')
            ->get();

        $courses = Course::orderBy('title_ar')->get();
        $categories = Category::orderBy('name_ar')->get();

        return view('admin.lessons.edit', compact(
            'lesson',
            'teachers',
            'courses',
            'categories'
        ));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],

            'teacher_id' => ['required', 'exists:users,id'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'category_id' => ['nullable', 'exists:categories,id'],

            'price' => ['required', 'numeric', 'min:0'],
            'video_url' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'access_days' => ['nullable', 'integer', 'min:1'],
            'level' => ['nullable', 'in:beginner,intermediate,advanced'],
            'thumbnail' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['course_id'] = $validated['course_id'] ?: null;
        $validated['category_id'] = $validated['category_id'] ?: null;
        $validated['duration_minutes'] = $validated['duration_minutes'] ?? 0;
        $validated['access_days'] = $validated['access_days'] ?? 365;
        $validated['is_published'] = $request->boolean('is_published');

        $lesson->update($validated);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', 'تم تعديل الدرس بنجاح.');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', 'تم حذف الدرس بنجاح.');
    }
}