<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="tmbh.php">+ TAMBAH SISWA</a>
    <br/>
    <br/>
    <table border="1">
        <tr>
            <th>kodeMS</th>
            <th>nama</th>
            <th>nim</th>
            <th>jurusan</th>
            <th>alamat</th>
        </tr>

        <?php
        include 'knksi.php';
        $no = 1;
        $data = mysqli_query($koneksi, "select * from mahasiswa");
        while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $d['kodeMS']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nim']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="updte.php?id=<?php echo $d['kodeMS']; ?>">UPDATE</a>
                    <a href="hps.php?id=<?php echo $d['kodeMS']; ?>">DELETE</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>
