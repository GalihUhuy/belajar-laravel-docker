@extends('layouts.app')

@section('title', 'Daftar Tugas - TaskFlow')

@section('content')
    <div class="page-heading">
        <h1>Daftar Tugas</h1>
        <p>Kelola semua tugasmu di sini.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px;">
        <div class="card" style="padding: 22px;">
            <p style="color: #64748b; margin: 0 0 8px;">Total Tugas</p>
            <h2 style="font-size: 30px; margin: 0;">{{ $totalTasks }}</h2>
        </div>

        <div class="card" style="padding: 22px;">
            <p style="color: #d97706; margin: 0 0 8px;">Belum Dikerjakan</p>
            <h2 style="font-size: 30px; margin: 0;">{{ $pendingTasks }}</h2>
        </div>

        <div class="card" style="padding: 22px;">
            <p style="color: #2563eb; margin: 0 0 8px;">Sedang Dikerjakan</p>
            <h2 style="font-size: 30px; margin: 0;">{{ $inProgressTasks }}</h2>
        </div>

        <div class="card" style="padding: 22px;">
            <p style="color: #16a34a; margin: 0 0 8px;">Selesai</p>
            <h2 style="font-size: 30px; margin: 0;">{{ $completedTasks }}</h2>
        </div>
    </div>

    <div class="card">
        <h2>Statistik Kategori</h2>

        @if ($topCategory && $topCategory->tasks_count > 0)
            <p>
                Kategori paling aktif:
                <strong>{{ $topCategory->name }}</strong>
                ({{ $topCategory->tasks_count }} tugas)
            </p>
        @else
            <p>Belum ada tugas yang masuk kategori.</p>
        @endif

        @forelse ($categoryStats as $category)
            @php
                $percentage = $totalTasks > 0
                    ? round(($category->tasks_count / $totalTasks) * 100)
                    : 0;
            @endphp

            <div style="margin-bottom: 18px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                    <strong>{{ $category->name }}</strong>
                    <span>{{ $category->tasks_count }} tugas ({{ $percentage }}%)</span>
                </div>

                <div style="height: 10px; background: #e5e7eb; border-radius: 10px; overflow: hidden;">
                    <div style="width: {{ $percentage }}%; height: 100%; background: #315ee8; border-radius: 10px;"></div>
                </div>
            </div>
        @empty
            <p>Belum ada kategori. Tambahkan kategori terlebih dahulu.</p>
        @endforelse

        <a href="{{ route("categories.index") }}" class="button button-secondary">
            Kelola Kategori
        </a>
    </div>

    <form action="{{ route('tasks.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari berdasarkan judul tugas..."
            style="flex: 1; min-width: 220px; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;"
        >

        <select name="status" style="min-width: 190px; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Belum Dikerjakan</option>
            <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dikerjakan</option>
            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
        </select>

        <select name="category_id" style="min-width: 190px; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request("category_id") == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="button">Terapkan</button>
        <a href="{{ route('tasks.index') }}" class="button">Reset</a>
    </form>

    <div class="task-list">
        @forelse ($tasks as $task)
            <div class="card task">
                <h3>{{ $task->title }}</h3>
                <p>{{ $task->description ?? 'Tidak ada deskripsi.' }}</p>

                <span class="status status-{{ $task->status }}">
                    {{ [
                        "pending" => "Belum Dikerjakan",
                        "in_progress" => "Sedang Dikerjakan",
                        "completed" => "Selesai",
                    ][$task->status] ?? $task->status }}
                </span>

                @if ($task->due_date)
                    <p>Tenggat: {{ $task->due_date->format('d-m-Y') }}</p>
                @endif

                <div class="actions">
                    <a class="button" href="{{ route('tasks.edit', $task) }}">Edit</a>

                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button-danger">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card empty">
                <h3>Belum ada tugas</h3>
                <p>Tugas yang kamu tambahkan akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
    <div style="margin-top: 24px;">
        {{ $tasks->onEachSide(1)->links() }}
    </div>

@endsection
