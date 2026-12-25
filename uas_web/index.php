<?php
include 'koneksi.php';

// PROSES SIMPAN (CREATE) & UPDATE
if (isset($_POST['simpan'])) {
    $id_dosen            = $_POST['id_dosen'];
    $nidn                = mysqli_real_escape_string($conn, $_POST['nidn']);
    $nama_dosen          = mysqli_real_escape_string($conn, $_POST['nama_dosen']);
    $jenis_kelamin       = $_POST['jenis_kelamin'];
    $pendidikan_terakhir = $_POST['pendidikan_terakhir'];
    $bidang_keahlian     = mysqli_real_escape_string($conn, $_POST['bidang_keahlian']);
    $no_hp               = mysqli_real_escape_string($conn, $_POST['no_hp']);

    if ($id_dosen == "") {
        // Tambah Baru
        $query = "INSERT INTO dosen (nidn, nama_dosen, jenis_kelamin, pendidikan_terakhir, bidang_keahlian, no_hp) 
                  VALUES ('$nidn', '$nama_dosen', '$jenis_kelamin', '$pendidikan_terakhir', '$bidang_keahlian', '$no_hp')";
    } else {
        // Update Data
        $query = "UPDATE dosen SET 
                  nidn='$nidn', nama_dosen='$nama_dosen', jenis_kelamin='$jenis_kelamin', 
                  pendidikan_terakhir='$pendidikan_terakhir', bidang_keahlian='$bidang_keahlian', no_hp='$no_hp' 
                  WHERE id_dosen='$id_dosen'";
    }

    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// PROSES HAPUS (DELETE)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM dosen WHERE id_dosen='$id'");
    header("Location: index.php");
    exit;
}

// AMBIL DATA UNTUK FORM EDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM dosen WHERE id_dosen='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Tabel Dosen - UAS Web</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="brand">Sistem Akademik UAS</div>
    <div>
        <a href="index.php" class="active">1. Data Dosen (7 Field)</a>
        <a href="mahasiswa.php">2. Data Mahasiswa (7 Field)</a>
    </div>
</nav>

<div class="container">
    <!-- FORM INPUT / EDIT -->
    <div class="card">
        <h2><?= $edit_data ? 'Edit Data Dosen' : 'Tambah Data Dosen'; ?></h2>
        <form method="POST" action="">
            <input type="hidden" name="id_dosen" value="<?= $edit_data['id_dosen'] ?? ''; ?>">
            
            <div class="form-grid">
                <div class="form-group">
                    <label>NIDN</label>
                    <input type="text" name="nidn" required value="<?= $edit_data['nidn'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Nama Dosen</label>
                    <input type="text" name="nama_dosen" required value="<?= $edit_data['nama_dosen'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($edit_data['jenis_kelamin'] ?? '') == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir" required>
                        <option value="S2" <?= ($edit_data['pendidikan_terakhir'] ?? '') == 'S2' ? 'selected' : ''; ?>>S2</option>
                        <option value="S3" <?= ($edit_data['pendidikan_terakhir'] ?? '') == 'S3' ? 'selected' : ''; ?>>S3</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" required value="<?= $edit_data['bidang_keahlian'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" required value="<?= $edit_data['no_hp'] ?? ''; ?>">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <?= $edit_data ? 'Update Data' : 'Simpan Data'; ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="card">
        <h2>Daftar Dosen</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Jenis Kelamin</th>
                        <th>Pendidikan</th>
                        <th>Bidang Keahlian</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM dosen ORDER BY id_dosen DESC");
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $row['id_dosen']; ?></td>
                        <td><?= $row['nidn']; ?></td>
                        <td><?= $row['nama_dosen']; ?></td>
                        <td><?= $row['jenis_kelamin']; ?></td>
                        <td><?= $row['pendidikan_terakhir']; ?></td>
                        <td><?= $row['bidang_keahlian']; ?></td>
                        <td><?= $row['no_hp']; ?></td>
                        <td>
                            <a href="index.php?edit=<?= $row['id_dosen']; ?>" class="btn btn-edit">Edit</a>
                            <a href="index.php?hapus=<?= $row['id_dosen']; ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus data dosen ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>