<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>

    <h1>Daftar Data Buku</h1>

    <a href="/buku/create">Tambah Buku</a>

    <br><br>

    @if (session('success'))
        <p style="color: green">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach ($bukus as $buku)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $buku->kode_buku }}</td>
            <td>{{ $buku->judul_buku }}</td>
            <td>{{ $buku->kategori }}</td>
            <td>{{ $buku->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>
