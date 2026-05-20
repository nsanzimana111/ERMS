<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPositionController extends Controller
{
    public function index(): View
    {
        return view('job_positions.index', [
            'jobPositions' => JobPosition::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        JobPosition::create($request->validate([
            'position_name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'required_qualifications' => ['required', 'string'],
            'descriptions' => ['required', 'string'],
        ]));

        return back()->with('success', 'Job position saved successfully.');
    }
}
