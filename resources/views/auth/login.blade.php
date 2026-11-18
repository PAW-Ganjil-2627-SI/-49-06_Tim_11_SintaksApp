<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Data Mahasiswa</title>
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
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: admin@gmail.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="form-action" style="justify-content: center; margin-top: 20px;">
                    <button type="submit" class="btn" style="width: 100%;">Masuk</button>
                </div>

                <div style="text-align: center; margin-top: 18px; font-size: 14px;">
                    Belum punya akun? <a href="{{ route('register') }}" style="color: #853953; font-weight: bold; text-decoration: none;">Daftar</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>