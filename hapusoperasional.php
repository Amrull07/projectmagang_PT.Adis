<?php
include "koneksi.php";

if (isset($_POST['nomorurutoperasional'])) {
    $nomorurutoperasional = $_POST['nomorurutoperasional'];

    // Hapus data dari database
    $sql_delete = "DELETE FROM d_operasional WHERE nomorurutoperasional = '$nomorurutoperasional'";
    if ($conn->query($sql_delete) === TRUE) {
        // Perbarui ID dokumen pada semua baris yang tersisa
        $sql_update = "SET @num := 0";
        $conn->query($sql_update);
        $sql_update = "UPDATE d_operasional SET iddokumenoperasional = (@num := @num + 1)";
        $conn->query($sql_update);

        echo "sukses";
    } else {
        echo "error";
    }
}

// ...

$conn->close();
