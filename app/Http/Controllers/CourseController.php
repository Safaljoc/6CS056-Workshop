<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        return view('course.list', [
            'courses' => $this->visibleCourses($request->user())->orderByDesc('id')->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate(['search' => 'nullable|string|max:255']);
        $search = trim($validated['search'] ?? '');
        $query = $this->visibleCourses($request->user());

        if ($search !== '') {
            $query->whereLike('name', '%'.$search.'%');
        }

        return response()->json([
            'courses' => $query->orderByDesc('id')->get([
                'id', 'name', 'duration', 'fee', 'difficulty', 'is_active',
            ]),
        ]);
    }

    private function visibleCourses(User $user): Builder
    {
        $query = Course::query();

        return $user->role === 'admin' ? $query : $query->where('user_id', $user->id);
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'duration' => 'required|integer|min:1|max:4294967295',
            'fee' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'required|boolean',
        ];
    }
}
