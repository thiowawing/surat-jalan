<?php
require_once 'koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("ID Surat Jalan tidak valid.");
}

// 1. Ambil data utama Surat Jalan
$sql_surat = "SELECT * FROM surat_jalan WHERE id = ?";
$stmt = $conn->prepare($sql_surat);
$stmt->bind_param("i", $id);
$stmt->execute();
$surat = $stmt->get_result()->fetch_assoc();

if (!$surat) {
    die("Data Surat Jalan tidak ditemukan.");
}

// 2. Ambil data item/barang berdasarkan ID Surat Jalan
$sql_items = "SELECT * FROM item_surat_jalan WHERE surat_jalan_id = ?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $id);
$stmt_items->execute();
$items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan - <?= htmlspecialchars($surat['no_surat']) ?></title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .page {
            width: 210mm; /* Ukuran Standar A4 */
            min-height: 297mm;
            padding: 15mm;
            margin: auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            position: relative;
        }

        /* --- Kop Surat --- */
        .kop-surat {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .company-name {
            font-size: 20pt;
            font-weight: bold;
            color: #000;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .company-address {
            font-size: 9pt;
            color: #333;
            margin-top: 5px;
            line-height: 1.4;
            max-width: 420px;
        }
        .doc-title {
            text-align: right;
        }
        .doc-title h2 {
            margin: 0;
            font-size: 16pt;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
        }
        .doc-title .no-surat {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 5px;
            color: #444;
        }

        /* --- Meta Info --- */
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 10pt;
        }
        .meta-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        /* --- Tabel Barang --- */
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table-items th, .table-items td {
            border: 1px solid #000;
            padding: 8px 10px;
            font-size: 10pt;
        }
        .table-items th {
            background-color: #f2f2f2;
            text-transform: uppercase;
            font-size: 9pt;
        }

        /* --- Area Tanda Tangan (4 Kolom) --- */
        .signature-container {
            width: 100%;
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 23%;
            text-align: center;
            font-size: 9.5pt;
        }
        .signature-space {
            height: 65px;
        }
        .signature-name {
            font-weight: bold;
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 85%;
            padding-bottom: 2px;
        }
        .signature-title {
            font-size: 8pt;
            color: #555;
            margin-top: 3px;
        }

        /* --- Tombol Aksi --- */
        .action-buttons {
            max-width: 210mm;
            margin: 0 auto 15px auto;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn-action {
            padding: 10px 18px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print { background-color: #0d6efd; }
        .btn-back { background-color: #6c757d; }
        .btn-action:hover { opacity: 0.9; }

        /* --- CSS Khusus Cetak/PDF --- */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .page {
                box-shadow: none;
                margin: 0;
                width: 100%;
                padding: 0;
            }
            .action-buttons {
                display: none !important;
            }
            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <div class="action-buttons">
        <a href="index.php" class="btn-action btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn-action btn-print">🖨️ Cetak / Simpan PDF</button>
    </div>

    <div class="page">
        
        <!-- Header Kop Surat -->
        <div class="kop-surat">
            <div>
                <h1 class="company-name">PT Terex</h1>
                <div class="company-address">
                    Jl. Arjuna Raya No.42A, RT.001/RW.04, Jatiasih,<br>
                    Kec. Jatiasih, Kota Bekasi, Jawa Barat 17423<br>
                    Telp: (021) 39524114 | Email: info@terex.id
                </div>
            </div>
            <div class="doc-title">
                <h2>Surat Barang Keluar</h2>
                <div class="no-surat">NO: <?= htmlspecialchars($surat['no_surat']) ?></div>
            </div>
        </div>

        <!-- Informasi Pengiriman -->
        <table class="meta-table">
            <tr>
                <td style="width: 15%;"><strong>Tanggal</strong></td>
                <td style="width: 35%;">: <?= date('d F Y', strtotime($surat['tanggal'])) ?></td>
                <td style="width: 15%;"><strong>Penerima</strong></td>
                <td style="width: 35%;">: <?= htmlspecialchars($surat['nama_penerima']) ?></td>
            </tr>
            <tr>
                <td><strong>Supervisor</strong></td>
                <td>: <?= htmlspecialchars($surat['nama_spv']) ?></td>
                <td><strong>Alamat Kirim</strong></td>
                <td>: <?= isset($surat['alamat_penerima']) ? htmlspecialchars($surat['alamat_penerima']) : '-' ?></td>
            </tr>
        </table>

        <!-- Tabel Barang (Termasuk Serial Number) -->
        <table class="table-items">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">No</th>
                    <th style="width: 15%;">Kode</th>
                    <th style="width: 20%;">Serial Number (S/N)</th>
                    <th>Nama / Deskripsi Barang</th>
                    <th style="width: 8%; text-align: center;">Qty</th>
                    <th style="width: 10%; text-align: center;">Satuan</th>
                    <th style="width: 15%;">Ket</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items && $items->num_rows > 0): ?>
                    <?php $no = 1; while ($item = $items->fetch_assoc()): ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($item['kode_barang'] ?? '-') ?></td>
                            <td style="font-family: monospace; font-weight: bold;"><?= htmlspecialchars($item['serial_number'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                            <td style="text-align: center;"><?= $item['jumlah'] ?></td>
                            <td style="text-align: center;"><?= htmlspecialchars($item['satuan'] ?? 'Pcs') ?></td>
                            <td><?= htmlspecialchars($item['keterangan'] ?? '-') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 15px;">Tidak ada detail barang pada surat jalan ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="font-size: 9pt; font-style: italic; margin-bottom: 20px;">
            * Harap periksa barang saat diterima.
        </div>

        <!-- Area Tanda Tangan (Penerima, Staff Logistik, SPV, Manager Logistik) -->
        <div class="signature-container">
            <div class="signature-box">
                Diterima Oleh,
                <div class="signature-space"></div>
                <div class="signature-name">( <?= htmlspecialchars($surat['nama_penerima']) ?> )</div>
                <div class="signature-title">Penerima</div>
            </div>
            <div class="signature-box">
                Dibuat Oleh,
                <div class="signature-space"></div>
                <div class="signature-name">( ............................ )</div>
                <div class="signature-title">Staff Logistik</div>
            </div>
            <div class="signature-box">
                Diperiksa Oleh,
                <div class="signature-space"></div>
                <div class="signature-name">( <?= htmlspecialchars($surat['nama_spv']) ?> )</div>
                <div class="signature-title">Supervisor / SPV</div>
            </div>
            <div class="signature-box">
                Disetujui Oleh,
                <div class="signature-space"></div>
                <div class="signature-name">( Fariz Asad )</div>
                <div class="signature-title">Manager Logistik</div>
            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>