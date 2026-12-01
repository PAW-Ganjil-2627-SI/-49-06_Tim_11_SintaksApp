<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Tugas Akhir & Skripsi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Dashboard Terpadu — Kelompok 11 (SI-49-06)</p>
        </div>
    </header>

    @include('layouts.navbar')

    <main class="container">
        <section class="page-title">
            <h2>Selamat Datang di Sistem Tugas Akhir & Skripsi</h2>
            <p>Pilih modul di bawah ini untuk mengelola atau menambahkan data baru</p>
        </section>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 25px;">
            <div class="form-card" style="margin: 0;">
                <h3 style="color: #6b1d3a; margin-bottom: 10px;">Modul Topik Penelitian</h3>
                <p style="color: #555; margin-bottom: 20px; font-size: 14px;">Kelola daftar topik skripsi, rumpun ilmu, dan kata kunci penelitian.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ url('/topik') }}" class="btn">Lihat Data</a>
                    <a href="{{ url('/topik/create') }}" class="btn" style="background-color: #2e7d32;">+ Tambah Topik</a>
                </div>
            </div>

            <div class="form-card" style="margin: 0;">
                <h3 style="color: #6b1d3a; margin-bottom: 10px;">Modul Dosen Pembimbing</h3>
                <p style="color: #555; margin-bottom: 20px; font-size: 14px;">Kelola profil dosen pembimbing, NIDN, jabatan, dan kepakaran riset.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ url('/dosen') }}" class="btn">Lihat Data</a>
                    <a href="{{ url('/dosen/create') }}" class="btn" style="background-color: #2e7d32;">+ Tambah Dosen</a>
                </div>
            </div>

            <div class="form-card" style="margin: 0;">
                <h3 style="color: #6b1d3a; margin-bottom: 10px;">Modul Data Mahasiswa</h3>
                <p style="color: #555; margin-bottom: 20px; font-size: 14px;">Kelola data mahasiswa peserta TA, NIM, angkatan, dan status kelulusan SKS.</p>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ url('/mahasiswa') }}" class="btn">Lihat Data</a>
                    <a href="{{ url('/mahasiswa/create') }}" class="btn" style="background-color: #2e7d32;">+ Tambah Mahasiswa</a>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 25px;">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="background-color: #c62828;">Logout</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><strong>Tim Pengembang — SI-49-06</strong></p>
            <p>1. Fargan Zukhrufan Asidqi (102022500292) — Modul Topik Penelitian</p>
            <p>2. Naurah Syakirah Renata (102022530048) — Modul Dosen Pembimbing</p>
            <p>3. Nilna Mina Septiani (102022500190) — Modul Data Mahasiswa</p>
        </div>
    </footer>
</body>
</html>