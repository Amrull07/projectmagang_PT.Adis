<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['status']) && $_SESSION['status'] != "logged_in") {
    header("location: loginarsip.php?error=login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet">

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Roboto:wght@900&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <title>E-Arsip KOPKAR ADIS</title>
    <style>
        /* CSS untuk tabel */
        table {
            border-collapse: collapse;
            /* Mengatur layout tabel menjadi fixed */

        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        th {
            text-align: center;
            background-color: #1FFF35;
            color: #fff;
        }

        td:nth-child(3) {
            text-align: left;
        }

        td:nth-child(4) {
            text-align: left;
        }

        td:nth-child(7) {
            text-align: left;
        }


        /* CSS untuk tombol aksi */
        .button {
            padding: 4px 8px;
            margin: 3px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .edit-button {
            background-color: #28a745;
            color: #fff;
        }

        .delete-button {
            background-color: #dc3545;
            color: #fff;
        }

        .download-button {
            background-color: #007BFF;
            color: #fff;
        }

        .button:hover {
            opacity: 0.8;
        }

        .icon-link {
            display: inline-block;
            padding: 5px;
            border-radius: 20%;
            /* Untuk membuat ikon menjadi lingkaran */
            text-align: center;
            width: 20px;
            /* Sesuaikan lebar dan tinggi sesuai kebutuhan Anda */
            height: 20px;
            line-height: 20px;
            /* Untuk mengatur vertikal align teks di tengah */
            text-decoration: none;
        }

        .edit-icon {
            background-color: #007BFF;
            /* Warna latar belakang untuk ikon Edit */
            color: #fff;
        }

        .delete-icon {
            background-color: #dc3545;
            /* Warna latar belakang untuk ikon Hapus */
            color: #fff;
        }

        .download-icon {
            background-color: #28a745;
            /* Warna latar belakang untuk ikon Download */
            color: #fff;
        }

        /* Gaya untuk tombol "Tambah Kontak Baru" */
        .add-button {
            display: flex;
            padding: 10px 10px;
            /* Sesuaikan dengan ukuran yang Anda inginkan */
            background-color: #007BFF;
            color: #fff;
            text-decoration: none;
            /* Untuk menghilangkan garis bawah default pada tautan */
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Roboto', sans-serif;
            font-size: 20px;
            /* Ubah ukuran teks sesuai keinginan Anda */
        }

        .add-button i {
            margin-right: 5px;
        }

        .add-button:hover {
            background-color: #0056b3;
            /* Warna latar belakang saat hover */
        }

        table,
        th,
        td {
            font-family: 'Roboto', sans-serif;
            /* Ganti 'Roboto' dengan font family yang Anda inginkan jika diperlukan */
        }

        /* CSS untuk tombol Cetak */
        .print-button {
            padding: 10px 20px;
            background-color: #1FFF35;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Roboto', sans-serif;
            transition: background-color 0.1s ease;
            font-size: 20px;
            /* Ubah ukuran teks sesuai keinginan Anda */

        }

        .print-button i {
            margin-right: 5px;
        }

        .print-button:hover {
            background-color: #1FFF35;
            /* Ubah warna latar belakang saat hover sesuai preferensi Anda */
        }

        /* CSS untuk jarak antara tombol dan tabel */

        .button-group {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
            /* Sesuaikan jarak antara tombol "Cetak" dan "Tambah Dokumen" */
        }

        .dataTables_wrapper .dataTables_paginate {
            float: none;
            text-align: center;
        }

        /* Mengatur Fitur Pagination bagian Halaman */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            background-color: #007BFF;
            color: #fff;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            opacity: 0.5;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            background-color: #ddd;
            color: #333;
            cursor: not-allowed;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #0056b3;
        }

        .dataTables_filter {
            text-align: right;
            /* Menggeser kotak pencarian ke kanan */
            margin-bottom: 20px;
            /* Sesuaikan jarak sesuai dengan preferensi Anda */

        }

        .dataTables_filter label {
            font-weight: bold;
            font-family: 'Roboto', sans-serif;

            /* Menebalkan teks "Search:" */
            margin-right: 50px;
            /* Memberikan jarak antara teks "Search:" dan input pencarian */
        }

        .dataTables_filter input[type="search"] {
            padding: 7px;
            /* Menambahkan ruang di sekitar input pencarian */
            border: 1px solid #ccc;
            /* Memberikan garis tepi pada input pencarian */
            border-radius: 4px;
            /* Membuat sudut sudut input pencarian lebih lembut */
            background-color: #fff;
            /* Mengubah warna latar belakang menjadi putih */
        }

        /* Gaya untuk mengubah warna input pencarian saat fokus */
        .dataTables_filter input[type="search"]:focus {
            outline-color: 007BFF;
            /* Warna garis tepi saat fokus */
            border-color: #007BFF;
            /* Warna garis tepi saat fokus */
        }

        /* Gaya untuk fitur pagination */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            background-color: #007BFF;
            color: #fff;
            font-family: 'Roboto', sans-serif;
            /* Ganti dengan font yang Anda inginkan */
            font-size: 16px;
            /* Sesuaikan ukuran font sesuai preferensi Anda */
        }

        /* Gaya untuk tombol pagination saat hover */
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            opacity: 0.5;
        }

        /* Gaya untuk tombol pagination yang dinonaktifkan */
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            background-color: #ddd;
            color: #333;
            cursor: not-allowed;
            font-family: 'Roboto', sans-serif;
            /* Ganti dengan font yang Anda inginkan */
            font-size: 16px;
            /* Sesuaikan ukuran font sesuai preferensi Anda */
        }

        /* Gaya untuk tombol pagination saat halaman aktif */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #0056b3;
        }

        .navbar {
            background-color: #fff;
            color: #D4D4D4;
            height: 70px;
            position: fixed;
            /* Tambahkan ini */
            width: 100%;
            /* Agar navbar menempel di seluruh lebar layar */
            top: 0;
            /* Posisikan navbar di atas layar */
            z-index: 2;
            /* Tingkatkan z-index agar navbar tumpuk di atas elemen lainnya */
            display: flex;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            list-style: none;
            display: flex;
        }

        .nav-links li {
            margin-right: 20px;
        }

        .nav-links li:last-child {
            margin-right: 0;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #ff4500;
            /* Warna saat hover */
        }

        .sidebar {
            background: linear-gradient(to bottom, #ffffff, #f1f1f1);
            /* Gunakan gradasi warna sesuai keinginan Anda */
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            /* Tambahkan bayangan sesuai preferensi Anda */
            width: 200px;
            height: 100vh;
            position: fixed;
            top: 60px;
            /* Atur jarak dari atas sesuai dengan tinggi navbar */
            left: 0;
            overflow-y: auto;
            z-index: 1;
            /* Menentukan urutan tumpukan elemen */
            transition: width 0.1s ease;
            /* Tambahkan animasi lebar sidebar */
            display: flex;
            flex-direction: column;
            /* Menggunakan flexbox dengan arah kolom */

        }

        .sidebar-links {
            display: flex;
            flex-direction: column;
            /* Menggunakan flexbox dengan arah kolom */

            margin-top: 90px;
            /* Untuk mengatur margin atas secara otomatis (menempel ke bawah) */
        }

        .sidebar-links a {
            color: white;
            /* Warna teks saat normal */
            transition: color 0.3s ease;
            /* Efek transisi saat hover */
            font-family: 'Roboto', sans-serif;
            font-weight: 1000;
            list-style: none;
            text-decoration: none;
            color: #000000;
            background-color: transparent;
            width: 200px;
            height: 70px;
            display: flex;
            align-items: center;
            /* Mengatur posisi ukuran hover vertikal teks ke tengah */
            justify-content: center;
            /* Mengatur posisi teks horizontal teks ke tengah */
            font-size: 20px;

        }

        .sidebar-links a:hover {
            color: #000000;
            /* Warna teks saat hover */
            background-color: #007BFF;
            /* Warna latar belakang saat di-hover */
            width: 200px;
            /* Ubah lebar elemen saat di-hover */
            height: 70px;
            /* Ubah tinggi elemen saat di-hover */
        }

        .sidebar-links a::before {
            content: attr(data-text);
            position: absolute;
            color: white;
            opacity: 0;
            transition: opacity 0.1s ease;
            /* Animasi perubahan opacity teks */
            /* Pusatkan teks ke tengah elemen */

        }

        .sidebar-links a:hover::before {
            opacity: 1;
            /* Munculkan teks saat di-hover */

        }

        /* Membuat konten utama bergeser ke kanan untuk memberi ruang pada sidebar */
        .container {
            margin-left: 200px;
            /* Sesuaikan dengan lebar sidebar */
        }

        .toggle-button {
            font-size: 40px;
            /* Sesuaikan ukuran ikon sesuai dengan kebutuhan Anda */
            color: #fff;
            cursor: pointer;
            position: absolute;
            border: none;
            background-color: none;
            /* Tambahkan properti ini */
            right: 145px;
            padding: 0;
            /* Hapus padding */
            margin: 0;
            /* Hapus margin */
            background-color: transparent;
            /* Atur latar belakang tombol menjadi transparan */
            margin-top: calc((60px - 40px) / 2);
            /* Hitung dan atur margin vertikal */
        }

        .toggle-button img {
            width: 40px;
            /* Sesuaikan dengan lebar yang Anda inginkan */
            height: 40px;
            /* Sesuaikan dengan tinggi yang Anda inginkan */
        }

        .toggle-button:hover {
            opacity: 0.5;
        }

        /* Animasi pergeseran konten */
        .content {
            transition: margin-left 0.1s ease, padding-top 0.1s ease;
            /* Tambahkan animasi pergeseran margin dan padding-top */
            /* Tambahkan animasi pergeseran margin */
            margin-left: 0;
            /* Awalnya tidak bergeser */
            padding-bottom: 30px;
            /* Sesuaikan dengan tinggi navbar */
            padding-left: 10px;
            padding-right: 10px;

        }

        /* Ganti margin kiri saat sidebar ditampilkan */
        .content-shifted {
            margin-left: 200px;
            /* Sesuaikan dengan lebar sidebar */
            padding-top: 60px;
            /* Sesuaikan dengan tinggi navbar */
        }

        /* Mengatur responsif ketika tabel melebihi lebar layar */
        .table-container {
            overflow-x: auto;
            /* Menyediakan pengguliran horizontal */
        }

        body {
            background-color: #DEDEDE;
            margin: 0;
            padding: 0;
        }

        .logo {
            font-family: 'Roboto', sans-serif;
            /* Ruang padding untuk logo */
            font-size: 20px;
            /* Ukuran teks logo */
            color: white;
            /* Warna teks logo */
            display: flex;
            /* Menggunakan display flex untuk mengatur posisi horizontal */
            align-items: center;
            /* Mengatur posisi vertikal elemen dalam .logo ke tengah */
            text-decoration: none;
            /* Menghilangkan garis bawah pada tautan menu */
            position: fixed;
            /* Tambahkan properti ini */
            left: 10px;
            /* Tambahkan properti ini */
            font-weight: bold;
        }

        .logo img {
            width: 80px;
            /* Ubah ukuran gambar logo sesuai kebutuhan Anda */
            height: auto;
            /* Biarkan tinggi gambar disesuaikan secara otomatis */
            margin-right: 10px;
            /* Ruang antara gambar dan teks logo */
        }

        .logout-link {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            display: flex;
            align-items: center;
            position: absolute;
            right: 20px;
            font-size: 23px;
            font-family: 'Roboto', sans-serif;
        }

        .logout-link i {
            margin-right: 5px;
        }

        .logout-link:hover {
            opacity: 0.5;
        }

        .name {
            font-family: 'Open Sans', sans-serif;
            font-family: 'Roboto', sans-serif;
            font-size: 40px;
            /* Sesuaikan ukuran font sesuai keinginan Anda */
            font-weight: 500;
            /* Sesuaikan ketebalan font sesuai keinginan Anda */
            color: black;
            /* Sesuaikan warna font sesuai keinginan Anda */
        }

        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@500&family=Roboto:wght@900&display=swap');

        .logout-link {
            color: #000;
        }

        /* Mengubah warna ikon logout menjadi hitam */
        .logout-link i {
            color: #000;
        }

        .black-icon {
            color: #000;
            /* Warna hitam */
        }

        td.keterangan-dipinjam {
            color: red;
        }

        .select-container {
            position: relative;
            display: inline-block;
            height: 45px;
            /* Sesuaikan tinggi dengan tombol "Cetak" */
        }

        .select-box {
            color: white;
            padding: 4px 8px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: #1FFF35;
            font-family: 'Roboto', sans-serif;
            font-size: 20px;
            margin-right: 5px;
            height: 100%;
            /* Sesuaikan tinggi dengan tombol "Cetak" */
            width: 250px;

        }

        .select-box:focus {
            outline: none;
        }

        .select-container i {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: white;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="logo">
                <img src="kopkars.png" alt="logo">
                <div class="name">E-Arsip KOPKAR ADIS</div>
            </a>
            <a href="javascript:void(0);" onclick="confirmLogout()" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

            <button class="toggle-button" onclick="toggleSidebar()">
                <img src="asoy.png" alt="Menu">
            </button>

        </div>
    </nav>

    </div>

    <aside class="sidebar">
        <div class="sidebar-links">
            <a href="dashboard.php" class="teks-pencet">Dashboard</a>
            <a href="transaksilegalitas.php" class="teks-pencet">Transaksi Dokumen</a>
            <a href="pengaturanakun.php" class="teks-pencet">Pengaturan Akun</a>
        </div>
    </aside>

    <div class="content content-shifted">
        <h1 style="font-family: 'Roboto', sans-serif; font: weight 500px; display:flex; justify-content:center; align-items:center; margin-top: 50px">
            Daftar Transaksi Dokumen Surat Menyurat</h1>
        <div class="table-container">
            <div class="button-container">
                <div class="button-group">
                    <button id="print-button" onclick="printPage()" class="print-button"><i class="fas fa-print"></i>Cetak</button>
                    <div class="select-container">

                        <?php
                        // Dapatkan jenis dokumen dari parameter URL atau sesuai kebutuhan
                        $jenisDokumen = isset($_GET['jenisDokumen']) ? $_GET['jenisDokumen'] : '';

                        // Opsi default pada select box
                        $legalitasSelected = $jenisDokumen === 'legalitas' ? 'selected' : '';
                        $operasionalSelected = $jenisDokumen === 'operasional' ? 'selected' : '';
                        $suratMenyuratSelected = $jenisDokumen === 'suratmenyurat' ? 'selected' : '';
                        $lainlainSelected = $jenisDokumen === 'lainlain' ? 'selected' : '';
                        ?>

                        <select id="jenis-dokumen" class="select-box">
                            <option value="">Pilih Jenis Dokumen</option>
                            <option value="legalitas" <?php echo $legalitasSelected; ?>>legalitas</option>
                            <option value="operasional" <?php echo $operasionalSelected; ?>>Operasional</option>
                            <option value="suratmenyurat" <?php echo $suratMenyuratSelected; ?>>Surat Menyurat</option>
                            <option value="lainlain" <?php echo $lainlainSelected; ?>>lain - lain</option>
                            <!-- Tambahkan lebih banyak opsi sesuai kebutuhan Anda -->
                        </select>
                        <i class="fas fa-chevron-down"></i>

                    </div>
                </div>
                <div id="data-legalitas"></div>


            </div>

            <?php
            include "koneksi.php";

            // Membaca data dari database
            // Mengambil data dari legalitas.php yang memiliki keterangan "Dipinjam"
            $sql = "SELECT * FROM d_suratmenyurat WHERE namapeminjamsuratmenyurat IS NOT NULL AND namapeminjamsuratmenyurat <> ''";

            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table id='myTable' class='display' cellspacing='0' width='100%'>
                <thead>
                    <tr>
                        <th width='20px'>No</th>
                        <th width='20px'>ID Dokumen</th>
                        <th width='100px'>Nama Peminjam</th>
                        <th width='300px'>Nama Dokumen</th>
                        <th width='90px'>Tanggal Pinjam</th>
                        <th width='50px'>Tanggal Pengembalian</th>
                        <th width='90px'>Keterangan</th>
                    </tr>
                </thead>
                <tbody>";

                $nomor_urut = 1; // Inisialisasi nomor urut di luar loop

                while ($row = $result->fetch_assoc()) {

                    $tanggalpinjam = date("d-m-Y", strtotime($row["tanggalpinjamsuratmenyurat"]));

                    // Ubah format tanggal periode awal
                    $tanggalkembali = date("d-m-Y", strtotime($row["tanggalpengembaliansuratmenyurat"]));


                    // Menggunakan str_pad untuk memformat ID menjadi empat angka
                    $formattedID = str_pad($row["notransaksisuratmenyurat"], 4, '0', STR_PAD_LEFT);

                    echo "<tr>
                    <td>" . $nomor_urut . "</td>
                    <td>" . $formattedID . "</td>
                    <td>" . $row["namapeminjamsuratmenyurat"] . "</td>
                    <td>" . $row["namadokumensuratmenyurat"] . "</td>
                    <td>" . $tanggalpinjam . "</td>
                    <td>" . $tanggalkembali . "</td>
                    <td>" . $row["keteranganpinjamsuratmenyurat"] . "</td>
                    </tr>";
                    $nomor_urut++; // Tambahkan nomor urut untuk setiap baris
                }
                echo "</tbody></table>";
            } else {
                echo "<p> </p>";
                echo "<table border='1' width='100%'>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Transaksi</th>
                        <th>Nama Peminjam</th>
                        <th>Nama Dokumen</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td colspan='10' class='center-text'>Belum ada data yang tersimpan.</td>
                    </tr>
                </tbody>
            </table>";
            }

            $conn->close();
            ?>

        </div>
    </div>

    <script>
        // Fungsi untuk memulai pratinjau cetak
        function printPage() {
            var printButton = document.getElementById("print-button");
            printButton.classList.add("print-button-print"); // Menambahkan kelas CSS tambahan
            window.print();
            printButton.classList.remove("print-button-print"); // Menghapus kelas CSS tambahan setelah selesai mencetak
        }

        $(document).ready(function() {
            $('#myTable').DataTable({
                "pageLength": 10, // Menampilkan hanya 5 baris per halaman
                "lengthChange": false, // Menonaktifkan fitur "Show [number] entries"
                "info": false, // Menonaktifkan info "Showing 1 to 10 of 12 entries"
            });
        });

        // Menghapus inisialisasi DataTable sebelumnya (jika ada)
        if ($.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable().destroy();
        }

        function toggleSidebar() {
            var sidebar = document.querySelector('.sidebar');
            var content = document.querySelector('.content');
            var isOpen = getComputedStyle(sidebar).getPropertyValue('width') === '200px';

            if (isOpen) {
                sidebar.style.width = '0';
                content.style.marginLeft = '0';
            } else {
                sidebar.style.width = '200px';
                content.style.marginLeft = '200px';
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            toggleSidebar();

            // Event listener untuk perubahan nilai pada select box
            document.getElementById('jenis-dokumen').addEventListener('change', function() {
                var selectedValue = this.value;

                // Membuat objek yang memetakan nilai select box ke halaman yang sesuai
                var pageMappings = {
                    'legalitas': 'transaksilegalitas.php',
                    'operasional': 'transaksioperasional.php',
                    'suratmenyurat': 'transaksisuratmenyurat.php',
                    'lainlain': 'transaksilainlain.php'
                    // Tambahkan sesuai kebutuhan
                };

                // Memeriksa apakah nilai yang dipilih ada dalam objek pageMappings
                if (pageMappings.hasOwnProperty(selectedValue)) {
                    // Redirect halaman sesuai dengan nilai yang dipilih
                    window.location.href = pageMappings[selectedValue];
                }
            });
        });

        function confirmLogout() {
            var confirmLogout = confirm("Anda yakin ingin Logout?");
            if (confirmLogout) {
                // Jika pengguna mengonfirmasi logout, lakukan proses logout atau redirect ke halaman logout
                window.location.href = 'loginarsip.php'; // Ganti 'proses_logout.php' dengan halaman yang sesuai untuk proses logout
            }
            // Jika pengguna membatalkan, tidak ada tindakan tambahan yang diambil
        }

        // Redirect ke halaman login atau halaman lain yang sesuai
        header("Location: #"); // Ganti "login.php" dengan halaman yang sesuai
        exit();

        // Fungsi untuk mengambil data dari suratmenyurat.php
        function fetchData() {
            fetch('suratmenyurat.php')
                .then(response => response.json())
                .then(data => {
                    // Manipulasi tabel di sini
                    populateTable(data);
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</body>

</html>