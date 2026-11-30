<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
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
            <a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Edit Data Mahasiswa</h2>
            <p>Ubah informasi mahasiswa peserta Tugas Akhir</p>
            @if ($errors->any())
                <p style="color: red;">Periksa kembali inputan yang Anda masukkan.</p>
            @endif
        </section>

        <section class="form-card">
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" required>
                    @error('nama') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required>
                    @error('nim') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                    @error('angkatan') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="sks">Jumlah SKS Lulus</label>
                    <input type="number" id="sks" name="sks" value="{{ old('sks', $mahasiswa->sks) }}" required>
                    @error('sks') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Akademik</label>
                    <select id="status" name="status" required>
                        <option value="Aktif" {{ old('status', $mahasiswa->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('status', $mahasiswa->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <div class="form-action">
                    <a href="{{ route('mahasiswa.index') }}" class="cancel-btn">Batal</a>
                    <button type="submit" class="btn">Update Data</button>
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