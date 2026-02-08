<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <style>
        body { font-family: sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4f46e5; color: white; }
        .btn-tambah { padding: 8px 15px; background: green; color: white; text-decoration: none; border-radius: 5px; }
        .btn-hapus { background: #e11d48; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Data Produk</h1>
    <a href="/produk/tambah" class="btn-tambah">+ Tambah Produk</a>

    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Qty</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->qty }}</td>
                <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                <td>
                    <form action="/produk/hapus/{{ $p->id }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>