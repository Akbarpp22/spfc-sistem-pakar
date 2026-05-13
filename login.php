<?php
// Memulai session PHP. Ini harus selalu berada di baris paling awal dari setiap file PHP
// yang menggunakan session (misalnya untuk menyimpan status login user).
session_start();
// Memasukkan file konfigurasi database. Asumsi file ini berisi detail koneksi ke database,
// seperti $conn (objek koneksi MySQLi).
require "config.php";

// Memeriksa apakah form login telah disubmit.
// 'submit' adalah nama dari tombol submit di form HTML.
if (isset($_POST["submit"])) {
    // Mengambil nilai username dari input form.
    $username = $_POST["username"];
    // Mengambil nilai password dari input form dan mengenkripsinya menggunakan MD5.
    // PENTING: Penggunaan MD5 untuk hashing password TIDAK DIANJURKAN untuk aplikasi modern
    // karena rentan terhadap serangan brute-force dan rainbow table.
    // Disarankan untuk menggunakan fungsi hashing yang lebih kuat seperti password_hash()
    // dan password_verify() yang disediakan oleh PHP.
    $pass = md5($_POST["pass"]); // Gunakan md5 hanya jika database belum mendukung password_hash

    // Menggunakan Prepared Statement untuk mencegah serangan SQL Injection.
    // Ini adalah praktik keamanan terbaik saat berinteraksi dengan database.
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND pass = ?");
    // Mengikat parameter ke prepared statement. 'ss' menunjukkan bahwa ada dua parameter string.
    $stmt->bind_param("ss", $username, $pass);
    // Mengeksekusi prepared statement.
    $stmt->execute();
    // Mendapatkan hasil dari eksekusi query.
    $result = $stmt->get_result();
    // Mengambil satu baris hasil sebagai array asosiatif (jika ada).
    $row = $result->fetch_assoc();

    // Memeriksa apakah ada baris yang ditemukan (artinya username dan password cocok).
    if ($result->num_rows > 0) {
        // Jika login berhasil, set variabel session untuk username dan status login.
        $_SESSION['username'] = $row["username"];
        $_SESSION['status'] = "y"; // 'y' kemungkinan berarti "yes" atau "logged in"
        // Mengarahkan pengguna ke halaman 'index.php' setelah login berhasil.
        header("Location: index.php");
        // Menghentikan eksekusi script setelah redirection.
        exit();
    } else {
        // Jika login gagal (username atau password salah), arahkan kembali ke halaman login
        // dengan parameter 'msg=n' untuk menampilkan pesan error.
        header("Location: ?msg=n");
        // Menghentikan eksekusi script setelah redirection.
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Expert System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        /* --- Variabel Warna: Jantung Tema Gelap/Terang Anda! --- */
        /* Mode Gelap (Default) */
        :root {
            --body-bg: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            --body-color: #f8f9fa;
            --header-footer-bg: #001f33;
            --header-footer-color: #fff;
            --login-card-bg: #1e2a38;
            --login-card-shadow: 0 0 20px rgba(0, 255, 204, 0.2);
            --heading-color: #00ffc8;
            --input-bg: #243b55;
            --input-border: 1px solid #00ffc8;
            --input-color: #fff;
            --input-focus-shadow: 0 0 10px #00ffc8;
            --btn-bg: #00ffc8;
            --btn-color: #001f33;
            --btn-hover-bg: #00ccb0;
            --error-bg: #ff4c4c;
            --error-color: white;
            --toggle-icon-color: #bbb;
            --toggle-btn-bg: #00ffc8;
            --toggle-btn-color: #0f2027;
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* Mode Terang */
        body.light-mode {
            --body-bg: linear-gradient(135deg, #e0f2f7, #d0e7ed, #c0dae3);
            --body-color: #333;
            --header-footer-bg: #add8e6;
            --header-footer-color: #0f2027;
            --login-card-bg: #ffffff;
            --login-card-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            --heading-color: #66b2b2;
            --input-bg: #f8f9fa;
            --input-border: 1px solid #ced4da;
            --input-color: #333;
            --input-focus-shadow: 0 0 10px #66b2b2;
            --btn-bg: #66b2b2;
            --btn-color: #333;
            --btn-hover-bg: #5c9a9a;
            --error-bg: #ff6666;
            --error-color: white;
            --toggle-icon-color: #555;
            --toggle-btn-bg: #add8e6;
            --toggle-btn-color: #0f2027;
            --toggle-btn-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background: var(--body-bg);
            color: var(--body-color);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background 0.5s ease, color 0.5s ease;
            overflow: hidden; /* Mencegah body discroll */
        }

        header, footer {
            background-color: var(--header-footer-bg);
            color: var(--header-footer-color);
            text-align: center;
            padding: 8px 0; /* Padding vertikal dikurangi */
            font-family: 'Orbitron', sans-serif;
            transition: background-color 0.5s ease, color 0.5s ease;
            flex-shrink: 0; /* Memastikan header/footer tidak menyusut */
        }
        
        header h1, footer p {
            margin: 0; /* Menghapus margin default h1 dan p */
            font-size: 1.2rem; /* Disesuaikan untuk h1 header */
        }
        footer p {
            font-size: 0.75rem; /* Disesuaikan untuk p footer */
        }

        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 20px; /* Padding dikurangi */
            position: relative;
            padding-top: 40px; /* Ruang disesuaikan untuk tombol toggle */
            overflow-y: auto; /* Memungkinkan kartu login discroll jika sangat diperlukan, tapi tujuannya untuk menghindari ini */
            -webkit-overflow-scrolling: touch; /* Scrolling halus di iOS */
        }

        .login-card {
            background-color: var(--login-card-bg);
            border-radius: 15px;
            padding: 25px; /* Padding dikurangi */
            width: 100%;
            max-width: 400px; /* Lebar maksimal sedikit lebih kecil */
            box-shadow: var(--login-card-shadow);
            text-align: center;
            transition: background-color 0.5s ease, box-shadow 0.5s ease;
            box-sizing: border-box; /* Memasukkan padding dalam total lebar dan tinggi elemen */
            flex-shrink: 0; /* Mencegah kartu login menyusut terlalu banyak */
        }

        .login-card img.logo {
            max-width: 90px; /* Logo sedikit lebih kecil */
            margin-bottom: 10px; /* Margin dikurangi */
        }

        .login-card h2 {
            font-family: 'Orbitron', sans-serif;
            color: var(--heading-color);
            margin-bottom: 10px; /* Margin dikurangi */
            transition: color 0.5s ease;
            font-size: 1.6rem; /* Ukuran font sedikit lebih kecil */
        }

        .login-card .form-group {
            margin-bottom: 10px; /* Margin antar form group dikurangi */
        }

        .login-card .form-group label {
            font-weight: 500;
            text-align: left;
            display: block;
            color: var(--body-color);
            transition: color 0.5s ease;
            font-size: 0.9rem; /* Ukuran font sedikit lebih kecil */
        }

        .login-card .form-control {
            background-color: var(--input-bg);
            border: var(--input-border);
            color: var(--input-color);
            padding: 0.375rem 0.75rem; /* Padding standar Bootstrap, memastikan konsistensi */
            padding-right: 35px; /* Ruang untuk ikon mata */
            height: auto; /* Biarkan konten menentukan tinggi, penting untuk font kecil */
            min-height: calc(1.5em + .75rem + 2px); /* Menjaga tinggi minimum */
            transition: background-color 0.5s ease, border-color 0.5s ease, color 0.5s ease;
            font-size: 0.85rem; /* Ukuran font sedikit lebih kecil */
        }

        .login-card .form-control::placeholder {
            color: var(--input-color);
            opacity: 0.7;
        }

        .login-card .form-control:focus {
            box-shadow: var(--input-focus-shadow);
            border-color: var(--heading-color);
        }

        .login-card .btn {
            background-color: var(--btn-bg);
            color: var(--btn-color);
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease, color 0.3s ease;
            padding: 8px; /* Padding dikurangi */
            font-size: 0.9rem; /* Ukuran font sedikit lebih kecil */
            margin-top: 15px; /* Sesuaikan margin atas untuk tombol */
        }

        .login-card .btn:hover {
            background-color: var(--btn-hover-bg);
        }

        .error-message {
            background-color: var(--error-bg);
            color: var(--error-color);
            padding: 8px; /* Padding dikurangi */
            border-radius: 5px;
            margin-bottom: 10px; /* Margin dikurangi */
            text-align: center;
            transition: background-color 0.5s ease, color 0.5s ease;
            font-size: 0.8rem; /* Ukuran font sedikit lebih kecil */
        }

        /* --- Penyesuaian Ikon Mata --- */
        .form-group i {
            position: absolute;
            top: 75%; /* Posisikan ikon di tengah vertikal relatif terhadap parent */
            right: 10px; /* Jarak dari tepi kanan */
            transform: translateY(-50%); /* Geser ikon ke atas sebesar setengah tingginya sendiri untuk sentra yang tepat */
            cursor: pointer;
            color: var(--toggle-icon-color);
            font-size: 15px; /* Ukuran ikon */
            user-select: none;
            transition: color 0.5s ease;
        }

        .theme-toggle-button {
            position: absolute;
            top: 15px; /* Posisi disesuaikan */
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--toggle-btn-bg);
            color: var(--toggle-btn-color);
            border: none;
            border-radius: 50%;
            width: 30px; /* Tombol lebih kecil */
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.9rem; /* Ikon lebih kecil */
            cursor: pointer;
            box-shadow: var(--toggle-btn-shadow);
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.5s ease;
            z-index: 1000;
        }

        .theme-toggle-button:hover {
            transform: translateX(-50%) scale(1.1);
        }

        .theme-toggle-button .fa-sun,
        .theme-toggle-button .fa-moon {
            pointer-events: none;
        }

        /* Media Queries Responsif */
        /* Untuk tablet dan laptop kecil */
        @media (max-width: 768px) {
            header h1 { font-size: 1.1rem; }
            footer p { font-size: 0.7rem; }
            .login-container {
                padding: 10px 15px;
                padding-top: 35px;
            }
            .login-card {
                padding: 20px;
                max-width: 95%; /* Izinkan sedikit lebih lebar */
            }
            .login-card img.logo { max-width: 80px; }
            .login-card h2 { font-size: 1.5rem; }
            .login-card .form-group { margin-bottom: 8px; }
            .login-card .form-control { font-size: 0.8rem; padding-right: 30px; }
            .login-card .btn { padding: 7px; font-size: 0.85rem; margin-top: 12px; }
            .error-message { padding: 7px; font-size: 0.75rem; }
            /* Penyesuaian untuk tablet/laptop kecil */
            .form-group i { font-size: 14px; top: 50%; right: 8px;} 
            .theme-toggle-button { width: 28px; height: 28px; font-size: 0.8rem; top: 10px; }
        }

        /* Untuk ponsel sangat kecil */
        @media (max-width: 480px) {
            header h1 { font-size: 1rem; }
            footer p { font-size: 0.65rem; }
            .login-container {
                padding: 5px 10px;
                padding-top: 30px;
            }
            .login-card {
                padding: 15px;
                margin: 0 5px;
            }
            .login-card img.logo { max-width: 70px; margin-bottom: 8px; }
            .login-card h2 { font-size: 1.3rem; margin-bottom: 8px; }
            .login-card .form-group { margin-bottom: 6px; }
            .login-card .form-group label { font-size: 0.8rem; }
            .login-card .form-control { font-size: 0.75rem; padding-right: 25px; }
            .login-card .btn { padding: 6px; font-size: 0.8rem; margin-top: 10px; }
            .error-message { padding: 6px; font-size: 0.7rem; margin-bottom: 8px; }
            /* Penyesuaian untuk ponsel sangat kecil */
            .form-group i { font-size: 12px; top: 50%; right: 6px;} 
            .theme-toggle-button { width: 25px; height: 25px; font-size: 0.7rem; top: 8px; }
        }
    </style>

    <script>
        (function() {
            try {
                const body = document.body;
                const currentTheme = localStorage.getItem('theme');
                if (currentTheme) {
                    body.classList.add(currentTheme);
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                    body.classList.add('light-mode');
                } else {
                    body.classList.add('dark-mode');
                }
            } catch (e) {
                console.error("Error applying theme on load:", e);
            }
        })();
    </script>
</head>
<body>

<header>
    <h1>Login Sistem Pakar</h1>
</header>

<div class="login-container">
    <button class="theme-toggle-button" id="themeToggle">
        <i class="fas fa-sun"></i>
    </button>
    <div class="login-card">
        <img src="image/logo.png" alt="Logo" class="logo" />

        <h2></h2>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == "n") { ?>
            <div class="error-message">Username atau Password salah!</div>
        <?php } ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="username">User Name</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group" style="position: relative;">
                <label for="pass">Password</label>
                <input type="password" class="form-control" id="pass" name="pass" required>
                <i id="togglePass" class="fas fa-eye"></i>
            </div>

            <button type="submit" name="submit" class="btn mt-3">Login</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; <?= date("Y") ?> Soccer Mania Farm | Sistem Pakar Diagnosa Penyakit Kambing Etawa</p>
</footer>

<script>
    const passwordInput = document.getElementById("pass");
    const togglePass = document.getElementById("togglePass");

    togglePass.addEventListener("click", function () {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
        this.classList.toggle("fa-eye");
        this.classList.toggle("fa-eye-slash");
    });

    function updateToggleIcon(theme) {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            if (theme === 'light-mode') {
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            } else {
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        
        const initialTheme = localStorage.getItem('theme') || 
                            (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light-mode' : 'dark-mode');
        updateToggleIcon(initialTheme);

        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                if (body.classList.contains('light-mode')) {
                    body.classList.remove('light-mode');
                    body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark-mode');
                    updateToggleIcon('dark-mode');
                } else {
                    body.classList.remove('dark-mode');
                    body.classList.add('light-mode');
                    localStorage.setItem('theme', 'light-mode');
                    updateToggleIcon('light-mode');
                }
            });
        }
    });
</script>

</body>
</html>