@extends('layouts.app')

@section('title', 'Edit Tugas - TaskFlow')

@section('content')
    <div class="card">
        <div class="page-heading">
            <h1>Edit Tugas</h1>
            <p>Perbarui informasi tugas yang dipilih.</p>
        </div>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Judul Tugas</label>
            <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}" required>

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>

            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Tanpa Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old("category_id", $task->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" @selected(old('status', $task->status) === 'pending')>Belum Dikerjakan</option>
                <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>Sedang Dikerjakan</option>
                <option value="completed" @selected(old('status', $task->status) === 'completed')>Selesai</option>
            </select>

            <label for="due_date">Tenggat Waktu</label>
            <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">

            <button type="submit">Simpan Perubahan</button>
            <a class="button button-secondary" href="{{ route('tasks.index') }}">Batal</a>
        </form>
    </div>
@endsection
