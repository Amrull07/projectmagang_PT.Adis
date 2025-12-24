<?php
if (isset($_GET['nomorurutlainlain'])) {
    include "koneksi.php";

    $nomorurutlainlain = $_GET['nomorurutlainlain'];

    // Query database untuk mendapatkan informasi file yang akan diunduh
    $sql = "SELECT namadokumenlainlain FROM d_lainlain WHERE nomorurutlainlain = $nomorurutlainlain";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $filename = $row["namadokumenlainlain"];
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
