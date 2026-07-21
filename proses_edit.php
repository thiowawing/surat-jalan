<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $no_surat = trim($_POST['no_surat']);
    $tanggal = $_POST['tanggal'];
    $nama_penerima = trim($_POST['nama_penerima']);
    $nama_spv = trim($_POST['nama_spv']);
    $alamat_penerima = trim($_POST['alamat_penerima']);

    if ($id <= 0 || empty($no_surat) || empty($tanggal)) {
        die("Data tidak lengkap.");
    }

    // Begin Transaction
    $conn->begin_transaction();

    try {
        // 1. Update data utama surat jalan
        $stmt = $conn->prepare("UPDATE surat_jalan SET no_surat = ?, tanggal = ?, nama_penerima = ?, nama_spv = ?, alamat_penerima = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $no_surat, $tanggal, $nama_penerima, $nama_spv, $alamat_penerima, $id);
        $stmt->execute();

        // 2. Hapus item lama, lalu masukkan ulang item yang baru
        $stmt_del = $conn->prepare("DELETE FROM item_surat_jalan WHERE surat_jalan_id = ?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();

        // 3. Insert ulang daftar barang yang diedit
        $kode_barang = $_POST['kode_barang'];
        $serial_number = $_POST['serial_number'];
        $nama_barang = $_POST['nama_barang'];
        $jumlah = $_POST['jumlah'];
        $satuan = $_POST['satuan'];
        $keterangan = $_POST['keterangan'];

        $stmt_item = $conn->prepare("INSERT INTO item_surat_jalan (surat_jalan_id, kode_barang, serial_number, nama_barang, jumlah, satuan, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?)");

        for ($i = 0; $i < count($nama_barang); $i++) {
            if (!empty(trim($nama_barang[$i]))) {
                $stmt_item->bind_param(
                    "isssiss",
                    $id,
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

        // Commit jika semua query sukses
        $conn->commit();
        header("Location: index.php?status=success_edit");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Gagal memperbarui data: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}