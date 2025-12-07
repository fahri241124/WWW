<?php
// 1. Panggil file koneksi database
include "config/koneksi.php";

// 2. Ambil data dari form yang dikirim menggunakan metode POST
$nim = $_POST['nim'];
$nama = $_POST['nama_mahasiswa'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$hp = $_POST['no_hp'];
$prodi = $_POST['prodi'];

// 3. Susun Query INSERT
$insert = mysqli_query($koneksi, "INSERT INTO tbl_mahasiswa (nim, nama_mahasiswa, jenis_kelamin, alamat, no_hp, prodi) 
    VALUES ('$nim', '$nama', '$jk', '$alamat', '$hp', '$prodi')");

// 4. Periksa hasil Query
if($insert) {
    header("location:tampil_mahasiswa.php");
} else {
    echo "Gagal menyimpan data mahasiswa!";
    echo "<br><a href='tambah_mahasiswa.php'>Kembali ke Form Tambah</a>";
}
?>