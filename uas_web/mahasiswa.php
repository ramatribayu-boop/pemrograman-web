<?php
include 'koneksi.php';

// PROSES SIMPAN (CREATE) & UPDATE
if (isset($_POST['simpan'])) {
    $id_mahasiswa   = $_POST['id_mahasiswa'];
    $nim            = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama_mahasiswa = mysqli_real_escape_string($conn, $_POST['nama_mahasiswa']);
    $jurusan        = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $angkatan       = $_POST['angkatan'];
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    $id_dosen       = $_POST['id_dosen'];

    if ($id_mahasiswa == "") {
        $query = "INSERT INTO mahasiswa (nim, nama_mahasiswa, jurusan, angkatan, alamat, id_dosen) 
                  VALUES ('$nim', '$nama_mahasiswa', '$jurusan', '$angkatan', '$alamat', '$id_dosen')";
    } else {
        $query = "UPDATE mahasiswa SET 
                  nim='$nim', nama_mahasiswa='$nama_mahasiswa', jurusan='$jurusan', 
                  angkatan='$angkatan', alamat='$alamat', id_dosen='$id_dosen' 
                  WHERE id_mahasiswa='$id_mahasiswa'";
    }

    mysqli_query($conn, $query);
    header("Location: mahasiswa.php");
    exit;
}

// PROSES HAPUS (DELETE)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id_mahasiswa='$id'");
    header("Location: mahasiswa.php");
    exit;
}

// AMBIL DATA UNTUK FORM EDIT
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id_mahasiswa='$id'");
    $edit_data = mysqli_fetch_assoc($res);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Tabel Mahasiswa - UAS Web</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="brand">Sistem Akademik UAS</div>
    <div>
        <a href="index.php">1. Data Dosen (7 Field)</a>
        <a href="mahasiswa.php" class="active">2. Data Mahasiswa (7 Field)</a>
    </div>
</nav>

<div class="container">
    <!-- FORM INPUT / EDIT -->
    <div class="card">
        <h2><?= $edit_data ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa'; ?></h2>
        <form method="POST" action="">
            <input type="hidden" name="id_mahasiswa" value="<?= $edit_data['id_mahasiswa'] ?? ''; ?>">
            
            <div class="form-grid">
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" required value="<?= $edit_data['nim'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa" required value="<?= $edit_data['nama_mahasiswa'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan" required value="<?= $edit_data['jurusan'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Angkatan (Tahun)</label>
                    <input type="number" name="angkatan" min="2000" max="2030" required value="<?= $edit_data['angkatan'] ?? '2025'; ?>">
                </div>
                <div class="form-group">
                    <label>Dosen Wali (Relasi Tabel 1)</label>
                    <select name="id_dosen" required>
                        <option value="">-- Pilih Dosen Wali --</option>
                        <?php
                        $dosen_q = mysqli_query($conn, "SELECT id_dosen, nama_dosen FROM dosen");
                        while ($d = mysqli_fetch_assoc($dosen_q)):
                            $selected = ($edit_data['id_dosen'] ?? '') == $d['id_dosen'] ? 'selected' : '';
                        ?>
                            <option value="<?= $d['id_dosen']; ?>" <?= $selected; ?>>
                                <?= $d['nama_dosen']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" required value="<?= $edit_data['alamat'] ?? ''; ?>">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" name="simpan" class="btn btn-primary">
                    <?= $edit_data ? 'Update Data' : 'Simpan Data'; ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABEL DATA (MENGGUNAKAN JOIN UNTUK MENAMPILKAN NAMA DOSEN) -->
    <div class="card">
        <h2>Daftar Mahasiswa</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Alamat</th>
                        <th>Dosen Wali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT mahasiswa.*, dosen.nama_dosen 
                            FROM mahasiswa 
                            JOIN dosen ON mahasiswa.id_dosen = dosen.id_dosen 
                            ORDER BY mahasiswa.id_mahasiswa DESC";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td><?= $row['id_mahasiswa']; ?></td>
                        <td><?= $row['nim']; ?></td>
                        <td><?= $row['nama_mahasiswa']; ?></td>
                        <td><?= $row['jurusan']; ?></td>
                        <td><?= $row['angkatan']; ?></td>
                        <td><?= $row['alamat']; ?></td>
                        <td><?= $row['nama_dosen']; ?></td>
                        <td>
                            <a href="mahasiswa.php?edit=<?= $row['id_mahasiswa']; ?>" class="btn btn-edit">Edit</a>
                            <a href="mahasiswa.php?hapus=<?= $row['id_mahasiswa']; ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus data mahasiswa ini?')">Hapus</a>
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