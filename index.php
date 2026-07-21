<?php
require_once 'koneksi.php';

// Ambil semua data surat jalan
$sql = "SELECT * FROM surat_jalan ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Surat Barang Keluar  - PT Terex</title>
    <!-- FontAwesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }
        .header h2 {
            margin: 0;
            color: #333;
        }
        
        /* Alert Status */
        .alert {
            padding: 12px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        /* Tabel Data */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px 12px;
            border: 1px solid #dee2e6;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #fdfdfd;
        }
        tr:hover {
            background-color: #f1f3f5;
        }

        /* Tombol Aksi */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn:hover {
            opacity: 0.85;
        }
        .btn-add { background-color: #198754; font-size: 14px; padding: 9px 15px; }
        .btn-edit { background-color: #ffc107; color: #000; }
        .btn-print { background-color: #0d6efd; }
        .btn-delete { background-color: #dc3545; }
        
        .action-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="container">
    
    <?php if (isset($_GET['status']) && $_GET['status'] == 'success_edit'): ?>
        <div class="alert">
            <i class="fa-solid fa-circle-check"></i> Data Surat Jalan berhasil diperbarui!
        </div>
    <?php endif; ?>

    <div class="header">
        <h2><i class="fa-solid fa-file-invoice"></i> Daftar Surat Barang Keluar</h2>
        <!-- Sesuaikan href berikut ke halaman tambah surat jalan Anda -->
        <a href="tambah.php" class="btn btn-add">
            <i class="fa-solid fa-plus"></i> Tambah Surat Jalan
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 18%;">No Surat Jalan</th>
                <th style="width: 12%;">Tanggal</th>
                <th>Penerima</th>
                <th>Supervisor (SPV)</th>
                <th style="width: 25%; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['no_surat']) ?></strong></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_penerima']) ?></td>
                        <td><?= htmlspecialchars($row['nama_spv']) ?></td>
                        <td style="text-align: center;">
                            <div class="action-group">
                                <!-- Tombol Edit -->
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit" title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                
                                <!-- Tombol Cetak -->
                                <a href="cetak.php?id=<?= $row['id'] ?>" class="btn btn-print" target="_blank" title="Cetak Surat Jalan">
                                    <i class="fa-solid fa-print"></i> Cetak
                                </a>

                                <!-- Tombol Hapus (Opsional) -->
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus surat jalan ini?');" title="Hapus Data">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px; color: #777;">
                        Belum ada data surat barang keluar. Klik tombol <strong>Tambah Surat Barang Keluar</strong> di atas untuk membuat baru.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>