<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DAB Enterprise ERMS')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: #1f2937; background: #f4f7f6; }
        a { color: inherit; text-decoration: none; }
        .topbar { background: #12433f; color: white; padding: 14px 28px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { font-size: 20px; font-weight: 700; }
        .nav { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .nav a, .nav button { color: white; border: 1px solid rgba(255,255,255,.28); background: transparent; border-radius: 6px; padding: 8px 12px; cursor: pointer; font: inherit; }
        .nav a.active, .nav a:hover, .nav button:hover { background: #1b6761; }
        main { width: min(1180px, calc(100% - 32px)); margin: 24px auto 48px; }
        .panel { background: white; border: 1px solid #d8e1de; border-radius: 8px; padding: 22px; margin-bottom: 22px; box-shadow: 0 8px 18px rgba(18,67,63,.06); }
        h1 { margin: 0 0 6px; font-size: 28px; color: #12433f; }
        h2 { margin: 0 0 16px; font-size: 20px; color: #12433f; }
        .muted { color: #667085; margin-top: 0; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .full { grid-column: 1 / -1; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input, select, textarea { width: 100%; border: 1px solid #b7c6c2; border-radius: 6px; padding: 10px 12px; font: inherit; background: white; }
        textarea { min-height: 94px; resize: vertical; }
        .btn { display: inline-flex; border: 0; border-radius: 6px; padding: 10px 14px; background: #176b63; color: white; font-weight: 700; cursor: pointer; }
        .btn.secondary { background: #475467; }
        .btn.danger { background: #b42318; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border-bottom: 1px solid #e5ecea; padding: 11px 10px; text-align: left; vertical-align: top; }
        th { background: #eaf2ef; color: #12433f; }
        .alert { border-radius: 6px; padding: 12px 14px; margin-bottom: 16px; }
        .success { background: #dff6e7; color: #14532d; border: 1px solid #a7e0b8; }
        .error { background: #fde7e7; color: #7f1d1d; border: 1px solid #f5b5b5; }
        .error-list { margin: 0; padding-left: 20px; }
        .report-job { border-top: 3px solid #176b63; padding-top: 16px; margin-top: 22px; }
        .badge { display: inline-block; background: #dcece8; color: #12433f; border-radius: 999px; padding: 4px 9px; font-size: 13px; font-weight: 700; }
        @media (max-width: 720px) {
            .topbar { align-items: flex-start; flex-direction: column; }
            .grid { grid-template-columns: 1fr; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>
    @if(session('user_id'))
        <header class="topbar">
            <div class="brand">DAB Enterprise ERMS</div>
            <nav class="nav">
                <a class="{{ request()->routeIs('job-positions.*') ? 'active' : '' }}" href="{{ route('job-positions.index') }}">Jobposition</a>
                <a class="{{ request()->routeIs('applicants.*') ? 'active' : '' }}" href="{{ route('applicants.index') }}">Applicant</a>
                <a class="{{ request()->routeIs('marks.*') ? 'active' : '' }}" href="{{ route('marks.index') }}">Marks</a>
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Report</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout {{ session('username') }}</button>
                </form>
            </nav>
        </header>
    @endif

    <main>
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
