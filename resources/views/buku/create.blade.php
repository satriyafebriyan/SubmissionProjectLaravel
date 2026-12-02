<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Buku</title>
</head>
<body>

    <h1>Form Tambah Buku</h1>

    <form action="/buku" method="POST">
        @csrf

        <label>Kode Buku</label><br>
        <input type="text" name="kode_buku">
        @error('kode_buku')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Judul Buku</label><br>
        <input type="text" name="judul_buku">
        @error('judul_buku')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori</label><br>
        <select name="kategori">
            <option value="">-- Pilih Kategori --</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Non Fiksi">Non Fiksi</option>
            <option value="Pendidikan">Pendidikan</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Sejarah">Sejarah</option>
        </select>

        @error('kategori')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Buku</button>
    </form>

</body>
</html>
