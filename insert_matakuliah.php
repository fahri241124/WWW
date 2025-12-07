<?php
include "config/koneksi.php";
$insert = mysqli_query($koneksi, "INSERT INTO tbl_matakuliah VALUES 
('$_POST[kode_matakuliah]', '$_POST[nama_matakuliah]', '$_POST[sks]', '$_POST[jenis]')");

if($insert) { header("location:tampil_matakuliah.php"); } 
else { echo "Gagal Menyimpan!"; }
?>