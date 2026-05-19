<?php
include 'koneksi.php';

$pesan = "";
$pesan_type = "success";

// ============ TAMBAH DATA ============
if (isset($_POST['tambah'])) {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kategori  = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga     = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    if ($nama == "" || $harga <= 0) {
        $pesan = "Nama Layanan dan Harga wajib diisi!";
        $pesan_type = "error";
    } else {
        $sql = "INSERT INTO layanan (nama, kategori, harga, deskripsi) VALUES ('$nama','$kategori',$harga,'$deskripsi')";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Data layanan berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ UBAH DATA ============
if (isset($_POST['ubah'])) {
    $id        = (int)$_POST['id'];
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kategori  = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga     = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    if ($nama == "" || $harga <= 0) {
        $pesan = "Nama Layanan dan Harga wajib diisi!";
        $pesan_type = "error";
    } else {
        $sql = "UPDATE layanan SET nama='$nama', kategori='$kategori', harga=$harga, deskripsi='$deskripsi' WHERE id=$id";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Data layanan berhasil diubah.";
        } else {
            $pesan = "Gagal mengubah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ HAPUS DATA ============
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $sql = "DELETE FROM layanan WHERE id=$id";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "✓ Data layanan berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus: Data layanan sedang digunakan di tabel pesanan.";
        $pesan_type = "error";
    }
}

// ============ CEK MODE EDIT ============
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM layanan WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

$kategori_list = ['Belanja', 'Antar Barang', 'Antar Jemput', 'Bersih-bersih', 'Antrian', 'Lainnya'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Layanan - SIJASU</title>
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
        <a href="pelanggan.php" class="nav-link">Pelanggan</a>
        <a href="layanan.php" class="nav-link active">Layanan</a>
        <a href="pesanan.php" class="nav-link">Pesanan</a>
    </div>
</nav>

<div class="page-wrap">

    <div class="page-header">
        <div class="page-breadcrumb">
            <a href="index.php">SIJASU</a> / Layanan
        </div>
        <h1 class="page-title">Master <span>Layanan</span></h1>
    </div>

    <?php if ($pesan != ""): ?>
    <div class="alert alert-<?= $pesan_type ?>">
        <?= htmlspecialchars($pesan) ?>
    </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="section">
        <div class="section-title">
            <?= $edit_data ? "Edit Data Layanan" : "Tambah Layanan Baru" ?>
        </div>
        <form method="POST" action="layanan.php">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Layanan *</label>
                    <input type="text" name="nama" class="form-control"
                        value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>"
                        placeholder="Contoh: Belanja Kebutuhan Dapur" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= $kat ?>" <?= ($edit_data && $edit_data['kategori'] == $kat) ? 'selected' : '' ?>>
                            <?= $kat ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-control" min="0"
                        value="<?= $edit_data ? $edit_data['harga'] : '' ?>"
                        placeholder="Contoh: 25000" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        placeholder="Deskripsi singkat layanan (opsional)"><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
                </div>
            </div>

            <div class="btn-row">
                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="layanan.php" class="btn btn-secondary">Batal</a>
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
            <div class="table-title">Daftar Layanan Jasa</div>
            <?php
            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM layanan"));
            ?>
            <div class="table-count"><?= $count ?> layanan</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query  = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id ASC");
                $no     = 1;
                $jumlah = 0;
                while ($row = mysqli_fetch_assoc($query)):
                    $jumlah++;
                ?>
                <tr>
                    <td class="td-mono" style="color:var(--text-muted)"><?= $no++ ?></td>
                    <td>
                        <div class="td-name"><?= htmlspecialchars($row['nama']) ?></div>
                    </td>
                    <td>
                        <span class="badge" style="color:#a78bfa; background:rgba(167,139,250,0.1); border:1px solid rgba(167,139,250,0.25)">
                            <?= $row['kategori'] ?>
                        </span>
                    </td>
                    <td class="td-price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td style="max-width:200px; font-size:0.78rem; color:var(--text-muted)"><?= $row['deskripsi'] ? htmlspecialchars($row['deskripsi']) : '—' ?></td>
                    <td>
                        <div class="td-actions">
                            <a href="layanan.php?edit=<?= $row['id'] ?>" class="btn-sm btn-sm-edit">Edit</a>
                            <a href="layanan.php?hapus=<?= $row['id'] ?>" class="btn-sm btn-sm-del"
                               onclick="return confirm('Yakin hapus layanan <?= htmlspecialchars($row['nama']) ?>?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($jumlah == 0): ?>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">⚡</div>
                            <div>Belum ada data layanan</div>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <span><?= $jumlah ?> layanan tersedia</span>
        </div>
    </div>

</div>
</body>
</html>
