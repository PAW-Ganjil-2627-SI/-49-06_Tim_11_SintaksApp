<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Dosen Pembimbing</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
        </div>
    </header>
    <nav>
        <div class="container nav-content">
            <a href="{{ route('dosen.index') }}">Daftar Dosen</a>
            <a href="{{ route('dosen.create') }}" class="active">Tambah Dosen</a>
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Data Dosen Pembimbing</h2>
            <p> Masukkan informasi dosen pembimbing </p>
            @if ($errors->any())
                <p style="color: red;">Terjadi kesalahan saat menyimpan data.</p>
            @endif
        </section>

        <section class="form-card">
            <form action="{{ route('dosen.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama"> Nama Dosen </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="nidn"> NIDN </label>
                    <input type="text" id="nidn" name="nidn" value="{{ old('nidn') }}" placeholder="Contoh: 102022530048" required>
                </div>

                <div class="form-group">
                    <label for="jabatan"> Jabatan Fungsional </label>
                    <select id="jabatan" name="jabatan" required>
                        <option value=""> Pilih Jabatan </option>
                        <option value="Asisten Ahli" {{ old('jabatan') == 'Asisten Ahli' ? 'selected' : '' }}> Asisten Ahli </option>
                        <option value="Lektor" {{ old('jabatan') == 'Lektor' ? 'selected' : '' }}> Lektor </option>
                        <option value="Kepala Bagian" {{ old('jabatan') == 'Kepala Bagian' ? 'selected' : '' }}> Kepala Bagian </option>
                        <option value="Kaprodi" {{ old('jabatan') == 'Kaprodi' ? 'selected' : '' }}> Kaprodi </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kepakaran"> Kepakaran Riset </label>
                    <input type="text" id="kepakaran" name="kepakaran" value="{{ old('kepakaran') }}" placeholder="Contoh: Ekonomi dan Bisnis" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi"> Deskripsi Kepakaran </label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan bidang atau fokus penelitian dosen">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-action">
                    <a href="{{ route('dosen.index') }}" class="cancel-btn"> Batal </a>
                    <button type="submit" class="btn"> Simpan Data </button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p><strong>Identitas</strong></p>
            <p>Nama: Naurah Syakirah Renata</p>
            <p>NIM: 102022530048</p>
            <p>Kelas: SI-4906</p>
            <p>Kelompok 9</p>
            <p>Modul B - Dosen Pembimbing</p>
        </div>
    </footer>
</body>
</html>