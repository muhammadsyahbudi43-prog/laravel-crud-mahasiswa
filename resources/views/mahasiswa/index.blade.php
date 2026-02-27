<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Data Mahasiswa</h3>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
        + Tambah Mahasiswa
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $mhs)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->kelas }}</td>

                    {{-- PERBAIKAN DI SINI --}}
                    <td>
                        {{ $mhs->matakuliah->kode_mk ?? '-' }} -
                        {{ $mhs->matakuliah->nama_mk ?? '-' }}
                    </td>

                    <td class="text-center">
                        <a href="{{ route('mahasiswa.edit', $mhs->nim) }}" 
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('mahasiswa.destroy', $mhs->nim) }}"
                              method="POST"
                              style="display:inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Data mahasiswa belum ada
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
