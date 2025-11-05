<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP MAHASISWA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>CRUD DATA MAHASISWA</h2>
    <br/>
    <a href="indx.php">KEMBALI</a>
    <br/>
    <br/>
    <h3>EDIT DATA SISWA</h3>

    <?php
    include 'knksi.php';
    $kodeMS = $_GET['id'];
    $data = mysqli_query($koneksi, "select * from mahasiswa where kodeMS='$kodeMS'");
    while($d = mysqli_fetch_array($data)){
    ?>
        <form method="post" action="ubh.php">
            <table>
                <tr>
                    <td>Kode MS</td>
                    <td>
                        <input type="number" name="kodeMS" value="<?php echo $d['kodeMS']; ?>">
                    </td>
                </tr>
                <input type="hidden" name="kodetemp" value="<?php echo $d['kodeMS']; ?>">

                <tr>
                    <td>Nama</td>
                    <td><input type="text" name="nama" value="<?php echo $d['nama']; ?>"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim" value="<?php echo $d['nim']; ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td><input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="SIMPAN"></td>
                </tr>
            </table>
        </form>

    <?php
    }
    ?>
</body>
</html>
