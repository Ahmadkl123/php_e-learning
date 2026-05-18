<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $enrollments = $request->user()
            ->enrollments()
            ->with(['course.formateur', 'course.chapters'])
            ->latest()
            ->paginate(10);

        return view('enrollments.index', compact('enrollments'));
    }

    public function store(Course $course, Request $request): RedirectResponse
    {
        abort_unless($course->published, 404);

        $user = $request->user();

        if ($user->id === $course->formateur_id) {
            return back()->with('error', 'Vous ne pouvez pas vous inscrire à votre propre cours.');
        }

        Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['enrolled_at' => now()]
        );

        return redirect()->route('courses.show', $course)->with('success', 'Inscription réussie ! Bon apprentissage.');
    }

    public function destroy(Course $course, Request $request): RedirectResponse
    {
        $request->user()
            ->enrollments()
            ->where('course_id', $course->id)
            ->delete();

        return redirect()->route('enrollments.index')->with('success', 'Désinscription effectuée.');
    }

    public function issueCertificate(Course $course, Request $request): RedirectResponse
    {
        $user = $request->user();

        $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();
        abort_unless($isEnrolled, 403);

        $course->loadCount('chapters');
        $completed = $user->progressions()
            ->whereIn('chapter_id', $course->chapters()->pluck('id'))
            ->where('completed', true)
            ->count();

        if ($course->chapters_count === 0 || $completed < $course->chapters_count) {
            return back()->with('error', 'Vous devez terminer tous les chapitres avant d\'obtenir le certificat.');
        }

        Certificate::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['issued_at' => now()]
        );

        $user->enrollments()->where('course_id', $course->id)->update(['completed_at' => now()]);

        return redirect()->route('certificates.index')->with('success', 'Félicitations ! Votre certificat a été émis.');
    }
}
