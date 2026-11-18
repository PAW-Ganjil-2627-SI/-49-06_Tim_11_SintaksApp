<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Topik Penelitian</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Modul Topik Penelitian</p>
        </div>
    </header>

    <main class="container" style="max-width: 500px; margin-top: 40px;">
        <section class="page-title" style="text-align: center;">
            <h2>Login Sistem</h2>
            <p>Masukkan akun Anda untuk melanjutkan</p>
        </section>

        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="form-card">
            <form action="/login" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="fargan@gmail.com" placeholder="Contoh: admin@gmail.com" required>
                </div>

                <div class="form-group">
                    <label for="role">Pilih Role Pengguna</label>
                    <select id="role" name="role" required>
                        <option value="admin">Admin (Bisa Lihat, Tambah, Edit, Hapus)</option>
                        <option value="staff">Staff (Bisa Lihat, Tambah, Edit - Tanpa Hapus)</option>
                    </select>
                </div>

                <div class="form-action" style="justify-content: center; margin-top: 20px;">
                    <button type="submit" class="btn" style="width: 100%;">Masuk</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>