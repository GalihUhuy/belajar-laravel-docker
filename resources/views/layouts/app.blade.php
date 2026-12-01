<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px 20px;
            color: #222;
        }
        .container { max-width: 900px; margin: auto; }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .brand { color: #1e293b; font-size: 24px; font-weight: bold; text-decoration: none; }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 16px;
        }
        .task-list { display: grid; gap: 15px; }
        .task h3 { margin-top: 0; }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e0e7ff;
            font-size: 12px;
        }
        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
        }
        textarea { min-height: 120px; resize: vertical; }
        button, .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .button-secondary { background: #64748b; }
        .button-danger { background: #dc2626; }
        a { color: #2563eb; text-decoration: none; }
        .error { color: #dc2626; font-size: 13px; }
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .empty { text-align: center; color: #777; padding: 40px; }
        .page-heading { margin-bottom: 24px; }
        .page-heading h1 { margin-bottom: 8px; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 15px; }
        .actions form { margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <a class="brand" href="{{ route('tasks.index') }}">TaskFlow</a>
            <a class="button" href="{{ route('tasks.create') }}">+ Tambah Tugas</a>
        </nav>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
