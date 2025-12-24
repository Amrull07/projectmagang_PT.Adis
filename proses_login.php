<?php
include "koneksi.php";

// Mengambil data yang dikirimkan melalui form login
$username = $_POST['username'];
$password = $_POST['password'];

// Melakukan query ke database dengan mysqli
$query = "SELECT * FROM d_akun WHERE username=? AND passwordakun=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

// Memeriksa apakah ada baris data yang sesuai
if ($result->num_rows > 0) {
    // Mendapatkan data hasil query
    $row = $result->fetch_assoc();

    // Mendapatkan hakakses dari hasil query
    $hakakses = $row['hakakses'];

    // Login berhasil, set session atau lakukan tindakan selanjutnya
    session_start();
    $_SESSION["username"] = $username;
    $_SESSION["status"] = "logged_in";


    // Mengarahkan sesuai dengan hakakses
    if ($hakakses == 'Admin') {
        header("Location: admindashboard.php");
    } elseif ($hakakses == 'Super Admin') {
        header("Location: dashboard.php");
    } else {
        // Hakakses lainnya
        header("Location: userdashboard.php");
    }

    exit();
} else {
    // Login gagal, kembali ke halaman login dengan pesan kesalahan
    session_start();
    $_SESSION["login_error_message"] = "Invalid username or password";
    header("Location: loginarsip.php");
    exit();
}
