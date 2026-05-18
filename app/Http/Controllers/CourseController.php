<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::with('formateur')->withCount('chapters')->where('published', true);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('category')->trim()->value()) {
            $query->where('category', $category);
        }

        $courses = $query->latest()->paginate(9)->withQueryString();

        $categories = Course::where('published', true)->select('category')->distinct()->pluck('category');

        return view('courses.index', compact('courses', 'categories', 'search', 'category'));
    }

    public function show(Course $course, Request $request): View
    {
        abort_unless($course->published || ($request->user() && ($request->user()->id === $course->formateur_id || $request->user()->isAdmin())), 404);

        $course->load(['formateur', 'chapters.quiz']);

        $isEnrolled = false;
        $progression = null;

        if ($user = $request->user()) {
            $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();

            if ($isEnrolled) {
                $totalChapters = $course->chapters->count();
                $completedChapters = $user->progressions()
                    ->whereIn('chapter_id', $course->chapters->pluck('id'))
                    ->where('completed', true)
                    ->count();
                $progression = $totalChapters > 0 ? round(($completedChapters / $totalChapters) * 100) : 0;
            }
        }

        return view('courses.show', compact('course', 'isEnrolled', 'progression'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:Débutant,Intermédiaire,Avancé'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'syllabus_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('courses', 'public');
        }

        if ($request->hasFile('syllabus_pdf')) {
            $data['syllabus_path'] = $request->file('syllabus_pdf')->store('syllabi', 'public');
        }

        unset($data['syllabus_pdf']);
        $data['formateur_id'] = $request->user()->id;
        $data['published'] = $request->boolean('published');

        $course = Course::create($data);

        return redirect()->route('courses.show', $course)->with('success', 'Cours créé avec succès.');
    }

    public function edit(Course $course, Request $request): View
    {
        $this->authorizeOwner($course, $request);

        return view('courses.edit', compact('course'));
    }

    public function update(Course $course, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'level' => ['required', 'in:Débutant,Intermédiaire,Avancé'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_cover' => ['nullable', 'boolean'],
            'syllabus_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'remove_syllabus' => ['nullable', 'boolean'],
            'published' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_cover') && $course->cover_image) {
            Storage::disk('public')->delete($course->cover_image);
            $data['cover_image'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($course->cover_image) {
                Storage::disk('public')->delete($course->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('courses', 'public');
        }

        if ($request->boolean('remove_syllabus') && $course->syllabus_path) {
            Storage::disk('public')->delete($course->syllabus_path);
            $data['syllabus_path'] = null;
        }

        if ($request->hasFile('syllabus_pdf')) {
            if ($course->syllabus_path) {
                Storage::disk('public')->delete($course->syllabus_path);
            }
            $data['syllabus_path'] = $request->file('syllabus_pdf')->store('syllabi', 'public');
        }

        unset($data['remove_cover'], $data['remove_syllabus'], $data['syllabus_pdf']);
        $data['published'] = $request->boolean('published');

        $course->update($data);

        return redirect()->route('courses.show', $course)->with('success', 'Cours modifié avec succès.');
    }

    public function destroy(Course $course, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);

        if ($course->cover_image) {
            Storage::disk('public')->delete($course->cover_image);
        }
        if ($course->syllabus_path) {
            Storage::disk('public')->delete($course->syllabus_path);
        }

        $course->delete();

        return redirect()->route('courses.mine')->with('success', 'Cours supprimé.');
    }

    public function mine(Request $request): View
    {
        $courses = $request->user()->coursesTaught()->withCount(['chapters', 'enrollments'])->latest()->paginate(10);

        return view('courses.mine', compact('courses'));
    }

    private function authorizeOwner(Course $course, Request $request): void
    {
        $user = $request->user();
        abort_unless($user && ($user->id === $course->formateur_id || $user->isAdmin()), 403);
    }
}
