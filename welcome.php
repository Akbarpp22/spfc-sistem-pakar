<?php
// FILE: config.php (Diasumsikan berisi koneksi database)
include_once "config.php";

// Fungsi PHP untuk mengambil data dari database
// Mengambil jumlah total gejala dari tabel 'gejala'
$gejala = mysqli_query($conn, "SELECT COUNT(*) as total FROM gejala");
$data_gejala = mysqli_fetch_assoc($gejala); // Mengambil hasil query sebagai array asosiatif

// Mengambil jumlah total jenis penyakit dari tabel 'penyakit'
$penyakit = mysqli_query($conn, "SELECT COUNT(*) as total FROM penyakit");
$data_penyakit = mysqli_fetch_assoc($penyakit); // Mengambil hasil query sebagai array asosiatif

// Mengambil jumlah total basis aturan dari tabel 'basis_aturan'
$aturan = mysqli_query($conn, "SELECT COUNT(*) as total FROM basis_aturan");
$data_aturan = mysqli_fetch_assoc($aturan); // Mengambil hasil query sebagai array asosiatif
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Welcome | Expert System</title> <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        /* --- Variabel Warna untuk Tema Gelap/Terang (CSS Custom Properties) --- */
        /* Variabel ini memudahkan perubahan tema secara global */
        /* Mode Gelap (Default) - Warna dominan gelap */
        :root {
            --body-bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364); /* Latar belakang gradient gelap */
            --body-color: #f8f9fa; /* Warna teks umum (putih cerah) */
            --heading-main-color: #f8f9fa; /* Warna judul utama 'EXPERT SYSTEM' (putih) */
            --heading-sub-color: #00ffc8; /* Warna sub-judul 'Diagnosa Penyakit Kambing Etawa' (hijau neon) */
            --header-line-color: #00ffc8; /* Warna garis bawah judul (hijau neon) */
            --card-bg: #1e2a38; /* Warna latar belakang kartu statistik (biru keabu-abuan gelap) */
            --card-border: 1px solid rgba(255,255,255,0.1); /* Border kartu (putih transparan) */
            --card-shadow: 0 0 15px rgba(0, 255, 204, 0.1); /* Bayangan kartu (hijau neon transparan) */
            --card-hover-shadow: 0 0 25px rgba(0, 255, 204, 0.4); /* Bayangan kartu saat hover (lebih terang) */
            --stat-icon-color: #00ffc8; /* Warna ikon statistik di kartu (hijau neon) */
            --stat-number-color: #ffffff; /* Warna angka statistik (putih) */
            --stat-label-color: #c8c8c8; /* Warna label statistik (abu-abu terang) */
            --toggle-btn-bg: #00ffc8; /* Latar belakang tombol toggle (hijau neon) */
            --toggle-btn-color: #0f2027; /* Warna ikon tombol toggle (biru gelap) */
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); /* Bayangan tombol toggle */
        }

        /* Mode Terang - Warna dominan terang, diaktifkan dengan class 'light-mode' pada body */
        body.light-mode {
            --body-bg: linear-gradient(135deg, #e0f2f7, #d0e7ed, #c0dae3); /* Latar belakang gradient terang */
            --body-color: #333; /* Warna teks umum (abu-abu kehitaman) */
            --heading-main-color: #333; /* Warna judul utama 'EXPERT SYSTEM' (abu-abu kehitaman) */
            --heading-sub-color: #000000; /* Warna sub-judul 'Diagnosa Penyakit Kambing Etawa' (hitam pekat) */
            --header-line-color: #000000; /* Warna garis bawah judul (hitam pekat) */
            --card-bg: #ffffff; /* Warna latar belakang kartu statistik (putih) */
            --card-border: 1px solid rgba(0,0,0,0.1); /* Border kartu (hitam transparan) */
            --card-shadow: 0 0 15px rgba(0, 0, 0, 0.05); /* Bayangan kartu (hitam transparan) */
            --card-hover-shadow: 0 0 25px rgba(0, 0, 0, 0.1); /* Bayangan kartu saat hover (lebih terang) */
            --stat-icon-color: #000000; /* Warna ikon statistik di kartu (hitam pekat) */
            --stat-number-color: #333; /* Warna angka statistik (abu-abu kehitaman) */
            --stat-label-color: #555; /* Warna label statistik (abu-abu sedang) */
            --toggle-btn-bg: #add8e6; /* Latar belakang tombol toggle (biru muda) */
            --toggle-btn-color: #0f2027; /* Warna ikon tombol toggle (biru gelap) */
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Bayangan tombol toggle */
        }

        /* Styling dasar untuk body halaman */
        body {
            font-family: 'Roboto', sans-serif; /* Font utama untuk teks */
            margin: 0; /* Menghilangkan margin default browser */
            padding: 0; /* Menghilangkan padding default browser */
            background: var(--body-bg); /* Menggunakan variabel warna background */
            color: var(--body-color); /* Menggunakan variabel warna teks */
            min-height: 100vh; /* Memastikan body memenuhi tinggi viewport minimal */
            transition: background 0.5s ease, color 0.5s ease; /* Transisi halus saat ganti tema */
            overflow-y: auto; /* Memungkinkan scroll vertikal jika konten melebihi tinggi layar */
        }

        /* Styling untuk judul H1 dan H4 */
        h1, h4 {
            font-family: 'Orbitron', sans-serif; /* Font khusus untuk judul */
            transition: color 0.5s ease; /* Transisi halus saat warna judul berubah */
            text-align: center; /* Judul selalu di tengah */
        }

        /* Ukuran font awal untuk layar besar (desktop/laptop) */
        h1 {
            color: var(--heading-main-color); /* Menggunakan variabel warna judul utama */
            font-size: 2.2rem; /* Ukuran font untuk 'EXPERT SYSTEM' */
            margin-top: 0; /* Menghilangkan margin atas agar tidak ada ruang berlebih */
        }

        h4 {
            color: var(--heading-sub-color); /* Menggunakan variabel warna sub-judul */
            font-size: 1.6rem; /* Ukuran font untuk 'Diagnosa Penyakit Kambing Etawa' */
            margin-bottom: 10px; /* Sedikit ruang di bawah sub-judul */
        }

        /* Container utama untuk dashboard */
        .dashboard-container {
            padding: 20px; /* Padding keseluruhan di dalam container */
            text-align: center; /* Konten di tengah */
            position: relative; /* Penting untuk penempatan tombol toggle */
            padding-top: 80px; /* Padding atas khusus untuk memberi ruang tombol toggle */
        }

        /* Styling untuk kartu statistik */
        .card-stat {
            background-color: var(--card-bg); /* Warna latar belakang kartu */
            border: var(--card-border); /* Border kartu */
            border-radius: 15px; /* Sudut membulat */
            transition: transform 0.3s ease, background-color 0.5s ease, box-shadow 0.5s ease, border-color 0.5s ease; /* Transisi untuk efek hover dan perubahan tema */
            box-shadow: var(--card-shadow); /* Bayangan kartu */
        }

        /* Efek saat mouse hover di atas kartu */
        .card-stat:hover {
            transform: translateY(-5px); /* Kartu sedikit naik */
            box-shadow: var(--card-hover-shadow); /* Bayangan menjadi lebih menonjol */
        }

        /* Styling untuk ikon di dalam kartu statistik */
        .stat-icon {
            font-size: 40px; /* Ukuran ikon */
            color: var(--stat-icon-color); /* Warna ikon */
            transition: color 0.5s ease; /* Transisi warna saat ganti tema */
        }

        /* Styling untuk angka di dalam kartu statistik */
        .stat-number {
            font-size: 32px; /* Ukuran angka */
            font-weight: bold; /* Tebal */
            color: var(--stat-number-color); /* Warna angka */
            transition: color 0.5s ease; /* Transisi warna saat ganti tema */
        }

        /* Styling untuk label di bawah angka statistik */
        .stat-label {
            font-size: 14px; /* Ukuran font label */
            color: var(--stat-label-color); /* Warna label */
            letter-spacing: 1px; /* Jarak antar huruf */
            transition: color 0.5s ease; /* Transisi warna saat ganti tema */
        }

        /* Styling untuk garis pembatas di bawah judul */
        .header-line {
            border-bottom: 2px solid var(--header-line-color); /* Garis bawah solid */
            width: 80px; /* Lebar garis */
            margin: 10px auto 20px; /* Margin atas, otomatis tengah, margin bawah */
            transition: border-color 0.5s ease; /* Transisi warna saat ganti tema */
        }

        /* Gaya tombol mode terang/gelap */
        .theme-toggle-button {
            background-color: var(--toggle-btn-bg); /* Warna latar belakang tombol */
            color: var(--toggle-btn-color); /* Warna ikon/teks tombol */
            border: none; /* Tanpa border */
            border-radius: 50%; /* Bentuk lingkaran */
            width: 35px; /* Lebar tombol */
            height: 35px; /* Tinggi tombol */
            display: flex; /* Menggunakan flexbox untuk penataan ikon di tengah */
            justify-content: center; /* Ikon di tengah horizontal */
            align-items: center; /* Ikon di tengah vertikal */
            font-size: 1rem; /* Ukuran ikon */
            cursor: pointer; /* Kursor berubah menjadi pointer saat di-hover */
            box-shadow: var(--toggle-btn-shadow); /* Bayangan tombol */
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.5s ease; /* Transisi untuk efek hover dan perubahan tema */

            position: absolute; /* Posisi absolut relatif terhadap .dashboard-container */
            top: 20px; /* Jarak dari atas container */
            left: 50%; /* Posisi awal di tengah horizontal */
            transform: translateX(-50%); /* Menggeser tombol setengah lebarnya ke kiri agar benar-benar di tengah */
            z-index: 1000; /* Memastikan tombol di atas elemen lain */
        }

        /* Efek saat mouse hover di atas tombol toggle */
        .theme-toggle-button:hover {
            transform: translateX(-50%) scale(1.1); /* Sedikit membesar saat hover */
        }

        /* Memastikan ikon di dalam tombol tidak menerima event pointer */
        .theme-toggle-button .fa-sun,
        .theme-toggle-button .fa-moon {
            pointer-events: none;
        }

        /* --- Media Queries Responsif untuk Penyesuaian Ukuran Font dan Posisi --- */
        /* Digunakan untuk membuat tata letak adaptif terhadap ukuran layar berbeda */

        /* Untuk layar sedang (misal, tablet dalam mode landscape atau laptop kecil) */
        @media (max-width: 992px) { 
            h1 { font-size: 2rem; } /* Ukuran font H1 lebih kecil */
            h4 { font-size: 1.4rem; } /* Ukuran font H4 lebih kecil */
            .dashboard-container {
                padding-top: 70px; /* Padding atas container disesuaikan */
            }
            .theme-toggle-button {
                top: 15px; /* Posisi tombol toggle sedikit lebih ke atas */
                width: 35px; /* Lebar tombol sama */
                height: 35px; /* Tinggi tombol sama */
                font-size: 1rem; /* Ukuran ikon sama */
            }
        }

        /* Untuk layar kecil (misal, tablet dalam mode portrait atau HP besar) */
        @media (max-width: 768px) { 
            .dashboard-container {
                padding: 20px 15px; /* Padding container lebih sedikit */
                padding-top: 60px; /* Padding atas container disesuaikan lagi */
            }
            h1 { font-size: 1.6rem; } /* Ukuran font H1 lebih kecil lagi */
            h4 { font-size: 1.2rem; } /* Ukuran font H4 lebih kecil lagi */
            .theme-toggle-button {
                width: 32px; /* Lebar tombol lebih kecil */
                height: 32px; /* Tinggi tombol lebih kecil */
                font-size: 0.9rem; /* Ukuran ikon lebih kecil */
                top: 15px; /* Posisi tombol toggle tetap */
            }
            .col-md-3 {
                flex: 0 0 80%; /* Kartu mengambil 80% lebar layar */
                max-width: 80%;
            }
        }

        /* Untuk layar sangat kecil (HP kecil) */
        @media (max-width: 576px) { 
            .dashboard-container {
                padding: 15px 10px; /* Padding container paling minimal */
                padding-top: 50px; /* Padding atas container disesuaikan lagi */
            }
            h1 { font-size: 1.3rem; } /* Ukuran font H1 sangat kecil */
            h4 { font-size: 1rem; } /* Ukuran font H4 sangat kecil */
            .header-line {
                width: 60px; /* Garis pembatas lebih pendek */
                margin-bottom: 15px; /* Margin bawah garis lebih kecil */
            }
            .theme-toggle-button {
                top: 10px; /* Posisi tombol toggle paling atas */
                width: 28px; /* Lebar tombol paling kecil */
                height: 28px; /* Tinggi tombol paling kecil */
                font-size: 0.8rem; /* Ukuran ikon paling kecil */
            }
            .col-md-3 {
                flex: 0 0 95%; /* Kartu hampir mengambil seluruh lebar layar */
                max-width: 95%;
            }
            .stat-icon {
                font-size: 35px; /* Ukuran ikon statistik lebih kecil */
            }
            .stat-number {
                font-size: 28px; /* Ukuran angka statistik lebih kecil */
            }
            .stat-label {
                font-size: 13px; /* Ukuran label statistik lebih kecil */
            }
        }
    </style>

    <script>
        // Fungsi JavaScript yang dijalankan segera setelah script dimuat.
        // Tujuannya adalah untuk menerapkan tema (gelap/terang) secepat mungkin untuk menghindari 'flicker' atau perubahan tampilan mendadak.
        (function() {
            try {
                const body = document.body; // Mendapatkan elemen <body>
                const currentTheme = localStorage.getItem('theme'); // Mencoba mendapatkan tema tersimpan dari Local Storage browser

                // Jika ada tema tersimpan di Local Storage, terapkan tema tersebut
                if (currentTheme) {
                    body.classList.add(currentTheme);
                } 
                // Jika tidak ada tema tersimpan, cek preferensi tema sistem operasi pengguna
                else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                    body.classList.add('light-mode'); // Jika sistem memilih mode terang, terapkan 'light-mode'
                } 
                // Jika tidak ada preferensi sistem atau default, terapkan 'dark-mode'
                else {
                    body.classList.add('dark-mode');
                }
            } catch (e) {
                // Menangkap dan mencatat error jika ada masalah dalam menerapkan tema
                console.error("Error applying theme on load:", e);
            }
        })();
    </script>
