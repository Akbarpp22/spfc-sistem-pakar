<?php
/**
 * Fungsi PHP: convertToBold
 * Deskripsi: Mengubah teks yang diapit oleh '**' (contoh: **teks**) menjadi teks tebal HTML (<strong>teks</strong>).
 * Berguna untuk memformat data yang diambil dari database agar ditampilkan tebal di halaman web.
 * @param string $text Teks input yang mungkin mengandung format '**'.
 * @return string Teks yang sudah diformat dengan tag <strong>.
 */
function convertToBold($text) {
    // Menggunakan ekspresi reguler (regex) untuk menemukan pola '**teks**'.
    // '\*\*' mencari dua tanda bintang literal.
    // '(.*?)' menangkap karakter apapun (non-greedy) di antara tanda bintang.
    // '<strong>$1</strong>' mengganti pola yang ditemukan dengan tag <strong> dan teks yang ditangkap ($1).
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}
?>

<?php
// FILE: config.php (Diasumsikan berisi konfigurasi koneksi database, misal $conn)
// Termasuk file konfigurasi database untuk menghubungkan ke MySQL.
include_once "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Rekam Medis | Expert System</title> <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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

        /* Styling dasar untuk elemen <body> */
        body {
            font-family: 'Roboto', sans-serif; /* Font utama */
            background: var(--body-bg); /* Menggunakan variabel CSS untuk background */
            color: var(--body-color); /* Menggunakan variabel CSS untuk warna teks */
            min-height: 100vh; /* Memastikan body memenuhi tinggi viewport minimal */
            margin: 0; /* Menghilangkan margin default browser */
            padding: 0; /* Menghilangkan padding default browser */
            transition: background 0.5s ease, color 0.5s ease; /* Transisi halus untuk perubahan tema */
        }

        /* Styling untuk judul H1 dan H4 */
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

        /* Styling untuk container utama dashboard */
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
            transition: background-color 0.5s ease, border 0.5s ease, box-shadow 0.5s ease; /* Transisi untuk perubahan tema */
            margin-top: 40px; /* Jarak dari judul di atas, konsisten dengan halaman konsultasi */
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
            text-align: left; /* Teks judul rata kiri di header */
            padding: 0.75rem 1.25rem; /* Padding standar Bootstrap untuk card-header */
        }

        /* Styling untuk teks tebal di dalam header kartu */
        .card-header strong {
            white-space: nowrap; /* Mencegah teks melipat (wrap) di layar desktop */
        }

        /* Styling untuk tombol kustom berwarna biru (digunakan juga untuk tombol detail) */
        .btn-custom-blue {
            background-color: var(--toggle-btn-bg); /* Menggunakan variabel warna tombol toggle untuk konsistensi */
            color: var(--toggle-btn-color); /* Menggunakan variabel warna teks tombol toggle */
            font-weight: 600; /* Sedikit tebal */
            border-radius: 50px; /* Sangat membulat */
            padding: 6px 20px; /* Padding internal tombol */
            transition: background-color 0.3s ease, color 0.3s ease; /* Transisi untuk efek hover */
            border: none; /* Tanpa border */
        }
        /* Efek hover untuk tombol kustom biru */
        .btn-custom-blue:hover {
            background-color: #00cc9a; /* Warna hijau sedikit lebih gelap saat hover */
            color: #fff; /* Warna teks putih saat hover */
        }

        /* Styling untuk tombol merah (misalnya untuk hapus) */
        .btn-danger {
            border-radius: 50%; /* Bentuk lingkaran */
            padding: 6px 12px; /* Padding internal tombol */
            font-size: 1.1rem; /* Ukuran ikon di tombol */
            transition: background-color 0.3s ease; /* Transisi untuk efek hover */
            border: none; /* Tanpa border */
        }
        /* Efek hover untuk tombol merah */
        .btn-danger:hover {
            background-color: #e53e3e; /* Warna merah sedikit lebih gelap saat hover */
        }

        /* Styling dasar untuk elemen tabel */
        .table {
            background-color: var(--table-bg) !important; /* Menggunakan variabel untuk background tabel, !important untuk override */
            border-radius: 10px; /* Sudut membulat untuk tabel */
            overflow: hidden; /* Memastikan sudut membulat diterapkan dengan benar */
            width: 100% !important; /* Memastikan tabel memenuhi lebar parent */
            table-layout: auto; /* Otomatis menyesuaikan lebar kolom */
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
            border: none !important; /* Menghilangkan border default Bootstrap */
            transition: color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Styling untuk sel data di body tabel */
        .table tbody tr td {
            color: var(--table-text-color) !important; /* Menggunakan variabel untuk warna teks sel tabel */
            vertical-align: middle; /* Pusatkan konten secara vertikal */
            text-align: center; /* Pusatkan konten secara horizontal */
            border-color: rgba(0, 0, 0, 0.2) !important; /* Sesuaikan warna border agar terlihat di mode gelap/terang */
            white-space: normal !important; /* Izinkan teks melipat (wrap) */
            word-wrap: break-word; /* Memastikan kata panjang melipat */
            transition: color 0.5s ease, border-color 0.5s ease; /* Transisi untuk perubahan tema */
        }
        /* Penyesuaian untuk kolom ketiga (Nama Kambing) agar rata kiri */
        .table tbody tr td:nth-child(3) {
            text-align: left; /* Rata kiri */
            padding-left: 15px; /* Sedikit padding dari kiri */
        }
        /* Efek hover untuk baris tabel */
        .table tbody tr:hover {
            background-color: rgba(0, 255, 200, 0.2); /* Warna hijau transparan saat hover */
            cursor: pointer; /* Kursor berubah menjadi pointer */
        }
        /* Penyesuaian lebar kolom pertama (No) */
        .table tbody tr td:first-child {
            width: 40px; /* Lebar tetap untuk kolom nomor urut */
        }

        /* --- Gaya Tombol Mode Gelap/Terang --- */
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
                padding-top: 60px; /* Menyesuaikan padding atas container untuk memberi ruang tombol */
            }

            /* Penyesuaian card-header untuk layar kecil */
            .card-header {
                text-align: left; /* Pastikan teks header tetap rata kiri */
            }
            .card-header strong {
                white-space: normal; /* Izinkan teks melipat jika terlalu panjang */
            }
        }

        /* Untuk layar sangat kecil (HP kecil) */
        @media (max-width: 576px) { 
            .card {
                margin: 0 -15px; /* Menyesuaikan margin negatif agar kartu tidak overflow di layar sangat kecil */
            }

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
            
            /* Pertahankan penyesuaian card-header untuk layar sangat kecil */
            .card-header {
                text-align: left; /* Pastikan teks header tetap rata kiri */
            }
            .card-header strong {
                white-space: normal; /* Izinkan teks melipat */
                font-size: 1.1rem; /* Menyesuaikan ukuran font untuk teks tebal di header kartu */
            }
            .theme-toggle-button {
                top: 5px; /* Sesuaikan lagi posisi tombol toggle jika perlu */
                width: 30px; /* Ukuran tombol toggle lebih kecil */
                height: 30px;
                font-size: 0.9rem; /* Ukuran ikon tombol toggle lebih kecil */
            }
            .table {
                font-size: 14px; /* Ukuran font tabel lebih kecil */
            }

            .btn-custom-blue {
                padding: 4px 10px; /* Padding tombol lebih kecil */
                font-size: 0.9rem; /* Ukuran font tombol lebih kecil */
            }
        }
        /* Penyesuaian khusus untuk border tabel di mode gelap agar terlihat lebih baik */
        body.dark-mode .table tbody tr td {
            border-color: rgba(255, 255, 255, 0.1) !important; /* Border putih transparan di mode gelap */
        }

    </style>

    <script>
        /**
         * Fungsi JavaScript: Self-executing anonymous function (Immediately Invoked Function Expression - IIFE)
         * Deskripsi: Fungsi ini dijalankan segera setelah script dimuat. Tujuannya adalah untuk mendeteksi
         * dan menerapkan tema (gelap/terang) yang tersimpan di Local Storage atau preferensi sistem pengguna
         * secepat mungkin, sehingga mencegah 'flicker' atau perubahan tampilan yang tiba-tiba saat halaman dimuat.
         */
        (function() {
            try {
                const body = document.body; // Mendapatkan referensi ke elemen <body>
                const currentTheme = localStorage.getItem('theme'); // Mencoba mendapatkan nilai tema dari Local Storage

                // Logika penerapan tema awal:
                if (currentTheme) {
                    // Jika ada tema yang tersimpan di Local Storage, gunakan itu.
                    body.classList.add(currentTheme);
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                    // Jika tidak ada di Local Storage, cek apakah sistem operasi pengguna lebih suka tema terang.
                    body.classList.add('light-mode'); // Jika ya, terapkan 'light-mode'.
                } else {
                    // Jika tidak ada preferensi tersimpan dan preferensi sistem tidak terang, default-nya adalah 'dark-mode'.
                    body.classList.add('dark-mode');
                }
            } catch (e) {
                // Menangkap dan mencatat error jika ada masalah dalam proses penerapan tema awal.
                console.error("Error applying theme on load:", e);
            }
        })();
    </script>
