<?php
include "config/koneksi.php";
$delete = mysqli_query($koneksi, "DELETE FROM tbl_matakuliah WHERE kode_matakuliah='$_GET[kode]'");
if($delete) { header("location:tampil_matakuliah.php"); }
?>