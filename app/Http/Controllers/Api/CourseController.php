<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $courses = Course::with('formateur:id,name,email')
            ->withCount('chapters')
            ->where('published', true)
            ->when($request->string('q')->trim()->value(), function ($q, $search) {
                $q->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return response()->json($courses);
    }

    public function show(Course $course): JsonResponse
    {
        $course->load([
            'formateur:id,name,email',
            'chapters' => fn ($q) => $q->select('id', 'course_id', 'title', 'position')->orderBy('position'),
        ])->loadCount('enrollments');

        return response()->json($course);
    }

    public function myEnrollments(Request $request): JsonResponse
    {
        $enrollments = $request->user()
            ->enrollments()
            ->with(['course:id,title,slug,category,level,cover_image,formateur_id', 'course.formateur:id,name'])
            ->latest()
            ->get()
            ->map(function ($e) {
                return [
                    'enrolled_at' => $e->enrolled_at,
                    'completed_at' => $e->completed_at,
                    'course' => $e->course,
                ];
            });

        return response()->json(['data' => $enrollments]);
    }

    public function myCertificates(Request $request): JsonResponse
    {
        $certificates = $request->user()
            ->certificates()
            ->with('course:id,title,slug')
            ->latest()
            ->get();

        return response()->json(['data' => $certificates]);
    }
}
