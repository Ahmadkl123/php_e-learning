<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Progression;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function show(Course $course, Chapter $chapter, Request $request): View
    {
        abort_unless($chapter->course_id === $course->id, 404);

        $user = $request->user();
        $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();

        abort_unless($isEnrolled || $user->id === $course->formateur_id || $user->isAdmin(), 403, 'Inscrivez-vous au cours pour accéder à ce chapitre.');

        $chapter->load('quiz.questions.answers');

        $progression = Progression::firstOrCreate(
            ['user_id' => $user->id, 'chapter_id' => $chapter->id],
            ['completed' => false]
        );

        $nextChapter = Chapter::where('course_id', $course->id)
            ->where('position', '>', $chapter->position)
            ->orderBy('position')
            ->first();

        $prevChapter = Chapter::where('course_id', $course->id)
            ->where('position', '<', $chapter->position)
            ->orderByDesc('position')
            ->first();

        return view('chapters.show', compact('course', 'chapter', 'progression', 'nextChapter', 'prevChapter'));
    }

    public function create(Course $course, Request $request): View
    {
        $this->authorizeOwner($course, $request);

        return view('chapters.create', compact('course'));
    }

    public function store(Course $course, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'position' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('pdf')) {
            $data['pdf_path'] = $request->file('pdf')->store('chapters', 'public');
        }

        $data['course_id'] = $course->id;
        $data['position'] = $data['position'] ?? ($course->chapters()->max('position') + 1);

        Chapter::create($data);

        return redirect()->route('courses.show', $course)->with('success', 'Chapitre ajouté.');
    }

    public function edit(Course $course, Chapter $chapter, Request $request): View
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id, 404);

        return view('chapters.edit', compact('course', 'chapter'));
    }

    public function update(Course $course, Chapter $chapter, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'position' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('pdf')) {
            if ($chapter->pdf_path) {
                Storage::disk('public')->delete($chapter->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf')->store('chapters', 'public');
        }

        $chapter->update($data);

        return redirect()->route('courses.show', $course)->with('success', 'Chapitre modifié.');
    }

    public function destroy(Course $course, Chapter $chapter, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id, 404);

        if ($chapter->pdf_path) {
            Storage::disk('public')->delete($chapter->pdf_path);
        }

        $chapter->delete();

        return redirect()->route('courses.show', $course)->with('success', 'Chapitre supprimé.');
    }

    public function complete(Course $course, Chapter $chapter, Request $request): RedirectResponse
    {
        abort_unless($chapter->course_id === $course->id, 404);

        $user = $request->user();
        $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();
        abort_unless($isEnrolled, 403);

        $progression = Progression::firstOrCreate(
            ['user_id' => $user->id, 'chapter_id' => $chapter->id]
        );
        $progression->update([
            'completed' => true,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Chapitre marqué comme terminé.');
    }

    private function authorizeOwner(Course $course, Request $request): void
    {
        $user = $request->user();
        abort_unless($user && ($user->id === $course->formateur_id || $user->isAdmin()), 403);
    }
}
