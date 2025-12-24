<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['status']) && $_SESSION['status'] != "logged_in") {
    header("location: loginarsip.php?error=login");
    exit();
}

// Fungsi untuk me  nampilkan pesan kesalahan
function displayError($field, $errors)
{
    if (isset($errors[$field])) {
        echo '<p style="color: red;">' . $errors[$field] . '</p>';
    }
}

// Inisialisasi variabel untuk menyimpan data yang akan disubmit
$iddokumenoperasional = $jenisdokumenoperasional = $nodokumenoperasional = $namadokumenoperasional = $tanggaloperasional = $keteranganoperasional = $periodeawaloperasional = $periodeakhiroperasional = $notransaksioperasional = $namapeminjamoperasional = $tanggalpinjamoperasional = $tanggalpengembalianoperasional = $keteranganpinjamoperasional = '';
$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data yang disubmit
    $iddokumenoperasional = $_POST["iddokumenoperasional"];
    $jenisdokumenoperasional = $_POST["jenisdokumenoperasional"];
    $nodokumenoperasional = $_POST["nodokumenoperasional"];
    $tanggaloperasional = $_POST["tanggaloperasional"];
    $keteranganoperasional = $_POST["keteranganoperasional"];
    $periodeawaloperasional = $_POST["periodeawaloperasional"];
    $periodeakhiroperasional = $_POST["periodeakhiroperasional"];
    $notransaksioperasional = $_POST["notransaksioperasional"];
    $namapeminjamoperasional = $_POST["namapeminjamoperasional"];
    $tanggalpinjamoperasional = $_POST["tanggalpinjamoperasional"];
    $tanggalpengembalianoperasional = $_POST["tanggalpengembalianoperasional"];
    $keteranganpinjamoperasional = $_POST["keteranganpinjamoperasional"];


    $namadokumenoperasional = ""; // Menyiapkan variabel untuk menyimpan nama file

    if (isset($_FILES["namadokumenoperasional"]) && $_FILES["namadokumenoperasional"]["error"] == 0) {
        $file_dokumen = $_FILES["namadokumenoperasional"];
        $target_dir = "uploads/"; // Direktori tempat menyimpan file PDF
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
                $namadokumenoperasional = basename($file_dokumen["name"]); // Menggunakan basename() untuk mengambil nama file

                $sql = "INSERT INTO d_operasional(iddokumenoperasional, jenisdokumenoperasional, nodokumenoperasional, namadokumenoperasional, tanggaloperasional, keteranganoperasional, periodeawaloperasional, periodeakhiroperasional, notransaksioperasional, namapeminjamoperasional, tanggalpinjamoperasional, tanggalpengembalianoperasional, keteranganpinjamoperasional)VALUES ('$iddokumenoperasional','$jenisdokumenoperasional', '$nodokumenoperasional', '$namadokumenoperasional', '$tanggaloperasional', '$keteranganoperasional', '$periodeawaloperasional', '$periodeakhiroperasional', '$notransaksioperasional', '$namapeminjamoperasional', '$tanggalpinjamoperasional', '$tanggalpengembalianoperasional', '$keteranganpinjamoperasional')";

                if ($conn->query($sql) === TRUE) {
                    header("Location: adminoperasional.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            } else {
                echo "Terjadi kesalahan saat mengunggah file.";
            }
        }
    }

    // Validasi data (Tambahkan validasi sesuai kebutuhan Anda)
    if (empty($iddokumenoperasional)) {
        $errors['iddokumenoperasional'] = 'ID Dokumen wajib diisi';
    }
    if (empty($jenisdokumenoperasional)) {
        $errors['jenisdokumenoperasional'] = 'Jenis Dokumen wajib diisi';
    }
    if (empty($nodokumenoperasional)) {
        $errors['nodokumenoperasional'] = 'Nomor Dokumen wajib diisi';
    }
    if (empty($namadokumenoperasional)) {
        $errors['namadokumenoperasional'] = 'Nama Dokumen wajib diisi';
    }
    if (empty($tanggaloperasional)) {
        $errors['tanggaloperasional'] = 'Tanggal wajib diisi';
    }
    if (empty($keteranganoperasional)) {
        $errors['keteranganoperasional'] = 'Keterangan wajib diisi';
    }
    if (empty($periodeawaloperasional)) {
        $errors['periodeawaloperasional'] = 'Periode Awal wajib diisi';
    }
    if (empty($periodeakhiroperasional)) {
        $errors['periodeakhiroperasional'] = 'Periode Akhir wajib diisi';
    }
    if (empty($notransaksioperasional)) {
        $notransaksioperasional = NULL;
    }
    if (empty($namapeminjamoperasional)) {
        $namapeminjamoperasional = NULL;
    }
    if (empty($tanggalpinjamoperasional)) {
        $tanggalpinjamoperasional = NULL;
    }
    if (empty($tanggalpengembalianoperasional)) {
        $tanggalpengembalianoperasional = NULL;
    }
    if (empty($keteranganpinjamoperasional)) {
        $keteranganpinjamoperasional = NULL;
    }
    if (!empty($_FILES["namadokumenoperasional"]["name"])) {
        $file_dokumen = $_FILES["namadokumenoperasional"];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($file_dokumen["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Jika tidak ada kesalahan, Anda bisa memproses dan menyimpan data ke database di sini
        if (empty($errors)) {
            // Proses penyimpanan data ke database
            $sql = "INSERT INTO d_operasional (iddokumenoperasional, jenisdokumenoperasional, nodokumenoperasional, namadokumenoperasional, tanggaloperasional, keteranganoperasional, periodeawaloperasional, periodeakhiroperasional, notransaksioperasional, namapeminjamoperasional, tanggalpinjamoperasional, tanggalpengembalianoperasional, keteranganpinjamoperasional) VALUES ('$iddokumenoperasional','$jenisdokumenoperasional', '$nodokumenoperasional', '$namadokumenoperasional', '$tanggaloperasional', '$keteranganoperasional', '$periodeawaloperasional', '$periodeakhiroperasional', '$notransaksioperasional', '$namapeminjamoperasional', '$tanggalpinjamoperasional', '$tanggalpengembalianoperasional', '$keteranganpinjamoperasional')";

            if ($conn->query($sql) === TRUE) {
                echo '<p style="color: green;">Data berhasil disimpan!</p>';
            } else {
                echo '<p style="color: red;">Terjadi kesalahan saat menyimpan data: ' . $conn->error . '</p>';
            }
        }
    }
    if (!empty($errors)) {
        echo '<p style="color: red;">Terdapat kesalahan dalam pengisian form. Silakan perbaiki dan coba kembali.</p>';
    }
}

// Query SQL untuk mengambil nomor terakhir dari tabel
$sql_get_last_id = "SELECT MAX(iddokumenoperasional) AS last_id FROM d_operasional";
$result = $conn->query($sql_get_last_id);

// Inisialisasi variabel ID Dokumen
$last_id = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_id = $row['last_id'];
}

