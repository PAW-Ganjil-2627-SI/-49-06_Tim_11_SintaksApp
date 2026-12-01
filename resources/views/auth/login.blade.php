<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Tugas Akhir & Skripsi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Dashboard Terpadu — Kelompok 11 (SI-49-06)</p>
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
            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'fargan@gmail.com') }}" placeholder="Contoh: admin@gmail.com" required>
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

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>