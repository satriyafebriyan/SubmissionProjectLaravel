<!DOCTYPE html>
<html>
<head>
    <title>Detail Jurusan</title>
</head>
<body>
    <h1>Detail Jurusan</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Kode Jurusan</th>
            <td>{{ $jurusan->kode }}</td>
        </tr>
        <tr>
            <th>Nama Jurusan</th>
            <td>{{ $jurusan->nama }}</td>
        </tr>
        <tr>
            <th>Jenjang Pendidikan</th>
            <td>{{ $jurusan->jenjang }}</td>
        </tr>
        <tr>
            <th>Akreditasi</th>
            <td>{{ $jurusan->akreditasi }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $jurusan->keterangan }}</td>
        </tr>
    </table>

    <br>

    <a href="{{ route('jurusan.index') }}">Kembali</a>

    <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah Data</a>
</body>
</html>
