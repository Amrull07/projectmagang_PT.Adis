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
        $nomorurutlainlain = $iddokumenlainlain = $jenisdokumenlainlain = $nodokumenlainlain = $namadokumenlainlain = $tanggallainlain = $keteranganlainlain = $periodeawallainlain = $periodeakhirlainlain = $notransaksilainlain = $namapeminjamlainlain = $tanggalpinjamlainlain = $tanggalpengembalianlainlain = $keteranganpinjamlainlain = '';
        $errors = array();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nomorurutlainlain = $_POST["nomorurutlainlain"];
            $iddokumenlainlain = $_POST["iddokumenlainlain"];
            $jenisdokumenlainlain = $_POST["jenisdokumenlainlain"];
            $nodokumenlainlain = $_POST["nodokumenlainlain"];
            $tanggallainlain = $_POST["tanggallainlain"];
            $keteranganlainlain = $_POST["keteranganlainlain"];
            $periodeawallainlain = $_POST["periodeawallainlain"];
            $periodeakhirlainlain = $_POST["periodeakhirlainlain"];
            $notransaksilainlain = isset($_POST['notransaksilainlain']) ? $_POST['notransaksilainlain'] : '';
            $namapeminjamlainlain = isset($_POST['namapeminjamlainlain']) ? $_POST['namapeminjamlainlain'] : '';
            $tanggalpinjamlainlain = isset($_POST['tanggalpinjamlainlain']) ? $_POST['tanggalpinjamlainlain'] : '';
            $tanggalpengembalianlainlain = isset($_POST['tanggalpengembalianlainlain']) ? $_POST['tanggalpengembalianlainlain'] : '';
            $keteranganpinjamlainlain = isset($_POST['keteranganpinjamlainlain']) ? $_POST['keteranganpinjamlainlain'] : '';

            if (isset($_FILES["namadokumenlainlain"]) && $_FILES["namadokumenlainlain"]["error"] == 0) {
                $file_dokumen = $_FILES["namadokumenlainlain"];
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
                        $namadokumenlainlain = basename($file_dokumen["name"]);

                        // Selanjutnya, simpan data ke dalam database jika proses pengunggahan file sukses
                        $sql = "UPDATE d_lainlain SET iddokumenlainlain='$iddokumenlainlain', 
                        jenisdokumenlainlain='$jenisdokumenlainlain', 
                        nodokumenlainlain='$nodokumenlainlain', 
                        namadokumenlainlain='$namadokumenlainlain', 
                        tanggallainlain='$tanggallainlain', 
                        keteranganlainlain='$keteranganlainlain', 
                        periodeawallainlain='$periodeawallainlain', 
                        periodeakhirlainlain='$periodeakhirlainlain',
                        notransaksilainlain='$notransaksilainlain',
                        namapeminjamlainlain='$namapeminjamlainlain',
                        tanggalpinjamlainlain='$tanggalpinjamlainlain',
                        tanggalpengembalianlainlain='$tanggalpengembalianlainlain',
                        keteranganpinjamlainlain='$keteranganpinjamlainlain' WHERE nomorurutlainlain=$nomorurutlainlain";

                        if ($conn->query($sql) === TRUE) {
                            header("Location: lainlain.php");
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
                $sql = "UPDATE d_lainlain SET iddokumenlainlain='$iddokumenlainlain', 
                        jenisdokumenlainlain='$jenisdokumenlainlain', 
                        nodokumenlainlain='$nodokumenlainlain', 
                        tanggallainlain='$tanggallainlain', 
                        keteranganlainlain='$keteranganlainlain', 
                        periodeawallainlain='$periodeawallainlain', 
                        periodeakhirlainlain='$periodeakhirlainlain',
                        notransaksilainlain='$notransaksilainlain',
                        namapeminjamlainlain='$namapeminjamlainlain',
                        tanggalpinjamlainlain='$tanggalpinjamlainlain',
                        tanggalpengembalianlainlain='$tanggalpengembalianlainlain',
                        keteranganpinjamlainlain='$keteranganpinjamlainlain' WHERE nomorurutlainlain=$nomorurutlainlain";

                if ($conn->query($sql) === TRUE) {
                    header("Location: lainlain.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
            // Validasi data (Tambahkan validasi sesuai kebutuhan Anda)
            if (empty($iddokumenlainlain)) {
                $errors['iddokumenlainlain'] = 'ID Dokumen wajib diisi';
            }
            if (empty($jenisdokumenlainlain)) {
                $errors['jenisdokumenlainlain'] = 'Jenis Dokumen wajib diisi';
            }
            if (empty($nodokumenlainlain)) {
                $errors['nodokumenlainlain'] = 'Nomor Dokumen wajib diisi';
            }
            if (empty($namadokumenlainlain)) {
                $errors['namadokumenlainlain'] = 'Nama Dokumen wajib diisi';
            }
            if (empty($tanggallainlain)) {
                $errors['tanggallainlain'] = 'Tanggal wajib diisi';
            }
            if (empty($keteranganlainlain)) {
                $errors['keteranganlainlain'] = 'Keterangan wajib diisi';
            }
            if (empty($periodeawallainlain)) {
                $errors['periodeawallainlain'] = 'Periode Awal wajib diisi';
            }
            if (empty($periodeakhirlainlain)) {
                $errors['periodeakhirlainlain'] = 'Periode Akhir wajib diisi';
            }
            if (empty($notransaksilainlain)) {
                $notransaksilainlain = NULL;
            }
            if (empty($namapeminjamlainlain)) {
                $namapeminjamlainlain = NULL;
            }
            if (empty($tanggalpinjamlainlain)) {
                $tanggalpinjamlainlain = NULL;
            }
            if (empty($tanggalpengembalianlainlain)) {
                $tanggalpengembalianlainlain = NULL;
            }
            if (empty($keteranganpinjamlainlain)) {
                $keteranganpinjamlainlain = NULL;
            }
        }
        $nomorurutlainlain = isset($_GET["nomorurutlainlain"]) ? $_GET["nomorurutlainlain"] : '';

        if ($nomorurutlainlain !== '') {
            $sql = "SELECT * FROM d_lainlain WHERE nomorurutlainlain=$nomorurutlainlain";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $iddokumenlainlain = $row["iddokumenlainlain"];
                $jenisdokumenlainlain = $row["jenisdokumenlainlain"];
                $nodokumenlainlain = $row["nodokumenlainlain"];
                $namadokumenlainlain = $row["namadokumenlainlain"];
                $tanggallainlain = $row["tanggallainlain"];
                $keteranganlainlain = $row["keteranganlainlain"];
                $periodeawallainlain = $row["periodeawallainlain"];
                $periodeakhirlainlain = $row["periodeakhirlainlain"];
                $notransaksilainlain = $row["notransaksilainlain"];
                $namapeminjamlainlain = $row["namapeminjamlainlain"];
                $tanggalpinjamlainlain = $row["tanggalpinjamlainlain"];
                $tanggalpengembalianlainlain = $row["tanggalpengembalianlainlain"];
                $keteranganpinjamlainlain = $row["keteranganpinjamlainlain"];
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
            }
        }
        // Query SQL untuk mengambil nomor terakhir dari tabel
        $sql_get_last_id = "SELECT MAX(iddokumenlainlain) AS last_id FROM d_lainlain";
        $result = $conn->query($sql_get_last_id);

        // Inisialisasi variabel ID Dokumen
        $last_id = 0;

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $last_id = $row['last_id'];
        }
        // Format ID Dokumen menjadi "0001"
        $iddokumenlainlain = sprintf("%04d", $iddokumenlainlain);

        // Simpan data yang sudah dimasukkan oleh pengguna
        $submittedData = $_POST;

        $jenisdokumenlainlain = ''; // Inisialisasi variabel
        if ($nomorurutlainlain !== '') {
            $sql = "SELECT * FROM d_lainlain WHERE nomorurutlainlain=$nomorurutlainlain";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $jenisdokumenlainlain = $row["jenisdokumenlainlain"]; // Mengisi variabel dari hasil database
                // ...
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
            }
        }
        ?>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <input type="hidden" name="nomorurutlainlain" value="<?php echo $nomorurutlainlain; ?>">

            <div>
                <label for="iddokumenlainlain">ID Dokumen:</label>
                <input type="text" name="iddokumenlainlain" required id="iddokumenlainlain" value="<?php echo $iddokumenlainlain; ?>">
                <?php displayError('iddokumenlainlain', $errors); ?>
            </div>

            <div>
                <div class="form-group">
                    <label for="jenisdokumenlainlain">Jenis Dokumen:</label>
                    <select name="jenisdokumenlainlain" id="jenisdokumenlainlain">
                        <option value="Administrasi" <?php echo ($jenisdokumenlainlain === 'Administrasi') ? 'selected' : ''; ?>>Administrasi</option>
                        <option value="Usp" <?php echo ($jenisdokumenlainlain === 'Usp') ? 'selected' : ''; ?>>USP
                        </option>
                        <option value="Retail" <?php echo ($jenisdokumenlainlain === 'Retail') ? 'selected' : ''; ?>>
                            Retail</option>
                        <option value="Jasa" <?php echo ($jenisdokumenlainlain === 'Jasa') ? 'selected' : ''; ?>>Jasa
                        </option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('jenisdokumenlainlain', $errors); ?>
                </div>

                <div>
                    <label for="nodokumenlainlain">Nomor Dokumen:</label>
                    <input type="text" name="nodokumenlainlain" id="nodokumenlainlain" value="<?php echo $nodokumenlainlain; ?>">
                    <?php displayError('nodokumenlainlain', $errors); ?>
                </div>

                <div>
                    <label for="namadokumenlainlain">Nama Dokumen:</label>
                    <span id="file-name">
                        <?php echo (!empty($namadokumenlainlain)) ? $namadokumenlainlain : 'Belum Ada File'; ?>
                    </span>
                    <div class="file-input-wrapper">
                        <input type="file" name="namadokumenlainlain" id="namadokumenlainlain" accept=".pdf" style="display: none;">
                        <label class="file-input-label" for="namadokumenlainlain">Pilih File PDF</label>
                    </div>
                    <?php displayError('namadokumenlainlain', $errors); ?>
                </div>


                <div>
                    <label for="tanggallainlain">Tanggal:</label>
                    <input type="date" name="tanggallainlain" id="tanggallainlain" value="<?php echo $tanggallainlain; ?>">
                    <?php displayError('tanggallainlain', $errors); ?>
                </div>

                <div class="form-group">
                    <label for="keteranganlainlain">Keterangan:</label>
                    <select name="keteranganlainlain" id="keteranganlainlain">
                        <option value="Ready" <?php echo ($keteranganlainlain === 'Ready') ? 'selected' : ''; ?>>Ready
                        </option>
                        <option value="Dipinjam" <?php echo ($keteranganlainlain === 'Dipinjam') ? 'selected' : ''; ?>>
                            Dipinjam</option>
                        <option value="Rusak" <?php echo ($keteranganlainlain === 'Rusak') ? 'selected' : ''; ?>>Rusak
                        </option>
                        <option value="Hilang" <?php echo ($keteranganlainlain === 'Hilang') ? 'selected' : ''; ?>>
                            Hilang</option>
                        <option value="Expired" <?php echo ($keteranganlainlain === 'Expired') ? 'selected' : ''; ?>>
                            Expired</option>
                        <!-- Tambahkan pilihan lainnya sesuai kebutuhan -->
                    </select>
                    <?php displayError('keteranganlainlain', $errors); ?>
                </div>

                <div>
                    <label for="periodeawallainlain">Periode Awal:</label>
                    <input type="date" name="periodeawallainlain" id="periodeawallainlain" value="<?php echo $periodeawallainlain; ?>">
                    <?php displayError('periodeawallainlain', $errors); ?>
                </div>

                <div>
                    <label for="periodeakhirlainlain">Periode Akhir:</label>
                    <input type="date" name="periodeakhirlainlain" id="periodeakhirlainlain" value="<?php echo $periodeakhirlainlain; ?>">
                    <?php displayError('periodeakhirlainlain', $errors); ?>
                </div>

                <hr> <!-- Garis Pembatas -->

                <h2 class="form-heading">Form Peminjaman</h2>
                <!-- Tambahkan atribut "disabled" pada elemen input yang ingin dinonaktifkan -->
                <div>
                    <label for="notransaksilainlain">Nomor Transaksi:</label>
                    <input type="text" name="notransaksilainlain" id="notransaksilainlain" <?php echo ($keteranganlainlain !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $notransaksilainlain; ?>">
                </div>
                <div>
                    <label for="namapeminjamlainlain">Nama Peminjam:</label>
                    <input type="text" name="namapeminjamlainlain" id="namapeminjamlainlain" <?php echo ($keteranganlainlain !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $namapeminjamlainlain; ?>">
                    <?php displayError('namapeminjamlainlain', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpinjamlainlain">Tanggal Pinjam:</label>
                    <input type="date" name="tanggalpinjamlainlain" id="tanggalpinjamlainlain" <?php echo ($keteranganlainlain !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpinjamlainlain; ?>">
                    <?php displayError('tanggalpinjamlainlain', $errors); ?>
                </div>
                <div>
                    <label for="tanggalpengembalianlainlain">Tanggal Pengembalian:</label>
                    <input type="date" name="tanggalpengembalianlainlain" id="tanggalpengembalianlainlain" <?php echo ($keteranganlainlain !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $tanggalpengembalianlainlain; ?>">
                    <?php displayError('tanggalpengembalianlainlain', $errors); ?>
                </div>
                <div>
                    <label for="keteranganpinjamlainlain">Keterangan Pinjam:</label>
                    <input type="text" name="keteranganpinjamlainlain" id="keteranganpinjamlainlain" <?php echo ($keteranganlainlain !== 'Dipinjam') ? 'disabled' : ''; ?> value="<?php echo $keteranganpinjamlainlain; ?>">
                    <?php displayError('keteranganpinjamlainlain', $errors); ?>
                </div>

                <button type="submit">Simpan</button>
                <button type="button" onclick="location.href='lainlain.php'">Batal</button>

        </form>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("namadokumenlainlain");
            const fileNameSpan = document.getElementById("file-name");

            // Event listener ketika ada perubahan pada input file
            fileInput.addEventListener("change", function() {
                const selectedFile = fileInput.files[0]; // Ambil file yang dipilih

                if (selectedFile) {
                    fileNameSpan.textContent = selectedFile.name; // Tampilkan nama file
                } else {
                    fileNameSpan.textContent = "<?php echo (!empty($namadokumenlainlain)) ? $namadokumenlainlain : 'Belum Ada File'; ?>"; // Nama file sebelumnya
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const periodeAwalInput = document.getElementById("periodeawallainlain");
            const periodeAkhirInput = document.getElementById("periodeakhirlainlain");
            const tanggalpinjamlainlain = document.getElementById("tanggalpinjamlainlain");
            const tanggalpengembalianlainlain = document.getElementById("tanggalpengembalianlainlain");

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
            const tanggallainlainInput = document.getElementById("tanggallainlain");
            const tanggalpinjamlainlain = document.getElementById("tanggalpinjamlainlain");


            // Dapatkan tanggal saat ini
            const today = new Date();

            // Format tanggal saat ini menjadi "YYYY-MM-DD"
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, "0"); // Tambahkan 1 karena bulan dimulai dari 0
            const day = today.getDate().toString().padStart(2, "0");

            const formattedDate = `${year}-${month}-${day}`;

            // Set nilai default pada elemen input tanggal
            tanggallainlainInput.value = formattedDate;
            tanggalpinjamlainlain.value = formattedDate;
        });

        document.addEventListener("DOMContentLoaded", function() {
            const iddokumenlainlainInput = document.getElementById("iddokumenlainlain");
            const keteranganlainlainSelect = document.getElementById("keteranganlainlain");
            const notransaksilainlainInput = document.getElementById("notransaksilainlain");
            const tanggalpinjamlainlainInput = document.getElementById("tanggalpinjamlainlain");
            const tanggalpengembalianlainlainInput = document.getElementById("tanggalpengembalianlainlain");
            const namapeminjamlainlainInput = document.getElementById("namapeminjamlainlain");
            const keteranganpinjamlainlainInput = document.getElementById("keteranganpinjamlainlain");

            // Fungsi untuk mengaktifkan/menonaktifkan elemen input
            function toggleInputs(disabled) {
                notransaksilainlainInput.disabled = disabled;
                tanggalpinjamlainlainInput.disabled = disabled;
                tanggalpengembalianlainlainInput.disabled = disabled;
                namapeminjamlainlainInput.disabled = disabled;
                keteranganpinjamlainlainInput.disabled = disabled;

                // Set nilai elemen input menjadi string kosong jika dinonaktifkan
                if (disabled) {
                    notransaksilainlainInput.value = "";
                    tanggalpinjamlainlainInput.value = "";
                    tanggalpengembalianlainlainInput.value = "";
                    namapeminjamlainlainInput.value = "";
                    keteranganpinjamlainlainInput.value = "";
                }
            }

            // Fungsi untuk mengisi nomor transaksi dan tanggal pinjam
            function fillTransactionInfo() {
                const today = new Date();
                const year = today.getFullYear();
                const month = (today.getMonth() + 1).toString().padStart(2, "0");
                const day = today.getDate().toString().padStart(2, "0");
                const formattedDate = `${year}-${month}-${day}`;
                const lastDocumentId = parseInt(iddokumenlainlainInput.value);

                if (isNaN(lastDocumentId)) {
                    notransaksilainlainInput.value = ""; // Kosongkan nomor transaksi
                } else {
                    // Format nomor transaksi menjadi "0001" yang mengikuti ID dokumen
                    notransaksilainlainInput.value = lastDocumentId.toString().padStart(4, "0");
                }

                tanggalpinjamlainlainInput.value = formattedDate;
            }

            // Panggil fungsi saat halaman dimuat
            toggleInputs(keteranganlainlainSelect.value !== 'Dipinjam');

            // Tambahkan event listener untuk mengubah status elemen input ketika pilihan "Keterangan" berubah
            keteranganlainlainSelect.addEventListener("change", function() {
                const selectedValue = keteranganlainlainSelect.value;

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