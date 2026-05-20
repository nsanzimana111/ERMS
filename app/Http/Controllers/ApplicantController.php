<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobPosition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(): View
    {
        return view('applicants.index', [
            'applicants' => Applicant::with('jobPosition')->latest()->get(),
            'jobPositions' => JobPosition::orderBy('position_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Applicant::create($request->validate([
            'job_position_id' => ['required', 'exists:job_positions,id'],
            'applicant_name' => ['required', 'string', 'max:255'],
            'national_id' => ['required', 'string', 'max:255', 'unique:applicants,national_id'],
            'email' => ['required', 'email', 'max:255', 'unique:applicants,email'],
            'contact_number' => ['required', 'string', 'max:50'],
            'application_date' => ['required', 'date'],
        ]));

        return back()->with('success', 'Applicant saved successfully.');
    }
}
