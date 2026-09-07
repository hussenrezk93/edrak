<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Category;
use App\Models\Purchase;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $query = Lesson::published()
            ->with(['teacher', 'category'])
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

        if ($request->input('sort') === 'price-low') {
            $query->reorder()->orderBy('price');
        } elseif ($request->input('sort') === 'price-high') {
            $query->reorder()->orderByDesc('price');
        }

        $lessons = $query->get();
        $categories = Category::orderBy('name_en')->get();

        return view('lessons', compact('lessons', 'categories'));
    }

    public function show(Lesson $lesson)
    {
        $lesson->load(['teacher', 'category', 'course']);

        $owned = $lesson->isOwnedBy(auth()->user());

        $pending = false;

        if (auth()->check()) {
            $pending = Purchase::where('user_id', auth()->id())
                ->where('lesson_id', $lesson->id)
                ->where('status', 'pending')
                ->exists();
        }

        return view('lesson-detail', compact('lesson', 'owned', 'pending'));
    }

    public function purchase(Lesson $lesson)
    {
        return redirect()->route('manual-payment.lesson.show', $lesson);
    }
}
