<?php
include "config/koneksi.php";

$nidn_tmp = $_POST['nidn_tmp']; // Primary Key lama
$nidn = $_POST['nidn'];
$nama = $_POST['nama_dosen'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$hp = $_POST['no_hp'];
$pendidikan = $_POST['pendidikan_terakhir'];
$jurusan = $_POST['jurusan'];
$prodi = $_POST['dosen_prodi'];

$update = mysqli_query($koneksi, "UPDATE tbl_dosen SET 
    nidn='$nidn',
    nama_dosen='$nama',
    jenis_kelamin='$jk',
    alamat='$alamat',
    no_hp='$hp',
    pendidikan_terakhir='$pendidikan',
    jurusan='$jurusan',
    dosen_prodi='$prodi'
WHERE nidn='$nidn_tmp'");

if ($update) {
    header("location:tampil_dosen.php");
} else {
    echo "Gagal mengupdate data!";
}
?>