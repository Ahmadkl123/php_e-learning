<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = $request->user()
            ->certificates()
            ->with('course.formateur')
            ->latest()
            ->paginate(10);

        return view('certificates.index', compact('certificates'));
    }

    public function show(Certificate $certificate, Request $request): View
    {
        $user = $request->user();
        abort_unless($certificate->user_id === $user->id || $user->isAdmin(), 403);

        $certificate->load('user', 'course.formateur');

        return view('certificates.show', compact('certificate'));
    }

    public function verify(string $code): View
    {
        $certificate = Certificate::where('code', $code)->with('user', 'course.formateur')->firstOrFail();

        return view('certificates.verify', compact('certificate'));
    }
}
