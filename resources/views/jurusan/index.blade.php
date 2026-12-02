<!DOCTYPE html>
<html>
<head>
    <title>Daftar Jurusan</title>
</head>
<body>
    <h1>Daftar Jurusan</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Jurusan</th>
                <th>Nama Jurusan</th>
                <th>Jenjang Pendidikan</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Detail</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $j)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $j->kode }}</td>
                    <td>{{ $j->nama }}</td>
                    <td>{{ $j->jenjang }}</td>
                    <td>{{ $j->akreditasi }}</td>
                    <td>{{ $j->keterangan }}</td>
                    <td>
                        <a href="{{ route('jurusan.show', $j->id) }}">
                            Detail
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('jurusan.edit', $j->id) }}">
                            Ubah
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
