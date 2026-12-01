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

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 20px;">
            <!-- Kartu Modul Topik Penelitian -->
            <section class="table-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="margin-bottom: 8px; color: #5a1846;">Modul Topik Penelitian</h3>
                    <p style="color: #555; font-size: 14px; margin-bottom: 20px;">Kelola daftar topik skripsi, rumpun ilmu, dan kata kunci penelitian.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('topik.index') }}" class="btn">Lihat Data</a>
                    <a href="{{ route('topik.create') }}" class="btn-edit" style="padding: 10px 16px; text-decoration: none;">+ Tambah Topik</a>
                </div>
            </section>

            <!-- Kartu Modul Dosen Pembimbing -->
            <section class="table-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="margin-bottom: 8px; color: #5a1846;">Modul Dosen Pembimbing</h3>
                    <p style="color: #555; font-size: 14px; margin-bottom: 20px;">Kelola profil dosen pembimbing, NIDN, jabatan, dan kepakaran riset.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('dosen.index') }}" class="btn">Lihat Data</a>
                    <a href="{{ route('dosen.create') }}" class="btn-edit" style="padding: 10px 16px; text-decoration: none;">+ Tambah Dosen</a>
                </div>
            </section>

            <!-- Kartu Modul Data Mahasiswa -->
            <section class="table-card" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="margin-bottom: 8px; color: #5a1846;">Modul Data Mahasiswa</h3>
                    <p style="color: #555; font-size: 14px; margin-bottom: 20px;">Kelola data mahasiswa peserta TA, NIM, angkatan, dan status kelulusan SKS.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('mahasiswa.index') }}" class="btn">Lihat Data</a>
                    @if(Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas']))
                        <a href="{{ route('mahasiswa.create') }}" class="btn-edit" style="padding: 10px 16px; text-decoration: none;">+ Tambah Mahasiswa</a>
                    @endif
                </div>
            </section>
        </div>

        <div class="action" style="display: flex; justify-content: flex-end; margin-top: 25px;">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 10px 20px; cursor: pointer;">Logout</button>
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