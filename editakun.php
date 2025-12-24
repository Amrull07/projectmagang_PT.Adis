<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['status']) && $_SESSION['status'] != "logged_in") {
    header("location: loginarsip.php?error=login");
    exit();
}

// Fungsi untuk menampilkan pesan kesalahan
function displayError($field, $errors)
{
    if (isset($errors[$field])) {
        echo '<p style="color: red;">' . $errors[$field] . '</p>';
    }
}

// Inisialisasi variabel untuk menyimpan data yang akan disubmit
$noakun = $nama = $username = $passwordakun = $hakakses = '';
$errors = array();
$dataSaved = false; // Tambahkan variabel untuk memeriksa apakah data sudah disimpan

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data yang disubmit
    $noakun = $_POST["noakun"];
    $nama = $_POST["nama"];
    $username = $_POST["username"];
    $passwordakun = $_POST["passwordakun"];
    $hakakses = $_POST["hakakses"];

    if (isset($_FILES["nama"]) && $_FILES["nama"]["error"] == 0) {
        $file_dokumen = $_FILES["nama"];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($file_dokumen["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Periksa apakah file adalah file PDF
        if ($fileType != "pdf") {
            echo "Hanya file PDF yang diizinkan.";
            $uploadOk = 0;
        }

        // Periksa ukuran file (misalnya, maksimal 5MB)
        if ($file_dokumen["size"] > 5000000) {
            echo "Ukuran file terlalu besar. Maksimal 5MB.";
            $uploadOk = 0;
        }

        if ($uploadOk) {
            // Pindahkan file yang diunggah ke direktori yang ditentukan

            if (move_uploaded_file($file_dokumen["tmp_name"], $target_file)) {
                echo "File " . htmlspecialchars(basename($file_dokumen["name"])) . " berhasil diunggah.";
                $nama = basename($file_dokumen["name"]);

                // Selanjutnya, simpan data ke dalam database jika proses pengunggahan file sukses
                $sql = "UPDATE d_akun SET nama='$nama', 
                username='$username', 
                passwordakun='$passwordakun', 
                hakakses='$hakakses' WHERE noakun=$noakun";

                if ($conn->query($sql) === TRUE) {
                    header("Location: pengaturanakun.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "Terjadi kesalahan saat mengunggah file.";
            }
        }
    } else {
        // Tidak ada file yang diunggah, proses tanpa mengubah nama file
        $sql = "UPDATE d_akun SET nama='$nama', 
                username='$username', 
                passwordakun='$passwordakun', 
                hakakses='$hakakses' WHERE noakun=$noakun";

        if ($conn->query($sql) === TRUE) {
            header("Location: pengaturanakun.php");
            exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    // Validasi data (Tambahkan validasi sesuai kebutuhan Anda)
    if (empty($nama)) {
        $errors['nama'] = 'Nama wajib diisi';
    }
    if (empty($username)) {
        $errors['username'] = 'Username wajib diisi';
    }
    if (empty($passwordakun)) {
        $errors['passwordakun'] = 'Password wajib diisi';
    }
    if (empty($hakakses)) {
        $errors['hakakses'] = 'Hak Akses wajib diisi';
    }
}
$noakun = isset($_GET["noakun"]) ? $_GET["noakun"] : '';

if ($noakun !== '') {
    $sql = "SELECT * FROM d_akun WHERE noakun=$noakun";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nama = $row["nama"];
        $username = $row["username"];
        $passwordakun = $row["passwordakun"];
        $hakakses = $row["hakakses"];
    } else {
        echo "Data kontak tidak ditemukan.";
        exit();
    }
}


// Simpan data yang sudah dimasukkan oleh pengguna
$submittedData = $_POST;

$hakakses = ''; // Inisialisasi variabel
if ($noakun !== '') {
    $sql = "SELECT * FROM d_akun WHERE noakun=$noakun";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $hakakses = $row["hakakses"]; // Mengisi variabel dari hasil database
        // ...
    } else {
        echo "Data kontak tidak ditemukan.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokumen Legalitas</title>
    <!-- Tambahkan link CSS Anda di sini -->
    <style>
        body,
        input,
        select,
        button {
            font-family: 'Roboto', sans-serif;
        }

        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: block;
            padding: 20px;
            /* Tambahkan padding jika diperlukan */

        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="file"],
        select,
        input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            /* Untuk memastikan lebar termasuk padding dan border */

        }

        select {
            height: 40px;
        }

        button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            opacity: 0.8;
        }

        button[type="button"] {
            background-color: #dc3545;
        }

        .file-input-label {
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            text-align: center;
            margin-top: 10px;
        }

        .content-wrapper {
            width: 100%;
            /* Lebar tetap */
            /* Atur properti lain sesuai kebutuhan Anda */
        }

        .file-input-wrapper {
            display: flex;
            align-items: center;
            /* Mengatur tampilan vertikal tengah */
        }

        .file-input-label {
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            text-align: center;
            margin-top: 10px;
            flex-grow: 1;
            /* Membuat elemen ini mengisi sebanyak yang tersisa */
        }

        #file-name {
            flex-shrink: 0;
            /* Mencegah elemen ini menyusut */
            margin-left: 10px;
            /* Jarak antara label dan nama file */
        }

        #myModal {
            display: none;
        }

        hr {
            border: 2px solid #000;
            /* Ganti dengan warna garis dan ketebalan sesuai kebutuhan Anda */
        }

        .form-heading {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            /* Sesuaikan ukuran teks sesuai preferensi Anda */
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="content-wrapper">
            <h1>Edit Akun</h1>
            <!-- Isi konten lainnya -->
        </div>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <input type="hidden" name="noakun" value="<?php echo $noakun; ?>">

            <div>
                <label for="nama">Nama:</label>
                <input type="text" name="nama" required id="nama" value="<?php echo $nama; ?>">
                <?php displayError('nama', $errors); ?>
            </div>
            <div>
                <label for="username">Username:</label>
                <input type="text" name="username" required id="username" value="<?php echo $username; ?>">
                <?php displayError('username', $errors); ?>
            </div>
            <div>
                <label for="passwordakun">Password:</label>
                <input type="password" name="passwordakun" required id="passwordakun" value="<?php echo $passwordakun; ?>" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <?php displayError('passwordakun', $errors); ?>
            </div>
            <div class="form-group">
                <label for="hakakses">Hak Akses:</label>
                <select name="hakakses" id="hakakses">
                    <option value="User" <?php echo ($hakakses === 'User') ? 'selected' : ''; ?>>User</option>
                    <option value="Admin" <?php echo ($hakakses === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="Super Admin" <?php echo ($hakakses === 'Super Admin') ? 'selected' : ''; ?>>Super Admin
                    </option>
                </select>
                <?php displayError('hakakses', $errors); ?>
            </div>

            <button type="submit">Simpan</button>
            <button type="button" onclick="location.href='pengaturanakun.php'">Batal</button>
        </form>
    </div>
    <!-- Sebelum penutup </head> atau sebelum penutup </body> -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Dapatkan elemen input password
            var passwordInput = document.getElementById("passwordakun");

            // Setel nilai input password menjadi kosong saat halaman dimuat
            passwordInput.value = "";

            // Tambahkan event listener untuk menyembunyikan nilai saat input diklik
            passwordInput.addEventListener("click", function() {
                passwordInput.value = "";
            });
        });
    </script>
</body>

</html>