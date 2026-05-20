<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobPosition;
use App\Models\Mark;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MarkController extends Controller
{
    public function index(): View
    {
        return view('marks.index', [
            'marks' => Mark::with(['applicant', 'jobPosition'])->latest()->get(),
            'applicants' => Applicant::with('jobPosition')->orderBy('applicant_name')->get(),
            'jobPositions' => JobPosition::orderBy('position_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        Mark::create($data);

        return back()->with('success', 'Mark saved successfully.');
    }

    public function edit(Mark $mark): View
    {
        return view('marks.edit', [
            'mark' => $mark->load(['applicant', 'jobPosition']),
            'applicants' => Applicant::with('jobPosition')->orderBy('applicant_name')->get(),
            'jobPositions' => JobPosition::orderBy('position_name')->get(),
        ]);
    }

    public function update(Request $request, Mark $mark): RedirectResponse
    {
        $mark->update($this->validatedData($request, $mark));

        return redirect()->route('marks.index')->with('success', 'Mark updated successfully.');
    }

    public function destroy(Mark $mark): RedirectResponse
    {
        $mark->delete();

        return back()->with('success', 'Mark deleted successfully.');
    }

    private function validatedData(Request $request, ?Mark $mark = null): array
    {
        $data = $request->validate([
            'applicant_id' => ['required', 'exists:applicants,id'],
            'job_position_id' => ['required', 'exists:job_positions,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $applicantMatchesPosition = Applicant::where('id', $data['applicant_id'])
            ->where('job_position_id', $data['job_position_id'])
            ->exists();

        if (! $applicantMatchesPosition) {
            throw ValidationException::withMessages([
                'job_position_id' => 'The selected position must match the position this applicant applied for.',
            ]);
        }

        $request->validate([
            'applicant_id' => [
                Rule::unique('marks')
                    ->where('job_position_id', $data['job_position_id'])
                    ->ignore($mark?->id),
            ],
        ], [
            'applicant_id.unique' => 'This applicant already has a score for the selected position.',
        ]);

        return $data;
    }
}
