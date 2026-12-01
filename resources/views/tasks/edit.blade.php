<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - TaskFlow</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
            color: #222;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input, textarea, select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 8px 0 18px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        textarea {
            min-height: 120px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <p>
        <a href="{{ route('tasks.index') }}">← Kembali</a>
    </p>

    <div class="card">

        <h1>Edit Tugas</h1>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('tasks.update', $task) }}" method="POST">

            @csrf
            @method('PUT')

            <label>Judul Tugas</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $task->title) }}"
                required
            >

            <label>Deskripsi</label>
            <textarea name="description">{{ old('description', $task->description) }}</textarea>

            <label>Status</label>
            <select name="status">
                <option value="pending"
                    @selected(old('status', $task->status) === 'pending')>
                    Belum Dikerjakan
                </option>

                <option value="in_progress"
                    @selected(old('status', $task->status) === 'in_progress')>
                    Sedang Dikerjakan
                </option>

                <option value="completed"
                    @selected(old('status', $task->status) === 'completed')>
                    Selesai
                </option>
            </select>

            <label>Tenggat Waktu</label>
            <input
                type="date"
                name="due_date"
                value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
            >

            <button type="submit">Simpan Perubahan</button>

        </form>

    </div>

</div>

</body>
</html>
