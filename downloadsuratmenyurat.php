<?php
if (isset($_GET['nomorurutsuratmenyurat'])) {
    include "koneksi.php";

    $nomorurutsuratmenyurat = $_GET['nomorurutsuratmenyurat'];

    // Query database untuk mendapatkan informasi file yang akan diunduh
    $sql = "SELECT namadokumensuratmenyurat FROM d_suratmenyurat WHERE nomorurutsuratmenyurat = $nomorurutsuratmenyurat";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $filename = $row["namadokumensuratmenyurat"];
        $filepath = "uploads/" . $filename;

        // Periksa apakah file ada
        if (file_exists($filepath)) {
            // Set header untuk memicu unduhan
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            readfile($filepath);
            exit;
        } else {
            echo "File tidak ditemukan.";
        }
    } else {
        echo "Data tidak ditemukan.";
    }

    $conn->close();
} else {
    echo "Nomor urut tidak valid.";
}
