<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $jobPositions = JobPosition::with([
            'applicants' => fn ($query) => $query->with('mark')->orderBy('applicant_name'),
        ])->orderBy('department')->orderBy('position_name')->get();

        return view('reports.index', [
            'jobPositions' => $jobPositions,
        ]);
    }
}
