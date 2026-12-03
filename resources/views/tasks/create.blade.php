@extends('layouts.app')

@section('title', 'Tambah Tugas - TaskFlow')

@section('content')
    <div class="card">
        <div class="page-heading">
            <h1>Tambah Tugas</h1>
            <p>Buat tugas baru untuk dikerjakan.</p>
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

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <label for="title">Judul Tugas</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Belajar Laravel" required>

            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" placeholder="Deskripsikan tugas...">{{ old('description') }}</textarea>

            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id">
                <option value="">Tanpa Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old("category_id") == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" @selected(old('status', 'pending') === 'pending')>Belum Dikerjakan</option>
                <option value="in_progress" @selected(old('status') === 'in_progress')>Sedang Dikerjakan</option>
                <option value="completed" @selected(old('status') === 'completed')>Selesai</option>
            </select>

            <label for="due_date">Tenggat Waktu</label>
            <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}">

            <button type="submit">Simpan Tugas</button>
            <a class="button button-secondary" href="{{ route('tasks.index') }}">Batal</a>
        </form>
    </div>
@endsection
