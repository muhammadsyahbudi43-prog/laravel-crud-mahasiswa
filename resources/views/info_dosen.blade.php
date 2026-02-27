<h2>Profil Dosen</h2>
<p>Nama: {{ $nama }}</p>
<p>Mata Kuliah: {{ $mata_kuliah }}</p>
<p>Tahun Akademik: {{ $tahun }}</p>

<h3>Daftar Mahasiswa:</h3>
<ul>
@foreach($list_mhs as $mhs)
    <li>{{ $mhs }}</li>
@endforeach
</ul>