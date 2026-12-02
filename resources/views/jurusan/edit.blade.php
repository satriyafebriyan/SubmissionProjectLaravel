<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>

    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <table cellpadding="8">
            <tr>
                <td>Kode Jurusan</td>
                <td>
                    <input type="text" name="kode"
                           value="{{ old('kode', $jurusan->kode) }}">

                    @error('kode')
                        <p style="color:red">{{ $message }}</p>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Nama Jurusan</td>
                <td>
                    <input type="text" name="nama"
                           value="{{ old('nama', $jurusan->nama) }}">

                    @error('nama')
                        <p style="color:red">{{ $message }}</p>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Jenjang Pendidikan</td>
                <td>
                    <select name="jenjang">
                        <option value="">-- Pilih Jenjang --</option>

                        <option value="S1"
                            {{ old('jenjang', $jurusan->jenjang) == 'S1' ? 'selected' : '' }}>
                            S1
                        </option>

                        <option value="S2"
                            {{ old('jenjang', $jurusan->jenjang) == 'S2' ? 'selected' : '' }}>
                            S2
                        </option>

                        <option value="S3"
                            {{ old('jenjang', $jurusan->jenjang) == 'S3' ? 'selected' : '' }}>
                            S3
                        </option>
                    </select>

                    @error('jenjang')
                        <p style="color:red">{{ $message }}</p>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Akreditasi Jurusan</td>
                <td>
                    <select name="akreditasi">
                        <option value="">-- Pilih Akreditasi --</option>

                        <option value="Unggul"
                            {{ old('akreditasi', $jurusan->akreditasi) == 'Unggul' ? 'selected' : '' }}>
                            Unggul
                        </option>

                        <option value="Terakreditasi"
                            {{ old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi' ? 'selected' : '' }}>
                            Terakreditasi
                        </option>
                    </select>

                    @error('akreditasi')
                        <p style="color:red">{{ $message }}</p>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Keterangan</td>
                <td>
                    <textarea name="keterangan"
                              rows="4"
                              cols="30">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

                    @error('keterangan')
                        <p style="color:red">{{ $message }}</p>
                    @enderror
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="{{ route('jurusan.index') }}">Kembali</a>
                </td>
            </tr>
        </table>

    </form>

</body>
</html>
