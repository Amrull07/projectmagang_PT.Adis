<?php
if (isset($_GET['nomorurutlegalitas'])) {
    include "koneksi.php";

    $nomorurutlegalitas = $_GET['nomorurutlegalitas'];

    // Query database untuk mendapatkan informasi file yang akan diunduh
    $sql = "SELECT namadokumenlegalitas FROM d_legalitas WHERE nomorurutlegalitas = $nomorurutlegalitas";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $filename = $row["namadokumenlegalitas"];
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
