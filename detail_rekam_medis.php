<?php
// fungsi untuk ubah **teks** jadi <strong>teks</strong>
function convertToBold($text) {
    return preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
}

// proses menampilkan data 
$idkonsultasi = $_GET['id'];
$sql = "SELECT * FROM konsultasi WHERE idkonsultasi = '$idkonsultasi'";
$result = $conn->query($sql);
$Row = $result->fetch_assoc();
?>

<!-- Tambahkan link CSS & style dari halaman users agar konsisten -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #f8f9fa;
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

h1, h4 {
    font-family: 'Orbitron', sans-serif;
}

.dashboard-container {
    padding: 60px 20px;
}

.card {
    background-color: #1e2a38;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0, 255, 204, 0.1);
}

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

.form-group label {
    color: #f8f9fa;
    font-weight: 600;
}
input[readonly] {
    background-color: #2c5364;
    color: #f8f9fa;
    border: none;
}

/* Khusus input readonly untuk field nama, umur, jenis kelamin: teks hitam dan latar terang */
input[readonly].text-black {
    color: #000 !important;
    background-color: #f0f0f0 !important;
    font-weight: 600;
}

table {
    background-color: #f0f0f0 !important;
    border-radius: 10px;
    overflow: hidden;
}
thead {
    background-color: #00ffc8 !important;
}
thead th {
    color: #0f2027 !important;
    font-family: 'Orbitron', sans-serif;
    text-align: left;
    border: none !important;
}
tbody tr td {
    color: #000 !important;
    vertical-align: middle;
    text-align: center;
    border-color: rgba(0, 0, 0, 0.9) !important;
}
tbody tr td:nth-child(2), tbody tr td:nth-child(4) {
    text-align: left;
    padding-left: 15px;
}
tbody tr:hover {
    background-color: rgba(0, 255, 200, 0.2);
    cursor: default;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 50px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: background-color 0.3s ease, transform 0.3s ease;
    box-shadow: 0 0 8px rgba(0, 255, 204, 0.5);
}

/* Hover efek perubahan warna dan scale */
.btn-back:hover {
    background-color: #00ffc8;
    color: #0f2027;
    transform: scale(1.1);
    box-shadow: 0 0 15px #00ffc8;
    text-decoration: none;
}

/* Animasi icon bergerak ke kiri saat hover */
.btn-back i {
    transition: transform 0.3s ease;
}
.btn-back:hover i {
    transform: translateX(-5px);
}

.table td, .table th {
    white-space: normal !important;
    word-wrap: break-word;
    max-width: 300px; /* Batasi max-width untuk kolom panjang */
}

/* Tambahan responsif agar card tidak overflow di layar kecil */
@media (max-width: 576px) {
    .card {
        margin: 0 0px;
    }

    .dashboard-container {
        padding: 30px 0px;
    }

    .table {
        font-size: 14px;
    }

    .btn-custom-blue {
        padding: 4px 10px;
        font-size: 0.9rem;
    }
}
.table-fixed {
    table-layout: fixed;
    width: 100%;
}
.table-fixed th,
.table-fixed td {
    overflow-wrap: break-word;
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}
</style>

<div class="container dashboard-container">
    <h1 class="text-light mb-2 text-center">EXPERT SYSTEM</h1>
    <h4 class="text-info mb-4 text-center">Detail Rekam Medis</h4>
    <div class="header-line mx-auto" style="border-bottom: 2px solid #00ffc8; width: 150px; margin-bottom: 30px;"></div>

    <div class="card">
        <div class="card-header"><strong>Detail Rekam Medis</strong></div>
        <div class="card-body">

            <!-- Informasi Kambing -->
            <div class="form-group">
                <label>Nama Kambing</label>
                <input type="text" class="form-control text-black" value="<?= htmlspecialchars($Row['nama']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Umur</label>
                <input type="text" class="form-control text-black" value="<?= htmlspecialchars($Row['umur']) ?>" readonly>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <input type="text" class="form-control text-black" value="<?= htmlspecialchars($Row['jenis_kelamin']) ?>" readonly>
            </div>

            <!-- Tabel Gejala -->
            <label class="mt-3" style="color:#f8f9fa; font-weight:600;">Tabel Gejala-Gejala Penyakit yang Dipilih:</label>
            <div style="overflow-x: auto;">
<table class="table table-bordered table-sm table-fixed">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 100%;">Nama Gejala</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = "SELECT detail_konsultasi.idkonsultasi, detail_konsultasi.idgejala, gejala.nmgejala
                                FROM detail_konsultasi
                                INNER JOIN gejala ON detail_konsultasi.idgejala = gejala.idgejala
                                WHERE idkonsultasi = '$idkonsultasi'";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td style="word-break: break-word;"><?= $row['nmgejala']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Tabel Hasil Konsultasi -->
            <label class="mt-4" style="color:#f8f9fa; font-weight:600;">Hasil Konsultasi Penyakit:</label>
            <div style="overflow-x: auto;">
            <table class="table table-bordered table-sm table-fixed">
            <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th style="width: 50px;">Nama Penyakit</th>
                            <th style="width: 50px;">Persentase</th>
                            <th style="width: 40%;">Solusi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = "SELECT detail_penyakit.idkonsultasi, detail_penyakit.idpenyakit, penyakit.nmpenyakit,
                                        penyakit.solusi, detail_penyakit.persentase
                                FROM detail_penyakit
                                INNER JOIN penyakit ON detail_penyakit.idpenyakit = penyakit.idpenyakit
                                WHERE idkonsultasi = '$idkonsultasi'
                                ORDER BY persentase DESC";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            $solusiFormatted = nl2br(convertToBold($row['solusi']));
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['nmpenyakit']; ?></td>
                                <td><?= $row['persentase'] . "%"; ?></td>
                                <td style="word-break: break-word;"><?= $solusiFormatted; ?></td>
                            </tr>
                        <?php } $conn->close(); ?>
                    </tbody>
                </table>
            </div>

            <a href="?page=rekam" class="btn btn-danger mt-3 btn-back">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
