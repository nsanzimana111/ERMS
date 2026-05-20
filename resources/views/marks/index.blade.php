@extends('layouts.app')

@section('title', 'Marks')

@section('content')
    <section class="panel">
        <h1>Marks</h1>
        <p class="muted">Create scores for applicants. Marks can be retrieved, updated, and deleted from this page.</p>

        <form method="POST" action="{{ route('marks.store') }}" class="grid">
            @csrf
            <div>
                <label for="applicant_id">Applicant Name</label>
                <select id="applicant_id" name="applicant_id" required>
                    <option value="">Select applicant</option>
                    @foreach($applicants as $applicant)
                        <option value="{{ $applicant->id }}" @selected(old('applicant_id') == $applicant->id)>
                            {{ $applicant->applicant_name }} - {{ $applicant->jobPosition->position_name ?? 'No position' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="job_position_id">Position Name</label>
                <select id="job_position_id" name="job_position_id" required>
                    <option value="">Select position</option>
                    @foreach($jobPositions as $jobPosition)
                        <option value="{{ $jobPosition->id }}" @selected(old('job_position_id') == $jobPosition->id)>
                            {{ $jobPosition->position_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="score">Score</label>
                <input id="score" name="score" type="number" min="0" max="100" value="{{ old('score') }}" required>
            </div>
            <div class="full">
                <button class="btn" type="submit">Save Mark</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Marks Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>Position Name</th>
                    <th>Score</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marks as $mark)
                    <tr>
                        <td>{{ $mark->applicant->applicant_name ?? 'N/A' }}</td>
                        <td>{{ $mark->jobPosition->position_name ?? 'N/A' }}</td>
                        <td>{{ $mark->score }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('marks.edit', $mark) }}">Update</a>
                                <form method="POST" action="{{ route('marks.destroy', $mark) }}" onsubmit="return confirm('Delete this mark?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No marks recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
