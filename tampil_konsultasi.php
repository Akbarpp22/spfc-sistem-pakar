<?php
include_once "config.php";
date_default_timezone_set('Asia/Jakarta');

if (isset($_POST['proses'])) {
    $nmkambing = $_POST['nmkambing'];
    $umur_tahun = (int) $_POST['umur_tahun'];
    $umur_bulan = (int) $_POST['umur_bulan'];
    $umur = '';
    if ($umur_tahun > 0) $umur .= $umur_tahun . ' tahun';
    if ($umur_bulan > 0) {
        if (!empty($umur)) $umur .= ' ';
        $umur .= $umur_bulan . ' bulan';
    }
    if (empty($umur)) $umur = '0 bulan';
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tgl = date('Y-m-d');
    $sql = "INSERT INTO konsultasi VALUES (NULL, '$tgl', '$nmkambing', '$umur', '$jenis_kelamin')";
    mysqli_query($conn, $sql);

    $idgejala = $_POST['idgejala'];
    $sql = "SELECT * FROM konsultasi ORDER BY idkonsultasi DESC";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $idkonsultasi = $row['idkonsultasi'];

    foreach ($idgejala as $idgejalane) {
        $sql = "INSERT INTO detail_konsultasi VALUES ($idkonsultasi, '$idgejalane')";
        mysqli_query($conn, $sql);
    }

    $sql = "SELECT * FROM penyakit";
    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        $idpenyakit = $row['idpenyakit'];
        $jyes = 0;

        $sql2 = "SELECT COUNT(idpenyakit) AS jml_gejala FROM basis_aturan 
                INNER JOIN detail_basis_aturan ON basis_aturan.idaturan = detail_basis_aturan.idaturan 
                WHERE idpenyakit = '$idpenyakit'";
        $jml_gejala = $conn->query($sql2)->fetch_assoc()['jml_gejala'];

        $sql3 = "SELECT idgejala FROM basis_aturan
                INNER JOIN detail_basis_aturan ON basis_aturan.idaturan = detail_basis_aturan.idaturan 
                WHERE idpenyakit = '$idpenyakit'";
        $result3 = $conn->query($sql3);
        while ($row3 = $result3->fetch_assoc()) {
            $idgejalane = $row3['idgejala'];
            $sql4 = "SELECT idgejala FROM detail_konsultasi 
                    WHERE idkonsultasi = '$idkonsultasi' AND idgejala = '$idgejalane'";
            if ($conn->query($sql4)->num_rows > 0) $jyes++;
        }

        $peluang = $jml_gejala > 0 ? round(($jyes / $jml_gejala) * 100, 2) : 0;
        if ($peluang > 0) {
            $sql = "INSERT INTO detail_penyakit VALUES ('$idkonsultasi', '$idpenyakit', '$peluang')";
            mysqli_query($conn, $sql);
        }
    }
    header("Location:?page=konsultasi&action=hasil&idkonsultasi=$idkonsultasi");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Sistem Pakar Penyakit Kambing</title> <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        /* * Bagian CSS ini mendefinisikan Custom Properties (variabel CSS) untuk mengelola warna
         * dan properti lain yang terkait dengan tema gelap dan terang. Ini adalah inti dari fitur mode ganti tema.
         */
        /* --- Variabel Warna: Jantung Tema Gelap/Terang Anda! --- */
        
        /* Mode Gelap (Default): Warna-warna kalem untuk mata */
        /* Variabel-variabel ini berlaku secara default (mode gelap) */
        :root {
            --body-bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364); /* Background body dengan gradien gelap */
            --body-color: #f8f9fa; /* Warna teks umum (putih keabu-abuan) */
            --navbar-bg: #0f2027; /* Background navbar */
            --navbar-text: #f8f9fa; /* Warna teks di navbar */
            --card-bg: #1e2a38; /* Background kartu/kotak informasi */
            --card-border: 1px solid rgba(255,255,255,0.1); /* Border kartu tipis (putih transparan) */
            --card-shadow: 0 0 15px rgba(0, 255, 204, 0.1); /* Efek bayangan kartu (hijau neon transparan) */
            --card-header-bg: #00ffc8; /* Background header kartu (teal terang) */
            --card-header-color: #0f2027; /* Warna teks header kartu (biru gelap) */
            --table-bg: #f0f0f0; /* Background tabel (abu-abu sangat terang) */
            --table-text-color: #000; /* Warna teks tabel (hitam) */
            --table-header-bg: #00ffc8; /* Background header tabel (hijau neon) */
            --table-header-color: #0f2027; /* Warna teks header tabel (biru gelap) */
            --kategori-row-bg: #00ffc8; /* Background baris kategori di tabel (hijau neon) */
            --kategori-row-color: #0f2027; /* Warna teks baris kategori (biru gelap) */
            --input-bg: #2d3e50; /* Background input form (biru gelap) */
            --input-color: #f8f9fa; /* Warna teks input (putih keabu-abuan) */
            --input-border: 1px solid #4a6c8e; /* Border input (biru keabu-abuan) */
            --select-bg: #2d3e50; /* Background selectbox form (biru gelap) */
            --select-color: #f8f9fa; /* Warna teks selectbox (putih keabu-abuan) */
            --select-border: 1px solid #4a6c8e; /* Border selectbox (biru keabu-abuan) */
            --toggle-btn-bg: #00ffc8; /* Background tombol ganti mode (hijau neon) */
            --toggle-btn-color: #0f2027; /* Warna ikon di tombol ganti mode (biru gelap) */
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); /* Bayangan tombol ganti mode */
            --header-line-color: #00ffc8; /* Warna garis di bawah header (hijau neon) */
        }

        /* Mode Terang: Warna-warna cerah dan bersih */
        /* Variabel-variabel ini menimpa yang di atas saat class 'light-mode' ditambahkan ke elemen <body> */
        body.light-mode {
            --body-bg: linear-gradient(135deg, #e0f2f7, #d0e7ed, #c0dae3); /* Background body dengan gradien terang */
            --body-color: #333; /* Warna teks umum (abu-abu gelap) */
            --navbar-bg: #add8e6; /* Background navbar (biru muda) */
            --navbar-text: #0f2027; /* Warna teks di navbar (biru gelap) */
            --card-bg: #ffffff; /* Background kartu/kotak informasi (putih) */
            --card-border: 1px solid rgba(0,0,0,0.1); /* Border kartu tipis (hitam transparan) */
            --card-shadow: 0 0 15px rgba(0, 0, 0, 0.05); /* Efek bayangan kartu (hitam transparan) */
            --card-header-bg: #66b2b2; /* Background header kartu (teal lembut) */
            --card-header-color: #333; /* Warna teks header kartu di mode terang (abu-abu gelap) */
            --table-bg: #ffffff; /* Background tabel (putih) */
            --table-text-color: #333; /* Warna teks tabel (abu-abu gelap) */
            --table-header-bg: #66b2b2; /* Background header tabel (teal lembut) */
            --table-header-color: #333; /* Warna teks header tabel di mode terang (abu-abu gelap) */
            --kategori-row-bg: #e0f2f7; /* Background baris kategori di tabel (biru sangat terang) */
            --kategori-row-color: #333; /* Warna teks baris kategori (abu-abu gelap) */
            --input-bg: #ffffff; /* Background input form (putih) */
            --input-color: #333; /* Warna teks input (abu-abu gelap) */
            --input-border: 1px solid #ced4da; /* Border input (abu-abu netral) */
            --select-bg: #ffffff; /* Background selectbox form (putih) */
            --select-color: #333; /* Warna teks selectbox (abu-abu gelap) */
            --select-border: 1px solid #ced4da; /* Border selectbox (abu-abu netral) */
            --toggle-btn-bg: #add8e6; /* Background tombol ganti mode (biru muda) */
            --toggle-btn-color: #0f2027; /* Warna ikon di tombol ganti mode (biru gelap) */
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Bayangan tombol ganti mode */
            --header-line-color: #66b2b2; /* Warna garis di bawah header (teal lembut) */
        }

        /* --- Gaya Utama Halaman --- */
        body {
            font-family: 'Roboto', sans-serif; /* Font utama */
            background: var(--body-bg); /* Menggunakan variabel CSS untuk background */
            color: var(--body-color); /* Menggunakan variabel CSS untuk warna teks */
            min-height: 100vh; /* Memastikan body memenuhi tinggi viewport minimal */
            transition: background 0.5s ease, color 0.5s ease; /* Transisi halus untuk perubahan tema */
            font-size: 19px; /* Ukuran font default */
            margin: 0; /* Menghilangkan margin default browser */
            padding: 0; /* Menghilangkan padding default browser */
        }

        /* --- Gaya Judul Halaman --- */
        h1, h4 {
            font-family: 'Orbitron', sans-serif; /* Font khusus untuk judul */
            color: var(--body-color); /* Sesuaikan warna h1 dan h4 dengan variabel body-color */
            transition: color 0.5s ease; /* Transisi halus untuk perubahan warna */
            text-align: center; /* Pusatkan teks judul */
        }
        
        /* Overrides Bootstrap's .text-info class untuk sub-judul H4 agar mengikuti tema */
        h4.text-info { 
            color: var(--body-color) !important; /* Gunakan !important untuk menimpa gaya Bootstrap */
        }

        /* Kontainer utama untuk judul dan konten */
        .dashboard-container { 
            padding: 60px 20px; /* Padding atas dan samping agar konten tidak terlalu mepet tepi */
            position: relative; /* Penting untuk posisi absolut tombol toggle tema */
        }

        /* Styling untuk garis dekoratif di bawah judul */
        .header-line {
            border-bottom: 2px solid var(--header-line-color) !important; /* Menggunakan variabel warna header-line-color */
            width: 150px; /* Lebar garis */
            margin: 0 auto 30px auto; /* Pusatkan garis secara horizontal dan beri margin bawah */
            transition: border-color 0.5s ease; /* Transisi halus untuk perubahan warna garis */
        }

        /* --- Gaya Kartu Informasi (Card) --- */
        .card {
            background-color: var(--card-bg); /* Menggunakan variabel untuk background kartu */
            border: var(--card-border); /* Menggunakan variabel untuk border kartu */
            border-radius: 15px; /* Sudut membulat */
            box-shadow: var(--card-shadow); /* Menggunakan variabel untuk bayangan kartu */
            margin-top: 40px; /* Jarak dari judul di atas */
            transition: background-color 0.5s ease, border 0.5s ease, box-shadow 0.5s ease; /* Transisi untuk perubahan tema */
        }

        /* Styling untuk header kartu */
        .card-header {
            background-color: var(--card-header-bg); /* Menggunakan variabel untuk background header kartu */
            color: var(--card-header-color); /* Menggunakan variabel untuk warna teks header kartu */
            font-family: 'Orbitron', sans-serif; /* Font khusus untuk header kartu */
            font-weight: 700; /* Tebal */
            font-size: 1.25rem; /* Ukuran font default untuk header kartu */
            border-top-left-radius: 15px; /* Sudut membulat hanya di atas kiri */
            border-top-right-radius: 15px; /* Sudut membulat hanya di atas kanan */
            border-bottom: none; /* Menghilangkan border bawah default Bootstrap */
            transition: background-color 0.5s ease, color 0.5s ease; /* Transisi halus untuk perubahan tema */
            display: flex; /* Menggunakan flexbox untuk menata judul dan tombol toggle (jika ada) */
            justify-content: space-between; /* Judul di kiri, tombol di kanan (jika ada) */
            align-items: center; /* Rata tengah secara vertikal */
        }

        /* --- Gaya Input dan Dropdown Formulir --- */
        .form-control {
            background-color: var(--input-bg); /* Menggunakan variabel untuk background input */
            color: var(--input-color); /* Menggunakan variabel untuk warna teks input */
            border: var(--input-border); /* Menggunakan variabel untuk border input */
            transition: background-color 0.5s ease, color 0.5s ease, border-color 0.5s ease; /* Transisi untuk perubahan tema */
        }

        /* Styling untuk placeholder pada input */
        .form-control::placeholder {
            color: var(--input-color); /* Warna placeholder mengikuti warna teks input */
            opacity: 0.7; /* Sedikit transparan */
        }

        /* Styling saat input difokuskan (diklik/diisi) */
        .form-control:focus {
            background-color: var(--input-bg); /* Background tetap saat fokus */
            color: var(--input-color); /* Warna teks tetap saat fokus */
            border-color: var(--card-header-bg); /* Warna border berubah menjadi warna header kartu */
            box-shadow: 0 0 0 0.2rem rgba(0, 255, 204, 0.25); /* Efek bayangan saat fokus */
        }

        /* Styling khusus untuk elemen <select> (dropdown) */
        select.form-control {
            background-color: var(--select-bg); /* Menggunakan variabel untuk background selectbox */
            color: var(--select-color); /* Menggunakan variabel untuk warna teks selectbox */
            border: var(--select-border); /* Menggunakan variabel untuk border selectbox */
        }

        /* --- Gaya Tombol "Proses" --- */
        .btn-custom-danger {
            background-color: #e53e3e; /* Warna merah */
            color: white; /* Warna teks putih */
            font-weight: bold; /* Teks tebal */
            border-radius: 50px; /* Sangat membulat */
            padding: 8px 20px; /* Padding internal tombol */
            border: none; /* Tanpa border */
            transition: background-color 0.3s ease; /* Transisi untuk efek hover */
        }
        /* Efek hover untuk tombol "Proses" */
        .btn-custom-danger:hover {
            background-color: #c53030; /* Warna merah sedikit lebih gelap saat hover */
        }

        /* --- Gaya Tabel Gejala yang Jelas --- */
        .table {
            background-color: var(--table-bg) !important; /* Menggunakan variabel untuk background tabel, !important untuk override */
            border-radius: 10px; /* Sudut membulat untuk tabel */
            transition: background-color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Styling untuk header tabel */
        .table thead {
            background-color: var(--table-header-bg) !important; /* Menggunakan variabel untuk background header tabel */
            transition: background-color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Styling untuk sel header tabel */
        .table thead th {
            color: var(--table-header-color) !important; /* Menggunakan variabel untuk warna teks header tabel */
            font-family: 'Orbitron', sans-serif; /* Font khusus untuk header tabel */
            text-align: center; /* Teks di tengah */
            transition: color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Styling untuk sel data di body tabel */
        .table tbody td {
            color: var(--table-text-color) !important; /* Menggunakan variabel untuk warna teks sel tabel */
            text-align: center; /* Pusatkan konten secara horizontal */
            transition: color 0.5s ease; /* Transisi untuk perubahan tema */
            border-color: rgba(0, 0, 0, 0.2) !important; /* Sesuaikan warna border agar terlihat di mode gelap/terang */
        }
        /* Penyesuaian untuk kolom ketiga (Nama Gejala) agar rata kiri */
        .table tbody td:nth-child(3) {
            text-align: left !important; /* Rata kiri */
        }
        /* Styling khusus untuk baris kategori gejala */
        .table tbody tr.kategori-row {
            background-color: var(--kategori-row-bg); /* Menggunakan variabel untuk background kategori */
            color: var(--kategori-row-color); /* Menggunakan variabel untuk warna teks kategori */
            font-weight: 700; /* Teks tebal */
            transition: background-color 0.5s ease, color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Penyesuaian khusus untuk border tabel di mode gelap agar terlihat lebih baik */
        body.dark-mode .table tbody tr td {
            border-color: rgba(255, 255, 255, 0.1) !important; /* Border putih transparan di mode gelap */
        }

        /* --- Gaya Tombol Mode Gelap/Terang di Header Card --- */
        .theme-toggle-button {
            background-color: var(--toggle-btn-bg); /* Menggunakan variabel untuk background tombol */
            color: var(--toggle-btn-color); /* Menggunakan variabel untuk warna ikon tombol */
            border: none; /* Tanpa border */
            border-radius: 50%; /* Bentuk lingkaran */
            width: 40px; /* Lebar tombol */
            height: 40px; /* Tinggi tombol */
            display: flex; /* Menggunakan flexbox untuk penataan ikon di tengah */
            justify-content: center; /* Pusatkan ikon horizontal */
            align-items: center; /* Pusatkan ikon vertikal */
            font-size: 1.2rem; /* Ukuran ikon */
            cursor: pointer; /* Kursor berubah menjadi pointer */
            box-shadow: var(--toggle-btn-shadow); /* Menggunakan variabel untuk bayangan tombol */
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.5s ease; /* Transisi untuk efek hover dan perubahan tema */

            /* Posisi baru: di atas dan tengah judul 'EXPERT SYSTEM' */
            position: absolute; /* Posisi absolut relatif terhadap parent terdekat yang di-position (dashboard-container) */
            top: 10px; /* Jarak dari tepi atas container */
            left: 50%; /* Pindahkan ke tengah horizontal dari parent */
            transform: translateX(-50%); /* Geser kembali tombol ke kiri sebesar setengah lebarnya agar benar-benar di tengah */
            z-index: 1000; /* Pastikan tombol selalu di atas elemen lain */
        }

        /* Efek hover untuk tombol toggle tema */
        .theme-toggle-button:hover {
            transform: scale(1.1) translateX(-50%); /* Sedikit membesar dan tetap di tengah saat hover */
        }

        /* Memastikan ikon di dalam tombol tidak menerima event pointer */
        .theme-toggle-button .fa-sun,
        .theme-toggle-button .fa-moon {
            pointer-events: none;
        }

        /* Menambahkan gaya untuk label form agar mengikuti variabel warna */
        label {
            color: var(--body-color); /* Warna label mengikuti warna teks body */
            transition: color 0.5s ease; /* Transisi halus untuk perubahan warna */
        }

        /* --- Media Queries Responsif --- */
        /* Penyesuaian tata letak dan ukuran elemen untuk berbagai ukuran layar */

        /* Untuk layar sedang (tablet dalam mode landscape atau laptop kecil) */
        @media (max-width: 992px) { 
            h1 { font-size: 2.2rem; } /* Ukuran font H1 */
            h4 { font-size: 1.3rem; } /* Ukuran font H4 */
        }

        /* Untuk layar kecil (tablet dalam mode portrait atau HP besar) */
        @media (max-width: 768px) { 
            h1 { font-size: 1.8rem; } /* Ukuran font H1 lebih kecil */
            h4 { font-size: 1.1rem; } /* Ukuran font H4 lebih kecil */
            .theme-toggle-button {
                width: 35px; /* Lebar tombol toggle lebih kecil */
                height: 35px; /* Tinggi tombol toggle lebih kecil */
                font-size: 1rem; /* Ukuran ikon tombol toggle lebih kecil */
                top: 5px; /* Sesuaikan posisi tombol toggle agar lebih dekat ke atas */
            }
            .dashboard-container {
                /* Tambahkan padding-top untuk memberi ruang di atas judul saat tombol berada di sana */
                padding-top: 60px; /* Nilai ini bisa disesuaikan */
            }
        }

        /* Untuk layar sangat kecil (HP kecil) */
        @media (max-width: 576px) { 
            .dashboard-container {
                padding: 30px 10px; /* Padding container lebih kecil */
                padding-top: 60px; /* Memastikan padding-top cukup juga untuk layar sangat kecil */
            }
            h1 { font-size: 1.5rem; } /* Ukuran font H1 lebih kecil */
            h4 { font-size: 0.9rem; } /* Ukuran font H4 lebih kecil */
            .header-line {
                width: 100px; /* Lebar garis lebih pendek */
                margin-bottom: 20px; /* Margin bawah garis lebih kecil */
            }
            .card {
                margin: 0 -15px; /* Menyesuaikan margin negatif agar kartu tidak overflow di layar sangat kecil */
            }
            .theme-toggle-button {
                top: 5px; /* Sesuaikan lagi posisi tombol toggle jika perlu */
                width: 30px; /* Ukuran tombol lebih kecil di layar sangat kecil */
                height: 30px;
                font-size: 0.9rem; /* Ukuran ikon tombol lebih kecil */
            }
        }
    </style>
</head>
<body>

<div class="container-fluid dashboard-container">
    <button class="theme-toggle-button" id="themeToggle">
        <i class="fas fa-sun"></i> </button>

    <h1 class="mb-2">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4">Diagnosa Penyakit Kambing Etawa</h4>
    <div class="header-line"></div>

    <div class="card">
        <form action="" method="POST" name="Form" onsubmit="return validasiForm()">
            <div class="card-header">
                <strong>Konsultasi Penyakit</strong> </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="nmkambing">Nama Kambing</label> 
                    <input type="text" class="form-control" id="nmkambing" name="nmkambing" maxlength="50" required>

                    <label>Umur</label> 
                    <div class="form-row">
                        <div class="col">
                            <input type="number" class="form-control" name="umur_tahun" min="0" placeholder="Tahun">
                        </div>
                        <div class="col">
                            <input type="number" class="form-control" name="umur_bulan" min="0" max="11" placeholder="Bulan">
                        </div>
                    </div>

                    <label for="jenis_kelamin">Jenis Kelamin</label> 
                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Jantan">Jantan</option>
                        <option value="Betina">Betina</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih gejala-gejala berikut:</label> 
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="30px"></th> <th width="30px">No.</th> <th>Nama Gejala</th> </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Pastikan file konfigurasi database sudah terhubung
                            // Asumsi 'config.php' berisi koneksi database ($conn)
                            include_once "config.php"; 
                            // Query SQL untuk mengambil semua kategori gejala, diurutkan berdasarkan nama kategori
                            $sqlKategori = "SELECT * FROM kategori_gejala ORDER BY nmkategori ASC";
                            $resultKategori = $conn->query($sqlKategori); // Menjalankan query kategori

                            $no = 1; // Inisialisasi nomor urut gejala
                            // Memeriksa apakah ada kategori gejala yang ditemukan
                            if ($resultKategori->num_rows > 0) {
                                // Loop melalui setiap kategori gejala
                                while ($kat = $resultKategori->fetch_assoc()) {
                                    // Menampilkan baris sebagai header kategori
                                    echo "<tr class='kategori-row'>";
                                    echo "<td colspan='3'>Kategori: " . htmlspecialchars($kat['nmkategori']) . "</td>"; // Menampilkan nama kategori
                                    echo "</tr>";

                                    $idkategori = $kat['idkategori']; // Mendapatkan ID kategori saat ini
                                    // Query SQL untuk mengambil gejala di bawah setiap kategori, diurutkan berdasarkan nama gejala
                                    $sqlGejala = "SELECT * FROM gejala WHERE idkategori = '$idkategori' ORDER BY nmgejala ASC";
                                    $resultGejala = $conn->query($sqlGejala); // Menjalankan query gejala

                                    // Memeriksa apakah ada gejala dalam kategori ini
                                    if ($resultGejala->num_rows > 0) {
                                        // Loop melalui setiap gejala dalam kategori
                                        while ($gejala = $resultGejala->fetch_assoc()) {
                                            echo "<tr>";
                                            // Checkbox untuk memilih gejala, dengan value idgejala
                                            echo "<td><input type='checkbox' class='check-item' name='idgejala[]' value='" . $gejala['idgejala'] . "'></td>";
                                            echo "<td>" . $no++ . "</td>"; // Menampilkan nomor urut dan menginkrementasi
                                            echo "<td>" . htmlspecialchars($gejala['nmgejala']) . "</td>"; // Menampilkan nama gejala
                                            echo "</tr>";
                                        }
                                    } else {
                                        // Pesan jika tidak ada gejala pada kategori tertentu
                                        echo "<tr><td colspan='3'>Tidak ada gejala pada kategori ini.</td></tr>";
                                    }
                                }
                            } else {
                                // Pesan jika tidak ada kategori gejala sama sekali
                                echo "<tr><td colspan='3'>Kategori gejala tidak ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <input class="btn btn-custom-danger" type="submit" name="proses" value="Proses">
            </div>
        </form>
    </div>
</div>

<script>
// Fungsi JavaScript: validasiForm()
// Deskripsi: Memastikan bahwa pengguna telah memilih setidaknya satu gejala
// sebelum formulir dapat disubmit. Ini mencegah konsultasi kosong.
function validasiForm() {
    var checkbox = document.getElementsByName("idgejala[]"); // Mendapatkan semua elemen checkbox dengan nama 'idgejala[]'
    var isChecked = false; // Flag untuk melacak apakah setidaknya satu checkbox terpilih

    // Loop melalui semua checkbox gejala
    for (var i = 0; i < checkbox.length; i++) {
        if (checkbox[i].checked) { // Jika checkbox saat ini terpilih
            isChecked = true; // Set flag menjadi true
            break; // Keluar dari loop karena sudah ditemukan satu yang terpilih
        }
    }

    // Jika tidak ada checkbox yang terpilih setelah loop
    if (!isChecked) {
        alert("Penting! Anda harus memilih setidaknya satu gejala untuk memulai konsultasi."); // Tampilkan pesan peringatan
        return false; // Mencegah formulir disubmit
    }
    return true; // Izinkan formulir disubmit jika setidaknya satu gejala terpilih
}

// Logika Mode Gelap/Terang: Bikin website cerdas!
// Mendapatkan referensi ke tombol toggle tema dan elemen body
const themeToggle = document.getElementById('themeToggle');
const body = document.body;
// Mendapatkan tema yang tersimpan di Local Storage (jika ada)
const currentTheme = localStorage.getItem('theme');

// Logika penerapan tema awal saat halaman dimuat:
if (currentTheme) {
    // Jika ada tema yang tersimpan di Local Storage, terapkan tema tersebut
    body.classList.add(currentTheme);
    updateToggleIcon(currentTheme); // Perbarui ikon tombol sesuai tema
} else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
    // Jika tidak ada tema di Local Storage, cek preferensi sistem operasi pengguna
    // Jika sistem operasi lebih suka tema terang
    body.classList.add('light-mode'); // Terapkan tema terang
    updateToggleIcon('light-mode'); // Perbarui ikon tombol menjadi bulan
} else {
    // Jika tidak ada preferensi di Local Storage dan preferensi sistem bukan terang,
    // default-nya adalah mode gelap
    body.classList.add('dark-mode'); // Terapkan tema gelap
    updateToggleIcon('dark-mode'); // Perbarui ikon tombol menjadi matahari
}

// Menambahkan event listener ke tombol toggle tema
themeToggle.addEventListener('click', () => {
    // Saat tombol diklik, periksa tema saat ini pada elemen body
    if (body.classList.contains('light-mode')) {
        // Jika saat ini mode terang, alihkan ke mode gelap
        body.classList.remove('light-mode'); // Hapus class 'light-mode'
        body.classList.add('dark-mode'); // Tambahkan class 'dark-mode'
        localStorage.setItem('theme', 'dark-mode'); // Simpan preferensi 'dark-mode' ke Local Storage
        updateToggleIcon('dark-mode'); // Perbarui ikon tombol menjadi matahari
    } else {
        // Jika saat ini mode gelap, alihkan ke mode terang
        body.classList.remove('dark-mode'); // Hapus class 'dark-mode'
        body.classList.add('light-mode'); // Tambahkan class 'light-mode'
        localStorage.setItem('theme', 'light-mode'); // Simpan preferensi 'light-mode' ke Local Storage
        updateToggleIcon('light-mode'); // Perbarui ikon tombol menjadi bulan
    }
});

// Fungsi JavaScript: updateToggleIcon(theme)
// Deskripsi: Mengubah ikon pada tombol mode gelap/terang (matahari atau bulan)
// berdasarkan tema yang sedang aktif.
// @param string theme String yang menunjukkan tema saat ini ('light-mode' atau 'dark-mode').
function updateToggleIcon(theme) {
    if (theme === 'light-mode') {
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>'; // Jika tema terang, tampilkan ikon bulan
    } else {
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>'; // Jika tema gelap, tampilkan ikon matahari
    }
}
</script>

</body>
</html>