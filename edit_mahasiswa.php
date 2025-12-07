<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container">
        <?php include "menu.php"; ?>

        <?php
        include "config/koneksi.php";
        // 1. Ambil NIM dari URL
        $nim = $_GET['nim'];
        // 2. Query data mahasiswa
        $query = mysqli_query($koneksi, "SELECT * FROM tbl_mahasiswa WHERE nim='$nim'");
        $data = mysqli_fetch_array($query);
        ?>

        <div class="card shadow border-0 col-md-8 mx-auto mt-4">
            <div class="card-header bg-warning text-white">
                <h5 class="m-0">Edit Data Mahasiswa: <?= $data['nama_mahasiswa'] ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="update_mahasiswa.php">
                    
                    <input type="hidden" name="nim_tmp" value="<?= $data['nim'] ?>">

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?= $data['nim'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama_mahasiswa" class="form-control" value="<?= $data['nama_mahasiswa'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?= ($data['jenis_kelamin'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= ($data['jenis_kelamin'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat'] ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <select name="prodi" class="form-select" required>
                            <option value="Teknik Informatika" <?= ($data['prodi'] == 'Teknik Informatika') ? 'selected' : '' ?>>Teknik Informatika</option>
                            <option value="Teknik Sipil" <?= ($data['prodi'] == 'Teknik Sipil') ? 'selected' : '' ?>>Teknik Sipil</option>
                            <option value="Agroteknologi" <?= ($data['prodi'] == 'Agroteknologi') ? 'selected' : '' ?>>Agroteknologi</option>
                            <option value="Agribisnis" <?= ($data['prodi'] == 'Agribisnis') ? 'selected' : '' ?>>Agribisnis</option>
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="tampil_mahasiswa.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>