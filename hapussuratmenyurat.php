<?php
include "koneksi.php";

if (isset($_POST['nomorurutsuratmenyurat'])) {
    $nomorurutsuratmenyurat = $_POST['nomorurutsuratmenyurat'];

    // Hapus data dari database
    $sql_delete = "DELETE FROM d_suratmenyurat WHERE nomorurutsuratmenyurat = '$nomorurutsuratmenyurat'";
    if ($conn->query($sql_delete) === TRUE) {
        // Perbarui ID dokumen pada semua baris yang tersisa
        $sql_update = "SET @num := 0";
        $conn->query($sql_update);
        $sql_update = "UPDATE d_suratmenyurat SET iddokumensuratmenyurat = (@num := @num + 1)";
        $conn->query($sql_update);

        echo "sukses";
    } else {
        echo "error";
    }
}

// ...

$conn->close();
