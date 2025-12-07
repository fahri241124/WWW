<?php
include "config/koneksi.php";
$delete = mysqli_query($koneksi, "DELETE FROM tbl_dosen WHERE nidn='$_GET[nidn]'");
if($delete) { header("location:tampil_dosen.php"); }
?>