@extends('layouts.app')

@section('title', 'Applicants')

@section('content')
    <section class="panel">
        <h1>Applicants</h1>
        <p class="muted">Register applicants and the position they applied for.</p>

        <form method="POST" action="{{ route('applicants.store') }}" class="grid">
            @csrf
            <div>
                <label for="applicant_name">Applicant Name</label>
                <input id="applicant_name" name="applicant_name" value="{{ old('applicant_name') }}" required>
            </div>
            <div>
                <label for="job_position_id">Position Applied For</label>
                <select id="job_position_id" name="job_position_id" required>
                    <option value="">Select position</option>
                    @foreach($jobPositions as $jobPosition)
                        <option value="{{ $jobPosition->id }}" @selected(old('job_position_id') == $jobPosition->id)>
                            {{ $jobPosition->position_name }} - {{ $jobPosition->department }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="national_id">National ID</label>
                <input id="national_id" name="national_id" value="{{ old('national_id') }}" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label for="contact_number">Contact Number</label>
                <input id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required>
            </div>
            <div>
                <label for="application_date">Application Date</label>
                <input id="application_date" name="application_date" type="date" value="{{ old('application_date', now()->toDateString()) }}" required>
            </div>
            <div class="full">
                <button class="btn" type="submit">Save Applicant</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Applicant Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>National ID</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Application Date</th>
                    <th>Position</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applicants as $applicant)
                    <tr>
                        <td>{{ $applicant->applicant_name }}</td>
                        <td>{{ $applicant->national_id }}</td>
                        <td>{{ $applicant->email }}</td>
                        <td>{{ $applicant->contact_number }}</td>
                        <td>{{ $applicant->application_date }}</td>
                        <td>{{ $applicant->jobPosition->position_name ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No applicants recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
