<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mata Kuliah</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container-fluid">
        
        <?php include "menu.php"; ?>

        <div class="card shadow border-0 col-md-6 mx-auto mt-5">
            <div class="card-header bg-info text-white">
                <h5 class="m-0">Edit Data Mata Kuliah</h5>
            </div>
            <div class="card-body">
                
                <?php
                include "config/koneksi.php";
                // Ambil kode dari URL (?kode=...)
                $kode = $_GET['kode'];
                
                // Ambil data dari database berdasarkan kode
                $tampil = mysqli_query($koneksi, "SELECT * FROM tbl_matakuliah WHERE kode_matakuliah='$kode'");
                $data = mysqli_fetch_array($tampil);
                ?>

                <form method="POST" action="update_matakuliah.php">
                    
                    <input type="hidden" name="kode_matakuliah_tmp" value="<?= $data['kode_matakuliah'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matakuliah" class="form-control" value="<?= $data['kode_matakuliah'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matakuliah" class="form-control" value="<?= $data['nama_matakuliah'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">SKS</label>
                        <input type="number" name="sks" class="form-control" value="<?= $data['sks'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="TEORI" <?= ($data['jenis'] == 'TEORI') ? 'selected' : '' ?>>TEORI</option>
                            <option value="PRAKTIKUM" <?= ($data['jenis'] == 'PRAKTIKUM') ? 'selected' : '' ?>>PRAKTIKUM</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="tampil_matakuliah.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>