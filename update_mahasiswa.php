<?php
include "config/koneksi.php";

// 1. Ambil data yang dikirim dari form (POST)
$nim_lama = $_POST['nim_tmp']; // Primary Key lama (digunakan di WHERE)
$nim_baru = $_POST['nim'];
$nama = $_POST['nama_mahasiswa'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$hp = $_POST['no_hp'];
$prodi = $_POST['prodi'];

// 2. Jalankan Query UPDATE
$update = mysqli_query($koneksi, "UPDATE tbl_mahasiswa SET 
            nim='$nim_baru',
            nama_mahasiswa='$nama',
            jenis_kelamin='$jk',
            alamat='$alamat',
            no_hp='$hp',
            prodi='$prodi'
            WHERE nim='$nim_lama'");

// 3. Cek hasil query
if($update) {
    header("location:tampil_mahasiswa.php");
} else {
    echo "Gagal menyimpan perubahan data mahasiswa!";
    echo "<br>Silakan coba lagi: <a href='tampil_mahasiswa.php'>Kembali</a>";
}
?>