<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tambah Mata Kuliah</title>
    <link href="bootstrap-5.3.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
    <div class="container">
        <?php include "menu.php"; ?>
        <div class="card shadow border-0 col-md-6 mx-auto">
            <div class="card-header bg-info text-white">Tambah Mata Kuliah</div>
            <div class="card-body">
                <form method="POST" action="insert_matakuliah.php">
                    <div class="mb-3">
                        <label class="form-label">Kode Mata Kuliah</label>
                        <input type="text" name="kode_matakuliah" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" name="nama_matakuliah" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah SKS</label>
                        <input type="number" name="sks" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="">- Pilih Jenis -</option>
                            <option value="TEORI">TEORI</option>
                            <option value="PRAKTIKUM">PRAKTIKUM</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>