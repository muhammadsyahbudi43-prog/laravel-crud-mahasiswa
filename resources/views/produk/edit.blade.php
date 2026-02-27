<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Aplikasi Toko</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/profil">Profil</a>
            <a class="nav-link" href="/produk">Daftar Produk</a>
            <a class="nav-link" href="/produk/create">Tambah Produk</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Edit Data Produk</h5>
            </div>
            <div class="card-body">

                <form action="/produk/{{ $produk->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" 
                               class="form-control" 
                               value="{{ $produk->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah (Qty)</label>
                        <input type="number" name="qty" 
                               class="form-control" 
                               value="{{ $produk->qty }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" 
                               class="form-control" 
                               value="{{ $produk->harga_jual }}" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning text-white">
                            Simpan Perubahan
                        </button>
                        <a href="/produk" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>