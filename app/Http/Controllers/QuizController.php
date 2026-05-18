<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Progression;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Course $course, Chapter $chapter, Quiz $quiz, Request $request): View
    {
        abort_unless($chapter->course_id === $course->id && $quiz->chapter_id === $chapter->id, 404);

        $user = $request->user();
        $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();
        abort_unless($isEnrolled || $user->id === $course->formateur_id || $user->isAdmin(), 403);

        $quiz->load('questions.answers');

        return view('quizzes.show', compact('course', 'chapter', 'quiz'));
    }

    public function submit(Course $course, Chapter $chapter, Quiz $quiz, Request $request): RedirectResponse
    {
        abort_unless($chapter->course_id === $course->id && $quiz->chapter_id === $chapter->id, 404);

        $user = $request->user();
        $isEnrolled = $user->enrollments()->where('course_id', $course->id)->exists();
        abort_unless($isEnrolled, 403);

        $quiz->load('questions.answers');

        $answers = $request->input('answers', []);
        $total = $quiz->questions->count();
        $correct = 0;

        foreach ($quiz->questions as $question) {
            $given = $answers[$question->id] ?? null;
            if (! $given) {
                continue;
            }
            $correctAnswer = $question->answers->firstWhere('is_correct', true);
            if ($correctAnswer && (int) $given === $correctAnswer->id) {
                $correct++;
            }
        }

        $score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
        $passed = $score >= $quiz->passing_score;

        Progression::updateOrCreate(
            ['user_id' => $user->id, 'chapter_id' => $chapter->id],
            [
                'quiz_id' => $quiz->id,
                'score' => $score,
                'completed' => $passed,
                'completed_at' => $passed ? now() : null,
            ]
        );

        $message = $passed
            ? "Bravo ! Quiz réussi avec un score de {$score}%."
            : "Score : {$score}%. Score minimum requis : {$quiz->passing_score}%. Réessayez !";

        return redirect()
            ->route('chapters.show', [$course, $chapter])
            ->with($passed ? 'success' : 'error', $message);
    }

    public function create(Course $course, Chapter $chapter, Request $request): View
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id, 404);
        abort_if($chapter->quiz, 400, 'Ce chapitre a déjà un quiz.');

        return view('quizzes.create', compact('course', 'chapter'));
    }

    public function store(Course $course, Chapter $chapter, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'passing_score' => ['required', 'integer', 'min:1', 'max:100'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.text' => ['required', 'string'],
            'questions.*.answers' => ['required', 'array', 'min:2'],
            'questions.*.answers.*.text' => ['required', 'string'],
            'questions.*.correct' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($data, $chapter) {
            $quiz = Quiz::create([
                'chapter_id' => $chapter->id,
                'title' => $data['title'],
                'passing_score' => $data['passing_score'],
            ]);

            foreach ($data['questions'] as $qData) {
                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'text' => $qData['text'],
                ]);

                $correctIdx = (int) $qData['correct'];
                foreach ($qData['answers'] as $idx => $aData) {
                    Answer::create([
                        'question_id' => $question->id,
                        'text' => $aData['text'],
                        'is_correct' => $idx === $correctIdx,
                    ]);
                }
            }
        });

        return redirect()->route('courses.show', $course)->with('success', 'Quiz créé.');
    }

    public function destroy(Course $course, Chapter $chapter, Quiz $quiz, Request $request): RedirectResponse
    {
        $this->authorizeOwner($course, $request);
        abort_unless($chapter->course_id === $course->id && $quiz->chapter_id === $chapter->id, 404);

        $quiz->delete();

        return back()->with('success', 'Quiz supprimé.');
    }

    private function authorizeOwner(Course $course, Request $request): void
    {
        $user = $request->user();
        abort_unless($user && ($user->id === $course->formateur_id || $user->isAdmin()), 403);
    }
}
