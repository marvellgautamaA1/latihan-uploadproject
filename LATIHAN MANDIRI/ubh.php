<?php
include 'knksi.php';

$kodeMSbaru = $_POST['kodeMS'];  
$kodeMS = $_POST['kodetemp'];  
$nama = $_POST['nama']; 
$nim = $_POST['nim'];
$alamat = $_POST['alamat'];
$jurusan = $_POST['jurusan'];

mysqli_query($koneksi, "UPDATE mahasiswa SET kodeMS='$kodeMSbaru', nama='$nama', nim='$nim', alamat='$alamat', jurusan='$jurusan' WHERE kodeMS='$kodeMS'");

header("Location: indx.php");
?>
