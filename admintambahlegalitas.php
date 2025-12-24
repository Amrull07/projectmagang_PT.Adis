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
$iddokumenlegalitas = $jenisdokumenlegalitas = $nodokumenlegalitas = $namadokumenlegalitas = $tanggallegalitas = $keteranganlegalitas = $periodeawallegalitas = $periodeakhirlegalitas = $notransaksilegalitas = $namapeminjamlegalitas = $tanggalpinjamlegalitas = $tanggalpengembalianlegalitas = $keteranganpinjamlegalitas = '';
$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data yang disubmit
    $iddokumenlegalitas = $_POST["iddokumenlegalitas"];
    $jenisdokumenlegalitas = $_POST["jenisdokumenlegalitas"];
    $nodokumenlegalitas = $_POST["nodokumenlegalitas"];
    $tanggallegalitas = $_POST["tanggallegalitas"];
    $keteranganlegalitas = $_POST["keteranganlegalitas"];
    $periodeawallegalitas = $_POST["periodeawallegalitas"];
    $periodeakhirlegalitas = $_POST["periodeakhirlegalitas"];
    $notransaksilegalitas = $_POST["notransaksilegalitas"];
    $namapeminjamlegalitas = $_POST["namapeminjamlegalitas"];
    $tanggalpinjamlegalitas = $_POST["tanggalpinjamlegalitas"];
    $tanggalpengembalianlegalitas = $_POST["tanggalpengembalianlegalitas"];
    $keteranganpinjamlegalitas = $_POST["keteranganpinjamlegalitas"];


    $namadokumenlegalitas = ""; // Menyiapkan variabel untuk menyimpan nama file

    if (isset($_FILES["namadokumenlegalitas"]) && $_FILES["namadokumenlegalitas"]["error"] == 0) {
        $file_dokumen = $_FILES["namadokumenlegalitas"];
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
                $namadokumenlegalitas = basename($file_dokumen["name"]); // Menggunakan basename() untuk mengambil nama file

                $sql = "INSERT INTO d_legalitas(iddokumenlegalitas, jenisdokumenlegalitas, nodokumenlegalitas, namadokumenlegalitas, tanggallegalitas, keteranganlegalitas, periodeawallegalitas, periodeakhirlegalitas, notransaksilegalitas, namapeminjamlegalitas, tanggalpinjamlegalitas, tanggalpengembalianlegalitas, keteranganpinjamlegalitas)VALUES ('$iddokumenlegalitas','$jenisdokumenlegalitas', '$nodokumenlegalitas', '$namadokumenlegalitas', '$tanggallegalitas', '$keteranganlegalitas', '$periodeawallegalitas', '$periodeakhirlegalitas', '$notransaksilegalitas', '$namapeminjamlegalitas', '$tanggalpinjamlegalitas', '$tanggalpengembalianlegalitas', '$keteranganpinjamlegalitas')";

                if ($conn->query($sql) === TRUE) {
                    header("Location: adminlegalitas.php");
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
    if (empty($iddokumenlegalitas)) {
        $errors['iddokumenlegalitas'] = 'ID Dokumen wajib diisi';
    }
    if (empty($jenisdokumenlegalitas)) {
        $errors['jenisdokumenlegalitas'] = 'Jenis Dokumen wajib diisi';
    }
    if (empty($nodokumenlegalitas)) {
        $errors['nodokumenlegalitas'] = 'Nomor Dokumen wajib diisi';
    }
    if (empty($namadokumenlegalitas)) {
        $errors['namadokumenlegalitas'] = 'Nama Dokumen wajib diisi';
    }
    if (empty($tanggallegalitas)) {
        $errors['tanggallegalitas'] = 'Tanggal wajib diisi';
    }
    if (empty($keteranganlegalitas)) {
        $errors['keteranganlegalitas'] = 'Keterangan wajib diisi';
    }
    if (empty($periodeawallegalitas)) {
        $errors['periodeawallegalitas'] = 'Periode Awal wajib diisi';
    }
    if (empty($periodeakhirlegalitas)) {
        $errors['periodeakhirlegalitas'] = 'Periode Akhir wajib diisi';
    }
    if (empty($notransaksilegalitas)) {
        $notransaksilegalitas = NULL;
    }
    if (empty($namapeminjamlegalitas)) {
        $namapeminjamlegalitas = NULL;
    }
    if (empty($tanggalpinjamlegalitas)) {
        $tanggalpinjamlegalitas = NULL;
    }
    if (empty($tanggalpengembalianlegalitas)) {
        $tanggalpengembalianlegalitas = NULL;
    }
    if (empty($keteranganpinjamlegalitas)) {
        $keteranganpinjamlegalitas = NULL;
    }
    if (!empty($_FILES["namadokumenlegalitas"]["name"])) {
        $file_dokumen = $_FILES["namadokumenlegalitas"];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($file_dokumen["name"]);
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Jika tidak ada kesalahan, Anda bisa memproses dan menyimpan data ke database di sini
        if (empty($errors)) {
            // Proses penyimpanan data ke database
            $sql = "INSERT INTO d_legalitas (iddokumenlegalitas, jenisdokumenlegalitas, nodokumenlegalitas, namadokumenlegalitas, tanggallegalitas, keteranganlegalitas, periodeawallegalitas, periodeakhirlegalitas, notransaksilegalitas, namapeminjamlegalitas, tanggalpinjamlegalitas, tanggalpengembalianlegalitas, keteranganpinjamlegalitas) VALUES ('$iddokumenlegalitas','$jenisdokumenlegalitas', '$nodokumenlegalitas', '$namadokumenlegalitas', '$tanggallegalitas', '$keteranganlegalitas', '$periodeawallegalitas', '$periodeakhirlegalitas', '$notransaksilegalitas', '$namapeminjamlegalitas', '$tanggalpinjamlegalitas', '$tanggalpengembalianlegalitas', '$keteranganpinjamlegalitas')";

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
$sql_get_last_id = "SELECT MAX(iddokumenlegalitas) AS last_id FROM d_legalitas";
$result = $conn->query($sql_get_last_id);

// Inisialisasi variabel ID Dokumen
$last_id = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_id = $row['last_id'];
}

// Increment ID Dokumen
$iddokumenlegalitas = $last_id + 1;

// Format ID Dokumen menjadi "0001"
$iddokumenlegalitas = sprintf("%04d", $iddokumenlegalitas);

$sql_get_last_no = "SELECT MAX(notransaksilegalitas) AS last_no FROM d_legalitas";
$result = $conn->query($sql_get_last_no);

// Inisialisasi variabel ID Dokumen
$last_no = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_no = $row['last_no'];
}

// Increment ID Dokumen
$notransaksilegalitas = $last_no + 1;

// Format ID Dokumen menjadi "0001"
$notransaksilegalitas = sprintf("%04d", $notransaksilegalitas);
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
            <h1>Tambah Dokumen Legalitas</h1>
            <!-- Isi konten lainnya -->
        </div>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <div>
                <label for="iddokumenlegalitas">ID Dokumen:</label>
                <input type="text" name="iddokumenlegalitas" required id="iddokumenlegalitas" value="<?php echo $iddokumenlegalitas; ?>">
            </div>
            <div>
                <div class="form-group">
                    <label for="jenisdokumenlegalitas">Jenis Dokumen:</label>
                    <select name="jenisdokumenlegalitas" id="jenisdokumenlegalitas">
                        <option value="Administrasi" <?php echo ($jenisdokumenlegalitas === 'Administrasi') ? 'selected' : ''; ?>>Administrasi</option>
                        <option value="Usp" <?php echo ($jenisdokumenlegalitas === 'Usp') ? 'selected' : ''; ?>>USP
                        </option>
                        <option value="Retail" <?php echo ($jenisdokumenlegalitas === 'Retail') ? 'selected' : ''; ?>>
                            Retail</option>
                        <option value="Jasa" <?php echo ($jenisdokumenlegalitas === 'Jasa') ? 'selected' : ''; ?>>Jasa
                        </option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('jenisdokumenlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="nodokumenlegalitas">Nomor Dokumen:</label>
                    <input type="text" name="nodokumenlegalitas" id="nodokumenlegalitas" value="<?php echo $nodokumenlegalitas; ?>">
                    <?php displayError('nodokumenlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="namadokumenlegalitas">Nama Dokumen:</label>
                    <span id="file-name"></span>
                    <div class="file-input-wrapper">
                        <input type="file" name="namadokumenlegalitas" id="namadokumenlegalitas" accept=".pdf" style="display: none;">
                        <label class="file-input-label" for="namadokumenlegalitas">Pilih File PDF</label>
                    </div>
                    <?php displayError('namadokumenlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="tanggallegalitas">Tanggal:</label>
                    <input type="date" name="tanggallegalitas" id="tanggallegalitas" value="<?php echo $tanggallegalitas; ?>">
                    <?php displayError('tanggallegalitas', $errors); ?>
                </div>
                <div class="form-group">
                    <label for="keteranganlegalitas">Keterangan:</label>
                    <select name="keteranganlegalitas" id="keteranganlegalitas">
                        <option value="Ready" <?php echo ($keteranganlegalitas === 'Ready') ? 'selected' : ''; ?>>Ready
                        </option>
                        <option value="Dipinjam" <?php echo ($keteranganlegalitas === 'Dipinjam') ? 'selected' : ''; ?>>
                            Dipinjam</option>
                        <option value="Rusak" <?php echo ($keteranganlegalitas === 'Rusak') ? 'selected' : ''; ?>>Rusak
                        </option>
                        <option value="Hilang" <?php echo ($keteranganlegalitas === 'Hilang') ? 'selected' : ''; ?>>Hilang
                        </option>
                        <option value="Expired" <?php echo ($keteranganlegalitas === 'Expired') ? 'selected' : ''; ?>>
                            Expired</option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('keteranganlegalitas', $errors); ?>
                </div>

                <div>
                    <label for="periodeawallegalitas">Periode Awal:</label>
                    <input type="date" name="periodeawallegalitas" id="periodeawallegalitas" value="<?php echo $periodeawallegalitas; ?>">
                    <?php displayError('periodeawallegalitas', $errors); ?>
                </div>
                <div>
                    <label for="periodeakhirlegalitas">Periode Akhir:</label>
                    <input type="date" name="periodeakhirlegalitas" id="periodeakhirlegalitas" value="<?php echo $periodeakhirlegalitas; ?>">
                    <?php displayError('periodeakhirlegalitas', $errors); ?>
                </div>
                <hr> <!-- Garis Pembatas -->

                <h2 class="form-heading">Form Peminjaman</h2>
                <!-- Tambahkan atribut "disabled" pada elemen input yang ingin dinonaktifkan -->
                <div>
                    <label for="notransaksilegalitas">Nomor Transaksi:</label>
                    <input type="text" name="notransaksilegalitas" id="notransaksilegalitas" <?php echo ($keteranganlegalitas !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $notransaksilegalitas; ?>">
                </div>
                <div>
                    <label for="namapeminjamlegalitas">Nama Peminjam:</label>
                    <input type="text" name="namapeminjamlegalitas" id="namapeminjamlegalitas" <?php echo ($keteranganlegalitas !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $namapeminjamlegalitas; ?>">
                    <?php displayError('namapeminjamlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpinjamlegalitas">Tanggal Pinjam:</label>
                    <input type="date" name="tanggalpinjamlegalitas" id="tanggalpinjamlegalitas" <?php echo ($keteranganlegalitas !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpinjamlegalitas; ?>">
                    <?php displayError('tanggalpinjamlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpengembalianlegalitas">Tanggal Pengembalian:</label>
                    <input type="date" name="tanggalpengembalianlegalitas" id="tanggalpengembalianlegalitas" <?php echo ($keteranganlegalitas !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpengembalianlegalitas; ?>">
                    <?php displayError('tanggalpengembalianlegalitas', $errors); ?>
                </div>
                <div>
                    <label for="keteranganpinjamlegalitas">Keterangan Pinjam:</label>
                    <input type="text" name="keteranganpinjamlegalitas" id="keteranganpinjamlegalitas" <?php echo ($keteranganlegalitas !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $keteranganpinjamlegalitas; ?>">
                    <?php displayError('keteranganpinjamlegalitas', $errors); ?>
                </div>


                <button type="submit">Simpan</button>
                <button type="button" onclick="location.href='adminlegalitas.php'">Batal</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("namadokumenlegalitas");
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
            const periodeAwalInput = document.getElementById("periodeawallegalitas");
            const periodeAkhirInput = document.getElementById("periodeakhirlegalitas");
            const tanggalpinjamlegalitas = document.getElementById("tanggalpinjamlegalitas");
            const tanggalpengembalianlegalitas = document.getElementById("tanggalpengembalianlegalitas");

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
            const tanggalLegalitasInput = document.getElementById("tanggallegalitas");
            const tanggalpinjamlegalitas = document.getElementById("tanggalpinjamlegalitas");


            // Dapatkan tanggal saat ini
            const today = new Date();

            // Format tanggal saat ini menjadi "YYYY-MM-DD"
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, "0"); // Tambahkan 1 karena bulan dimulai dari 0
            const day = today.getDate().toString().padStart(2, "0");

            const formattedDate = `${year}-${month}-${day}`;

            // Set nilai default pada elemen input tanggal
            tanggalLegalitasInput.value = formattedDate;
            tanggalpinjamlegalitas.value = formattedDate;
        });

        document.addEventListener("DOMContentLoaded", function() {
            const iddokumenlegalitasInput = document.getElementById("iddokumenlegalitas");
            const keteranganLegalitasSelect = document.getElementById("keteranganlegalitas");
            const notransaksilegalitasInput = document.getElementById("notransaksilegalitas");
            const tanggalpinjamlegalitasInput = document.getElementById("tanggalpinjamlegalitas");
            const tanggalpengembalianlegalitasInput = document.getElementById("tanggalpengembalianlegalitas");
            const namapeminjamlegalitasInput = document.getElementById("namapeminjamlegalitas");
            const keteranganpinjamlegalitasInput = document.getElementById("keteranganpinjamlegalitas");

            // Fungsi untuk mengaktifkan/menonaktifkan elemen input
            function toggleInputs(disabled) {
                notransaksilegalitasInput.disabled = disabled;
                tanggalpinjamlegalitasInput.disabled = disabled;
                tanggalpengembalianlegalitasInput.disabled = disabled;
                namapeminjamlegalitasInput.disabled = disabled;
                keteranganpinjamlegalitasInput.disabled = disabled;

                // Set nilai elemen input menjadi string kosong jika dinonaktifkan
                if (disabled) {
                    notransaksilegalitasInput.value = "";
                    tanggalpinjamlegalitasInput.value = "";
                    tanggalpengembalianlegalitasInput.value = "";
                    namapeminjamlegalitasInput.value = "";
                    keteranganpinjamlegalitasInput.value = "";
                }
            }

            // Fungsi untuk mengisi nomor transaksi dan tanggal pinjam
            function fillTransactionInfo() {
                const today = new Date();
                const year = today.getFullYear();
                const month = (today.getMonth() + 1).toString().padStart(2, "0");
                const day = today.getDate().toString().padStart(2, "0");
                const formattedDate = `${year}-${month}-${day}`;
                const lastDocumentId = parseInt(iddokumenlegalitasInput.value);

                if (isNaN(lastDocumentId)) {
                    notransaksilegalitasInput.value = ""; // Kosongkan nomor transaksi
                } else {
                    // Format nomor transaksi menjadi "0001" yang mengikuti ID dokumen
                    notransaksilegalitasInput.value = lastDocumentId.toString().padStart(4, "0");
                }

                tanggalpinjamlegalitasInput.value = formattedDate;
            }

            // Panggil fungsi saat halaman dimuat
            toggleInputs(keteranganLegalitasSelect.value !== 'Dipinjam');

            // Tambahkan event listener untuk mengubah status elemen input ketika pilihan "Keterangan" berubah
            keteranganLegalitasSelect.addEventListener("change", function() {
                const selectedValue = keteranganLegalitasSelect.value;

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