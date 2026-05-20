@extends('layouts.app')

@section('title', 'Job Positions')

@section('content')
    <section class="panel">
        <h1>Job Positions</h1>
        <p class="muted">Create job positions for DAB Enterprise Ltd.</p>

        <form method="POST" action="{{ route('job-positions.store') }}" class="grid">
            @csrf
            <div>
                <label for="position_name">Position Name</label>
                <input id="position_name" name="position_name" value="{{ old('position_name') }}" required>
            </div>
            <div>
                <label for="department">Department</label>
                <input id="department" name="department" value="{{ old('department') }}" required>
            </div>
            <div class="full">
                <label for="required_qualifications">Required Qualifications</label>
                <textarea id="required_qualifications" name="required_qualifications" required>{{ old('required_qualifications') }}</textarea>
            </div>
            <div class="full">
                <label for="descriptions">Descriptions</label>
                <textarea id="descriptions" name="descriptions" required>{{ old('descriptions') }}</textarea>
            </div>
            <div class="full">
                <button class="btn" type="submit">Save Job Position</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Available Positions</h2>
        <table>
            <thead>
                <tr>
                    <th>Position Name</th>
                    <th>Department</th>
                    <th>Required Qualifications</th>
                    <th>Descriptions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobPositions as $jobPosition)
                    <tr>
                        <td>{{ $jobPosition->position_name }}</td>
                        <td>{{ $jobPosition->department }}</td>
                        <td>{{ $jobPosition->required_qualifications }}</td>
                        <td>{{ $jobPosition->descriptions }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No job positions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
