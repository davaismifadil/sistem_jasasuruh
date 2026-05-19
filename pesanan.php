<?php
include 'koneksi.php';

$pesan = "";
$pesan_type = "success";

// ============ TAMBAH DATA ============
if (isset($_POST['tambah'])) {
    $pelanggan_id  = (int)$_POST['pelanggan_id'];
    $layanan_id    = (int)$_POST['layanan_id'];
    $qty           = (int)$_POST['qty'];
    $tanggal       = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $alamat_tujuan = mysqli_real_escape_string($koneksi, $_POST['alamat_tujuan']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);
    $catatan       = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    if ($pelanggan_id == 0 || $layanan_id == 0 || $tanggal == "") {
        $pesan = "Pelanggan, Layanan, dan Tanggal wajib dipilih!";
        $pesan_type = "error";
    } else {
        $res_harga = mysqli_query($koneksi, "SELECT harga FROM layanan WHERE id=$layanan_id");
        $row_harga = mysqli_fetch_assoc($res_harga);
        $total = $row_harga['harga'] * $qty;

        $sql = "INSERT INTO pesanan (pelanggan_id, layanan_id, qty, tanggal, alamat_tujuan, status, catatan, total)
                VALUES ($pelanggan_id, $layanan_id, $qty, '$tanggal', '$alamat_tujuan', '$status', '$catatan', $total)";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Transaksi pesanan berhasil ditambahkan.";
        } else {
            $pesan = "Gagal menambah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ UBAH DATA ============
if (isset($_POST['ubah'])) {
    $id            = (int)$_POST['id'];
    $pelanggan_id  = (int)$_POST['pelanggan_id'];
    $layanan_id    = (int)$_POST['layanan_id'];
    $qty           = (int)$_POST['qty'];
    $tanggal       = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $alamat_tujuan = mysqli_real_escape_string($koneksi, $_POST['alamat_tujuan']);
    $status        = mysqli_real_escape_string($koneksi, $_POST['status']);
    $catatan       = mysqli_real_escape_string($koneksi, $_POST['catatan']);

    if ($pelanggan_id == 0 || $layanan_id == 0 || $tanggal == "") {
        $pesan = "Pelanggan, Layanan, dan Tanggal wajib dipilih!";
        $pesan_type = "error";
    } else {
        $res_harga = mysqli_query($koneksi, "SELECT harga FROM layanan WHERE id=$layanan_id");
        $row_harga = mysqli_fetch_assoc($res_harga);
        $total = $row_harga['harga'] * $qty;

        $sql = "UPDATE pesanan SET
                    pelanggan_id=$pelanggan_id,
                    layanan_id=$layanan_id,
                    qty=$qty,
                    tanggal='$tanggal',
                    alamat_tujuan='$alamat_tujuan',
                    status='$status',
                    catatan='$catatan',
                    total=$total
                WHERE id=$id";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "✓ Transaksi pesanan berhasil diubah.";
        } else {
            $pesan = "Gagal mengubah data: " . mysqli_error($koneksi);
            $pesan_type = "error";
        }
    }
}

// ============ HAPUS DATA ============
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if (mysqli_query($koneksi, "DELETE FROM pesanan WHERE id=$id")) {
        $pesan = "✓ Transaksi pesanan berhasil dihapus.";
    } else {
        $pesan = "Gagal menghapus data.";
        $pesan_type = "error";
    }
}

// ============ CEK MODE EDIT ============
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

// ============ DROPDOWN ============
$list_pelanggan = mysqli_query($koneksi, "SELECT id, nama, hp FROM pelanggan ORDER BY nama ASC");
$list_layanan   = mysqli_query($koneksi, "SELECT id, nama, harga FROM layanan ORDER BY nama ASC");

