<?php
include "koneksi.php";

if (isset($_POST['noakun'])) {
    $noakun = $_POST['noakun'];

    // Hapus data dari database
    $sql_delete = "DELETE FROM d_akun WHERE noakun = '$noakun'";
    if ($conn->query($sql_delete) === TRUE) {
        // Perbarui ID dokumen pada semua baris yang tersisa
        $sql_update = "SET @num := 0";
        $conn->query($sql_update);
        $sql_update = "UPDATE d_akun";
        $conn->query($sql_update);

        echo "sukses";
    } else {
        echo "error";
    }
}

// ...

$conn->close();
