<?php
// Memasukkan konfigurasi koneksi database dari file config.php
include_once "config.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manajemen Data Gejala - Expert System</title>

    <!-- Mengimpor Google Fonts untuk tampilan font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">

    <!-- Mengimpor FontAwesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Mengimpor Bootstrap versi 4 untuk styling dan layout -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Mengimpor CSS DataTables untuk tabel yang interaktif -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        /* Styling halaman agar terlihat modern dan rapi */
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #f8f9fa;
            min-height: 100vh;
            margin: 0; padding: 0;
        }

        h1, h4 {
            font-family: 'Orbitron', sans-serif;
        }

        .dashboard-container {
            padding: 60px 20px;
        }

        /* Styling untuk card yang membungkus tabel kategori gejala */
        .card {
            background-color: #1e2a38;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 255, 204, 0.1);
        }

        /* Header card berwarna terang agar kontras */
        .card-header {
            background-color: #00ffc8;
            color: #0f2027;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 1.25rem;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-bottom: none;
        }

        /* Tombol custom warna biru toska */
        .btn-custom-blue {
            background-color: #00ffc8;
            color: #0f2027;
            font-weight: 600;
            border-radius: 50px;
            padding: 6px 20px;
            transition: background-color 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-custom-blue:hover {
            background-color: #00cc9a;
            color: #fff;
        }

        /* Styling tombol edit */
        .btn-warning {
            border-radius: 50%;
            padding: 6px 12px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            border: none;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }

        /* Styling tombol hapus */
        .btn-danger {
            border-radius: 50%;
            padding: 6px 12px;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
            border: none;
        }
        .btn-danger:hover {
            background-color: #e53e3e;
        }

        /* Styling tabel dengan latar belakang putih dan border bulat */
        .table {
            background-color: #f0f0f0 !important;
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead {
            background-color: #00ffc8 !important;
        }
        .table thead th {
            color: #0f2027 !important;
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            border: none !important;
        }
        .table tbody tr td {
            color: #000 !important;
            vertical-align: middle;
            text-align: center;
            border-color: rgba(0, 0, 0, 0.9) !important;
        }
        .table tbody tr td:nth-child(2) {
            text-align: left;
            padding-left: 15px;
        }
        .table tbody tr:hover {
            background-color: rgba(0, 255, 200, 0.2);
            cursor: pointer;
        }
        .table tbody tr td:first-child {
            width: 40px;
        }

    </style>
</head>
<body>
<div class="container dashboard-container">
    <!-- Judul utama dan subjudul -->
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Manajemen Data Gejala</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 100px; margin-bottom: 30px;"></div>

    <!-- Tombol untuk menambahkan data gejala baru -->
    <a class="btn btn-custom-blue mb-3" href="?page=gejala&action=tambah">
        <i class="fas fa-plus"></i> Tambah Gejala
    </a>

    <!-- Bagian PHP untuk menampilkan daftar kategori dan gejala -->
    <?php
    // Query untuk mengambil semua kategori gejala dari database, diurutkan berdasarkan nama kategori secara ascending
    $sqlKategori = "SELECT idkategori, nmkategori FROM kategori_gejala ORDER BY nmkategori ASC";
    $resultKategori = $conn->query($sqlKategori);

    // Cek apakah query berhasil dan ada data kategori
    if ($resultKategori && $resultKategori->num_rows > 0) {
        // Looping untuk setiap kategori yang ditemukan
        while ($kategori = $resultKategori->fetch_assoc()) {
            // Query untuk mengambil semua gejala yang termasuk kategori saat ini
            $sqlGejala = "SELECT idgejala, nmgejala FROM gejala WHERE idkategori = " . (int)$kategori['idkategori'] . " ORDER BY nmgejala ASC";
            $resultGejala = $conn->query($sqlGejala);
            ?>
            <!-- Card per kategori -->
            <div class="card mb-4">
                <div class="card-header"><strong>Gejala Kategori: <?= htmlspecialchars($kategori['nmkategori']); ?></strong></div>
                <div class="card-body p-0" style="overflow-x:auto;">
                    <table class="table table-bordered tableKategoriGejalaKategori">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Gejala</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // Jika ada gejala dalam kategori ini
                        if ($resultGejala && $resultGejala->num_rows > 0) {
                            $no = 1;
                            // Loop setiap gejala dalam kategori tersebut
                            while ($rowG = $resultGejala->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?= $no++; // Nomor urut ?></td>
                                    <td><?= htmlspecialchars($rowG['nmgejala']); // Nama gejala ?></td>
                                    <td>
                                        <!-- Tombol edit -->
                                        <a class="btn btn-warning" href="?page=gejala&action=update&id=<?= $rowG['idgejala']; ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- Tombol hapus dengan konfirmasi -->
                                        <a onclick="return confirm('Yakin menghapus data ini?')" class="btn btn-danger" href="?page=gejala&action=hapus&id=<?= $rowG['idgejala']; ?>" title="Hapus">
                                            <i class="fas fa-eraser"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            // Jika tidak ada gejala pada kategori tersebut
                            echo '<tr><td colspan="3" class="text-center text-danger">Belum ada gejala pada kategori ini.</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
        }
    } else {
        // Jika tidak ada kategori sama sekali di database
        echo '<div class="alert alert-danger">Tidak ada kategori gejala ditemukan.</div>';
    }

    // Menutup koneksi database
    $conn->close();
    ?>

</div>

<!-- Mengimpor jQuery dan DataTables JS untuk membuat tabel interaktif -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){
    // Inisialisasi DataTable untuk tabel utama dengan id #tableAllGejala (jika ada)
    $('#tableAllGejala').DataTable({
        "paging": true,
        "lengthMenu": [5, 10, 15],
        "language": {
            "lengthMenu": "Tampilkan _MENU_ baris",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Data kosong",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Awal",
                "last": "Akhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });

    // Inisialisasi DataTable untuk setiap tabel kategori dengan class .tableKategoriGejalaKategori
    $('.tableKategoriGejalaKategori').each(function(){
        $(this).DataTable({
            "paging": true,
            "lengthMenu": [5, 10, 15],
            "language": {
                "lengthMenu": "Tampilkan _MENU_ baris",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Data kosong",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Awal",
                    "last": "Akhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
});
</script>
</body>
</html>
