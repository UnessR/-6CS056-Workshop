<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    private const DIFFICULTIES = ['Easy', 'Medium', 'Hard'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $difficulty = (string) $request->query('difficulty', '');

        // Courses are readable by every signed-in user; write access remains admin-only.
        $query = Course::query();

        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($difficulty, self::DIFFICULTIES, true),
                fn ($query) => $query->where('difficulty', $difficulty)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search', 'difficulty'));
    }

    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        $query = Course::query();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->latest()->get());
    }

    public function create(): View
    {
        Gate::authorize('manage-courses');

        return view('courses.create', ['course' => new Course(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-courses');

        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', "Course {$course->name} was created.");
    }

    public function show(Course $course): View
    {
        Gate::authorize('view-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course details were updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course was deleted.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', Rule::in(self::DIFFICULTIES)],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
