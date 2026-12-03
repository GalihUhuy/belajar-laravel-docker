@extends("layouts.app")

@section("title", "Manajemen Kategori - TaskFlow")

@section("content")
    <div class="page-heading">
        <h1>Manajemen Kategori</h1>
        <p>Kelola kategori untuk mengelompokkan tugas.</p>
    </div>

    <div class="card">
        <h2>Tambah Kategori</h2>
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route("categories.store") }}" method="POST">
            @csrf
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old("name") }}" placeholder="Contoh: Programming" required>
            <button type="submit">Tambah Kategori</button>
        </form>
    </div>

    <div class="page-heading">
        <h2>Daftar Kategori</h2>
    </div>

    @forelse ($categories as $category)
        <div class="card">
            <form action="{{ route("categories.update", $category) }}" method="POST">
                @csrf
                @method("PUT")
                <label for="name-{{ $category->id }}">Nama Kategori</label>
                <input type="text" id="name-{{ $category->id }}" name="name" value="{{ $category->name }}" required>
                <p>Jumlah tugas: <strong>{{ $category->tasks_count }}</strong></p>
                <div class="actions">
                    <button type="submit">Simpan Perubahan</button>
            </form>
                    <form action="{{ route("categories.destroy", $category) }}" method="POST" onsubmit="return confirm("Yakin ingin menghapus kategori ini?")">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="button-danger">Hapus</button>
                    </form>
                </div>
        </div>
    @empty
        <div class="card empty">
            <h3>Belum ada kategori</h3>
            <p>Tambahkan kategori pertamamu menggunakan formulir di atas.</p>
        </div>
    @endforelse

    <a href="{{ route("tasks.index") }}" class="button button-secondary">Kembali ke Tugas</a>
@endsection
