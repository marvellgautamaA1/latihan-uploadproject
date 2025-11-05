<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>CRUD DATA MAHASISWA</h2>
    <br>
    <a href = "indx.php">KEMBALI</a>
    <br/>
    <br/>
    <h3>TAMBAH DATA SISWA</h3>
    <form method="post" action="tmbh_aksi.php">
        <table>
            <tr>
                <td>Kode Mahasiswa</td>
                <td><input type = "text" name = "kodeMS"></td>
            </tr>
            <tr>
                <td>Nama Mahasiswa</td>
                <td><input type = "text" name = "nama"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type = "number" name = "nim"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type = "text" name = "jurusan"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type = "text" name = "alamat"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type = "submit" name = "SIMPAN"></td>
            </tr>
        </table>
    </form>
</body>
</html>