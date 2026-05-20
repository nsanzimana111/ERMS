@extends('layouts.app')

@section('title', 'Login - DAB Enterprise ERMS')

@section('content')
    <section class="panel" style="max-width: 440px; margin: 70px auto;">
        <h1>DAB Enterprise Ltd</h1>
        <p class="muted">Employee Recruitment Management System</p>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div style="margin-bottom: 14px;">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" required autofocus>
            </div>
            <div style="margin-bottom: 18px;">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn" type="submit">Login</button>
        </form>
    </section>
@endsection
