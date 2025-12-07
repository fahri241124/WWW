<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <?php include "menu.php"; ?>
        
        <div class="card shadow border-0">
            <div class="card-header bg-white py-3">
                <h5 class="m-0 font-weight-bold text-success">Data Mahasiswa</h5>
            </div>
            <div class="card-body">
                <a href='tambah_mahasiswa.php' class='btn btn-success mb-3'>+ Tambah Mahasiswa</a>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-success text-center">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Prodi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php                        
                            include "config/koneksi.php";
                            $i = 1;
                            // Asumsi nama tabel Mahasiswa adalah tbl_mahasiswa
                            $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa ORDER BY nim ASC");
                            while ($data = mysqli_fetch_array($tampil)) {
                            ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td><?= $data['nim'] ?></td>
                                <td><?= $data['nama_mahasiswa'] ?></td>
                                <td class="text-center"><?= $data['jenis_kelamin'] ?></td>
                                <td><?= $data['alamat'] ?></td>
                                <td><?= $data['no_hp'] ?></td>
                                <td><?= $data['prodi'] ?></td>
                                <td class="text-center">
                                    <a href="edit_mahasiswa.php?nim=<?= $data['nim'] ?>" class='btn btn-sm btn-warning text-white'>Edit</a>
                                    <a href="delete_mahasiswa.php?nim=<?= $data['nim'] ?>" class='btn btn-sm btn-danger' onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>