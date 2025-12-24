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
        $nomorurutlegalitas = $iddokumenlegalitas = $jenisdokumenlegalitas = $nodokumenlegalitas = $namadokumenlegalitas = $tanggallegalitas = $keteranganlegalitas = $periodeawallegalitas = $periodeakhirlegalitas = $notransaksilegalitas = $namapeminjamlegalitas = $tanggalpinjamlegalitas = $tanggalpengembalianlegalitas = $keteranganpinjamlegalitas = '';
        $errors = array();

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nomorurutlegalitas = $_POST["nomorurutlegalitas"];
            $iddokumenlegalitas = $_POST["iddokumenlegalitas"];
            $jenisdokumenlegalitas = $_POST["jenisdokumenlegalitas"];
            $nodokumenlegalitas = $_POST["nodokumenlegalitas"];
            $tanggallegalitas = $_POST["tanggallegalitas"];
            $keteranganlegalitas = $_POST["keteranganlegalitas"];
            $periodeawallegalitas = $_POST["periodeawallegalitas"];
            $periodeakhirlegalitas = $_POST["periodeakhirlegalitas"];
            $notransaksilegalitas = isset($_POST['notransaksilegalitas']) ? $_POST['notransaksilegalitas'] : '';
            $namapeminjamlegalitas = isset($_POST['namapeminjamlegalitas']) ? $_POST['namapeminjamlegalitas'] : '';
            $tanggalpinjamlegalitas = isset($_POST['tanggalpinjamlegalitas']) ? $_POST['tanggalpinjamlegalitas'] : '';
            $tanggalpengembalianlegalitas = isset($_POST['tanggalpengembalianlegalitas']) ? $_POST['tanggalpengembalianlegalitas'] : '';
            $keteranganpinjamlegalitas = isset($_POST['keteranganpinjamlegalitas']) ? $_POST['keteranganpinjamlegalitas'] : '';

            if (isset($_FILES["namadokumenlegalitas"]) && $_FILES["namadokumenlegalitas"]["error"] == 0) {
                $file_dokumen = $_FILES["namadokumenlegalitas"];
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
                        $namadokumenlegalitas = basename($file_dokumen["name"]);

                        // Selanjutnya, simpan data ke dalam database jika proses pengunggahan file sukses
                        $sql = "UPDATE d_legalitas SET iddokumenlegalitas='$iddokumenlegalitas', 
                        jenisdokumenlegalitas='$jenisdokumenlegalitas', 
                        nodokumenlegalitas='$nodokumenlegalitas', 
                        namadokumenlegalitas='$namadokumenlegalitas', 
                        tanggallegalitas='$tanggallegalitas', 
                        keteranganlegalitas='$keteranganlegalitas', 
                        periodeawallegalitas='$periodeawallegalitas', 
                        periodeakhirlegalitas='$periodeakhirlegalitas',
                        notransaksilegalitas='$notransaksilegalitas',
                        namapeminjamlegalitas='$namapeminjamlegalitas',
                        tanggalpinjamlegalitas='$tanggalpinjamlegalitas',
                        tanggalpengembalianlegalitas='$tanggalpengembalianlegalitas',
                        keteranganpinjamlegalitas='$keteranganpinjamlegalitas' WHERE nomorurutlegalitas=$nomorurutlegalitas";

                        if ($conn->query($sql) === TRUE) {
                            header("Location: legalitas.php");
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
                $sql = "UPDATE d_legalitas SET iddokumenlegalitas='$iddokumenlegalitas', 
                        jenisdokumenlegalitas='$jenisdokumenlegalitas', 
                        nodokumenlegalitas='$nodokumenlegalitas', 
                        tanggallegalitas='$tanggallegalitas', 
                        keteranganlegalitas='$keteranganlegalitas', 
                        periodeawallegalitas='$periodeawallegalitas', 
                        periodeakhirlegalitas='$periodeakhirlegalitas',
                        notransaksilegalitas='$notransaksilegalitas',
                        namapeminjamlegalitas='$namapeminjamlegalitas',
                        tanggalpinjamlegalitas='$tanggalpinjamlegalitas',
                        tanggalpengembalianlegalitas='$tanggalpengembalianlegalitas',
                        keteranganpinjamlegalitas='$keteranganpinjamlegalitas' WHERE nomorurutlegalitas=$nomorurutlegalitas";

                if ($conn->query($sql) === TRUE) {
                    header("Location: legalitas.php");
                    exit(); // Pastikan untuk keluar dari skrip setelah melakukan redirect
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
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
        }
        $nomorurutlegalitas = isset($_GET["nomorurutlegalitas"]) ? $_GET["nomorurutlegalitas"] : '';

        if ($nomorurutlegalitas !== '') {
            $sql = "SELECT * FROM d_legalitas WHERE nomorurutlegalitas=$nomorurutlegalitas";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $iddokumenlegalitas = $row["iddokumenlegalitas"];
                $jenisdokumenlegalitas = $row["jenisdokumenlegalitas"];
                $nodokumenlegalitas = $row["nodokumenlegalitas"];
                $namadokumenlegalitas = $row["namadokumenlegalitas"];
                $tanggallegalitas = $row["tanggallegalitas"];
                $keteranganlegalitas = $row["keteranganlegalitas"];
                $periodeawallegalitas = $row["periodeawallegalitas"];
                $periodeakhirlegalitas = $row["periodeakhirlegalitas"];
                $notransaksilegalitas = $row["notransaksilegalitas"];
                $namapeminjamlegalitas = $row["namapeminjamlegalitas"];
                $tanggalpinjamlegalitas = $row["tanggalpinjamlegalitas"];
                $tanggalpengembalianlegalitas = $row["tanggalpengembalianlegalitas"];
                $keteranganpinjamlegalitas = $row["keteranganpinjamlegalitas"];
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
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
        // Format ID Dokumen menjadi "0001"
        $iddokumenlegalitas = sprintf("%04d", $iddokumenlegalitas);

        // Simpan data yang sudah dimasukkan oleh pengguna
        $submittedData = $_POST;

        $jenisdokumenlegalitas = ''; // Inisialisasi variabel
        if ($nomorurutlegalitas !== '') {
            $sql = "SELECT * FROM d_legalitas WHERE nomorurutlegalitas=$nomorurutlegalitas";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                $jenisdokumenlegalitas = $row["jenisdokumenlegalitas"]; // Mengisi variabel dari hasil database
                // ...
            } else {
                echo "Data kontak tidak ditemukan.";
                exit();
            }
        }
        ?>

        <form method="POST" enctype="multipart/form-data" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
            <input type="hidden" name="nomorurutlegalitas" value="<?php echo $nomorurutlegalitas; ?>">

            <div>
                <label for="iddokumenlegalitas">ID Dokumen:</label>
                <input type="text" name="iddokumenlegalitas" required id="iddokumenlegalitas" value="<?php echo $iddokumenlegalitas; ?>">
                <?php displayError('iddokumenlegalitas', $errors); ?>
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
                    <span id="file-name">
                        <?php echo (!empty($namadokumenlegalitas)) ? $namadokumenlegalitas : 'Belum Ada File'; ?>
                    </span>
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
                        <option value="Hilang" <?php echo ($keteranganlegalitas === 'Hilang') ? 'selected' : ''; ?>>
                            Hilang</option>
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
                <button type="button" onclick="location.href='legalitas.php'">Batal</button>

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
                    fileNameSpan.textContent = "<?php echo (!empty($namadokumenlegalitas)) ? $namadokumenlegalitas : 'Belum Ada File'; ?>"; // Nama file sebelumnya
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
                    periodeAkhirInput.value = formattedDate;
                } else {
                    periodeAkhirInput.value = ""; // Reset nilai periode akhir jika periode awal kosong
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const tanggallegalitasInput = document.getElementById("tanggallegalitas");
            const tanggalpinjamlegalitas = document.getElementById("tanggalpinjamlegalitas");


            // Dapatkan tanggal saat ini
            const today = new Date();

            // Format tanggal saat ini menjadi "YYYY-MM-DD"
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, "0"); // Tambahkan 1 karena bulan dimulai dari 0
            const day = today.getDate().toString().padStart(2, "0");

            const formattedDate = `${year}-${month}-${day}`;

            // Set nilai default pada elemen input tanggal
            tanggallegalitasInput.value = formattedDate;
            tanggalpinjamlegalitas.value = formattedDate;
        });

        document.addEventListener("DOMContentLoaded", function() {
            const iddokumenlegalitasInput = document.getElementById("iddokumenlegalitas");
            const keteranganlegalitasSelect = document.getElementById("keteranganlegalitas");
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
            toggleInputs(keteranganlegalitasSelect.value !== 'Dipinjam');

            // Tambahkan event listener untuk mengubah status elemen input ketika pilihan "Keterangan" berubah
            keteranganlegalitasSelect.addEventListener("change", function() {
                const selectedValue = keteranganlegalitasSelect.value;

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