// Increment ID Dokumen
$iddokumenoperasional = $last_id + 1;

// Format ID Dokumen menjadi "0001"
$iddokumenoperasional = sprintf("%04d", $iddokumenoperasional);

$sql_get_last_no = "SELECT MAX(notransaksioperasional) AS last_no FROM d_operasional";
$result = $conn->query($sql_get_last_no);

// Inisialisasi variabel ID Dokumen
$last_no = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_no = $row['last_no'];
}

// Increment ID Dokumen
$notransaksioperasional = $last_no + 1;

// Format ID Dokumen menjadi "0001"
$notransaksioperasional = sprintf("%04d", $notransaksioperasional);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokumen operasional</title>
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
            <h1>Tambah Dokumen Operasional</h1>
            <!-- Isi konten lainnya -->
        </div>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <div>
                <label for="iddokumenoperasional">ID Dokumen:</label>
                <input type="text" name="iddokumenoperasional" required id="iddokumenoperasional" value="<?php echo $iddokumenoperasional; ?>">
            </div>
            <div>
                <div class="form-group">
                    <label for="jenisdokumenoperasional">Jenis Dokumen:</label>
                    <select name="jenisdokumenoperasional" id="jenisdokumenoperasional">
                        <option value="Administrasi" <?php echo ($jenisdokumenoperasional === 'Administrasi') ? 'selected' : ''; ?>>Administrasi</option>
                        <option value="Usp" <?php echo ($jenisdokumenoperasional === 'Usp') ? 'selected' : ''; ?>>USP
                        </option>
                        <option value="Retail" <?php echo ($jenisdokumenoperasional === 'Retail') ? 'selected' : ''; ?>>
                            Retail</option>
                        <option value="Jasa" <?php echo ($jenisdokumenoperasional === 'Jasa') ? 'selected' : ''; ?>>Jasa
                        </option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('jenisdokumenoperasional', $errors); ?>
                </div>
                <div>
                    <label for="nodokumenoperasional">Nomor Dokumen:</label>
                    <input type="text" name="nodokumenoperasional" id="nodokumenoperasional" value="<?php echo $nodokumenoperasional; ?>">
                    <?php displayError('nodokumenoperasional', $errors); ?>
                </div>
                <div>
                    <label for="namadokumenoperasional">Nama Dokumen:</label>
                    <span id="file-name"></span>
                    <div class="file-input-wrapper">
                        <input type="file" name="namadokumenoperasional" id="namadokumenoperasional" accept=".pdf" style="display: none;">
                        <label class="file-input-label" for="namadokumenoperasional">Pilih File PDF</label>
                    </div>
                    <?php displayError('namadokumenoperasional', $errors); ?>
                </div>
                <div>
                    <label for="tanggaloperasional">Tanggal:</label>
                    <input type="date" name="tanggaloperasional" id="tanggaloperasional" value="<?php echo $tanggaloperasional; ?>">
                    <?php displayError('tanggaloperasional', $errors); ?>
                </div>
                <div class="form-group">
                    <label for="keteranganoperasional">Keterangan:</label>
                    <select name="keteranganoperasional" id="keteranganoperasional">
                        <option value="Ready" <?php echo ($keteranganoperasional === 'Ready') ? 'selected' : ''; ?>>Ready
                        </option>
                        <option value="Dipinjam" <?php echo ($keteranganoperasional === 'Dipinjam') ? 'selected' : ''; ?>>
                            Dipinjam</option>
                        <option value="Rusak" <?php echo ($keteranganoperasional === 'Rusak') ? 'selected' : ''; ?>>Rusak
                        </option>
                        <option value="Hilang" <?php echo ($keteranganoperasional === 'Hilang') ? 'selected' : ''; ?>>
                            Hilang</option>
                        <option value="Expired" <?php echo ($keteranganoperasional === 'Expired') ? 'selected' : ''; ?>>
                            Expired</option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('keteranganoperasional', $errors); ?>
                </div>

                <div>
                    <label for="periodeawaloperasional">Periode Awal:</label>
                    <input type="date" name="periodeawaloperasional" id="periodeawaloperasional" value="<?php echo $periodeawaloperasional; ?>">
                    <?php displayError('periodeawaloperasional', $errors); ?>
                </div>
                <div>
                    <label for="periodeakhiroperasional">Periode Akhir:</label>
                    <input type="date" name="periodeakhiroperasional" id="periodeakhiroperasional" value="<?php echo $periodeakhiroperasional; ?>">
                    <?php displayError('periodeakhiroperasional', $errors); ?>
                </div>
                <hr> <!-- Garis Pembatas -->

                <h2 class="form-heading">Form Peminjaman</h2>
                <!-- Tambahkan atribut "disabled" pada elemen input yang ingin dinonaktifkan -->
                <div>
                    <label for="notransaksioperasional">Nomor Transaksi:</label>
                    <input type="text" name="notransaksioperasional" id="notransaksioperasional" <?php echo ($keteranganoperasional !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $notransaksioperasional; ?>">
                </div>
                <div>
                    <label for="namapeminjamoperasional">Nama Peminjam:</label>
                    <input type="text" name="namapeminjamoperasional" id="namapeminjamoperasional" <?php echo ($keteranganoperasional !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $namapeminjamoperasional; ?>">
                    <?php displayError('namapeminjamoperasional', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpinjamoperasional">Tanggal Pinjam:</label>
                    <input type="date" name="tanggalpinjamoperasional" id="tanggalpinjamoperasional" <?php echo ($keteranganoperasional !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpinjamoperasional; ?>">
                    <?php displayError('tanggalpinjamoperasional', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpengembalianoperasional">Tanggal Pengembalian:</label>
                    <input type="date" name="tanggalpengembalianoperasional" id="tanggalpengembalianoperasional" <?php echo ($keteranganoperasional !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpengembalianoperasional; ?>">
                    <?php displayError('tanggalpengembalianoperasional', $errors); ?>
                </div>
                <div>
                    <label for="keteranganpinjamoperasional">Keterangan Pinjam:</label>
                    <input type="text" name="keteranganpinjamoperasional" id="keteranganpinjamoperasional" <?php echo ($keteranganoperasional !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $keteranganpinjamoperasional; ?>">
                    <?php displayError('keteranganpinjamoperasional', $errors); ?>
                </div>


                <button type="submit">Simpan</button>
                <button type="button" onclick="location.href='adminoperasional.php'">Batal</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("namadokumenoperasional");
            const fileNameSpan = document.getElementById("file-name");

            // Event listener ketika ada perubahan pada input file
            fileInput.addEventListener("change", function() {
                const selectedFile = fileInput.files[0]; // Ambil file yang dipilih

                if (selectedFile) {
                    fileNameSpan.textContent = selectedFile.name; // Tampilkan nama file
                } else {
                    fileNameSpan.textContent = ""; // Kosongkan nama jika tidak ada file yang dipilih
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const periodeAwalInput = document.getElementById("periodeawaloperasional");
            const periodeAkhirInput = document.getElementById("periodeakhiroperasional");
            const tanggalpinjamoperasional = document.getElementById("tanggalpinjamoperasional");
            const tanggalpengembalianoperasional = document.getElementById("tanggalpengembalianoperasional");

            periodeAwalInput.addEventListener("change", function() {
                const periodeAwalValue = periodeAwalInput.value;

                if (periodeAwalValue) {
                    const date = new Date(periodeAwalValue);
                    date.setFullYear(date.getFullYear() + 2); // Tambahkan 2 tahun

                    const month = (date.getMonth() + 1).toString().padStart(2, "0"); // Format bulan ke 2 digit
                    const day = date.getDate().toString().padStart(2, "0"); // Format hari ke 2 digit

                    const formattedDate = `${date.getFullYear()}-${month}-${day}`;
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const tanggaloperasionalInput = document.getElementById("tanggaloperasional");
            const tanggalpinjamoperasional = document.getElementById("tanggalpinjamoperasional");


            // Dapatkan tanggal saat ini
            const today = new Date();

            // Format tanggal saat ini menjadi "YYYY-MM-DD"
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, "0"); // Tambahkan 1 karena bulan dimulai dari 0
            const day = today.getDate().toString().padStart(2, "0");

            const formattedDate = `${year}-${month}-${day}`;

            // Set nilai default pada elemen input tanggal
            tanggaloperasionalInput.value = formattedDate;
            tanggalpinjamoperasional.value = formattedDate;
        });

        document.addEventListener("DOMContentLoaded", function() {
            const iddokumenoperasionalInput = document.getElementById("iddokumenoperasional");
            const keteranganoperasionalSelect = document.getElementById("keteranganoperasional");
            const notransaksioperasionalInput = document.getElementById("notransaksioperasional");
            const tanggalpinjamoperasionalInput = document.getElementById("tanggalpinjamoperasional");
            const tanggalpengembalianoperasionalInput = document.getElementById("tanggalpengembalianoperasional");
            const namapeminjamoperasionalInput = document.getElementById("namapeminjamoperasional");
            const keteranganpinjamoperasionalInput = document.getElementById("keteranganpinjamoperasional");

            // Fungsi untuk mengaktifkan/menonaktifkan elemen input
            function toggleInputs(disabled) {
                notransaksioperasionalInput.disabled = disabled;
                tanggalpinjamoperasionalInput.disabled = disabled;
                tanggalpengembalianoperasionalInput.disabled = disabled;
                namapeminjamoperasionalInput.disabled = disabled;
                keteranganpinjamoperasionalInput.disabled = disabled;

                // Set nilai elemen input menjadi string kosong jika dinonaktifkan
                if (disabled) {
                    notransaksioperasionalInput.value = "";
                    tanggalpinjamoperasionalInput.value = "";
                    tanggalpengembalianoperasionalInput.value = "";
                    namapeminjamoperasionalInput.value = "";
                    keteranganpinjamoperasionalInput.value = "";
                }
            }

            // Fungsi untuk mengisi nomor transaksi dan tanggal pinjam
            function fillTransactionInfo() {
                const today = new Date();
                const year = today.getFullYear();
                const month = (today.getMonth() + 1).toString().padStart(2, "0");
                const day = today.getDate().toString().padStart(2, "0");
                const formattedDate = `${year}-${month}-${day}`;
                const lastDocumentId = parseInt(iddokumenoperasionalInput.value);

                if (isNaN(lastDocumentId)) {
                    notransaksioperasionalInput.value = ""; // Kosongkan nomor transaksi
                } else {
                    // Format nomor transaksi menjadi "0001" yang mengikuti ID dokumen
                    notransaksioperasionalInput.value = lastDocumentId.toString().padStart(4, "0");
                }

                tanggalpinjamoperasionalInput.value = formattedDate;
            }

            // Panggil fungsi saat halaman dimuat
            toggleInputs(keteranganoperasionalSelect.value !== 'Dipinjam');

            // Tambahkan event listener untuk mengubah status elemen input ketika pilihan "Keterangan" berubah
            keteranganoperasionalSelect.addEventListener("change", function() {
                const selectedValue = keteranganoperasionalSelect.value;

                if (selectedValue === 'Dipinjam') {
                    fillTransactionInfo();
                    toggleInputs(false); // Aktifkan elemen input
                } else {
                    toggleInputs(true); // Nonaktifkan elemen input
                }
            });
        });
    </script>
</body>

</html>