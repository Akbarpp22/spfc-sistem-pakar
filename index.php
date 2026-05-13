<?php
ob_start();
session_start();
// koneksi database
include "config.php";
if($_SESSION['status']!="y"){
    header("Location:login.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPFC</title>

    <!-- bootstrap css -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- datatables css -->
    <link rel="stylesheet" href="assets/css/datatables.min.css">
    <!-- Font Awesome  -->
    <link rel="stylesheet" href="assets/css/all.css">
    <!-- chosen css -->
    <link rel="stylesheet" href="assets/css/bootstrap-chosen.css">

<style>
    /* Navbar Styling */
.navbar-dark .navbar-brand,
.navbar-dark .navbar-nav .nav-link {
    color: #fff !important;
}

.navbar-nav .nav-link:hover {
    color: #ffd700 !important; /* gold */
}

/* Stat Box Styling */
.stat-box {
    border-radius: 10px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.stat-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
}

.stat-box h2 {
    font-size: 2.5rem;
    margin: 0;
}

.stat-box p {
    font-size: 1.2rem;
    margin: 0;
}

/* Logo Styling */
.logo-wrapper {
    height: 50px;
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.logo-navbar {
    height: 75px;
    width: auto;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Custom Blue Background */
.bg-custom-blue {
    background-color: #003366 !important;
}

/* Custom Button Styling */
.btn-custom-blue,
.btn-custom-danger {
    color: #fff !important;
    border: none;
    padding: 8px 16px;
    transition: all 0.2s ease;
    cursor: pointer;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
}

.btn-custom-blue {
    background-color: #003366;
}

.btn-custom-danger {
    background-color: #dc3545;
}

.btn-custom-blue:hover,
.btn-custom-danger:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
}

.btn-custom-blue:active,
.btn-custom-danger:active {
    transform: scale(0.98);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    opacity: 0.9;
}

</style>

</head>
<body>
    
<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="logo-wrapper">
                <img src="image/logo.png" alt="Logo" class="logo-navbar" />
            </div>
            <div class="brand-text ml-2">
                <h3 class="mb-0 font-weight-bold">SMF</h3>
                <small class="text-info font-italic" style="letter-spacing: 0.1em;">Expert System</small>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto font-weight-medium">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="fas fa-home mr-1"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=users"><i class="fas fa-users-cog mr-1"></i>Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=gejala"><i class="fas fa-stethoscope mr-1"></i>Gejala</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=penyakit"><i class="fas fa-virus mr-1"></i>Penyakit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=aturan"><i class="fas fa-book-reader mr-1"></i>Basis Aturan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=konsultasi"><i class="fas fa-comments mr-1"></i>Konsultasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?page=rekam"><i class="fas fa-notes-medical mr-1"></i>Rekam Medis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-logout" href="?page=logout"><i class="fas fa-sign-out-alt mr-1"></i>Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Navbar gradient background */
.bg-gradient-custom {
    background: linear-gradient(135deg, #004d40, #00695c, #00796b);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

/* Logo styling */
.logo-wrapper {
    width: 50px;
    height: 50px;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 0 8px #00bfa5;
    transition: transform 0.3s ease;
}
.logo-wrapper:hover {
    transform: rotate(15deg) scale(1.1);
}
.logo-navbar {
    max-width: 100%;
    height: auto;
}

/* Brand text */
.brand-text h3 {
    color: #e0f2f1;
    letter-spacing: 0.12em;
    font-family: 'Orbitron', sans-serif;
}
.brand-text small {
    color: #a7ffeb;
    font-family: 'Roboto', sans-serif;
}

/* Nav links */
.navbar-nav .nav-link {
    color: #b2dfdb;
    font-size: 1.05rem;
    letter-spacing: 0.05em;
    transition: color 0.3s ease;
    position: relative;
    padding: 8px 15px;
}
.navbar-nav .nav-link i {
    color: #4db6ac;
}
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link:focus {
    color: #00bfa5;
    background: rgba(0, 191, 165, 0.15);
    border-radius: 8px;
}

/* Active state */
.navbar-nav .active > .nav-link,
.navbar-nav .nav-link.active {
    color: #00e5ff !important;
    font-weight: 600;
    background: rgba(0, 229, 255, 0.2);
    border-radius: 10px;
}

/* Logout button styling */
.btn-logout {
    color: #ff5252 !important;
    font-weight: 600;
    border: 1.5px solid #ff5252;
    border-radius: 10px;
    padding: 6px 14px;
    transition: all 0.3s ease;
}
.btn-logout:hover {
    background-color: #ff5252 !important;
    color: #fff !important;
    box-shadow: 0 0 12px #ff5252;
}

/* Navbar toggler */
.navbar-toggler {
    border-color: #00bfa5;
}
.navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='rgba(0,191,165, 0.7)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* Responsive tweaks */
@media (max-width: 767.98px) {
    .navbar-nav .nav-link {
        font-size: 1.1rem;
        padding: 10px 20px;
    }
}
</style>





<!-- container -->
<div class="container mt-2 mb-2">

    <!-- setting menu -->
<?php
    $page = isset($_GET['page']) ? $_GET['page'] : "";
    $action = isset($_GET['action']) ? $_GET['action'] : "";

    if ($page == "") {
        include "welcome.php";

    } elseif ($page == "gejala") {
        if ($action == "") {
            include "tampil_gejala.php";
        } elseif ($action == "tambah") {
            include "tambah_gejala.php";
        } elseif ($action == "update") {
            include "update_gejala.php";
        } elseif ($action == "hapus") {
            include "hapus_gejala.php";
        }

    } elseif ($page == "penyakit") {
        if ($action == "") {
            include "tampil_penyakit.php";
        } elseif ($action == "tambah") {
            include "tambah_penyakit.php";
        } elseif ($action == "update") {
            include "update_penyakit.php";
        } elseif ($action == "hapus") {
            include "hapus_penyakit.php";
        }

    } elseif ($page == "aturan") {
        if ($action == "") {
            include "tampil_aturan.php";
        } elseif ($action == "tambah") {
            include "tambah_aturan.php";
        } elseif ($action == "detail") {
            include "detail_aturan.php";
        } elseif ($action == "update") {
            include "update_aturan.php";
        } elseif ($action == "hapus_gejala") {
            include "hapus_detail_aturan.php";
        } else{
            include "hapus_aturan.php";
        }

    } elseif ($page == "konsultasi") {
        if ($action == "") {
            include "tampil_konsultasi.php";
        } else{
            include "hasil_konsultasi.php";
        }

    } elseif ($page == "users") {
        if ($action == "") {
            include "tampil_users.php";
        } elseif ($action == "tambah") {
            include "tambah_users.php";
        } else{
            include "hapus_users.php";
        }

    } elseif ($page == "rekam") {
        if ($action == "") {
            include "tampil_rekam_medis.php";
        } else{
            include "detail_rekam_medis.php";
        }

    } else {
        include "logout.php"; 
    }
?>
</div>

<!-- jquery -->
<script src="assets/js/jquery-3.7.0.min.js"></script>
<!-- bootstrap js -->
<script src="assets/js/bootstrap.min.js"></script>
<!-- datatables js -->
<script src="assets/js/datatables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>

<!-- font awesome js -->
<script src="assets/js/all.js"></script>

<!-- chosen js -->
<script src="assets/js/chosen.jquery.min.js"></script>
<script>
    $(function() {
        $('.chosen').chosen();
    });
</script>

</body>
</html>
<?php
// Tutup output buffering
ob_end_flush();
?>
