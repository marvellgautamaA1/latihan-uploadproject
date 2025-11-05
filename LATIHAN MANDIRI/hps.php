<?php
// koneksi database
include 'knksi.php';

// menangkap data id yang di kirim dari url
$kodeMS = $_GET['id'];

// menghapus data dari database
mysqli_query($koneksi, "delete from mahasiswa where kodeMS='$kodeMS'");

// mengalihkan halaman kembali ke index.php
header("location:indx.php");
?>
