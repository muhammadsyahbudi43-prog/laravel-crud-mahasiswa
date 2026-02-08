<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Aplikasi Toko</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/profil">Profil</a>
                <a class="nav-link active" href="/produk">Daftar Produk</a>
                <a class="nav-link" href="/produk/tambah">Tambah Produk</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Data Inventaris Produk</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produks as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->qty }}</td>
                            <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                <a href="/produk/edit/{{ $p->id }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="/produk/hapus/{{ $p->id }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>