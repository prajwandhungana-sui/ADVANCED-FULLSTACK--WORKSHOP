<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root { --primary:#2563eb; --text:#1f2937; --muted:#6b7280; --border:#dbe2ea; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--text); background:#f5f7fb; }
        nav { display:flex; gap:12px; padding:14px 24px; background:#fff; border-bottom:1px solid var(--border); }
        nav a { color:var(--text); text-decoration:none; font-weight:700; padding:8px 10px; }
        nav a:hover { color:var(--primary); }
        main { max-width:1100px; margin:24px auto; padding:0 16px; }
        .card { background:#fff; border:1px solid var(--border); border-radius:10px; padding:24px; box-shadow:0 2px 8px #1f293710; }
        .header { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:18px; }
        .button, button { border:0; border-radius:7px; background:var(--primary); color:#fff; padding:9px 13px; font-weight:700; text-decoration:none; cursor:pointer; }
        .button.secondary { background:#64748b; }
        .button.danger, button.danger { background:#dc2626; }
        .success { padding:12px; margin-bottom:16px; border-radius:7px; background:#dcfce7; color:#166534; }
        .errors { padding:12px 12px 12px 32px; margin-bottom:16px; border-radius:7px; background:#fee2e2; color:#991b1b; }
        form.inline { display:inline; }
        .field { margin-bottom:14px; }
        label { display:block; margin-bottom:6px; font-weight:700; }
        input, textarea, select { width:100%; border:1px solid var(--border); border-radius:7px; padding:10px; font:inherit; }
        textarea { min-height:100px; resize:vertical; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:12px; border-bottom:1px solid var(--border); text-align:left; }
        th { background:#f8fafc; }
        .actions { display:flex; align-items:center; gap:8px; }
        .details p { margin:10px 0; }
        @media (max-width:640px) {
            nav { padding:10px 12px; }
            main { margin-top:12px; }
            .header { align-items:flex-start; flex-direction:column; }
            th, td { padding:9px; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>
    <main>
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
