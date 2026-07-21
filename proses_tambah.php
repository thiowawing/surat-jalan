<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_surat = trim($_POST['no_surat']);
    $tanggal = $_POST['tanggal'];
    $nama_penerima = trim($_POST['nama_penerima']);
    $nama_spv = trim($_POST['nama_spv']);
    $alamat_penerima = trim($_POST['alamat_penerima']);

    if (empty($no_surat) || empty($tanggal) || empty($nama_penerima)) {
        die("Data utama wajib diisi lengkap.");
    }

    // Gunakan Transaction untuk memastikan data terisi sempurna
    $conn->begin_transaction();

    try {
        // 1. Simpan ke tabel utama (surat_jalan / surat_bkb)
        $sql_surat = "INSERT INTO surat_jalan (no_surat, tanggal, nama_penerima, nama_spv, alamat_penerima) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql_surat);
        $stmt->bind_param("sssss", $no_surat, $tanggal, $nama_penerima, $nama_spv, $alamat_penerima);
        $stmt->execute();

        $surat_id = $conn->insert_id;

        // 2. Simpan item/barang ke tabel detail
        $kode_barang = $_POST['kode_barang'];
        $serial_number = $_POST['serial_number'];
        $nama_barang = $_POST['nama_barang'];
        $jumlah = $_POST['jumlah'];
        $satuan = $_POST['satuan'];
        $keterangan = $_POST['keterangan'];

        $sql_item = "INSERT INTO item_surat_jalan (surat_jalan_id, kode_barang, serial_number, nama_barang, jumlah, satuan, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_item = $conn->prepare($sql_item);

        for ($i = 0; $i < count($nama_barang); $i++) {
            if (!empty(trim($nama_barang[$i]))) {
                $stmt_item->bind_param(
                    "isssiss",
                    $surat_id,
                    $kode_barang[$i],
                    $serial_number[$i],
                    $nama_barang[$i],
                    $jumlah[$i],
                    $satuan[$i],
                    $keterangan[$i]
                );
                $stmt_item->execute();
            }
        }

        // Commit jika semua query berhasil
        $conn->commit();
        header("Location: index.php?status=success_add");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Gagal menyimpan surat BKB: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}