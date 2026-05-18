<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Dev-only sign-in helper for taking authenticated screenshots in headless browsers.
// Gated by local env — disabled in production.
if (app()->environment('local')) {
    Route::get('/_dev/sign-in/{email}', function (string $email, \Illuminate\Http\Request $request) {
        $user = User::where('email', $email)->firstOrFail();
        Auth::login($user);
        return redirect($request->query('to', '/dashboard'));
    });
}

Route::get('/', [CourseController::class, 'index'])->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/certificates/verify/{code}', [CertificateController::class, 'verify'])->name('certificates.verify');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/my-enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/courses/{course:slug}/enroll', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/courses/{course:slug}/enroll', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
    Route::post('/courses/{course:slug}/certificate', [EnrollmentController::class, 'issueCertificate'])->name('enrollments.certificate');

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');

    Route::get('/courses/{course:slug}/chapters/{chapter}', [ChapterController::class, 'show'])->name('chapters.show');
    Route::post('/courses/{course:slug}/chapters/{chapter}/complete', [ChapterController::class, 'complete'])->name('chapters.complete');

    Route::get('/courses/{course:slug}/chapters/{chapter}/quiz/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/courses/{course:slug}/chapters/{chapter}/quiz/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');

    Route::middleware('role:formateur,admin')->group(function () {
        Route::get('/my-courses', [CourseController::class, 'mine'])->name('courses.mine');
        Route::get('/courses-new', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course:slug}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course:slug}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course:slug}', [CourseController::class, 'destroy'])->name('courses.destroy');

        Route::get('/courses/{course:slug}/chapters/new', [ChapterController::class, 'create'])->name('chapters.create');
        Route::post('/courses/{course:slug}/chapters', [ChapterController::class, 'store'])->name('chapters.store');
        Route::get('/courses/{course:slug}/chapters/{chapter}/edit', [ChapterController::class, 'edit'])->name('chapters.edit');
        Route::put('/courses/{course:slug}/chapters/{chapter}', [ChapterController::class, 'update'])->name('chapters.update');
        Route::delete('/courses/{course:slug}/chapters/{chapter}', [ChapterController::class, 'destroy'])->name('chapters.destroy');

        Route::get('/courses/{course:slug}/chapters/{chapter}/quiz/create', [QuizController::class, 'create'])->name('quizzes.create');
        Route::post('/courses/{course:slug}/chapters/{chapter}/quiz', [QuizController::class, 'store'])->name('quizzes.store');
        Route::delete('/courses/{course:slug}/chapters/{chapter}/quiz/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__.'/auth.php';
