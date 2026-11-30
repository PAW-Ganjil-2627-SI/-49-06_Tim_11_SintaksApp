<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Topik Penelitian</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Modul Topik Penelitian</p>
        </div>
    </header>

    <nav>
        <div class="container nav-content" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <a href="{{ route('topik.index') }}" class="active">Daftar Topik</a>
                <a href="{{ route('topik.create') }}">Tambah Topik</a>
            </div>
            
            <!-- Menampilkan Nama & Role Pengguna yang Login -->
            <div style="color: #333; font-size: 16px; font-weight: 500;">
                <span>Halo, <strong>{{ auth()->user()->name }}</strong> 
                (<span style="background: rgba(0, 0, 0, 0.1); padding: 2px 6px; border-radius: 4px; text-transform: uppercase; font-size: 14px; color: #b83dc4;">{{ auth()->user()->role }}</span>)</span>
            </div>
        </div>
    </nav>

    <main class="container">
        <section class="page-title">
            <h2>Daftar Topik Penelitian</h2>
            <p>Kelola daftar topik penelitian</p>
        </section>

        @if(session('error'))
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        <section class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Topik</th>
                        <th>Rumpun Ilmu</th>
                        <th>Kata Kunci</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php $no = 1; @endphp
                    @forelse ($topiks as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $row->topik }}</td>
                            <td>{{ $row->rumpun_ilmu }}</td>
                            <td>{{ $row->kata_kunci }}</td>
                            <td>{{ $row->deskripsi }}</td>
                            <td>
                                <a href="{{ route('topik.edit', $row->id) }}" class="btn-edit">Edit</a>
                                
                                <!-- Tombol Hapus HANYA MUNCUL untuk Admin -->
                                @if(auth()->user()->role == 'admin')
                                    <form action="{{ route('topik.destroy', $row->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data topik penelitian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <!-- Tombol Tambah Topik + Tombol Logout -->
        <div class="action" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <a href="{{ route('topik.create') }}" class="btn">+ Tambah Topik</a>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 10px 20px; cursor: pointer;">Logout</button>
            </form>
        </div>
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