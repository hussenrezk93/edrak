<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['teacher', 'category', 'lessons'])
            ->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('description_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%");
            });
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

        $courses = $query->get();
        $categories = Category::orderBy('name_ar')->get();

        return view('admin.courses.index', compact('courses', 'categories'));
    }

    public function create()
    {
        $teachers = User::whereIn('role', ['teacher', 'admin'])
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name_ar')->get();

        return view('admin.courses.create', compact('teachers', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'teacher_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'thumbnail' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['category_id'] = $validated['category_id'] ?: null;
        $validated['is_published'] = $request->boolean('is_published');

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'تم إضافة الكورس بنجاح.');
    }

    public function edit(Course $course)
    {
        $teachers = User::whereIn('role', ['teacher', 'admin'])
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name_ar')->get();

        return view('admin.courses.edit', compact('course', 'teachers', 'categories'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'teacher_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'thumbnail' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['category_id'] = $validated['category_id'] ?: null;
        $validated['is_published'] = $request->boolean('is_published');

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'تم تعديل الكورس بنجاح.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'تم حذف الكورس بنجاح.');
    }
}