$arr_layanan = [];
$res_lay_temp = mysqli_query($koneksi, "SELECT id, harga FROM layanan");
while ($r = mysqli_fetch_assoc($res_lay_temp)) {
    $arr_layanan[$r['id']] = $r['harga'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Pesanan - SIJASU</title>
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
        <a href="layanan.php" class="nav-link">Layanan</a>
        <a href="pesanan.php" class="nav-link active">Pesanan</a>
    </div>
</nav>

<div class="page-wrap">

    <div class="page-header">
        <div class="page-breadcrumb">
            <a href="index.php">SIJASU</a> / Pesanan
        </div>
        <h1 class="page-title">Transaksi <span>Pesanan</span></h1>
    </div>

    <?php if ($pesan != ""): ?>
    <div class="alert alert-<?= $pesan_type ?>">
        <?= htmlspecialchars($pesan) ?>
    </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="section">
        <div class="section-title">
            <?= $edit_data ? "Edit Transaksi" : "Tambah Pesanan Baru" ?>
        </div>
        <form method="POST" action="pesanan.php">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Pelanggan *</label>
                    <select name="pelanggan_id" class="form-control" required>
                        <option value="">— Pilih Pelanggan —</option>
                        <?php while ($p = mysqli_fetch_assoc($list_pelanggan)): ?>
                        <option value="<?= $p['id'] ?>" <?= ($edit_data && $edit_data['pelanggan_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nama']) ?> (<?= $p['hp'] ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Layanan Jasa *</label>
                    <select name="layanan_id" id="layananSelect" class="form-control" required onchange="hitungTotal()">
                        <option value="">— Pilih Layanan —</option>
                        <?php while ($l = mysqli_fetch_assoc($list_layanan)): ?>
                        <option value="<?= $l['id'] ?>" data-harga="<?= $l['harga'] ?>"
                            <?= ($edit_data && $edit_data['layanan_id'] == $l['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($l['nama']) ?> — Rp <?= number_format($l['harga'], 0, ',', '.') ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah (Qty)</label>
                    <input type="number" name="qty" id="qtyInput" class="form-control" min="1"
                        value="<?= $edit_data ? $edit_data['qty'] : 1 ?>"
                        required onchange="hitungTotal()">
                </div>
                <div class="form-group">
                    <label class="form-label">Total Biaya</label>
                    <input type="text" id="totalTampil" class="form-control" readonly
                        value="Rp <?= $edit_data ? number_format($edit_data['total'], 0, ',', '.') : '0' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Pesanan *</label>
                    <input type="date" name="tanggal" class="form-control" required
                        value="<?= $edit_data ? $edit_data['tanggal'] : date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <?php foreach (['Menunggu','Diproses','Selesai','Dibatalkan'] as $st): ?>
                        <option value="<?= $st ?>" <?= ($edit_data && $edit_data['status'] == $st) ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Tujuan</label>
                    <input type="text" name="alamat_tujuan" class="form-control"
                        value="<?= $edit_data ? htmlspecialchars($edit_data['alamat_tujuan']) : '' ?>"
                        placeholder="Alamat tujuan pengiriman">
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control"
                        placeholder="Catatan tambahan (opsional)"><?= $edit_data ? htmlspecialchars($edit_data['catatan']) : '' ?></textarea>
                </div>
            </div>

            <div class="btn-row">
                <?php if ($edit_data): ?>
                    <button type="submit" name="ubah" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="pesanan.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah Pesanan</button>
                    <button type="reset" class="btn btn-secondary" onclick="document.getElementById('totalTampil').value='Rp 0'">Reset</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABEL DATA -->
    <div class="table-wrap">
        <div class="table-header">
            <div class="table-title">Daftar Transaksi</div>
            <?php
            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM pesanan"));
            ?>
            <div class="table-count"><?= $count ?> transaksi</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_pesanan = "SELECT p.id, pl.nama AS nama_pelanggan, pl.hp,
                                       l.nama AS nama_layanan,
                                       p.qty, p.tanggal, p.status, p.total,
                                       p.alamat_tujuan, p.catatan
                                FROM pesanan p
                                JOIN pelanggan pl ON p.pelanggan_id = pl.id
                                JOIN layanan l ON p.layanan_id = l.id
                                ORDER BY p.id ASC";
                $query  = mysqli_query($koneksi, $sql_pesanan);
                $no     = 1;
                $jumlah = 0;
                $grand_total = 0;

                while ($row = mysqli_fetch_assoc($query)):
                    $jumlah++;
                    $grand_total += $row['total'];
                    $status_lc = strtolower(str_replace(' ', '', $row['status']));
                ?>
                <tr>
                    <td class="td-mono" style="color:var(--text-muted)"><?= $no++ ?></td>
                    <td>
                        <div class="td-name"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                        <div class="td-sub"><?= htmlspecialchars($row['hp']) ?></div>
                    </td>
                    <td style="font-size:0.82rem"><?= htmlspecialchars($row['nama_layanan']) ?></td>
                    <td class="td-mono" style="font-size:0.78rem"><?= $row['tanggal'] ?></td>
                    <td class="td-mono" style="text-align:center"><?= $row['qty'] ?>x</td>
                    <td class="td-price">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>
                        <span class="badge badge-<?= $status_lc ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="td-actions">
                            <a href="pesanan.php?edit=<?= $row['id'] ?>" class="btn-sm btn-sm-edit">Edit</a>
                            <a href="pesanan.php?hapus=<?= $row['id'] ?>" class="btn-sm btn-sm-del"
                               onclick="return confirm('Yakin hapus pesanan ini?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($jumlah == 0): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon">📦</div>
                            <div>Belum ada data transaksi</div>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class="table-footer">
            <span><?= $jumlah ?> transaksi tercatat</span>
            <?php if ($jumlah > 0): ?>
            <span>Grand Total: <span class="total-amount">Rp <?= number_format($grand_total, 0, ',', '.') ?></span></span>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
var hargaLayanan = <?= json_encode($arr_layanan) ?>;

function hitungTotal() {
    var sel = document.getElementById('layananSelect');
    var layananId = sel.value;
    var qty = parseInt(document.getElementById('qtyInput').value) || 1;
    var harga = hargaLayanan[layananId] || 0;
    var total = harga * qty;
    document.getElementById('totalTampil').value = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

</body>
</html>
