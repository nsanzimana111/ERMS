@extends('layouts.app')

@section('title', 'Recruitment Report')

@section('content')
    <section class="panel">
        <h1>Marking Report for DAB Enterprise Ltd.</h1>
        <p class="muted">Job positions, departments, applicants, contact numbers, scores, and the highest scoring applicant for each job.</p>

        @forelse($jobPositions as $jobPosition)
            @php
                $highestScore = $jobPosition->applicants
                    ->map(fn ($applicant) => $applicant->mark?->score)
                    ->filter(fn ($score) => $score !== null)
                    ->max();
                $highestApplicants = $jobPosition->applicants
                    ->filter(fn ($applicant) => $highestScore !== null && $applicant->mark?->score === $highestScore);
            @endphp

            <div class="report-job">
                <h2>{{ $jobPosition->position_name }} <span class="badge">{{ $jobPosition->department }}</span></h2>

                <table>
                    <thead>
                        <tr>
                            <th>Applicant Name</th>
                            <th>Phone Number</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobPosition->applicants as $applicant)
                            <tr>
                                <td>{{ $applicant->applicant_name }}</td>
                                <td>{{ $applicant->contact_number }}</td>
                                <td>{{ $applicant->mark->score ?? 'Not marked' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No applicants applied for this job yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                <p>
                    <strong>Highest score:</strong>
                    @if($highestApplicants->isNotEmpty())
                        {{ $highestApplicants->pluck('applicant_name')->join(', ') }} with {{ $highestScore }}
                    @else
                        No score recorded yet.
                    @endif
                </p>
            </div>
        @empty
            <p>No job positions recorded yet.</p>
        @endforelse
    </section>
@endsection
