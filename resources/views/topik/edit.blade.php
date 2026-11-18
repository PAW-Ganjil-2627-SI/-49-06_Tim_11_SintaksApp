<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Topik Penelitian</title>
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
            <a href="{{ route('topik.index') }}">Daftar Topik</a>
            <a href="{{ route('topik.create') }}">Tambah Topik</a>
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Edit Data Topik Penelitian</h2>
            <p>Ubah informasi topik penelitian</p>
        </section>

        <section class="form-card">
            <form action="{{ route('topik.update', $topik->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="topik">Topik</label>
                    <input type="text" id="topik" name="topik" value="{{ old('topik', $topik->topik) }}" required>
                </div>

                <div class="form-group">
                    <label for="rumpun_ilmu">Rumpun Ilmu</label>
                    <input type="text" id="rumpun_ilmu" name="rumpun_ilmu" value="{{ old('rumpun_ilmu', $topik->rumpun_ilmu) }}" required>
                </div>

                <div class="form-group">
                    <label for="kata_kunci">Kata Kunci</label>
                    <input type="text" id="kata_kunci" name="kata_kunci" value="{{ old('kata_kunci', $topik->kata_kunci) }}" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $topik->deskripsi) }}</textarea>
                </div>

                <div class="form-action">
                    <a href="{{ route('topik.index') }}" class="cancel-btn">Batal</a>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <div class="container">
            <p><strong>Identitas</strong></p>
            <p>Nama: Fargan Zukhrufan Asidqi</p>
            <p>NIM: 102022500292</p>
            <p>Kelas: SI-4906</p>
            <p>Modul Topik Penelitian</p>
        </div>
    </footer>
</body>
</html>