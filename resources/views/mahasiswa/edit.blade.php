<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Edit Data Mahasiswa</h3>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text"
                   class="form-control"
                   value="{{ $mahasiswa->nim }}"
                   readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ $mahasiswa->nama }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text"
                   name="kelas"
                   class="form-control"
                   value="{{ $mahasiswa->kelas }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mata Kuliah</label>
            <input type="text"
                   name="matakuliah"
                   class="form-control"
                   value="{{ $mahasiswa->matakuliah }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
