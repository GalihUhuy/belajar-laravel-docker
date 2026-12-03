<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 32px 20px 56px;
            color: #172033;
        }
        .container { width: min(100%, 1080px); margin: auto; }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 34px;
            padding: 16px 20px;
            background: white;
            border: 1px solid #e8ecf4;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(22, 34, 66, .04);
        }
        .brand { color: #172033; font-size: 23px; font-weight: 800; letter-spacing: -.6px; text-decoration: none; }
        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e8ecf4;
            box-shadow: 0 4px 18px rgba(22, 34, 66, .035);
            margin-bottom: 16px;
        }
        .task-list { display: grid; gap: 15px; }
        .task h3 { margin-top: 0; }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #edf1f8;
            color: #475569;
            font-weight: 700;
            font-size: 12px;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 14px;
            background: white;
            color: #172033;
            font-family: inherit;
        }
        textarea { min-height: 120px; resize: vertical; }
        button, .button {
            display: inline-block;
            background: #315ee8;
            color: white;
            padding: 11px 18px;
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 650;
            text-decoration: none;
            font-size: 14px;
        }
        .button-secondary { background: #e9eefb; color: #34466f; }
        .button-danger { background: #dc4545; }
        a { color: #2563eb; text-decoration: none; }
        .error { color: #dc2626; font-size: 13px; }
        .success {
            border: 1px solid #b9ebce;
            background: #e8f9ef;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .empty { text-align: center; color: #777; padding: 40px; }
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 { margin-bottom: 8px; font-size: clamp(25px, 4vw, 32px); letter-spacing: -.8px; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 15px; }
        .actions form { margin: 0; }
        .status-pending { background: #fff4db; color: #9a6700; }
        .status-in_progress { background: #e7efff; color: #2854bd; }
        .status-completed { background: #dcf8e8; color: #187344; }
        @media (max-width: 600px) {
            body { padding: 16px 12px 32px; }
            .navbar { padding: 13px 14px; gap: 10px; }
            .brand { font-size: 19px; }
            .navbar .button { padding: 10px 12px; font-size: 13px; }
            .card { padding: 19px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <a class="brand" href="{{ route('tasks.index') }}">TaskFlow</a>
            <div class="actions">
                <a class="button button-secondary" href="{{ route('categories.index') }}">Kategori</a>
                <a class="button" href="{{ route('tasks.create') }}">+ Tambah Tugas</a>
            </div>
        </nav>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
