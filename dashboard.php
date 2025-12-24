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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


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
            background-color: #007BFF;
            color: #fff;
        }

        td:nth-child(3) {
            text-align: left;
        }

        td:nth-child(4) {
            text-align: left;
        }

        td:nth-child(5) {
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
            background-color: #007BFF;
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
            background-color: #0056b3;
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

        .main-content {
            /* ... (style lainnya) ... */
            transform: translateX(0);
            /* Awalnya tanpa pergeseran */
            transition: transform 0.3s ease-in-out;
            /* Tambahkan transisi dengan durasi 0.3 detik */
            padding-right: 10px;
            /* Atur jarak yang Anda inginkan */
            margin-top: 0px;
            flex: 1;
            width: 100%;


        }

        .main-content h1 {
            /* pastikan tidak ada properti yang membatasi lebar atau tinggi */
            width: auto;
            height: auto;
        }

        .main-content .document-logo {
            display: flex;
            align-items: center;
            /* Mengatur posisi vertikal elemen dalam .document-logo ke tengah */
            ;
            text-align: center;
            margin-top: 20px;
            /* Atur jarak dari teks "Selamat Datang" */
            padding: 10px;
            /* Ruang padding untuk logo */
            max-width: 250px;
            /* Atur lebar maksSimum logo */
            margin-right: auto;
            color: white;
            transition: background-color 0.3s ease-in-out;
            text-decoration: none;
            transform: scale(1);
            /* Nilai awal untuk skala elemen */
            background-color: #52CCCC;
            /* Atur warna latar belakang */
        }

        .main-content .document-logo:hover {
            opacity: 0.5;
            /* Opacity turun saat hover */
            color: black;
            /* Ubah warna teks saat dihover */
            transform: scale(1.1);
            /* Nilai akhir untuk skala elemen saat hover */

        }

        /* Style untuk gambar folder */
        .main-content .folder-icon {
            width: 80px;
            /* Atur lebar gambar sesuai keinginan Anda */
        }

        /* Style untuk teks Dokumen */
        .main-content .document-text {
            margin-left: 15px;
            /* Jarak kiri antara gambar dan teks */
        }

        .chart-container {
            width: 1050px;
            /* Sesuaikan lebar chart */
            margin-left: auto;
            /* Geser chart ke kanan */
        }

        .content-wrapper {
            display: flex;
            flex-direction: row-reverse;
            /* Mengganti urutan tata letak flexbox */
            align-items: flex-start;
            /* Menyusun elemen di bagian atas vertikal */
        }


        /* ----------------------------------------------- */

        /* tampilan dashboard baru 8/

   /* Gaya untuk item dokumen */
        .document-item {
            background-color: #fff;
            width: 360px;
            /* Atur lebar sesuai keinginan Anda */
            /* Sesuaikan ruang dalam item */
            height: 130px;
            /* Sesuaikan tinggi sesuai keinginan Anda */
            margin-bottom: 20px;
            margin-left: 20px;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            transition: box-shadow 0.3s ease;
            /* Animasi efek shadow selama 0.3 detik */

        }


        /* Gaya untuk ikon folder dalam item dokumen */
        .folder-icon {
            width: 80px;
            /* Atur lebar gambar sesuai keinginan Anda */
            height: auto;
            margin-right: 5px;
            /* Ruang antara ikon dan teks */
            margin-left: 40px
        }

        /* Gaya untuk teks dalam item dokumen */
        .document-text {
            font-size: 18px;
            font-weight: bold;
            flex-grow: 1;
            /* Memanjangkan teks sehingga mengisi ruang yang tersisa */
            margin: 0;
            /* Menghilangkan margin agar tidak ada ruang ekstra di sekitar teks */
        }

        /* CSS untuk mengatur tampilan ikon */
        .document-item i {
            font-size: 70px;
            margin-right: 5px;
            color: #000;
            margin-left: 20px;
        }

        /* CSS untuk mengatur tampilan document-text (h3) */
        .document-text {
            font-size: 23px;
            font-weight: bold;
            flex-grow: 1;
            margin: 0;
            text-align: center;
            /* Mengatur teks menjadi tengah */
        }

        /* CSS untuk mengatur tampilan document-count */
        .document-count {
            font-size: 20px;
            /* Sesuaikan ukuran font sesuai preferensi Anda */
            /* Mengatur teks menjadi tengah */
            margin-bottom: 25px;
            /* Atur jarak dari teks di atasnya */
            font-family: Arial;
        }

        /* diagram batang */
        /* CSS untuk chart */
        /* CSS untuk mengatur tampilan diagram batang */
        .chart-container {
            width: 450px;
            height: 569px;
            flex: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Tetapkan diagram di tengah secara horizontal */
            padding: 5px;
            background-color: #fff;
            border-radius: 20px;
            margin: 0;
            margin-left: 5px;
            margin-right: 20px;
            margin-top: 78px;

        }

        .document-item {
            transition: background-color 0.3s ease;
            /* Animasi warna latar belakang selama 0.3 detik */
            text-align: center;
            /* Menengahkan teks di dalam .document-item */
            position: relative;
            color: black;
            /* Tambahkan ini untuk mengubah warna teks */
            font-family: 'Arial', sans-serif;
            /* Tambahkan ini untuk menggunakan jenis font yang sama */


        }

        .document-item:hover {
            background-color: #f0f0f0;
            /* Warna latar belakang saat kursor diarahkan */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            /* Efek shadow saat kursor diarahkan */
            transform: scale(1.1);

        }

        .document-list {
            padding-right: 20px;
        }

        h1 {
            margin-top: 5px;
            /* Atur margin atas */
            padding-bottom: 15px;
            margin-left: 20px;
            font-family: 'Arial', sans-serif;
            /* Tambahkan ini untuk menggunakan jenis font yang sama */

        }

        /* Gaya untuk item dokumen dengan warna tertentu */
        .document-item.legalitas {
            background-color: #FF3531;
            /* Warna merah untuk Legalitas */
        }

        .document-item.operasional {
            background-color: #F0FF1F;
            /* Warna kuning untuk Operasional */
        }

        .document-item.suratmenyurat {
            background-color: #1FFF35;
            /* Warna hijau untuk Surat Menyurat */
        }

        .document-item.lainlain {
            background-color: #1FFFDA;
            /* Warna biru untuk Lain-lain */
        }
    </style>
</head>
<?php
// Menggunakan file koneksi.php
include 'koneksi.php';

// Query untuk mengambil jumlah dokumen dari tabel d_legalitas
$queryLegalitas = "SELECT COUNT(iddokumenlegalitas) as totalLegalitas FROM d_legalitas";
$resultLegalitas = mysqli_query($conn, $queryLegalitas);
$rowLegalitas = mysqli_fetch_assoc($resultLegalitas);
$totalLegalitas = $rowLegalitas['totalLegalitas'];

// Query untuk mengambil jumlah dokumen dari tabel d_operasional
$queryOperasional = "SELECT COUNT(iddokumenoperasional) as totalOperasional FROM d_operasional";
$resultOperasional = mysqli_query($conn, $queryOperasional);
$rowOperasional = mysqli_fetch_assoc($resultOperasional);
$totalOperasional = $rowOperasional['totalOperasional'];

// Query untuk mengambil jumlah dokumen dari tabel d_surat_menyurat
$querySuratMenyurat = "SELECT COUNT(iddokumensuratmenyurat) as totalSuratMenyurat FROM d_suratmenyurat";
$resultSuratMenyurat = mysqli_query($conn, $querySuratMenyurat);
$rowSuratMenyurat = mysqli_fetch_assoc($resultSuratMenyurat);
$totalSuratMenyurat = $rowSuratMenyurat['totalSuratMenyurat'];

// Query untuk mengambil jumlah dokumen dari tabel d_lainlain
$queryLainLain = "SELECT COUNT(iddokumenlainlain) as totalLainLain FROM d_lainlain";
$resultLainLain = mysqli_query($conn, $queryLainLain);
$rowLainLain = mysqli_fetch_assoc($resultLainLain);
$totalLainLain = $rowLainLain['totalLainLain'];

$_SESSION['username'] = $nama; // Ganti $nama_pengguna dengan data sesuai kebutuhan Anda

?>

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
        <div class="content-wrapper">
            <div class="chart-container">
                <canvas id="myChart" width="350px" height="145px"></canvas>
            </div>
            <div class="main-content">
                <h1>Selamat Datang</h1>
                <div class="document-list">
                    <a href="legalitas.php" class="document-item legalitas">
                        <i class="fa fa-list-check folder-icon"></i>
                        <div class="document-text">
                            <h3>Legalitas</h3>
                            <div class="document-count">
                                <?php echo $totalLegalitas; ?> Dokumen
                            </div>
                        </div>
                    </a>

                    <a href="operasional.php" class="document-item operasional">
                        <i class="fa fa-handshake"></i>
                        <div class="document-text">
                            <h3>Operasional</h3>
                            <div class="document-count">
                                <?php echo $totalOperasional; ?> Dokumen
                            </div>
                        </div>
                    </a>

                    <a href="suratmenyurat.php" class="document-item suratmenyurat">
                        <i class="fa fa-envelope-open-text"></i>
                        <div class="document-text">
                            <h3>Surat Menyurat</h3>
                            <div class="document-count">
                                <?php echo $totalSuratMenyurat; ?> Dokumen
                            </div>
                        </div>
                    </a>
                    <a href="lainlain.php" class="document-item lainlain">
                        <i class="fa fa-folder-open"></i>
                        <div class="document-text">
                            <h3>lain-lain</h3>
                            <div class="document-count">
                                <?php echo $totalLainLain; ?> Dokumen
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener("DOMContentLoaded", function() {
            toggleSidebar();
            drawChart(<?php echo json_encode([$totalLegalitas, $totalOperasional, $totalSuratMenyurat, $totalLainLain]); ?>);
        });

        function drawChart(data) {
            // Filter nilai yang tidak terdefinisi (undefined) dan ubah menjadi 0
            var filteredData = data.map(function(value) {
                return typeof value === 'undefined' ? 0 : value;
            });

            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Legalitas', 'Operasional', 'Surat Menyurat', 'Lain-lain'],
                    datasets: [{
                        data: filteredData,
                        backgroundColor: [
                            'rgb(255, 53, 31)',
                            'rgb(240, 255, 31)',
                            'rgb(31, 255, 53)',
                            'rgb(31, 255, 210)',
                        ],
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            position: 'left',
                        }
                    }
                }
            });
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


        function confirmLogout() {
            var confirmLogout = confirm("Anda yakin ingin Logout?");
            if (confirmLogout) {
                window.location.href = 'loginarsip.php';
            }
        }
    </script>
</body>

</html>