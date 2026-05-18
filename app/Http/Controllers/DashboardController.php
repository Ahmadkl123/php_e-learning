<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'usersCount' => User::count(),
                'coursesCount' => Course::count(),
                'enrollmentsCount' => Enrollment::count(),
                'certificatesCount' => Certificate::count(),
                'recentUsers' => User::latest()->take(5)->get(),
                'recentCourses' => Course::with('formateur')->latest()->take(5)->get(),
            ]);
        }

        if ($user->isFormateur()) {
            $courses = $user->coursesTaught()->withCount(['chapters', 'enrollments'])->latest()->get();

            return view('dashboard.formateur', [
                'courses' => $courses,
                'studentsCount' => Enrollment::whereIn('course_id', $courses->pluck('id'))->distinct('user_id')->count('user_id'),
                'certificatesCount' => Certificate::whereIn('course_id', $courses->pluck('id'))->count(),
            ]);
        }

        $enrollments = $user->enrollments()->with(['course.formateur', 'course.chapters'])->latest()->get();
        $certificates = $user->certificates()->with('course')->latest()->get();

        return view('dashboard.apprenant', [
            'enrollments' => $enrollments,
            'certificates' => $certificates,
        ]);
    }
}
