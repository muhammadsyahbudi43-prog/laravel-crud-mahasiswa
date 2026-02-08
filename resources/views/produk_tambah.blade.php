<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <style>
        body { font-family: sans-serif; padding: 30px; }
        input { display: block; width: 300px; padding: 10px; margin-bottom: 10px; }
        button { padding: 10px 20px; background: green; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Form Tambah Produk</h2>
    <form action="/produk/simpan" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama Barang" required>
        <input type="number" name="id_kategori" placeholder="ID Kategori (isi 1)" required>
        <input type="number" name="qty" placeholder="Jumlah Stok" required>
        <input type="number" name="harga_beli" placeholder="Harga Beli" required>
        <input type="number" name="harga_jual" placeholder="Harga Jual" required>
        <button type="submit">Simpan Sekarang</button>
        <a href="/produk">Batal</a>
    </form>
</body>
</html>