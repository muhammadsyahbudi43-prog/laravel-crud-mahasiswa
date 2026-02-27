<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-3">Data Mata Kuliah</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary mb-3">
        + Tambah Mata Kuliah
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kode MK</th>
                <th>Nama MK</th>
                <th>SKS</th>
                <th>Semester</th>
                <th width="320">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matakuliah as $mk)
            <tr>
                <td>{{ $mk->kode_mk }}</td>
                <td>{{ $mk->nama_mk }}</td>
                <td>{{ $mk->sks }}</td>
                <td>{{ $mk->semester }}</td>
                <td>

                    {{-- Tombol Lihat Mahasiswa --}}
                    <a href="{{ route('matakuliah.show', $mk->id) }}" 
                       class="btn btn-info btn-sm">
                        Lihat Mahasiswa
                    </a>

                    {{-- Tombol Edit --}}
                    <a href="{{ route('matakuliah.edit', $mk->id) }}" 
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('matakuliah.destroy', $mk->id) }}" 
                          method="POST" 
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin hapus?')">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">
                    Data Mata Kuliah belum ada.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
