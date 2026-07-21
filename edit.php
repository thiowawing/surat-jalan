<?php
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// 1. Ambil data utama Surat Jalan
$stmt = $conn->prepare("SELECT * FROM surat_jalan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$surat = $stmt->get_result()->fetch_assoc();

if (!$surat) {
    die("Data Surat Jalan tidak ditemukan.");
}

// 2. Ambil item/barang terkait
$stmt_items = $conn->prepare("SELECT * FROM item_surat_jalan WHERE surat_jalan_id = ?");
$stmt_items->bind_param("i", $id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Jalan - <?= htmlspecialchars($surat['no_surat']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f8f9fa; color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; font-size: 13px; }
        input[type="text"], input[type="date"], textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; font-size: 13px; }
        th { background: #f0f0f0; }
        .btn { padding: 8px 16px; border-radius: 4px; border: none; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn-primary { background: #0d6efd; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; padding: 4px 8px; border-radius: 3px; }
        .btn:hover { opacity: 0.9; }
        .actions { margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Edit Surat Jalan</h2>
        <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
    </div>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $surat['id'] ?>">

        <div class="form-row">
            <div class="form-group">
                <label>No Surat Jalan</label>
                <input type="text" name="no_surat" value="<?= htmlspecialchars($surat['no_surat']) ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= $surat['tanggal'] ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" value="<?= htmlspecialchars($surat['nama_penerima']) ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Supervisor (SPV)</label>
                <input type="text" name="nama_spv" value="<?= htmlspecialchars($surat['nama_spv']) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat Penerima / Tujuan Kirim</label>
            <textarea name="alamat_penerima" rows="2"><?= htmlspecialchars($surat['alamat_penerima'] ?? '') ?></textarea>
        </div>

        <h3 style="margin-top: 25px; border-bottom: 1px solid #ccc; padding-bottom: 8px;">Daftar Barang</h3>
        
        <table id="tableItem">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode</th>
                    <th style="width: 20%;">Serial Number (S/N)</th>
                    <th>Nama Barang</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 10%;">Satuan</th>
                    <th style="width: 15%;">Ket</th>
                    <th style="width: 5%;">Aksi</th>
                </tr>
            </thead>
            <tbody id="itemContainer">
                <?php if ($items && $items->num_rows > 0): ?>
                    <?php while ($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td><input type="text" name="kode_barang[]" value="<?= htmlspecialchars($item['kode_barang'] ?? '') ?>"></td>
                            <td><input type="text" name="serial_number[]" value="<?= htmlspecialchars($item['serial_number'] ?? '') ?>"></td>
                            <td><input type="text" name="nama_barang[]" value="<?= htmlspecialchars($item['nama_barang']) ?>" required></td>
                            <td><input type="number" name="jumlah[]" value="<?= $item['jumlah'] ?>" min="1" required></td>
                            <td><input type="text" name="satuan[]" value="<?= htmlspecialchars($item['satuan'] ?? 'Pcs') ?>"></td>
                            <td><input type="text" name="keterangan[]" value="<?= htmlspecialchars($item['keterangan'] ?? '') ?>"></td>
                            <td style="text-align: center;">
                                <button type="button" class="btn btn-danger" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <button type="button" class="btn btn-secondary" style="margin-top: 10px;" onclick="tambahBaris()">
            <i class="fa-solid fa-plus"></i> Tambah Barang
        </button>

        <div class="actions">
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
function tambahBaris() {
    const container = document.getElementById('itemContainer');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="kode_barang[]"></td>
        <td><input type="text" name="serial_number[]"></td>
        <td><input type="text" name="nama_barang[]" required></td>
        <td><input type="number" name="jumlah[]" value="1" min="1" required></td>
        <td><input type="text" name="satuan[]" value="Pcs"></td>
        <td><input type="text" name="keterangan[]"></td>
        <td style="text-align: center;">
            <button type="button" class="btn btn-danger" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
        </td>
    `;
    container.appendChild(tr);
}

function hapusBaris(btn) {
    const row = btn.parentElement.parentElement;
    if (document.querySelectorAll('#itemContainer tr').length > 1) {
        row.remove();
    } else {
        alert('Minimal harus ada 1 barang dalam surat jalan.');
    }
}
</script>

</body>
</html>