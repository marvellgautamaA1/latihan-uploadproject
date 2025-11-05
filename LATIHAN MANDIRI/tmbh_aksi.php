<?php

include 'knksi.php';
$kodeMS = $_POST['kodeMS'];
$kodeMSbaru = $_POST['kodeMS'];
$nama = $_POST['nama'];
$nim = $_POST['nim']; 
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "insert into mahasiswa (kodeMS, nama, nim, jurusan, alamat) values ('$kodeMSbaru', '$nama', '$nim', '$jurusan', '$alamat')");

header("location: indx.php");

?>