@extends('layouts.app')

@section('title', 'Update Mark')

@section('content')
    <section class="panel">
        <h1>Update Mark</h1>
        <p class="muted">Edit the applicant score record.</p>

        <form method="POST" action="{{ route('marks.update', $mark) }}" class="grid">
            @csrf
            @method('PUT')
            <div>
                <label for="applicant_id">Applicant Name</label>
                <select id="applicant_id" name="applicant_id" required>
                    @foreach($applicants as $applicant)
                        <option value="{{ $applicant->id }}" @selected(old('applicant_id', $mark->applicant_id) == $applicant->id)>
                            {{ $applicant->applicant_name }} - {{ $applicant->jobPosition->position_name ?? 'No position' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="job_position_id">Position Name</label>
                <select id="job_position_id" name="job_position_id" required>
                    @foreach($jobPositions as $jobPosition)
                        <option value="{{ $jobPosition->id }}" @selected(old('job_position_id', $mark->job_position_id) == $jobPosition->id)>
                            {{ $jobPosition->position_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="score">Score</label>
                <input id="score" name="score" type="number" min="0" max="100" value="{{ old('score', $mark->score) }}" required>
            </div>
            <div class="full actions">
                <button class="btn" type="submit">Update Mark</button>
                <a class="btn secondary" href="{{ route('marks.index') }}">Back to Marks</a>
            </div>
        </form>
    </section>
@endsection
