<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Mandiri - {{ 'Muhammad Syahbudi' }}</title>
    <style>
        /* CSS untuk mempercantik tampilan sesuai Tugas Mandiri */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .cv-container {
            width: 100%;
            max-width: 800px;
            background: #ffffff;
            border-top: 10px solid #2563eb; /* Warna Biru Utama */
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            padding: 40px;
        }

        .profile-section {
            text-align: center;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        /* Foto Profil sesuai instruksi folder public/images/ */
        .profile-section img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid #2563eb;
            object-fit: cover;
            margin-bottom: 15px;
        }

        h1 { margin: 0; color: #1e293b; text-transform: uppercase; }
        .profesi { color: #64748b; font-size: 1.2em; margin: 5px 0; }

        .grid-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        h3 {
            color: #2563eb;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
            margin-bottom: 15px;
            background: #eff6ff;
            padding-top: 5px;
            padding-bottom: 5px;
        }

        .list-item {
            margin-bottom: 15px;
        }

        .list-item strong { color: #334155; }
        
        .skill-badge {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            margin: 3px;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.8em;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="cv-container">
    <div class="profile-section">
        <img src="/images/foto_saya.jpg" alt="Muhammad Syahbudi">
        <h1>Muhammad Syahbudi</h1>
        <p class="profesi">Mahasiswa Manajemen Informatika</p>
        <p>📍 Cirebon, Indonesia | 📧 muhammadsyahbudi43@email.com</p>
    </div>

    <div class="grid-layout">
        <div class="left-col">
            <div class="section">
                <h3>Tentang Saya</h3>
                <p>Saya adalah mahasiswa yang tertarik pada pengembangan web dan teknologi informasi. Saat ini sedang mendalami Laravel 12 untuk membangun aplikasi web yang dinamis.</p>
            </div>

            <div class="section">
                <h3>Keahlian</h3>
                <span class="skill-badge">HTML & CSS Dasar</span>
                <span class="skill-badge">Laravel 12 Framework</span>
                <span class="skill-badge">UI/UX Design</span>
            </div>
        </div>

        <div class="right-col">
            <div class="section">
                <h3>Pendidikan</h3>
                <div class="list-item">
                    <strong>STMIK IKMI Cirebon</strong><br>
                    D3 Manajemen Informatika (Sedang Ditempuh)
                </div>
                <div class="list-item">
                    <strong>Pkbm Kartika</strong><br>
                    Pendidikan Menengah Atas
                </div>
            </div>

            <div class="section">
                <h3>Kontak & Sosial</h3>
                <p>GitHub: github.com/syahbudi</p>
                <p>LinkedIn: linkedin.com/in/syahbudi</p>
            </div>
        </div>
    </div>

    <footer>
        Tugas Praktikum Pemrograman Web Lanjut - Laravel 12
    </footer>
</div>

</body>
</html>