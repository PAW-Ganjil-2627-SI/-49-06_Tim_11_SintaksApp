<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Dosen Pembimbing</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <div class="container">
            <h1>Sistem Tugas Akhir & Skripsi</h1>
            <p>Modul Dosen Pembimbing</p>
        </div>
    </header>

    @include('layouts.navbar')

    <main class="container">
        <section class="page-title">
            <h2>Daftar Dosen Pembimbing</h2>
            <p>Kelola profil dosen pembimbing</p>
        </section>

        <section class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Dosen</th>
                        <th>NIDN</th>
                        <th>Jabatan Fungsional</th>
                        <th>Kepakaran Riset</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @php $no = 1; @endphp
                    @forelse ($dosens as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->nidn }}</td>
                            <td>{{ $row->jabatan }}</td>
                            <td>{{ $row->kepakaran }}</td>
                            <td>
                                <a href="{{ route('dosen.edit', $row->id) }}" class="btn-edit">Edit</a>
                                @if(auth()->user()->role == 'admin')
                                    <form action="{{ route('dosen.destroy', $row->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data dosen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <div class="action" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <a href="{{ route('dosen.create') }}" class="btn">+ Tambah Dosen</a>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-delete" style="padding: 10px 20px; cursor: pointer;">Logout</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p><strong>Identitas</strong></p>
            <p>Nama: Naurah Syakirah Renata</p>
            <p>NIM: 102022530048</p>
            <p>Kelas: SI-4906</p>
            <p>Modul Dosen Pembimbing</p>
        </div>
    </footer>
</body>
</html>