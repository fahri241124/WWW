<?php
include "config/koneksi.php";
$insert = mysqli_query($koneksi, "INSERT INTO tbl_dosen VALUES 
('$_POST[nidn]', '$_POST[nama_dosen]', '$_POST[jenis_kelamin]', '$_POST[alamat]', 
'$_POST[no_hp]', '$_POST[pendidikan_terakhir]', '$_POST[jurusan]', '$_POST[dosen_prodi]')");

if($insert) { header("location:tampil_dosen.php"); } 
else { echo "Gagal Menyimpan!"; }
?>