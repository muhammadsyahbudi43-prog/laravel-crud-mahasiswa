<!DOCTYPE html>
<html>
<head>
    <title>Detail Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-3">Detail Mata Kuliah</h2>

    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Kode MK:</strong> {{ $matakuliah->kode_mk }}</p>
            <p><strong>Nama MK:</strong> {{ $matakuliah->nama_mk }}</p>
            <p><strong>SKS:</strong> {{ $matakuliah->sks }}</p>
            <p><strong>Semester:</strong> {{ $matakuliah->semester }}</p>
        </div>
    </div>

    <h4>Daftar Mahasiswa yang Mengambil Mata Kuliah Ini:</h4>

    @forelse($matakuliah->mahasiswas as $no => $mhs)
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->kelas }}</td>
                </tr>
            </tbody>
        </table>
    @empty
        <div class="alert alert-warning">
            Tidak ada mahasiswa yang mengambil mata kuliah ini.
        </div>
    @endforelse

</div>

</body>
</html>
