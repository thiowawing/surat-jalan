<?php
$host = "localhost";
$user = "root";
$pass = ""; // Biarkan kosong jika default XAMPP
$db   = "db_surat_jalan";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("<div style='padding:20px; font-family:sans-serif; color:red; border:1px solid red;'>
            <strong>Koneksi Database Gagal:</strong> " . $e->getMessage() . "<br>
            <em>Pastikan layanan MySQL di XAMPP Control Panel sudah di-Start.</em>
         </div>");
}
?>