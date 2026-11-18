<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Modul Data Mahasiswa</p>
        </div>
    </header>

    <main class="container" style="max-width: 500px; margin-top: 40px;">
        <section class="page-title" style="text-align: center;">
            <h2>Daftar Akun</h2>
            <p>Buat akun baru untuk mengakses sistem</p>
        </section>

        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <section class="form-card">
            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: nama@gmail.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                </div>

                <div class="form-action" style="justify-content: center; margin-top: 20px;">
                    <button type="submit" class="btn" style="width: 100%;">Daftar</button>
                </div>

                <div style="text-align: center; margin-top: 18px; font-size: 14px;">
                    Sudah punya akun? <a href="{{ route('login') }}" style="color: #853953; font-weight: bold; text-decoration: none;">Login</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>