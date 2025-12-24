<?php
include "koneksi.php";

if (isset($_POST['nomorurutlegalitas'])) {
    $nomorurutlegalitas = $_POST['nomorurutlegalitas'];

    // Hapus data dari database
    $sql_delete = "DELETE FROM d_legalitas WHERE nomorurutlegalitas = '$nomorurutlegalitas'";
    if ($conn->query($sql_delete) === TRUE) {
        // Perbarui ID dokumen pada semua baris yang tersisa
        $sql_update = "SET @num := 0";
        $conn->query($sql_update);
        $sql_update = "UPDATE d_legalitas SET iddokumenlegalitas = (@num := @num + 1)";
        $conn->query($sql_update);

        echo "sukses";
    } else {
        echo "error";
    }
}

// ...

$conn->close();
?>