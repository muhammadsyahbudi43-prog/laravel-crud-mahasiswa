<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Aplikasi Toko</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/profil">Profil</a>
                <a class="nav-link" href="/produk">Daftar Produk</a>
                <a class="nav-link active" href="/produk/tambah">Tambah Produk</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Tambah Produk Baru</h5>
                </div>
                <div class="card-body">
                    <form action="/produk/simpan" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama" class="form-control" required placeholder="Contoh: Meja Kayu">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah (Qty)</label>
                            <input type="number" name="qty" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="number" name="harga_jual" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Simpan Produk</button>
                            <a href="/produk" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>