<?php
require_once 'koneksi.php';

// --- LOGIKA GENERATE NOMOR SURAT BKB OTOMATIS ---
$bulan_romawi = array(1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII');
$bulan_sekarang = date('n');
$tahun_sekarang = date('Y');

// Prefix format: BKB/Tahun/Bulan/
$prefix = "BKB/" . $tahun_sekarang . "/" . sprintf("%02d", $bulan_sekarang) . "/";

// Cari nomor urut terakhir pada bulan/tahun ini
$sql_last = "SELECT no_surat FROM surat_jalan WHERE no_surat LIKE '$prefix%' ORDER BY id DESC LIMIT 1";
$result_last = $conn->query($sql_last);

if ($result_last && $result_last->num_rows > 0) {
    $row_last = $result_last->fetch_assoc();
    // Ambil 4 digit angka terakhir dari no_surat
    $last_number = intval(substr($row_last['no_surat'], -4));
    $next_number = $last_number + 1;
} else {
    // Jika belum ada surat pada bulan ini, mulai dari 1
    $next_number = 1;
}

// Gabungkan menjadi nomor BKB baru, misal: BKB/2026/07/0001
$no_bkb_otomatis = $prefix . sprintf("%04d", $next_number);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Barang Keluar (BKB)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f6f9; color: #333; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e9ecef; padding-bottom: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; font-size: 13px; }
        input[type="text"], input[type="date"], textarea, input[type="number"] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[readonly] { background-color: #e9ecef; cursor: not-allowed; font-weight: bold; color: #0d6efd; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; font-size: 13px; }
        th { background: #f8f9fa; }
        .btn { padding: 9px 16px; border-radius: 4px; border: none; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        .btn-primary { background: #198754; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-danger { background: #dc3545; color: white; padding: 4px 8px; border-radius: 3px; }
        .actions { margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2><i class="fa-solid fa-boxes-packing"></i> Buat Surat Barang Keluar (BKB)</h2>
        <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="proses_tambah.php" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>No. Surat BKB (Otomatis)</label>
                <!-- Dibuat readonly agar nomor ter-generate otomatis -->
                <input type="text" name="no_surat" value="<?= $no_bkb_otomatis ?>" readonly required>
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" placeholder="Masukkan nama penerima" required>
            </div>
            <div class="form-group">
                <label>Nama Supervisor (SPV)</label>
                <input type="text" name="nama_spv" placeholder="Masukkan nama SPV" required>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat Kirim / Tujuan</label>
            <textarea name="alamat_penerima" rows="2" placeholder="Masukkan alamat pengiriman..."></textarea>
        </div>

        <h3 style="margin-top: 25px; border-bottom: 1px solid #ccc; padding-bottom: 8px;">Daftar Barang Keluar</h3>
        
        <table id="tableItem">
            <thead>
                <tr>
                    <th style="width: 15%;">Kode</th>
                    <th style="width: 20%;">Serial Number (S/N)</th>
                    <th>Nama / Deskripsi Barang</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 10%;">Satuan</th>
                    <th style="width: 15%;">Ket</th>
                    <th style="width: 5%;">Aksi</th>
                </tr>
            </thead>
            <tbody id="itemContainer">
                <tr>
                    <td><input type="text" name="kode_barang[]"></td>
                    <td><input type="text" name="serial_number[]"></td>
                    <td><input type="text" name="nama_barang[]" required></td>
                    <td><input type="number" name="jumlah[]" value="1" min="1" required></td>
                    <td><input type="text" name="satuan[]" value="Pcs"></td>
                    <td><input type="text" name="keterangan[]"></td>
                    <td style="text-align: center;">
                        <button type="button" class="btn btn-danger" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="button" class="btn btn-secondary" style="margin-top: 10px;" onclick="tambahBaris()">
            <i class="fa-solid fa-plus"></i> Tambah Barang
        </button>

        <div class="actions">
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Surat BKB</button>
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
        alert('Minimal harus ada 1 barang dalam surat.');
    }
}
</script>

</body>
</html>