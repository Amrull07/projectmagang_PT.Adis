<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['status']) && $_SESSION['status'] != "logged_in") {
    header("location: loginarsip.php?error=login");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumen
    </title>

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
    </style>
</head>

<body>
    <div class="container">
        <div class="content-wrapper">
            <h1>Edit Dokumen</h1>
            <!-- Isi konten lainnya -->
        </div>
        <?php
        include "koneksi.php";

        // Fungsi untuk menampilkan pesan kesalahan
        function displayError($field, $errors)
        {
            if (isset($errors[$field])) {
                echo '<p style="color: red;">' . $errors[$field] . '</p>';
            }
        }

        // Inisialisasi variabel untuk menyimpan data yang akan disubmit
        $nomorurutsuratmenyurat = $iddokumensuratmenyurat = $jenisdokumensuratmenyurat = $nodokumensuratmenyurat = $namadokumensuratmenyurat = $tanggalsuratmenyurat = $keterangansuratmenyurat = $periodeawalsuratmenyurat = $periodeakhirsuratmenyurat = $notransaksisuratmenyurat = $namapeminjamsuratmenyurat = $tanggalpinjamsuratmenyurat = $tanggalpengembaliansuratmenyurat = $keteranganpinjamsuratmenyurat = '';
        $errors = array();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nomorurutsuratmenyurat = $_POST["nomorurutsuratmenyurat"];
            $iddokumensuratmenyurat = $_POST["iddokumensuratmenyurat"];
            $jenisdokumensuratmenyurat = $_POST["jenisdokumensuratmenyurat"];
            $nodokumensuratmenyurat = $_POST["nodokumensuratmenyurat"];
            $tanggalsuratmenyurat = $_POST["tanggalsuratmenyurat"];
            $keterangansuratmenyurat = $_POST["keterangansuratmenyurat"];
            $periodeawalsuratmenyurat = $_POST["periodeawalsuratmenyurat"];
            $periodeakhirsuratmenyurat = $_POST["periodeakhirsuratmenyurat"];
            $notransaksisuratmenyurat = isset($_POST['notransaksisuratmenyurat']) ? $_POST['notransaksisuratmenyurat'] : '';
            $namapeminjamsuratmenyurat = isset($_POST['namapeminjamsuratmenyurat']) ? $_POST['namapeminjamsuratmenyurat'] : '';
            $tanggalpinjamsuratmenyurat = isset($_POST['tanggalpinjamsuratmenyurat']) ? $_POST['tanggalpinjamsuratmenyurat'] : '';
            $tanggalpengembaliansuratmenyurat = isset($_POST['tanggalpengembaliansuratmenyurat']) ? $_POST['tanggalpengembaliansuratmenyurat'] : '';
            $keteranganpinjamsuratmenyurat = isset($_POST['keteranganpinjamsuratmenyurat']) ? $_POST['keteranganpinjamsuratmenyurat'] : '';

            if (isset($_FILES["namadokumensuratmenyurat"]) && $_FILES["namadokumensuratmenyurat"]["error"] == 0) {
                $file_dokumen = $_FILES["namadokumensuratmenyurat"];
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
                        $namadokumensuratmenyurat = basename($file_dokumen["name"]);

                        // Selanjutnya, simpan data ke dalam database jika proses pengunggahan file sukses
                        $sql = "UPDATE d_suratmenyurat SET iddokumensuratmenyurat='$iddokumensuratmenyurat', 
                        jenisdokumensuratmenyurat='$jenisdokumensuratmenyurat', 
                        nodokumensuratmenyurat='$nodokumensuratmenyurat', 
                        namadokumensuratmenyurat='$namadokumensuratmenyurat', 
                        tanggalsuratmenyurat='$tanggalsuratmenyurat', 
                        keterangansuratmenyurat='$keterangansuratmenyurat', 
                        periodeawalsuratmenyurat='$periodeawalsuratmenyurat', 
                        periodeakhirsuratmenyurat='$periodeakhirsuratmenyurat',
                        notransaksisuratmenyurat='$notransaksisuratmenyurat',
                        namapeminjamsuratmenyurat='$namapeminjamsuratmenyurat',
                        tanggalpinjamsuratmenyurat='$tanggalpinjamsuratmenyurat',
                        tanggalpengembaliansuratmenyurat='$tanggalpengembaliansuratmenyurat',
                        keteranganpinjamsuratmenyurat='$keteranganpinjamsuratmenyurat' WHERE nomorurutsuratmenyurat=$nomorurutsuratmenyurat";

                        if ($conn->query($sql) === TRUE) {
                            header("Location: suratmenyurat.php");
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
                $sql = "UPDATE d_suratmenyurat SET iddokumensuratmenyurat='$iddokumensuratmenyurat', 
                        jenisdokumensuratmenyurat='$jenisdokumensuratmenyurat', 
                        nodokumensuratmenyurat='$nodokumensuratmenyurat', 
                        tanggalsuratmenyurat='$tanggalsuratmenyurat', 
                        keterangansuratmenyurat='$keterangansuratmenyurat', 
                        periodeawalsuratmenyurat='$periodeawalsuratmenyurat', 
                        periodeakhirsuratmenyurat='$periodeakhirsuratmenyurat',
                        notransaksisuratmenyurat='$notransaksisuratmenyurat',
                        namapeminjamsuratmenyurat='$namapeminjamsuratmenyurat',
                        tanggalpinjamsuratmenyurat='$tanggalpinjamsuratmenyurat',
                        tanggalpengembaliansuratmenyurat='$tanggalpengembaliansuratmenyurat',
                        keteranganpinjamsuratmenyurat='$keteranganpinjamsuratmenyurat' WHERE nomorurutsuratmenyurat=$nomorurutsuratmenyurat";

                if ($conn->query($sql) === TRUE) {
                    header("Location: suratmenyurat.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
            // Validasi data (Tambahkan validasi sesuai kebutuhan Anda)
            if (empty($iddokumensuratmenyurat)) {
                $errors['iddokumensuratmenyurat'] = 'ID Dokumen wajib diisi';
            }
            if (empty($jenisdokumensuratmenyurat)) {
                $errors['jenisdokumensuratmenyurat'] = 'Jenis Dokumen wajib diisi';
            }
            if (empty($nodokumensuratmenyurat)) {
                $errors['nodokumensuratmenyurat'] = 'Nomor Dokumen wajib diisi';
            }
            if (empty($namadokumensuratmenyurat)) {
                $errors['namadokumensuratmenyurat'] = 'Nama Dokumen wajib diisi';
            }
            if (empty($tanggalsuratmenyurat)) {
                $errors['tanggalsuratmenyurat'] = 'Tanggal wajib diisi';
            }
            if (empty($keterangansuratmenyurat)) {
                $errors['keterangansuratmenyurat'] = 'Keterangan wajib diisi';
            }
            if (empty($periodeawalsuratmenyurat)) {
                $errors['periodeawalsuratmenyurat'] = 'Periode Awal wajib diisi';
            }
            if (empty($periodeakhirsuratmenyurat)) {
                $errors['periodeakhirsuratmenyurat'] = 'Periode Akhir wajib diisi';
            }
            if (empty($notransaksisuratmenyurat)) {
                $notransaksisuratmenyurat = NULL;
            }
            if (empty($namapeminjamsuratmenyurat)) {
                $namapeminjamsuratmenyurat = NULL;
            }
            if (empty($tanggalpinjamsuratmenyurat)) {
                $tanggalpinjamsuratmenyurat = NULL;
            }
            if (empty($tanggalpengembaliansuratmenyurat)) {
                $tanggalpengembaliansuratmenyurat = NULL;
            }
            if (empty($keteranganpinjamsuratmenyurat)) {
                $keteranganpinjamsuratmenyurat = NULL;
            }
        }
        $nomorurutsuratmenyurat = isset($_GET["nomorurutsuratmenyurat"]) ? $_GET["nomorurutsuratmenyurat"] : '';

        if ($nomorurutsuratmenyurat !== '') {
            $sql = "SELECT * FROM d_suratmenyurat WHERE nomorurutsuratmenyurat=$nomorurutsuratmenyurat";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $iddokumensuratmenyurat = $row["iddokumensuratmenyurat"];
                $jenisdokumensuratmenyurat = $row["jenisdokumensuratmenyurat"];
                $nodokumensuratmenyurat = $row["nodokumensuratmenyurat"];
                $namadokumensuratmenyurat = $row["namadokumensuratmenyurat"];
                $tanggalsuratmenyurat = $row["tanggalsuratmenyurat"];
                $keterangansuratmenyurat = $row["keterangansuratmenyurat"];
                $periodeawalsuratmenyurat = $row["periodeawalsuratmenyurat"];
                $periodeakhirsuratmenyurat = $row["periodeakhirsuratmenyurat"];
                $notransaksisuratmenyurat = $row["notransaksisuratmenyurat"];
                $namapeminjamsuratmenyurat = $row["namapeminjamsuratmenyurat"];
                $tanggalpinjamsuratmenyurat = $row["tanggalpinjamsuratmenyurat"];
                $tanggalpengembaliansuratmenyurat = $row["tanggalpengembaliansuratmenyurat"];
                $keteranganpinjamsuratmenyurat = $row["keteranganpinjamsuratmenyurat"];
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
            }
        }
        // Query SQL untuk mengambil nomor terakhir dari tabel
        $sql_get_last_id = "SELECT MAX(iddokumensuratmenyurat) AS last_id FROM d_suratmenyurat";
        $result = $conn->query($sql_get_last_id);

        // Inisialisasi variabel ID Dokumen
        $last_id = 0;

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $last_id = $row['last_id'];
        }
        // Format ID Dokumen menjadi "0001"
        $iddokumensuratmenyurat = sprintf("%04d", $iddokumensuratmenyurat);

        // Simpan data yang sudah dimasukkan oleh pengguna
        $submittedData = $_POST;

        $jenisdokumensuratmenyurat = ''; // Inisialisasi variabel
        if ($nomorurutsuratmenyurat !== '') {
            $sql = "SELECT * FROM d_suratmenyurat WHERE nomorurutsuratmenyurat=$nomorurutsuratmenyurat";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $jenisdokumensuratmenyurat = $row["jenisdokumensuratmenyurat"]; // Mengisi variabel dari hasil database
                // ...
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
            }
        }
        ?>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <input type="hidden" name="nomorurutsuratmenyurat" value="<?php echo $nomorurutsuratmenyurat; ?>">

            <div>
                <label for="iddokumensuratmenyurat">ID Dokumen:</label>
                <input type="text" name="iddokumensuratmenyurat" required id="iddokumensuratmenyurat" value="<?php echo $iddokumensuratmenyurat; ?>">
                <?php displayError('iddokumensuratmenyurat', $errors); ?>
            </div>

            <div>
                <div class="form-group">
                    <label for="jenisdokumensuratmenyurat">Jenis Dokumen:</label>
                    <select name="jenisdokumensuratmenyurat" id="jenisdokumensuratmenyurat">
                        <option value="Administrasi" <?php echo ($jenisdokumensuratmenyurat === 'Administrasi') ? 'selected' : ''; ?>>Administrasi</option>
                        <option value="Usp" <?php echo ($jenisdokumensuratmenyurat === 'Usp') ? 'selected' : ''; ?>>USP
                        </option>
                        <option value="Retail" <?php echo ($jenisdokumensuratmenyurat === 'Retail') ? 'selected' : ''; ?>>
                            Retail</option>
                        <option value="Jasa" <?php echo ($jenisdokumensuratmenyurat === 'Jasa') ? 'selected' : ''; ?>>Jasa
                        </option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('jenisdokumensuratmenyurat', $errors); ?>
                </div>

                <div>
                    <label for="nodokumensuratmenyurat">Nomor Dokumen:</label>
                    <input type="text" name="nodokumensuratmenyurat" id="nodokumensuratmenyurat" value="<?php echo $nodokumensuratmenyurat; ?>">
                    <?php displayError('nodokumensuratmenyurat', $errors); ?>
                </div>

                <div>
                    <label for="namadokumensuratmenyurat">Nama Dokumen:</label>
                    <span id="file-name">
                        <?php echo (!empty($namadokumensuratmenyurat)) ? $namadokumensuratmenyurat : 'Belum Ada File'; ?>
                    </span>
                    <div class="file-input-wrapper">
                        <input type="file" name="namadokumensuratmenyurat" id="namadokumensuratmenyurat" accept=".pdf" style="display: none;">
                        <label class="file-input-label" for="namadokumensuratmenyurat">Pilih File PDF</label>
                    </div>
                    <?php displayError('namadokumensuratmenyurat', $errors); ?>
                </div>


                <div>
                    <label for="tanggalsuratmenyurat">Tanggal:</label>
                    <input type="date" name="tanggalsuratmenyurat" id="tanggalsuratmenyurat" value="<?php echo $tanggalsuratmenyurat; ?>">
                    <?php displayError('tanggalsuratmenyurat', $errors); ?>
                </div>

                <div class="form-group">
                    <label for="keterangansuratmenyurat">Keterangan:</label>
                    <select name="keterangansuratmenyurat" id="keterangansuratmenyurat">
                        <option value="Ready" <?php echo ($keterangansuratmenyurat === 'Ready') ? 'selected' : ''; ?>>
                            Ready
                        </option>
                        <option value="Dipinjam" <?php echo ($keterangansuratmenyurat === 'Dipinjam') ? 'selected' : ''; ?>>
                            Dipinjam</option>
                        <option value="Rusak" <?php echo ($keterangansuratmenyurat === 'Rusak') ? 'selected' : ''; ?>>
                            Rusak
                        </option>
                        <option value="Hilang" <?php echo ($keterangansuratmenyurat === 'Hilang') ? 'selected' : ''; ?>>
                            Hilang</option>
                        <option value="Expired" <?php echo ($keterangansuratmenyurat === 'Expired') ? 'selected' : ''; ?>>
                            Expired</option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('keterangansuratmenyurat', $errors); ?>
                </div>

                <div>
                    <label for="periodeawalsuratmenyurat">Periode Awal:</label>
                    <input type="date" name="periodeawalsuratmenyurat" id="periodeawalsuratmenyurat" value="<?php echo $periodeawalsuratmenyurat; ?>">
                    <?php displayError('periodeawalsuratmenyurat', $errors); ?>
                </div>

                <div>
                    <label for="periodeakhirsuratmenyurat">Periode Akhir:</label>
                    <input type="date" name="periodeakhirsuratmenyurat" id="periodeakhirsuratmenyurat" value="<?php echo $periodeakhirsuratmenyurat; ?>">
                    <?php displayError('periodeakhirsuratmenyurat', $errors); ?>
                </div>

                <hr> <!-- Garis Pembatas -->

                <h2 class="form-heading">Form Peminjaman</h2>
                <!-- Tambahkan atribut "disabled" pada elemen input yang ingin dinonaktifkan -->
                <div>
                    <label for="notransaksisuratmenyurat">Nomor Transaksi:</label>
                    <input type="text" name="notransaksisuratmenyurat" id="notransaksisuratmenyurat" <?php echo ($keterangansuratmenyurat !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $notransaksisuratmenyurat; ?>">
                </div>
                <div>
                    <label for="namapeminjamsuratmenyurat">Nama Peminjam:</label>
                    <input type="text" name="namapeminjamsuratmenyurat" id="namapeminjamsuratmenyurat" <?php echo ($keterangansuratmenyurat !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $namapeminjamsuratmenyurat; ?>">
                    <?php displayError('namapeminjamsuratmenyurat', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpinjamsuratmenyurat">Tanggal Pinjam:</label>
                    <input type="date" name="tanggalpinjamsuratmenyurat" id="tanggalpinjamsuratmenyurat" <?php echo ($keterangansuratmenyurat !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpinjamsuratmenyurat; ?>">
                    <?php displayError('tanggalpinjamsuratmenyurat', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpengembaliansuratmenyurat">Tanggal Pengembalian:</label>
                    <input type="date" name="tanggalpengembaliansuratmenyurat" id="tanggalpengembaliansuratmenyurat" <?php echo ($keterangansuratmenyurat !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpengembaliansuratmenyurat; ?>">
                    <?php displayError('tanggalpengembaliansuratmenyurat', $errors); ?>
                </div>
                <div>
                    <label for="keteranganpinjamsuratmenyurat">Keterangan Pinjam:</label>
                    <input type="text" name="keteranganpinjamsuratmenyurat" id="keteranganpinjamsuratmenyurat" <?php echo ($keterangansuratmenyurat !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $keteranganpinjamsuratmenyurat; ?>">
                    <?php displayError('keteranganpinjamsuratmenyurat', $errors); ?>
                </div>

                <button type="submit">Simpan</button>
                <button type="button" onclick="location.href='suratmenyurat.php'">Batal</button>

        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("namadokumensuratmenyurat");
            const fileNameSpan = document.getElementById("file-name");

            // Event listener ketika ada perubahan pada input file
            fileInput.addEventListener("change", function() {
                const selectedFile = fileInput.files[0]; // Ambil file yang dipilih

                if (selectedFile) {
                    fileNameSpan.textContent = selectedFile.name; // Tampilkan nama file
                } else {
                    fileNameSpan.textContent = "<?php echo (!empty($namadokumensuratmenyurat)) ? $namadokumensuratmenyurat : 'Belum Ada File'; ?>"; // Nama file sebelumnya
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const periodeAwalInput = document.getElementById("periodeawalsuratmenyurat");
            const periodeAkhirInput = document.getElementById("periodeakhirsuratmenyurat");
            const tanggalpinjamsuratmenyurat = document.getElementById("tanggalpinjamsuratmenyurat");
            const tanggalpengembaliansuratmenyurat = document.getElementById("tanggalpengembaliansuratmenyurat");

            periodeAwalInput.addEventListener("change", function() {
                const periodeAwalValue = periodeAwalInput.value;

                if (periodeAwalValue) {
                    const date = new Date(periodeAwalValue);
                    date.setFullYear(date.getFullYear() + 2); // Tambahkan 2 tahun

                    const month = (date.getMonth() + 1).toString().padStart(2, "0"); // Format bulan ke 2 digit
                    const day = date.getDate().toString().padStart(2, "0"); // Format hari ke 2 digit

                    const formattedDate = `${date.getFullYear()}-${month}-${day}`;
                    periodeAkhirInput.value = formattedDate;
                } else {
                    periodeAkhirInput.value = ""; // Reset nilai periode akhir jika periode awal kosong
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const tanggalsuratmenyuratInput = document.getElementById("tanggalsuratmenyurat");
            const tanggalpinjamsuratmenyurat = document.getElementById("tanggalpinjamsuratmenyurat");


            // Dapatkan tanggal saat ini
            const today = new Date();

            // Format tanggal saat ini menjadi "YYYY-MM-DD"
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, "0"); // Tambahkan 1 karena bulan dimulai dari 0
            const day = today.getDate().toString().padStart(2, "0");

            const formattedDate = `${year}-${month}-${day}`;

            // Set nilai default pada elemen input tanggal
            tanggalsuratmenyuratInput.value = formattedDate;
            tanggalpinjamsuratmenyurat.value = formattedDate;
        });

        document.addEventListener("DOMContentLoaded", function() {
            const iddokumensuratmenyuratInput = document.getElementById("iddokumensuratmenyurat");
            const keterangansuratmenyuratSelect = document.getElementById("keterangansuratmenyurat");
            const notransaksisuratmenyuratInput = document.getElementById("notransaksisuratmenyurat");
            const tanggalpinjamsuratmenyuratInput = document.getElementById("tanggalpinjamsuratmenyurat");
            const tanggalpengembaliansuratmenyuratInput = document.getElementById("tanggalpengembaliansuratmenyurat");
            const namapeminjamsuratmenyuratInput = document.getElementById("namapeminjamsuratmenyurat");
            const keteranganpinjamsuratmenyuratInput = document.getElementById("keteranganpinjamsuratmenyurat");

            // Fungsi untuk mengaktifkan/menonaktifkan elemen input
            function toggleInputs(disabled) {
                notransaksisuratmenyuratInput.disabled = disabled;
                tanggalpinjamsuratmenyuratInput.disabled = disabled;
                tanggalpengembaliansuratmenyuratInput.disabled = disabled;
                namapeminjamsuratmenyuratInput.disabled = disabled;
                keteranganpinjamsuratmenyuratInput.disabled = disabled;

                // Set nilai elemen input menjadi string kosong jika dinonaktifkan
                if (disabled) {
                    notransaksisuratmenyuratInput.value = "";
                    tanggalpinjamsuratmenyuratInput.value = "";
                    tanggalpengembaliansuratmenyuratInput.value = "";
                    namapeminjamsuratmenyuratInput.value = "";
                    keteranganpinjamsuratmenyuratInput.value = "";
                }
            }

            // Fungsi untuk mengisi nomor transaksi dan tanggal pinjam
            function fillTransactionInfo() {
                const today = new Date();
                const year = today.getFullYear();
                const month = (today.getMonth() + 1).toString().padStart(2, "0");
                const day = today.getDate().toString().padStart(2, "0");
                const formattedDate = `${year}-${month}-${day}`;
                const lastDocumentId = parseInt(iddokumensuratmenyuratInput.value);

                if (isNaN(lastDocumentId)) {
                    notransaksisuratmenyuratInput.value = ""; // Kosongkan nomor transaksi
                } else {
                    // Format nomor transaksi menjadi "0001" yang mengikuti ID dokumen
                    notransaksisuratmenyuratInput.value = lastDocumentId.toString().padStart(4, "0");
                }

                tanggalpinjamsuratmenyuratInput.value = formattedDate;
            }

            // Panggil fungsi saat halaman dimuat
            toggleInputs(keterangansuratmenyuratSelect.value !== 'Dipinjam');

            // Tambahkan event listener untuk mengubah status elemen input ketika pilihan "Keterangan" berubah
            keterangansuratmenyuratSelect.addEventListener("change", function() {
                const selectedValue = keterangansuratmenyuratSelect.value;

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