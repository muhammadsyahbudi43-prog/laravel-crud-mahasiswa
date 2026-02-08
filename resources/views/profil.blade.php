<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa - Praktikum PWL</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .profile-card {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 10px solid #4f46e5;
        }
        /* Bagian Foto */
        .photo-container {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid #4f46e5;
            background-color: #f3f4f6;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        h2 {
            margin: 0;
            color: #1f2937;
            font-size: 24px;
        }
        .id-badge {
            background: #4f46e5;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .info-box {
            text-align: left;
            background: #f9fafb;
            padding: 15px;
            border-radius: 12px;
        }
        .info-item {
            margin-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 5px;
        }
        .info-item:last-child { border: none; }
        .label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
        }
        .value {
            font-size: 15px;
            color: #374151;
            font-weight: 500;
        }
        .footer {
            margin-top: 20px;
            font-size: 11px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <div class="photo-container">
            <img src="{{ asset('images/foto_saya.jpg') }}" alt="Foto Profil">
        </div>
        
        <div class="id-badge">MAHASISWA</div>
        <h2>IDENTITAS DIRI</h2>
        
        <div class="info-box">
            <div class="info-item">
                <span class="label">Nama Lengkap</span>
                <span class="value">Muhammad Syahbudi</span> </div>
            <div class="info-item">
                <span class="label">NIM</span>
                <span class="value">31242347</span> </div>
            <div class="info-item">
                <span class="label">Program Studi</span>
                <span class="value">Manajemen Informatika</span>
            </div>
            <div class="info-item">
                <span class="label">Mata Kuliah</span>
                <span class="value">Pemrograman Web Lanjut</span>
            </div>
            <div class="info-item">
                <span class="label">Tahun Akademik</span>
                <span class="value">2025/2026</span>
            </div>
        </div>

        <div class="footer">
            STMIK IKMI Cirebon &copy; 2026
        </div>
    </div>

</body>
</html>