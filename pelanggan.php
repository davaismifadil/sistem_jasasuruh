<?php
include 'koneksi.php';

$pesan = "";
$pesan_type = "success";

// ============ TAMBAH DATA ============
if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $hp    = mysqli_real_escape_string($koneksi, $_POST['hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jk    = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);

    if ($nama == "" || $hp == "" || $alamat == "") {
        $pesan = "Nama, No. HP, dan Alamat wajib diisi!";
        $pesan_type = "error";
    } else {
        $sql = "INSERT INTO pelanggan (nama, hp, alamat, jenis_kelamin) VALUES ('$nama','$hp','$alamat','$jk')";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Data pelanggan berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ UBAH DATA ============
if (isset($_POST['ubah'])) {
    $id    = (int)$_POST['id'];
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $hp    = mysqli_real_escape_string($koneksi, $_POST['hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jk    = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);

    if ($nama == "" || $hp == "" || $alamat == "") {
        $pesan = "Nama, No. HP, dan Alamat wajib diisi!";
        $pesan_type = "error";
    } else {
        $sql = "UPDATE pelanggan SET nama='$nama', hp='$hp', alamat='$alamat', jenis_kelamin='$jk' WHERE id=$id";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Data pelanggan berhasil diubah.";
        } else {
            $pesan = "Gagal mengubah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ HAPUS DATA ============
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $sql = "DELETE FROM pelanggan WHERE id=$id";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "✓ Data pelanggan berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus data.";
        $pesan_type = "error";
    }
}

// ============ CEK MODE EDIT ============
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Pelanggan - SIJASU</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="noise"></div>

<nav class="navbar">
    <a href="index.php" class="nav-brand">
        <span class="brand-dot"></span>
        SIJASU
    </a>
    <div class="nav-links">
        <a href="pelanggan.php" class="nav-link active">Pelanggan</a>
        <a href="layanan.php" class="nav-link">Layanan</a>
        <a href="pesanan.php" class="nav-link">Pesanan</a>
    </div>
</nav>

<div class="page-wrap">

    <div class="page-header">
        <div class="page-breadcrumb">
            <a href="index.php">SIJASU</a> / Pelanggan
        </div>
        <h1 class="page-title">Master <span>Pelanggan</span></h1>
    </div>

    <?php if ($pesan != ""): ?>
    <div class="alert alert-<?= $pesan_type ?>">
        <?= htmlspecialchars($pesan) ?>
    </div>
    <?php endif; ?>

    <!-- FORM TAMBAH / UBAH -->
    <div class="section">
        <div class="section-title">
            <?= $edit_data ? "Edit Data Pelanggan" : "Tambah Pelanggan Baru" ?>
        </div>
        <form method="POST" action="pelanggan.php">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Pelanggan *</label>
                    <input type="text" name="nama" class="form-control"
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>"
                        placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP *</label>
                    <input type="text" name="hp" class="form-control"
                        value="<?= $edit_data ? htmlspecialchars($edit_data['hp']) : '' ?>"
                        placeholder="08xx-xxxx-xxxx" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="Laki-laki" <?= ($edit_data && $edit_data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan"  <?= ($edit_data && $edit_data['jenis_kelamin'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat *</label>
                    <textarea name="alamat" class="form-control" placeholder="Masukkan alamat lengkap" required><?= $edit_data ? htmlspecialchars($edit_data['alamat']) : '' ?></textarea>
                </div>
            </div>

            <div class="btn-row">
                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah Data</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="table-wrap">
        <div class="table-header">
            <div class="table-title">Daftar Pelanggan</div>
            <?php
            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pelanggan"));
            ?>
            <div class="table-count"><?= $count ?> total</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query  = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id ASC");
                $no     = 1;
                $jumlah = 0;
                while ($row = mysqli_fetch_assoc($query)):
                    $jumlah++;
                    $jk_class = strtolower($row['jenis_kelamin']) == 'laki-laki' ? 'laki' : 'perempuan';
                ?>
                <tr>
                    <td class="td-mono" style="color:var(--text-muted)"><?= $no++ ?></td>
                    <td>
                        <div class="td-name"><?= htmlspecialchars($row['nama']) ?></div>
                    </td>
                    <td class="td-mono"><?= htmlspecialchars($row['hp']) ?></td>
                    <td>
                        <span class="badge badge-<?= $jk_class ?>">
                            <?= $row['jenis_kelamin'] ?>
                        </span>
                    </td>
                    <td style="max-width:200px; font-size:0.78rem; color:var(--text-muted)"><?= htmlspecialchars($row['alamat']) ?></td>
                    <td>
                        <div class="td-actions">
                            <a href="pelanggan.php?edit=<?= $row['id'] ?>" class="btn-sm btn-sm-edit">Edit</a>
                            <a href="pelanggan.php?hapus=<?= $row['id'] ?>" class="btn-sm btn-sm-del"
                               onclick="return confirm('Yakin hapus data <?= htmlspecialchars($row['nama']) ?>?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($jumlah == 0): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">👥</div>
                            <div>Belum ada data pelanggan</div>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <span><?= $jumlah ?> pelanggan terdaftar</span>
        </div>
    </div>

</div>
</body>
</html>