</head>
<body>

<div class="container-fluid dashboard-container">
    <button class="theme-toggle-button" id="themeToggle">
        <i class="fas fa-sun"></i> </button>

    <h1 class="mb-2">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4">Manajemen Data Rekam Medis</h4>
    <div class="header-line"></div> 
    
    <div class="card">
        <div class="card-header">
            <strong>Rekam Medis</strong> </div>
        <div class="card-body">
            <table class="table table-bordered w-100" id="myTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Kambing</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no=1; // Inisialisasi nomor urut
                        // Query SQL untuk mengambil semua data konsultasi, diurutkan berdasarkan tanggal terbaru
                        $sql = "SELECT * FROM konsultasi ORDER BY tanggal DESC";
                        $result = $conn->query($sql); // Menjalankan query

                        // Loop melalui setiap baris hasil query
                        while($row = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $no++; ?></td> <td><?= nl2br(convertToBold($row['tanggal'])); ?></td>
                            <td><?= nl2br(convertToBold($row['nama'])); ?></td>
                            <td>
                                <a class="btn btn-custom-blue" href="?page=rekam&action=detail&id=<?= $row['idkonsultasi']; ?>">
                                    <i class="fas fa-list"></i> </a>
                            </td>
                        </tr>
                    <?php
                        }
                        $conn->close(); // Menutup koneksi database setelah selesai mengambil data
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    /**
     * Fungsi JavaScript: updateToggleIcon(theme)
     * Deskripsi: Mengubah ikon pada tombol mode gelap/terang (matahari atau bulan)
     * berdasarkan tema yang sedang aktif.
     * @param string theme String yang menunjukkan tema saat ini ('light-mode' atau 'dark-mode').
     */
    function updateToggleIcon(theme) {
        const themeToggle = document.getElementById('themeToggle'); // Mendapatkan elemen tombol toggle
        if (themeToggle) { // Memastikan elemen tombol ada sebelum mencoba mengaksesnya
            if (theme === 'light-mode') {
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>'; // Jika tema terang, tampilkan ikon bulan
            } else {
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>'; // Jika tema gelap, tampilkan ikon matahari
            }
        }
    }

    /**
     * Event Listener: $(document).ready(function() { ... });
     * Deskripsi: Kode di dalam fungsi ini akan dieksekusi setelah seluruh dokumen HTML (DOM)
     * sepenuhnya dimuat dan di-parse oleh browser. Ini penting untuk memastikan elemen-elemen
     * yang akan dimanipulasi oleh JavaScript sudah tersedia di halaman.
     */
    $(document).ready(function() {
        // Menginisialisasi plugin DataTables pada tabel dengan ID 'myTable'.
        // Ini akan menambahkan fungsionalitas seperti pencarian, pengurutan, dan paginasi.
        $('#myTable').DataTable();

        const themeToggle = document.getElementById('themeToggle'); // Mendapatkan elemen tombol toggle tema
        const body = document.body; // Mendapatkan elemen <body>
        
        // Panggil fungsi updateToggleIcon untuk mengatur ikon tombol saat halaman pertama kali dimuat.
        // Tema awal diambil dari Local Storage atau preferensi sistem operasi,
        // sesuai dengan logika yang sudah ada di IIFE di bagian <head>.
        updateToggleIcon(localStorage.getItem('theme') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light-mode' : 'dark-mode'));

        // Menambahkan event listener ke tombol toggle untuk mendeteksi klik.
        if (themeToggle) { // Pastikan tombol ada sebelum menambahkan event listener
            themeToggle.addEventListener('click', () => {
                // Ketika tombol diklik, periksa apakah body saat ini memiliki class 'light-mode'.
                if (body.classList.contains('light-mode')) {
                    // Jika saat ini mode terang, alihkan ke mode gelap:
                    body.classList.remove('light-mode'); // Hapus class 'light-mode' dari body
                    body.classList.add('dark-mode'); // Tambahkan class 'dark-mode' ke body
                    localStorage.setItem('theme', 'dark-mode'); // Simpan preferensi 'dark-mode' ke Local Storage
                    updateToggleIcon('dark-mode'); // Perbarui ikon tombol menjadi matahari
                } else {
                    // Jika saat ini mode gelap, alihkan ke mode terang:
                    body.classList.remove('dark-mode'); // Hapus class 'dark-mode' dari body
                    body.classList.add('light-mode'); // Tambahkan class 'light-mode' ke body
                    localStorage.setItem('theme', 'light-mode'); // Simpan preferensi 'light-mode' ke Local Storage
                    updateToggleIcon('light-mode'); // Perbarui ikon tombol menjadi bulan
                }
            });
        }
    });
</script>