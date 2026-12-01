@extends('layouts.app')

@section('title', 'Daftar Tugas - TaskFlow')

@section('content')
    <div class="page-heading">
        <h1>Daftar Tugas</h1>
        <p>Kelola semua tugasmu di sini.</p>
    </div>

    <div class="task-list">
        @forelse ($tasks as $task)
            <div class="card task">
                <h3>{{ $task->title }}</h3>
                <p>{{ $task->description ?? 'Tidak ada deskripsi.' }}</p>

                <span class="status">
                    {{ $task->status }}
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
@endsection