</head>
<body>

<div class="container dashboard-container text-center">
    <button class="theme-toggle-button" id="themeToggle">
        <i class="fas fa-sun"></i> </button>

    <h1 class="mb-2">EXPERT SYSTEM</h1>
    <h4 class="mb-4">Diagnosa Penyakit Kambing Etawa - Soccer Mania Farm</h4>
    <div class="header-line"></div>

    <div class="row justify-content-center mt-5">
        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4">
                <div class="stat-icon mb-3"><i class="fas fa-brain"></i></div> <div class="stat-number"><?= $data_gejala['total'] ?></div> <div class="stat-label">Gejala Terdeteksi</div> </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4">
                <div class="stat-icon mb-3"><i class="fas fa-dna"></i></div> <div class="stat-number"><?= $data_penyakit['total'] ?></div> <div class="stat-label">Jenis Penyakit</div> </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4">
                <div class="stat-icon mb-3"><i class="fas fa-network-wired"></i></div> <div class="stat-number"><?= $data_aturan['total'] ?></div> <div class="stat-label">Basis Aturan</div> </div>
        </div>
    </div>
</div>

<script>
    // Fungsi JavaScript: updateToggleIcon(theme)
    // Bertanggung jawab untuk mengubah ikon pada tombol mode gelap/terang
    function updateToggleIcon(theme) {
        const themeToggle = document.getElementById('themeToggle'); // Mendapatkan elemen tombol toggle
        if (themeToggle) { // Memastikan elemen tombol ada
            if (theme === 'light-mode') {
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>'; // Jika tema terang, tampilkan ikon bulan
            } else {
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>'; // Jika tema gelap, tampilkan ikon matahari
            }
        }
    }

    // Event Listener: Fungsi ini akan dijalankan setelah seluruh DOM (struktur HTML) selesai dimuat.
    // Ini memastikan semua elemen HTML yang akan dimanipulasi sudah tersedia.
    document.addEventListener('DOMContentLoaded', () => {
        const themeToggle = document.getElementById('themeToggle'); // Mendapatkan elemen tombol toggle tema
        const body = document.body; // Mendapatkan elemen <body>

        // Menentukan tema awal saat halaman dimuat:
        // 1. Prioritas pertama: Cek tema yang tersimpan di Local Storage browser.
        // 2. Jika tidak ada di Local Storage, cek preferensi tema sistem operasi pengguna.
        // 3. Jika tidak ada keduanya, default-nya adalah 'dark-mode'.
        const initialTheme = localStorage.getItem('theme') || 
                                (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light-mode' : 'dark-mode');
        
        // Memperbarui ikon tombol mode gelap/terang sesuai dengan tema awal yang ditentukan.
        updateToggleIcon(initialTheme);

        // Menambahkan event listener ke tombol toggle jika elemen tombol ditemukan.
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                // Ketika tombol diklik, periksa tema saat ini pada elemen <body>.
                if (body.classList.contains('light-mode')) {
                    // Jika saat ini mode terang, ganti ke mode gelap:
                    body.classList.remove('light-mode'); // Hapus class 'light-mode'
                    body.classList.add('dark-mode'); // Tambahkan class 'dark-mode'
                    localStorage.setItem('theme', 'dark-mode'); // Simpan preferensi 'dark-mode' ke Local Storage
                    updateToggleIcon('dark-mode'); // Perbarui ikon tombol menjadi matahari
                } else {
                    // Jika saat ini mode gelap, ganti ke mode terang:
                    body.classList.remove('dark-mode'); // Hapus class 'dark-mode'
                    body.classList.add('light-mode'); // Tambahkan class 'light-mode'
                    localStorage.setItem('theme', 'light-mode'); // Simpan preferensi 'light-mode' ke Local Storage
                    updateToggleIcon('light-mode'); // Perbarui ikon tombol menjadi bulan
                }
            });
        }
    });
</script>

</body>
</html>