<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
</head>
<body>

    <h2>Detail Produk</h2>

    <p><strong>Nama:</strong> {{ $produk->nama }}</p>
    <p><strong>Qty:</strong> {{ $produk->qty }}</p>
    <p><strong>Harga Jual:</strong> Rp {{ number_format($produk->harga_jual) }}</p>

    <br>
    <a href="/produk">⬅ Kembali ke Daftar Produk</a>

</body>
</html>