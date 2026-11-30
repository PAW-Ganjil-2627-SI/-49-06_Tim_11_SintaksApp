<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Data Mahasiswa</title>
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
        <div class="container nav-content" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; gap: 30px;">
                <a href="{{ route('mahasiswa.index') }}" class="active">Daftar Mahasiswa</a>
                @if(Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas']))
                    <a href="{{ route('mahasiswa.create') }}">Tambah Mahasiswa</a>
                @endif
            </div>
            
            @auth
                <div style="color: #333; font-size: 16px; font-weight: 500;">
                    <span>Halo, <strong>{{ Auth::user()->name }}</strong> 
                    (<span style="background: rgba(0, 0, 0, 0.1); padding: 2px 6px; border-radius: 4px; text-transform: uppercase; font-size: 14px; color: #b83dc4;">{{ Auth::user()->role }}</span>)</span>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Data Mahasiswa Peserta TA</h2>
            <p>Pengelolaan data mahasiswa yang mengikuti Tugas Akhir</p>
        </section>

        <section class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIM</th>
                        <th>Angkatan</th>
                        <th>SKS Lulus</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mahasiswas as $index => $mhs)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $mhs->nama }}</td>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->angkatan }}</td>
                            <td>{{ $mhs->sks }}</td>
                            <td>
                                @if($mhs->status == 'Aktif')
                                    <span style="background-color: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: bold;">Aktif</span>
                                @else
                                    <span style="background-color: #ffebee; color: #c62828; padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: bold;">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn-edit">Edit</a>
                                
                                @if(Auth::user()->role === 'admin')
                                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <div class="action" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <div>
                @if(Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas']))
                    <a href="{{ route('mahasiswa.create') }}" class="btn">+ Tambah Mahasiswa</a>
                @endif
            </div>

            @auth
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-delete" style="padding: 10px 20px; cursor: pointer;">Logout</button>
                </form>
            @endauth
        </div>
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