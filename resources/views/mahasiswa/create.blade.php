<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Modul Data Mahasiswa</p>
        </div>
    </header>

    <nav>
        <div class="container nav-content">
            <a href="{{ route('mahasiswa.index') }}">Daftar Mahasiswa</a>
            <a href="{{ route('mahasiswa.create') }}" class="active">Tambah Mahasiswa</a>
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Form Tambah Mahasiswa</h2>
            <p>Masukkan informasi mahasiswa peserta Tugas Akhir</p>
            @if ($errors->any())
                <p style="color: red;">Terjadi kesalahan saat menyimpan data.</p>
            @endif
        </section>

        <section class="form-card">
            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" placeholder="Contoh: 102022500190" required>
                </div>

                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2023" required>
                </div>

                <div class="form-group">
                    <label for="sks">SKS</label>
                    <input type="number" id="sks" name="sks" value="{{ old('sks') }}" placeholder="Masukkan jumlah SKS lulus" required>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="form-action">
                    <a href="{{ route('mahasiswa.index') }}" class="cancel-btn">Kembali</a>
                    <button type="submit" class="btn">Simpan Data</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p><strong>Identitas</strong></p>
            <p>Nama: Nilna Mina Septiani</p>
            <p>NIM: 102022500190</p>
            <p>Kelas: SI4906</p>
            <p>Kelompok: 11</p>
            <p>Modul Data Mahasiswa</p>
        </div>
    </footer>
</body>
</html>