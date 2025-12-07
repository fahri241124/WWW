<!DOCTYPE html>
<html lang="en">
<head>
    <title>Data Mata Kuliah</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <?php include "menu.php"; ?>
        
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-info">Data Mata Kuliah</h5>
            </div>
            <div class="card-body">
                <a href='tambah_matakuliah.php' class='btn btn-primary mb-3'>+ Tambah Mata Kuliah</a>
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-info">
                        <tr>
                            <th>No</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "config/koneksi.php";
                        $i = 1;
                        $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_matakuliah");
                        while ($data = mysqli_fetch_array($tampil)) {
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $data['kode_matakuliah'] ?></td>
                            <td><?= $data['nama_matakuliah'] ?></td>
                            <td><?= $data['sks'] ?></td>
                            <td>
                                <span class="badge bg-<?= ($data['jenis'] == 'TEORI') ? 'success' : 'warning' ?>">
                                    <?= $data['jenis'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit_matakuliah.php?kode=<?= $data['kode_matakuliah'] ?>" class='btn btn-sm btn-secondary'>Edit</a>
                                <a href="delete_matakuliah.php?kode=<?= $data['kode_matakuliah'] ?>" class='btn btn-sm btn-danger' onclick="return confirm('Hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>