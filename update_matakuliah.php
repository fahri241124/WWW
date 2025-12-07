<?php
// Include file koneksi database
include "config/koneksi.php";

// Mengambil data yang dikirim dari form edit
$kode_lama = $_POST['kode_matakuliah_tmp']; // Primary key lama (hidden input)
$kode_baru = $_POST['kode_matakuliah'];
$nama = $_POST['nama_matakuliah'];
$sks = $_POST['sks'];
$jenis = $_POST['jenis'];

// Menjalankan query UPDATE
$update = mysqli_query($koneksi, "UPDATE tbl_matakuliah SET 
            kode_matakuliah='$kode_baru',
            nama_matakuliah='$nama',
            sks='$sks',
            jenis='$jenis'
            WHERE kode_matakuliah='$kode_lama'");

// Cek apakah proses update berhasil
if($update) {
    header("location:tampil_matakuliah.php");
} else {
    echo "Gagal mengupdate data!";
    echo "<br><a href='tampil_matakuliah.php'>Kembali</a>";
}
?>