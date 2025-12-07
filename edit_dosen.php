<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <?php include "menu.php"; ?>

        <?php
        include "config/koneksi.php";
        $nidn = $_GET['nidn'];
        $query = mysqli_query($koneksi, "SELECT * FROM tbl_dosen WHERE nidn='$nidn'");
        $data = mysqli_fetch_array($query);
        ?>

        <div class="card shadow border-0 col-md-8 mx-auto mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="m-0">Edit Data Dosen</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="update_dosen.php">
                    
                    <input type="hidden" name="nidn_tmp" value="<?= $data['nidn'] ?>">

                    <div class="mb-3">
                        <label class="form-label">NIDN</label>
                        <input type="text" name="nidn" class="form-control" value="<?= $data['nidn'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Dosen</label>
                        <input type="text" name="nama_dosen" class="form-control" value="<?= $data['nama_dosen'] ?>" required>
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
                        <label class="form-label">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="form-select" required>
                            <option value="D-III" <?= ($data['pendidikan_terakhir'] == 'D-III') ? 'selected' : '' ?>>D-III</option>
                            <option value="D-IV" <?= ($data['pendidikan_terakhir'] == 'D-IV') ? 'selected' : '' ?>>D-IV</option>
                            <option value="S1" <?= ($data['pendidikan_terakhir'] == 'S1') ? 'selected' : '' ?>>S1</option>
                            <option value="S2" <?= ($data['pendidikan_terakhir'] == 'S2') ? 'selected' : '' ?>>S2</option>
                            <option value="S3" <?= ($data['pendidikan_terakhir'] == 'S3') ? 'selected' : '' ?>>S3</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" value="<?= $data['jurusan'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prodi Homebase</label>
                        <select name="dosen_prodi" class="form-select" required>
                            <option value="">- Pilih Prodi -</option>
                            <option value="Teknik Informatika" <?= ($data['dosen_prodi'] == 'Teknik Informatika') ? 'selected' : '' ?>>Teknik Informatika</option>
                            <option value="Teknik Sipil" <?= ($data['dosen_prodi'] == 'Teknik Sipil') ? 'selected' : '' ?>>Teknik Sipil</option>
                            <option value="Agroteknologi" <?= ($data['dosen_prodi'] == 'Agroteknologi') ? 'selected' : '' ?>>Agroteknologi</option>
                            <option value="Agribisnis" <?= ($data['dosen_prodi'] == 'Agribisnis') ? 'selected' : '' ?>>Agribisnis</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="tampil_dosen.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>