
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Daftar Tugas</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px;
            color: #222;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
        }

        .task-list {
            display: grid;
            gap: 15px;
        }

        .task {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        .task h3 {
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e0e7ff;
            font-size: 12px;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="header">
            <a href="{{ route('tasks.create') }}">+ Tambah Tugas</a>
            <div
<a href="{{ route('tasks.create') }}">
    + Tambah Tugas
</a>
                <h1>TaskFlow</h1>
                <p>Kelola semua tugasmu di sini.</p>
            </div>
        </div>

        @if (session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <div class="task-list">

            @forelse ($tasks as $task)

                <div class="task">

                    <h3>{{ $task->title }}</h3>

                    <p>
                        {{ $task->description ?? 'Tidak ada deskripsi.' }}
                    </p>

                    <span class="status">
                        {{ $task->status }}
                    </span>

                    @if ($task->due_date)
                        <p>
                            Tenggat:
                            {{ $task->due_date->format('d-m-Y') }}
                        </p>
                    @endif

                    <div style="margin-top: 15px;">
                        <a href="{{ route('tasks.edit', $task) }}">Edit</a>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #dc2626;">Hapus</button>
                        </form>
                    </div>

                </div>

            @empty

                <div class="empty">
                    <h3>Belum ada tugas</h3>
                    <p>Tugas yang kamu tambahkan akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

    </div>

</body>
</html>
